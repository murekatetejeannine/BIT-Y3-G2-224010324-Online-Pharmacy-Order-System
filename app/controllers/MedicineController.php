<?php
/**
 * app/controllers/MedicineController.php
 * Purpose: catalogue browsing, live search API and pharmacist inventory CRUD.
 */
class MedicineController
{
    public static function catalogueData(): array
    {
        return [
            'search'   => field('search', $_GET),
            'rx'       => field('requires_prescription', $_GET),
            'availability' => field('availability', $_GET),
            'medicines' => Medicine::all([
                'search'                 => field('search', $_GET),
                'requires_prescription'  => field('requires_prescription', $_GET),
                'availability'           => field('availability', $_GET),
            ]),
        ];
    }

    public static function searchApi(): void
    {
        $term = field('q', $_GET);
        if (mb_strlen($term) < 2) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => true, 'data' => []]);
            return;
        }

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => true,
            'data'    => Medicine::search($term, 20),
        ]);
    }

    public static function inventoryData(): array
    {
        return [
            'medicines' => Medicine::all(['search' => field('search', $_GET)], true),
            'search'    => field('search', $_GET),
        ];
    }

    public static function save(): void
    {
        require_pharmacist();
        require_post();
        require_csrf();

        $id = (int) field('medicine_id');
        $name = field('name');
        $description = field('description');
        $price = field('price');
        $stock = field('stock');
        $rx = isset($_POST['requires_prescription']) ? 1 : 0;

        $errors = [];
        if (strlen($name) < 3 || strlen($name) > 150) {
            add_error($errors, 'name', 'Name must be between 3 and 150 characters.');
        }
        if (strlen($description) < 10) {
            add_error($errors, 'description', 'Give a description of at least 10 characters.');
        }
        if (!valid_price($price)) {
            add_error($errors, 'price', 'Enter a valid non-negative price.');
        }
        if (!valid_quantity($stock) && $stock !== '0') {
            add_error($errors, 'stock', 'Enter a valid whole-number stock level.');
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            set_old([
                'name' => $name, 'description' => $description,
                'price' => $price, 'stock' => $stock,
                'requires_prescription' => $rx,
            ]);
            flash('error', 'Please correct the highlighted fields.');
            redirect($id > 0 ? 'pharmacist/medicine-form.php?id=' . $id : 'pharmacist/medicine-form.php');
        }

        $data = [
            'name'        => $name,
            'description' => $description,
            'price'       => $price,
            'stock'       => $stock,
            'requires_prescription' => $rx,
        ];

        if ($id > 0) {
            Medicine::update($id, $data);
            flash('success', 'Medicine updated.');
        } else {
            Medicine::create($data);
            flash('success', 'Medicine added to the catalogue.');
        }
        unset($_SESSION['errors']);
        redirect('pharmacist/medicines.php');
    }

    public static function toggle(): void
    {
        require_pharmacist();
        require_post();
        require_csrf();

        $id = (int) field('medicine_id');
        $medicine = Medicine::find($id);
        if (!$medicine) {
            flash('error', 'Medicine not found.');
            redirect('pharmacist/medicines.php');
        }

        if ((int) $medicine['is_active'] === 1) {
            Medicine::deactivate($id);
            flash('success', $medicine['name'] . ' was removed from the catalogue.');
        } else {
            Medicine::activate($id);
            flash('success', $medicine['name'] . ' is active again.');
        }
        redirect('pharmacist/medicines.php');
    }

    public static function delete(): void
    {
        require_pharmacist();
        require_post();
        require_csrf();

        $id = (int) field('medicine_id');
        $medicine = Medicine::find($id);
        if (!$medicine) {
            flash('error', 'Medicine not found.');
            redirect('pharmacist/medicines.php');
        }

        if (Medicine::deleteIfUnused($id)) {
            flash('success', $medicine['name'] . ' was permanently deleted.');
        } else {
            Medicine::deactivate($id);
            flash('error', $medicine['name'] . ' is used by past orders, so it was deactivated instead of deleted.');
        }
        redirect('pharmacist/medicines.php');
    }
}
