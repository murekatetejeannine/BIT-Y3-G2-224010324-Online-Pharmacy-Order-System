<?php
/**
 * app/models/User.php
 * Purpose: all account data access (customers and the seeded pharmacist).
 */
class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE user_id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Public registration always creates a customer, never a pharmacist. */
    public static function createCustomer(string $username, string $email, string $hash): int
    {
        $stmt = db()->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (:username, :email, :hash, 'customer')"
        );
        $stmt->execute([':username' => $username, ':email' => $email, ':hash' => $hash]);
        return (int) db()->lastInsertId();
    }

    /** Exclude the current account when checking uniqueness during an edit. */
    public static function emailExists(string $email, int $excludeId = 0): bool
    {
        $stmt = db()->prepare(
            'SELECT COUNT(*) AS total FROM users WHERE email = :email AND user_id <> :exclude'
        );
        $stmt->execute([':email' => $email, ':exclude' => $excludeId]);
        return (int) $stmt->fetch()['total'] > 0;
    }

    public static function updateProfile(int $id, string $username, string $email, ?string $hash = null): bool
    {
        if ($hash !== null) {
            $stmt = db()->prepare(
                'UPDATE users SET username = :username, email = :email, password_hash = :hash
                 WHERE user_id = :id'
            );
            $stmt->execute([':username' => $username, ':email' => $email, ':hash' => $hash, ':id' => $id]);
        } else {
            $stmt = db()->prepare(
                'UPDATE users SET username = :username, email = :email WHERE user_id = :id'
            );
            $stmt->execute([':username' => $username, ':email' => $email, ':id' => $id]);
        }
        return true;
    }

    public static function countCustomers(): int
    {
        return (int) db()->query("SELECT COUNT(*) AS total FROM users WHERE role = 'customer'")
                         ->fetch()['total'];
    }

    public static function allCustomers(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = db()->prepare(
                "SELECT u.user_id, u.username, u.email, u.created_at,
                        COUNT(o.order_id) AS order_count,
                        COALESCE(SUM(o.total), 0) AS spent
                 FROM users u
                 LEFT JOIN orders o ON o.customer_id = u.user_id
                 WHERE u.role = 'customer'
                   AND (u.username LIKE :search_username OR u.email LIKE :search_email)
                 GROUP BY u.user_id, u.username, u.email, u.created_at
                 ORDER BY u.created_at DESC"
            );
            $stmt->execute([
                ':search_username' => '%' . $search . '%',
                ':search_email'    => '%' . $search . '%',
            ]);
            return $stmt->fetchAll();
        }

        return db()->query(
            "SELECT u.user_id, u.username, u.email, u.created_at,
                    COUNT(o.order_id) AS order_count,
                    COALESCE(SUM(o.total), 0) AS spent
             FROM users u
             LEFT JOIN orders o ON o.customer_id = u.user_id
             WHERE u.role = 'customer'
             GROUP BY u.user_id, u.username, u.email, u.created_at
             ORDER BY u.created_at DESC"
        )->fetchAll();
    }

    /** Used by the pharmacist to view one customer's own order history. */
    public static function customerOrders(int $customerId): array
    {
        $stmt = db()->prepare(
            'SELECT * FROM orders WHERE customer_id = :cid ORDER BY order_date DESC'
        );
        $stmt->execute([':cid' => $customerId]);
        return $stmt->fetchAll();
    }
}
