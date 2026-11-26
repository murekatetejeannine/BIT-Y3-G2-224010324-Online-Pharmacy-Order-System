<?php
/**
 * app/models/Medicine.php
 * Purpose: catalogue browsing, searching and full inventory CRUD.
 */
class Medicine
{
    /** All active medicines, with optional search and prescription filter. */
    public static function all(array $filters = [], bool $includeInactive = false): array
    {
        $sql = 'SELECT * FROM medicines WHERE 1 = 1';
        $params = [];

        if (!$includeInactive) {
            $sql .= ' AND is_active = 1';
        }
        if (!empty($filters['search'])) {
            // Native prepared statements cannot reuse one placeholder twice.
            $sql .= ' AND (name LIKE :search_name OR description LIKE :search_description)';
            $params[':search_name'] = '%' . $filters['search'] . '%';
            $params[':search_description'] = '%' . $filters['search'] . '%';
        }
        if (isset($filters['requires_prescription']) && $filters['requires_prescription'] !== '') {
            $sql .= ' AND requires_prescription = :rx';
            $params[':rx'] = (int) $filters['requires_prescription'];
        }
        if (($filters['availability'] ?? '') === 'in_stock') {
            $sql .= ' AND stock > 0';
        }
        if (($filters['availability'] ?? '') === 'out_of_stock') {
            $sql .= ' AND stock = 0';
        }
        if (($filters['availability'] ?? '') === 'low_stock') {
            $sql .= ' AND stock > 0 AND stock <= :threshold';
            $params[':threshold'] = low_stock_threshold();
        }

        $sql .= ' ORDER BY name ASC';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM medicines WHERE medicine_id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Used by the JSON search API (name only, active medicines only). */
    public static function search(string $term, int $limit = 20): array
    {
        $stmt = db()->prepare(
            'SELECT medicine_id, name, price, stock, requires_prescription
             FROM medicines
             WHERE is_active = 1 AND name LIKE :term
             ORDER BY name ASC LIMIT ' . $limit
        );
        $stmt->execute([':term' => '%' . $term . '%']);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $stmt = db()->prepare(
            'INSERT INTO medicines (name, description, price, stock, requires_prescription)
             VALUES (:name, :description, :price, :stock, :rx)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':price'       => (float) $data['price'],
            ':stock'       => (int) $data['stock'],
            ':rx'          => !empty($data['requires_prescription']) ? 1 : 0,
        ]);
        return (int) db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = db()->prepare(
            'UPDATE medicines SET name = :name, description = :description, price = :price,
             stock = :stock, requires_prescription = :rx
             WHERE medicine_id = :id'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':price'       => (float) $data['price'],
            ':stock'       => (int) $data['stock'],
            ':rx'          => !empty($data['requires_prescription']) ? 1 : 0,
            ':id'          => $id,
        ]);
        return $stmt->rowCount() > 0;
    }

    /** Soft delete: keeps order history intact. */
    public static function deactivate(int $id): bool
    {
        $stmt = db()->prepare('UPDATE medicines SET is_active = 0 WHERE medicine_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public static function activate(int $id): bool
    {
        $stmt = db()->prepare('UPDATE medicines SET is_active = 1 WHERE medicine_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /** Hard delete only when no order item references the medicine. */
    public static function deleteIfUnused(int $id): bool
    {
        $check = db()->prepare('SELECT COUNT(*) AS total FROM order_items WHERE medicine_id = :id');
        $check->execute([':id' => $id]);
        if ((int) $check->fetch()['total'] > 0) {
            return false;
        }
        $stmt = db()->prepare('DELETE FROM medicines WHERE medicine_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public static function isReferenced(int $id): bool
    {
        $check = db()->prepare('SELECT COUNT(*) AS total FROM order_items WHERE medicine_id = :id');
        $check->execute([':id' => $id]);
        return (int) $check->fetch()['total'] > 0;
    }

    public static function countAll(): int
    {
        return (int) db()->query('SELECT COUNT(*) AS total FROM medicines')->fetch()['total'];
    }

    public static function countAvailable(): int
    {
        return (int) db()->query('SELECT COUNT(*) AS total FROM medicines WHERE is_active = 1 AND stock > 0')
                         ->fetch()['total'];
    }

    public static function countOutOfStock(): int
    {
        return (int) db()->query('SELECT COUNT(*) AS total FROM medicines WHERE stock = 0')
                         ->fetch()['total'];
    }

    public static function countLowStock(): int
    {
        $stmt = db()->prepare(
            'SELECT COUNT(*) AS total FROM medicines WHERE stock > 0 AND stock <= :threshold'
        );
        $stmt->execute([':threshold' => low_stock_threshold()]);
        return (int) $stmt->fetch()['total'];
    }
}
