<?php
/**
 * app/controllers/OrderController.php
 * Purpose: checkout, customer order history, cancellation and pharmacist processing.
 */
class OrderController
{
    /** Data needed to render the checkout page. */
    public static function checkoutData(): array
    {
        $cart = CartController::items();
        return [
            'cart'      => $cart,
            'addresses' => CustomerAddress::forCustomer(current_user_id()),
        ];
    }

    public static function checkout(): void
    {
        require_customer();
        require_post();
        require_csrf();

        $cart = CartController::items();
        if (empty($cart['items'])) {
            flash('error', 'Your cart is empty.');
            redirect('cart.php');
        }
        if ($cart['stock_issue']) {
            flash('error', 'Your cart has an item that is unavailable or out of stock.');
            redirect('cart.php');
        }

        $customerId = current_user_id();
        $addressId = (int) field('address_id');
        $deliveryAddress = '';

        if ($addressId > 0) {
            $address = CustomerAddress::findOwned($addressId, $customerId);
            if (!$address) {
                flash('error', 'Choose one of your saved addresses.');
                redirect('checkout.php');
            }
            $deliveryAddress = CustomerAddress::format($address);
        } else {
            $data = [
                'customer_id'      => $customerId,
                'recipient_name'   => field('recipient_name'),
                'phone'            => field('phone'),
                'province'         => field('province'),
                'district'         => field('district'),
                'sector'           => field('sector'),
                'street_or_address'=> field('street_or_address'),
                'is_default'       => isset($_POST['is_default']) ? 1 : 0,
            ];

            $errors = [];
            foreach (['recipient_name', 'phone', 'province', 'district', 'sector', 'street_or_address'] as $key) {
                if (strlen($data[$key]) < 2) {
                    add_error($errors, $key, 'This delivery field is required.');
                }
            }
            if (!valid_phone($data['phone'])) {
                add_error($errors, 'phone', 'Enter a valid phone number.');
            }

            if ($errors) {
                $_SESSION['errors'] = $errors;
                set_old($data);
                flash('error', 'Enter complete delivery details.');
                redirect('checkout.php');
            }

            $pdo = db();
            try {
                $pdo->beginTransaction();
                if ($data['is_default'] === 1) {
                    CustomerAddress::clearDefaults($customerId, $pdo);
                }
                $addressId = CustomerAddress::create($data, $pdo);
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }
            $deliveryAddress = CustomerAddress::format($data);
        }

        try {
            $result = Order::checkout($customerId, $_SESSION['cart'] ?? [], $deliveryAddress);
            $_SESSION['cart'] = [];
            unset($_SESSION['errors']);
            flash('success', 'Order #' . $result['order_id'] . ' was placed successfully.');
            if ($result['requires_prescription']) {
                flash('info', 'Upload your prescription on the next page to avoid delays.');
            }
            redirect('order.php?id=' . $result['order_id']);
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
            redirect('checkout.php');
        }
    }

    public static function customerDetail(int $orderId): array
    {
        $order = Order::findForCustomer($orderId, current_user_id());
        if (!$order) {
            flash('error', 'Order not found.');
            redirect('orders.php');
        }
        return [
            'order'         => $order,
            'items'         => Order::items($orderId),
            'history'       => Order::history($orderId),
            'prescriptions' => Prescription::forOrder($orderId),
        ];
    }

    public static function cancel(int $orderId): void
    {
        require_customer();
        require_post();
        require_csrf();

        $reason = field('cancel_reason');
        try {
            Order::cancelByCustomer($orderId, current_user_id(), $reason);
            flash('success', 'Order #' . $orderId . ' was cancelled and stock was restored.');
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }
        redirect('order.php?id=' . $orderId);
    }

    public static function pharmacistDetail(int $orderId): array
    {
        $order = Order::find($orderId);
        if (!$order) {
            flash('error', 'Order not found.');
            redirect('pharmacist/orders.php');
        }
        return [
            'order'         => $order,
            'items'         => Order::items($orderId),
            'history'       => Order::history($orderId),
            'prescriptions' => Prescription::forOrder($orderId),
        ];
    }

    public static function updateStatus(int $orderId): void
    {
        require_pharmacist();
        require_post();
        require_csrf();

        $status = field('status');
        $reason = field('reason');

        try {
            Order::updateStatus($orderId, $status, current_user_id(), $reason, 'pharmacist');
            flash('success', 'Order #' . $orderId . ' is now ' . status_label($status) . '.');
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }
        redirect('pharmacist/order.php?id=' . $orderId);
    }
}
