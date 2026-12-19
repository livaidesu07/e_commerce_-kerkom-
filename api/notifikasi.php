
<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../midtrans_config.php';

try {
    $json = file_get_contents('php://input');
    $notification = json_decode($json);

    if (!$notification) {
        throw new Exception('Notifikasi tidak valid.');
    }

    $orderId = $notification->order_id ?? '';
    $statusCode = $notification->status_code ?? '';
    $grossAmount = $notification->gross_amount ?? '';

    $signatureKey = hash(
        'sha512',
        $orderId . $statusCode . $grossAmount .
        \Midtrans\Config::$serverKey
    );

    if (!hash_equals($signatureKey, $notification->signature_key ?? '')) {
        http_response_code(403);
        throw new Exception('Signature tidak valid.');
    }

    $transactionStatus = $notification->transaction_status ?? '';
    $fraudStatus = $notification->fraud_status ?? '';

    $paymentStatus = 'pending';

    if ($transactionStatus === 'settlement') {
        $paymentStatus = 'settlement';
    } elseif ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
        $paymentStatus = 'settlement';
    } elseif ($transactionStatus === 'expire') {
        $paymentStatus = 'expire';
    } elseif ($transactionStatus === 'cancel') {
        $paymentStatus = 'cancel';
    } elseif ($transactionStatus === 'deny') {
        $paymentStatus = 'deny';
    }

    $stmt = $conn->prepare(
        "UPDATE booking SET payment_status = ?
         WHERE midtrans_order_id = ?"
    );

    $stmt->bind_param("ss", $paymentStatus, $orderId);
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'Notifikasi berhasil diproses.'
    ]);

} catch (Throwable $e) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
