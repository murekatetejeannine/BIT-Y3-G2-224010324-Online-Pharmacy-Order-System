<?php
/**
 * app/controllers/CustomerController.php
 * Purpose: customer address book, profile data and pharmacist customer lookup.
 */
class CustomerController
{
    public static function profileData(): array
    {
        $account = User::findById(current_user_id());
        return [
            'account'   => $account,
            'addresses' => CustomerAddress::forCustomer(current_user_id()),
            'orders'    => Order::customerStats(current_user_id()),
        ];
    }

    public static function addressesData(): array
    {
        return ['addresses' => CustomerAddress::forCustomer(current_user_id())];
    }

    public static function saveAddress(): void
    {
        require_customer();
        require_post();
        require_csrf();

        $customerId = current_user_id();
        $id = (int) field('address_id');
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

        if ($id > 0 && !CustomerAddress::findOwned($id, $customerId)) {
            flash('error', 'Address not found.');
            redirect('addresses.php');
        }

        $errors = [];
        foreach (['recipient_name', 'phone', 'province', 'district', 'sector', 'street_or_address'] as $key) {
            if (strlen($data[$key]) < 2) {
                add_error($errors, $key, 'This field is required.');
            }
        }
        if (!valid_phone($data['phone'])) {
            add_error($errors, 'phone', 'Enter a valid phone number.');
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            set_old($data + ['address_id' => $id]);
            flash('error', 'Please complete the address form.');
            redirect('addresses.php');
        }

        $pdo = db();
        try {
            $pdo->beginTransaction();
            if ($data['is_default'] === 1) {
                CustomerAddress::clearDefaults($customerId, $pdo);
            }
            if ($id > 0) {
                CustomerAddress::update($id, $customerId, $data);
            } else {
                CustomerAddress::create($data, $pdo);
            }
            $pdo->commit();
            unset($_SESSION['errors']);
            flash('success', $id > 0 ? 'Address updated.' : 'Address added.');
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        redirect('addresses.php');
    }

    public static function deleteAddress(): void
    {
        require_customer();
        require_post();
        require_csrf();

        $id = (int) field('address_id');
        $address = CustomerAddress::findOwned($id, current_user_id());
        if (!$address) {
            flash('error', 'Address not found.');
            redirect('addresses.php');
        }

        CustomerAddress::delete($id, current_user_id());
        flash('success', 'Address deleted.');
        redirect('addresses.php');
    }

    public static function customersData(): array
    {
        return [
            'customers' => User::allCustomers(field('search', $_GET)),
            'search'    => field('search', $_GET),
        ];
    }

    public static function customerDetail(int $customerId): array
    {
        $customer = User::findById($customerId);
        if (!$customer || $customer['role'] !== 'customer') {
            flash('error', 'Customer not found.');
            redirect('pharmacist/customers.php');
        }
        return [
            'customer'  => $customer,
            'orders'    => User::customerOrders($customerId),
            'addresses' => CustomerAddress::forCustomer($customerId),
            'stats'     => Order::customerStats($customerId),
        ];
    }
}
