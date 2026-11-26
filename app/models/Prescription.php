<?php
/**
 * app/models/Prescription.php
 * Purpose: uploaded prescription documents and their verification workflow.
 */
class Prescription
{
    /** Store the database row after the controller has safely moved the file. */
    public static function createRecord(
        PDO $pdo,
        int $orderId,
        int $customerId,
        string $filePath,
        string $originalName,
        string $fileType
    ): int {
        $stmt = $pdo->prepare(
            'INSERT INTO prescriptions
             (order_id, customer_id, file_path, original_name, file_type, verification_status)
             VALUES (:order, :customer, :path, :original, :type, \'pending\')'
        );
        $stmt->execute([
            ':order'    => $orderId,
            ':customer' => $customerId,
            ':path'     => $filePath,
            ':original' => $originalName,
            ':type'     => $fileType,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM prescriptions WHERE prescription_id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Ownership check used before a customer can view or download a document. */
    public static function findOwned(int $id, int $customerId): ?array
    {
        $stmt = db()->prepare(
            'SELECT * FROM prescriptions
             WHERE prescription_id = :id AND customer_id = :customer LIMIT 1'
        );
        $stmt->execute([':id' => $id, ':customer' => $customerId]);
        return $stmt->fetch() ?: null;
    }

    public static function forOrder(int $orderId): array
    {
        $stmt = db()->prepare(
            'SELECT p.*, up.username AS pharmacist_name, uc.username AS customer_name
             FROM prescriptions p
             JOIN users uc ON uc.user_id = p.customer_id
             LEFT JOIN users up ON up.user_id = p.pharmacist_id
             WHERE p.order_id = :order
             ORDER BY p.uploaded_at ASC, p.prescription_id ASC'
        );
        $stmt->execute([':order' => $orderId]);
        return $stmt->fetchAll();
    }

    public static function forCustomer(int $customerId): array
    {
        $stmt = db()->prepare(
            'SELECT p.*, o.order_id, o.status AS order_status, o.order_date
             FROM prescriptions p
             JOIN orders o ON o.order_id = p.order_id
             WHERE p.customer_id = :customer
             ORDER BY p.uploaded_at DESC'
        );
        $stmt->execute([':customer' => $customerId]);
        return $stmt->fetchAll();
    }

    /** The pharmacist's review queue: documents still needing attention. */
    public static function pendingQueue(): array
    {
        return db()->query(
            'SELECT p.*, o.status AS order_status, o.order_date, u.username AS customer_name
             FROM prescriptions p
             JOIN orders o ON o.order_id = p.order_id
             JOIN users u ON u.user_id = p.customer_id
             WHERE p.verification_status IN (\'pending\', \'under_verification\')
             ORDER BY p.uploaded_at ASC'
        )->fetchAll();
    }

    public static function countPending(): int
    {
        return (int) db()->query(
            "SELECT COUNT(*) AS total FROM prescriptions WHERE verification_status IN ('pending','under_verification')"
        )->fetch()['total'];
    }

    /** True only when every prescription on an order has been approved. */
    public static function allApproved(int $orderId): bool
    {
        $stmt = db()->prepare(
            'SELECT COUNT(*) AS total,
                    SUM(verification_status = \'approved\') AS approved
             FROM prescriptions WHERE order_id = :order'
        );
        $stmt->execute([':order' => $orderId]);
        $row = $stmt->fetch();
        return (int) $row['total'] > 0 && (int) $row['approved'] === (int) $row['total'];
    }

    /**
     * Apply a pharmacist decision. The allowed map prevents skipping or
     * reversing a review decision.
     */
    public static function review(int $id, string $newStatus, int $pharmacistId, ?string $reason = null): bool
    {
        $existing = self::find($id);
        if (!$existing) {
            return false;
        }

        $map = [
            'pending'            => ['under_verification', 'approved', 'rejected'],
            'under_verification' => ['approved', 'rejected'],
            'approved'           => [],
            'rejected'           => [],
        ];
        if (!in_array($newStatus, $map[$existing['verification_status']] ?? [], true)) {
            throw new InvalidArgumentException('That prescription decision is not allowed.');
        }
        if ($newStatus === 'rejected' && trim((string) $reason) === '') {
            throw new InvalidArgumentException('A reason is required when rejecting a prescription.');
        }

        $stmt = db()->prepare(
            'UPDATE prescriptions
             SET verification_status = :status, pharmacist_id = :pharmacist,
                 verification_date = NOW(), rejection_reason = :reason
             WHERE prescription_id = :id'
        );
        $stmt->execute([
            ':status'    => $newStatus,
            ':pharmacist'=> $pharmacistId,
            ':reason'    => $newStatus === 'rejected' ? trim((string) $reason) : null,
            ':id'        => $id,
        ]);
        return $stmt->rowCount() > 0;
    }

    /** Keep file access inside the private storage directory. */
    public static function safePath(string $storedName): ?string
    {
        $name = basename($storedName);
        if ($name === '' || $name === '.' || $name === '..' || preg_match('/[^A-Za-z0-9._-]/', $name)) {
            return null;
        }
        return PRESCRIPTION_DIR . DIRECTORY_SEPARATOR . $name;
    }
}
