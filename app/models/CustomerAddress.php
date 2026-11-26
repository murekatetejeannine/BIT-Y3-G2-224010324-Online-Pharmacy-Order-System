<?php
/**
 * app/models/CustomerAddress.php
 * Purpose: persistent delivery addresses for customers (CRUD).
 */
class CustomerAddress
{
    public static function create(array $data, ?PDO $pdo = null): int
    {
        $pdo = $pdo ?? db();
        $stmt = $pdo->prepare(
            'INSERT INTO customer_addresses
             (customer_id, recipient_name, phone, province, district, sector, street_or_address, is_default)
             VALUES (:cid, :name, :phone, :province, :district, :sector, :street, :default)'
        );
        $stmt->execute([
            ':cid'      => (int) $data['customer_id'],
            ':name'     => $data['recipient_name'],
            ':phone'    => $data['phone'],
            ':province' => $data['province'],
            ':district' => $data['district'],
            ':sector'   => $data['sector'],
            ':street'   => $data['street_or_address'],
            ':default'  => !empty($data['is_default']) ? 1 : 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function forCustomer(int $customerId): array
    {
        $stmt = db()->prepare(
            'SELECT * FROM customer_addresses
             WHERE customer_id = :cid ORDER BY is_default DESC, address_id DESC'
        );
        $stmt->execute([':cid' => $customerId]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM customer_addresses WHERE address_id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Find an address only if it belongs to the given customer (authorization). */
    public static function findOwned(int $id, int $customerId): ?array
    {
        $stmt = db()->prepare(
            'SELECT * FROM customer_addresses
             WHERE address_id = :id AND customer_id = :cid LIMIT 1'
        );
        $stmt->execute([':id' => $id, ':cid' => $customerId]);
        return $stmt->fetch() ?: null;
    }

    public static function update(int $id, int $customerId, array $data): bool
    {
        $stmt = db()->prepare(
            'UPDATE customer_addresses SET recipient_name = :name, phone = :phone,
             province = :province, district = :district, sector = :sector,
             street_or_address = :street, is_default = :default
             WHERE address_id = :id AND customer_id = :cid'
        );
        $stmt->execute([
            ':name'     => $data['recipient_name'],
            ':phone'    => $data['phone'],
            ':province' => $data['province'],
            ':district' => $data['district'],
            ':sector'   => $data['sector'],
            ':street'   => $data['street_or_address'],
            ':default'  => !empty($data['is_default']) ? 1 : 0,
            ':id'       => $id,
            ':cid'      => $customerId,
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function delete(int $id, int $customerId): bool
    {
        $stmt = db()->prepare(
            'DELETE FROM customer_addresses WHERE address_id = :id AND customer_id = :cid'
        );
        $stmt->execute([':id' => $id, ':cid' => $customerId]);
        return $stmt->rowCount() > 0;
    }

    /** Make sure only one address per customer is marked as the default. */
    public static function clearDefaults(int $customerId, ?PDO $pdo = null): void
    {
        $pdo = $pdo ?? db();
        $stmt = $pdo->prepare(
            'UPDATE customer_addresses SET is_default = 0 WHERE customer_id = :cid'
        );
        $stmt->execute([':cid' => $customerId]);
    }

    /** Delivery text used when no saved address is selected at checkout. */
    public static function format(array $address): string
    {
        return $address['recipient_name'] . ' | ' . $address['phone'] . ' | '
             . $address['street_or_address'] . ', ' . $address['sector'] . ', '
             . $address['district'] . ', ' . $address['province'];
    }
}
