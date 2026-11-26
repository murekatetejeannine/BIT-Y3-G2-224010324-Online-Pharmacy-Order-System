<?php
/**
 * app/controllers/PrescriptionController.php
 * Purpose: secure upload, private download and pharmacist verification.
 */
class PrescriptionController
{
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB

    public static function upload(int $orderId): void
    {
        require_customer();
        require_post();
        require_csrf();

        $customerId = current_user_id();
        $order = Order::findForCustomer($orderId, $customerId);
        if (!$order) {
            flash('error', 'Order not found.');
            redirect('orders.php');
        }
        if ((int) $order['prescription_required'] !== 1) {
            flash('error', 'This order does not require a prescription.');
            redirect('order.php?id=' . $orderId);
        }
        if (!in_array($order['status'], ['awaiting_prescription', 'under_verification'], true)) {
            flash('error', 'Prescriptions can only be uploaded while this order awaits verification.');
            redirect('order.php?id=' . $orderId);
        }

        if (!isset($_FILES['prescription']) || !is_array($_FILES['prescription'])) {
            flash('error', 'Choose a prescription file.');
            redirect('order.php?id=' . $orderId);
        }

        $file = $_FILES['prescription'];
        if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            flash('error', 'The upload failed. Please try again.');
            redirect('order.php?id=' . $orderId);
        }
        if ((int) ($file['size'] ?? 0) > self::MAX_SIZE || (int) ($file['size'] ?? 0) === 0) {
            flash('error', 'The file must be between 1 byte and 2 MB.');
            redirect('order.php?id=' . $orderId);
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            flash('error', 'Invalid upload.');
            redirect('order.php?id=' . $orderId);
        }

        $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg',
                    'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        if (!isset($allowed[$extension])) {
            flash('error', 'Only PDF, JPG and PNG files are accepted.');
            redirect('order.php?id=' . $orderId);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detected = $finfo->file($file['tmp_name']);
        if (!in_array($detected, array_values($allowed), true)) {
            flash('error', 'The file type does not match a PDF or image.');
            redirect('order.php?id=' . $orderId);
        }

        if (!is_dir(PRESCRIPTION_DIR)) {
            mkdir(PRESCRIPTION_DIR, 0755, true);
        }

        $safeName = 'rx_' . $orderId . '_' . $customerId . '_'
                  . bin2hex(random_bytes(8)) . '.' . $extension;
        $destination = PRESCRIPTION_DIR . DIRECTORY_SEPARATOR . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            flash('error', 'Could not save the uploaded file.');
            redirect('order.php?id=' . $orderId);
        }

        $originalName = preg_replace('/[\r\n]+/', ' ', (string) $file['name']);
        $originalName = mb_substr($originalName, 0, 255);

        $pdo = db();
        try {
            $pdo->beginTransaction();
            Prescription::createRecord(
                $pdo,
                $orderId,
                $customerId,
                $safeName,
                $originalName,
                $detected
            );
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if (is_file($destination)) {
                unlink($destination);
            }
            throw $exception;
        }

        flash('success', 'Prescription uploaded and sent for verification.');
        redirect('order.php?id=' . $orderId);
    }

    /** Serve a stored document only to its owner or a pharmacist. */
    public static function download(int $id): void
    {
        require_login();

        $prescription = Prescription::find($id);
        if (!$prescription) {
            http_response_code(404);
            exit('Prescription not found.');
        }
        if (current_role() !== 'pharmacist'
            && (int) $prescription['customer_id'] !== current_user_id()) {
            http_response_code(403);
            exit('Forbidden.');
        }

        $path = Prescription::safePath($prescription['file_path']);
        if ($path === null || !is_file($path)) {
            http_response_code(404);
            exit('File not found.');
        }

        $type = preg_match('/^[A-Za-z0-9\/+.-]+$/', $prescription['file_type'])
            ? $prescription['file_type']
            : 'application/octet-stream';
        $downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', $prescription['original_name']);

        header('Content-Type: ' . $type);
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    public static function review(int $id): void
    {
        require_pharmacist();
        require_post();
        require_csrf();

        $status = field('verification_status');
        $reason = field('rejection_reason');
        $orderId = (int) field('order_id');

        if (!in_array($status, ['under_verification', 'approved', 'rejected'], true)) {
            flash('error', 'Choose a valid verification decision.');
            redirect('pharmacist/prescriptions.php');
        }

        try {
            Prescription::review($id, $status, current_user_id(), $reason);
            flash('success', 'Prescription marked as ' . status_label($status) . '.');
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }

        redirect($orderId > 0 ? 'pharmacist/order.php?id=' . $orderId : 'pharmacist/prescriptions.php');
    }
}
