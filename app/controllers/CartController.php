<?php
/**
 * app/controllers/CartController.php
 * Purpose: session cart actions. Only IDs and quantities are stored in the
 * session; names and prices always come from the database.
 */
class CartController
{
    public static function add(): void
    {
        require_post();
        require_csrf();

        $medicineId = (int) field('medicine_id');
        $quantityText = field('quantity');
        $medicine = Medicine::find($medicineId);

        if (!$medicine || (int) $medicine['is_active'] !== 1) {
            flash('error', 'That medicine is not available.');
            redirect('medicines.php');
        }
        if (!valid_quantity($quantityText)) {
            flash('error', 'Enter a valid quantity.');
            redirect('medicine.php?id=' . $medicineId);
        }

        $quantity = (int) $quantityText;
        $current = (int) ($_SESSION['cart'][$medicineId] ?? 0);
        if ($current + $quantity > (int) $medicine['stock']) {
            flash('error', 'Only ' . (int) $medicine['stock'] . ' units are in stock.');
            redirect('medicine.php?id=' . $medicineId);
        }

        $_SESSION['cart'][$medicineId] = $current + $quantity;
        flash('success', $medicine['name'] . ' was added to your cart.');
        redirect('cart.php');
    }

    public static function update(): void
    {
        require_post();
        require_csrf();

        $quantities = $_POST['quantities'] ?? [];
        if (!is_array($quantities)) {
            flash('error', 'Invalid cart update.');
            redirect('cart.php');
        }

        foreach ($quantities as $id => $value) {
            $id = (int) $id;
            if (!isset($_SESSION['cart'][$id])) {
                continue;
            }
            $value = trim((string) $value);
            if ($value === '' || (int) $value === 0) {
                unset($_SESSION['cart'][$id]);
                continue;
            }
            if (!valid_quantity($value)) {
                flash('error', 'Quantities must be positive whole numbers.');
                redirect('cart.php');
            }
            $medicine = Medicine::find($id);
            if (!$medicine || (int) $medicine['is_active'] !== 1) {
                unset($_SESSION['cart'][$id]);
                continue;
            }
            if ((int) $value > (int) $medicine['stock']) {
                flash('error', 'Only ' . (int) $medicine['stock'] . ' units of '
                    . $medicine['name'] . ' are in stock.');
                redirect('cart.php');
            }
            $_SESSION['cart'][$id] = (int) $value;
        }

        flash('success', 'Your cart was updated.');
        redirect('cart.php');
    }

    public static function remove(): void
    {
        require_post();
        require_csrf();
        $id = (int) field('remove_id');
        if ($id === 0) {
            $id = (int) field('medicine_id');
        }
        unset($_SESSION['cart'][$id]);
        flash('success', 'Item removed from your cart.');
        redirect('cart.php');
    }

    public static function clear(): void
    {
        require_post();
        require_csrf();
        $_SESSION['cart'] = [];
        flash('success', 'Your cart is now empty.');
        redirect('cart.php');
    }

    /** Enrich the session cart with live database data for display. */
    public static function items(): array
    {
        $items = [];
        $total = 0.0;
        $requiresPrescription = false;
        $stockIssue = false;

        foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
            $id = (int) $id;
            $quantity = (int) $quantity;
            $medicine = Medicine::find($id);

            if (!$medicine || (int) $medicine['is_active'] !== 1) {
                $stockIssue = true;
                continue;
            }
            if ($quantity > (int) $medicine['stock']) {
                $stockIssue = true;
            }
            if ((int) $medicine['requires_prescription'] === 1) {
                $requiresPrescription = true;
            }

            $lineTotal = (float) $medicine['price'] * $quantity;
            $total += $lineTotal;
            $items[] = [
                'medicine'   => $medicine,
                'quantity'   => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        return [
            'items'                 => $items,
            'count'                 => array_sum(array_column($items, 'quantity')),
            'total'                 => round($total, 2),
            'requires_prescription' => $requiresPrescription,
            'stock_issue'           => $stockIssue,
        ];
    }

    public static function count(): int
    {
        return (int) array_sum(array_map('intval', $_SESSION['cart'] ?? []));
    }
}
