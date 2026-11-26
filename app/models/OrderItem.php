<?php
/**
 * app/models/OrderItem.php
 * Purpose: order line items and the stock movements that belong to them.
 */
class OrderItem
{
    /** Insert one snapshot line. Always called inside the checkout transaction. */
    public static function insert(PDO $pdo, int $orderId, int $medicineId, int $quantity, float $unitPrice): void
    {
        $stmt = $pdo->prepare(
            'INSERT INTO order_items (order_id, medicine_id, quantity, unit_price)
             VALUES (:order, :medicine, :qty, :price)'
        );
        $stmt->execute([
            ':order'    => $orderId,
            ':medicine' => $medicineId,
            ':qty'      => $quantity,
            ':price'    => $unitPrice,
        ]);
    }

    /** Items joined with the live medicine name for display. */
    public static function forOrder(int $orderId): array
    {
        $stmt = db()->prepare(
            'SELECT oi.*, m.name AS medicine_name, m.requires_prescription
             FROM order_items oi
             JOIN medicines m ON m.medicine_id = oi.medicine_id
             WHERE oi.order_id = :order
             ORDER BY oi.item_id ASC'
        );
        $stmt->execute([':order' => $orderId]);
        return $stmt->fetchAll();
    }

    /** Recalculate an order total from stored snapshots (never trust a posted total). */
    public static function subtotal(int $orderId): float
    {
        $stmt = db()->prepare(
            'SELECT COALESCE(SUM(quantity * unit_price), 0) AS total
             FROM order_items WHERE order_id = :order'
        );
        $stmt->execute([':order' => $orderId]);
        return (float) $stmt->fetch()['total'];
    }

    /**
     * Put reserved stock back. The caller must have already locked the order
     * and verified that orders.stock_reserved = 1, so this runs at most once.
     */
    public static function restoreStock(PDO $pdo, int $orderId): void
    {
        $stmt = $pdo->prepare(
            'SELECT medicine_id, quantity FROM order_items WHERE order_id = :order'
        );
        $stmt->execute([':order' => $orderId]);

        $update = $pdo->prepare(
            'UPDATE medicines SET stock = stock + :qty WHERE medicine_id = :id'
        );
        while ($item = $stmt->fetch()) {
            $update->execute([
                ':qty' => (int) $item['quantity'],
                ':id'  => (int) $item['medicine_id'],
            ]);
        }
    }
}
