<?php
/**
 * app/models/Order.php
 * Purpose: checkout transaction, order queries and the controlled status workflow.
 */
class Order
{
    /**
     * Create an order from the session cart in one atomic transaction.
     * Prices are read from MySQL again; the browser never supplies a total.
     */
    public static function checkout(int $customerId, array $cart, string $deliveryAddress): array
    {
        if (empty($cart)) {
            throw new InvalidArgumentException('Your cart is empty.');
        }
        if (trim($deliveryAddress) === '') {
            throw new InvalidArgumentException('Select or enter a delivery address.');
        }

        $ids = [];
        foreach ($cart as $id => $quantity) {
            $id = (int) $id;
            $quantity = (int) $quantity;
            if ($id <= 0 || $quantity <= 0) {
                throw new InvalidArgumentException('The cart contains an invalid item.');
            }
            $ids[] = $id;
        }

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare(
                'SELECT * FROM medicines
                 WHERE is_active = 1 AND medicine_id IN (' . $placeholders . ')
                 FOR UPDATE'
            );
            $stmt->execute($ids);

            $medicines = [];
            while ($row = $stmt->fetch()) {
                $medicines[(int) $row['medicine_id']] = $row;
            }

            $lines = [];
            $total = 0.0;
            $requiresPrescription = false;

            foreach ($cart as $id => $quantity) {
                $id = (int) $id;
                $quantity = (int) $quantity;

                if (!isset($medicines[$id])) {
                    throw new InvalidArgumentException('One of these medicines is no longer available.');
                }
                if ((int) $medicines[$id]['stock'] < $quantity) {
                    throw new InvalidArgumentException(
                        'Not enough stock for ' . $medicines[$id]['name'] . '. Please update your cart.'
                    );
                }

                $price = (float) $medicines[$id]['price'];
                $total += $price * $quantity;
                if ((int) $medicines[$id]['requires_prescription'] === 1) {
                    $requiresPrescription = true;
                }
                $lines[] = ['id' => $id, 'quantity' => $quantity, 'price' => $price];
            }

            $total = round($total, 2);
            $status = $requiresPrescription ? 'awaiting_prescription' : 'pending';

            $insertOrder = $pdo->prepare(
                'INSERT INTO orders
                 (customer_id, status, total, prescription_required, stock_reserved, delivery_address)
                 VALUES (:customer, :status, :total, :rx, 1, :address)'
            );
            $insertOrder->execute([
                ':customer' => $customerId,
                ':status'   => $status,
                ':total'    => $total,
                ':rx'       => $requiresPrescription ? 1 : 0,
                ':address'  => $deliveryAddress,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $insertItem = $pdo->prepare(
                'INSERT INTO order_items (order_id, medicine_id, quantity, unit_price)
                 VALUES (:order, :medicine, :quantity, :price)'
            );
            $deduct = $pdo->prepare(
                'UPDATE medicines SET stock = stock - :deduct
                 WHERE medicine_id = :medicine AND stock >= :check'
            );

            foreach ($lines as $line) {
                $insertItem->execute([
                    ':order'    => $orderId,
                    ':medicine' => $line['id'],
                    ':quantity' => $line['quantity'],
                    ':price'    => $line['price'],
                ]);
                $deduct->execute([
                    ':deduct'   => $line['quantity'],
                    ':medicine' => $line['id'],
                    ':check'    => $line['quantity'],
                ]);
                if ($deduct->rowCount() !== 1) {
                    throw new InvalidArgumentException('Stock changed while placing the order. Please try again.');
                }
            }

            OrderStatusHistory::record(
                $pdo,
                $orderId,
                $customerId,
                null,
                $status,
                $requiresPrescription ? 'Order placed; prescription required' : 'Order placed'
            );

            $pdo->commit();

            return [
                'order_id' => $orderId,
                'status'   => $status,
                'total'    => $total,
                'requires_prescription' => $requiresPrescription,
            ];
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /** The only status change a customer is allowed to make. */
    public static function cancelByCustomer(int $orderId, int $customerId, string $reason): bool
    {
        $order = self::findForCustomer($orderId, $customerId);
        if (!$order) {
            throw new InvalidArgumentException('Order not found.');
        }
        if (trim($reason) === '') {
            throw new InvalidArgumentException('Give a reason for cancelling the order.');
        }
        return self::updateStatus($orderId, 'cancelled', $customerId, trim($reason), 'customer');
    }

    /**
     * Change an order status with workflow, prescription and stock-safety checks.
     * Stock is restored at most once because stock_reserved flips to 0 here.
     */
    public static function updateStatus(
        int $orderId,
        string $newStatus,
        int $changedBy,
        ?string $reason = null,
        string $actorRole = 'pharmacist'
    ): bool {
        if (!in_array($newStatus, order_statuses(), true)) {
            throw new InvalidArgumentException('Unknown order status.');
        }

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_id = :id FOR UPDATE');
            $stmt->execute([':id' => $orderId]);
            $order = $stmt->fetch();
            if (!$order) {
                throw new InvalidArgumentException('Order not found.');
            }

            $oldStatus = (string) $order['status'];

            if ($actorRole === 'customer') {
                $customerCancelable = ['pending', 'awaiting_prescription', 'under_verification', 'approved'];
                if ($newStatus !== 'cancelled' || !in_array($oldStatus, $customerCancelable, true)) {
                    throw new InvalidArgumentException('This order can no longer be cancelled.');
                }
            } elseif (!in_array($newStatus, allowed_transitions($oldStatus), true)) {
                throw new InvalidArgumentException(
                    'Cannot change an order from ' . status_label($oldStatus)
                    . ' to ' . status_label($newStatus) . '.'
                );
            }

            // A prescription order may not move forward until every document is approved.
            if (in_array($newStatus, ['approved', 'dispatched'], true)
                && (int) $order['prescription_required'] === 1
                && !Prescription::allApproved($orderId)
            ) {
                throw new InvalidArgumentException(
                    'Approve every uploaded prescription before moving this order forward.'
                );
            }

            $restoreStock = in_array($newStatus, ['cancelled', 'rejected'], true)
                && (int) $order['stock_reserved'] === 1;

            if ($restoreStock) {
                OrderItem::restoreStock($pdo, $orderId);
            }
            $stockReserved = $restoreStock ? 0 : (int) $order['stock_reserved'];

            $reason = $reason !== null ? trim($reason) : '';
            if (in_array($newStatus, ['cancelled', 'rejected'], true) && $reason === '') {
                throw new InvalidArgumentException('A reason is required for this status change.');
            }

            if (in_array($newStatus, ['cancelled', 'rejected'], true)) {
                $update = $pdo->prepare(
                    'UPDATE orders SET status = :status, stock_reserved = :reserved,
                     cancel_reason = :reason WHERE order_id = :id'
                );
                $update->execute([
                    ':status'   => $newStatus,
                    ':reserved' => $stockReserved,
                    ':reason'   => $reason,
                    ':id'       => $orderId,
                ]);
            } else {
                $update = $pdo->prepare(
                    'UPDATE orders SET status = :status, stock_reserved = :reserved
                     WHERE order_id = :id'
                );
                $update->execute([
                    ':status'   => $newStatus,
                    ':reserved' => $stockReserved,
                    ':id'       => $orderId,
                ]);
            }

            OrderStatusHistory::record(
                $pdo,
                $orderId,
                $changedBy,
                $oldStatus,
                $newStatus,
                $reason !== '' ? $reason : null
            );

            $pdo->commit();
            return true;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function find(int $orderId): ?array
    {
        $stmt = db()->prepare(
            'SELECT o.*, u.username AS customer_name, u.email AS customer_email
             FROM orders o JOIN users u ON u.user_id = o.customer_id
             WHERE o.order_id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $orderId]);
        return $stmt->fetch() ?: null;
    }

    /** Ownership check for every customer-facing order page. */
    public static function findForCustomer(int $orderId, int $customerId): ?array
    {
        $stmt = db()->prepare(
            'SELECT * FROM orders WHERE order_id = :id AND customer_id = :customer LIMIT 1'
        );
        $stmt->execute([':id' => $orderId, ':customer' => $customerId]);
        return $stmt->fetch() ?: null;
    }

    public static function allForCustomer(int $customerId, string $status = ''): array
    {
        $sql = 'SELECT * FROM orders WHERE customer_id = :customer';
        $params = [':customer' => $customerId];
        if ($status !== '') {
            $sql .= ' AND status = :status';
            $params[':status'] = $status;
        }
        $sql .= ' ORDER BY order_date DESC';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Pharmacist list with optional status filter and text search. */
    public static function all(string $status = '', string $search = ''): array
    {
        $sql = 'SELECT o.*, u.username AS customer_name, u.email AS customer_email
                FROM orders o JOIN users u ON u.user_id = o.customer_id
                WHERE 1 = 1';
        $params = [];

        if ($status !== '') {
            $sql .= ' AND o.status = :status';
            $params[':status'] = $status;
        }
        if ($search !== '') {
            $sql .= ' AND (u.username LIKE :search_username OR u.email LIKE :search_email
                          OR CAST(o.order_id AS CHAR) LIKE :search_id)';
            $term = '%' . $search . '%';
            $params[':search_username'] = $term;
            $params[':search_email']    = $term;
            $params[':search_id']       = $term;
        }
        $sql .= ' ORDER BY o.order_date DESC';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function items(int $orderId): array
    {
        return OrderItem::forOrder($orderId);
    }

    public static function history(int $orderId): array
    {
        return OrderStatusHistory::forOrder($orderId);
    }

    /** Real pharmacist dashboard numbers, calculated from MySQL. */
    public static function stats(): array
    {
        $row = db()->query(
            'SELECT
               COUNT(*) AS total,
               SUM(status = \'pending\') AS pending,
               SUM(status = \'awaiting_prescription\') AS awaiting_prescription,
               SUM(status = \'under_verification\') AS under_verification,
               SUM(status = \'dispatched\') AS dispatched,
               SUM(status = \'delivered\') AS delivered,
               SUM(status = \'cancelled\' OR status = \'rejected\') AS cancelled,
               SUM(DATE(order_date) = CURDATE()) AS today,
               COALESCE(SUM(CASE WHEN status NOT IN (\'cancelled\',\'rejected\') THEN total ELSE 0 END), 0) AS revenue
             FROM orders'
        )->fetch();

        return [
            'total'                 => (int) $row['total'],
            'pending'               => (int) $row['pending'],
            'awaiting_prescription' => (int) $row['awaiting_prescription'],
            'under_verification'    => (int) $row['under_verification'],
            'dispatched'            => (int) $row['dispatched'],
            'delivered'             => (int) $row['delivered'],
            'cancelled'             => (int) $row['cancelled'],
            'today'                 => (int) $row['today'],
            'revenue'               => (float) $row['revenue'],
        ];
    }

    /** Real customer dashboard numbers. */
    public static function customerStats(int $customerId): array
    {
        $stmt = db()->prepare(
            'SELECT
               COUNT(*) AS total,
               SUM(status IN (\'pending\',\'awaiting_prescription\',\'under_verification\',
                              \'approved\',\'processing\',\'dispatched\')) AS active,
               SUM(status = \'delivered\') AS delivered,
               SUM(status IN (\'cancelled\',\'rejected\')) AS cancelled,
               COALESCE(SUM(CASE WHEN status NOT IN (\'cancelled\',\'rejected\')
                                 THEN total ELSE 0 END), 0) AS spent
             FROM orders WHERE customer_id = :customer'
        );
        $stmt->execute([':customer' => $customerId]);
        $row = $stmt->fetch();

        return [
            'total'     => (int) $row['total'],
            'active'    => (int) $row['active'],
            'delivered' => (int) $row['delivered'],
            'cancelled' => (int) $row['cancelled'],
            'spent'     => (float) $row['spent'],
        ];
    }
}
