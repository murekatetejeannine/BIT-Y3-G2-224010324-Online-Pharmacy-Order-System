<?php
/**
 * app/models/OrderStatusHistory.php
 * Purpose: write and read the immutable audit trail of order status changes.
 */
class OrderStatusHistory
{
    public static function record(
        PDO $pdo,
        int $orderId,
        ?int $changedBy,
        ?string $oldStatus,
        string $newStatus,
        ?string $reason = null
    ): void {
        $stmt = $pdo->prepare(
            'INSERT INTO order_status_history
             (order_id, changed_by, old_status, new_status, change_reason)
             VALUES (:order, :by, :old, :new, :reason)'
        );
        $stmt->execute([
            ':order'  => $orderId,
            ':by'     => $changedBy,          // null is allowed (SET NULL in schema)
            ':old'    => $oldStatus,
            ':new'    => $newStatus,
            ':reason' => $reason !== null && $reason !== '' ? $reason : null,
        ]);
    }

    public static function forOrder(int $orderId): array
    {
        $stmt = db()->prepare(
            'SELECT h.*, u.username AS changed_by_name
             FROM order_status_history h
             LEFT JOIN users u ON u.user_id = h.changed_by
             WHERE h.order_id = :order
             ORDER BY h.changed_at ASC, h.history_id ASC'
        );
        $stmt->execute([':order' => $orderId]);
        return $stmt->fetchAll();
    }
}
