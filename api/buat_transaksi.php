
<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../midtrans_config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        throw new Exception('Data booking tidak valid.');
    }

    $nama = trim($data['nama'] ?? '');
    $whatsapp = trim($data['whatsapp'] ?? '');
    $checkin = $data['checkin'] ?? '';
    $checkout = $data['checkout'] ?? '';
    $jumlahTamu = (int)($data['jumlahTamu'] ?? 0);
    $paketInput = strtolower($data['paket'] ?? '');
    $catatan = trim($data['catatan'] ?? '');

    if ($nama === '' || $whatsapp === '' || $jumlahTamu < 1) {
        throw new Exception('Lengkapi data pemesanan.');
    }

    $paketHarga = [
        'weekday' => 'harga_weekday',
        'weekend' => 'harga_weekend',
        'holiday' => 'harga_holiday'
    ];

    if (!isset($paketHarga[$paketInput])) {
        throw new Exception('Paket tidak valid.');
    }

    $tanggalMasuk = new DateTime($checkin);
    $tanggalKeluar = new DateTime($checkout);
    $hariIni = new DateTime('today');

    if ($tanggalMasuk < $hariIni || $tanggalKeluar <= $tanggalMasuk) {
        throw new Exception('Tanggal booking tidak valid.');
    }

    $jumlahMalam = $tanggalMasuk->diff($tanggalKeluar)->days;

    $conn->begin_transaction();

    // Ambil data villa
    $result = $conn->query("SELECT * FROM villa LIMIT 1");
    $villa = $result->fetch_assoc();

    if (!$villa) {
        throw new Exception('Data villa belum tersedia.');
    }

    $kolomHarga = $paketHarga[$paketInput];
    $hargaPerMalam = (int)$villa[$kolomHarga];
    $totalHarga = $hargaPerMalam * $jumlahMalam;

    $jenisPaket = ucfirst($paketInput);

    // Simpan data tamu
    $stmt = $conn->prepare(
        "INSERT INTO tamu (nama_tamu, whatsapp) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $nama, $whatsapp);
    $stmt->execute();

    $idTamu = $conn->insert_id;
    $idVilla = (int)$villa['id_villa'];

    // Buat kode booking dan order Midtrans
    $kodeBooking = 'ONC-' . date('YmdHis') . '-' . random_int(100, 999);
    $orderId = $kodeBooking;

    // Simpan booking
    $stmt = $conn->prepare(
        "INSERT INTO booking
        (kode_booking, id_tamu, id_villa, checkin, checkout,
        jumlah_tamu, jenis_paket, total_harga, catatan,
        payment_status, midtrans_order_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)"
    );

    $stmt->bind_param(
        "siissisdss",
        $kodeBooking,
        $idTamu,
        $idVilla,
        $checkin,
        $checkout,
        $jumlahTamu,
        $jenisPaket,
        $totalHarga,
        $catatan,
        $orderId
    );

    $stmt->execute();
    $idBooking = $conn->insert_id;

    // Buat transaksi Midtrans
    $params = [
        'transaction_details' => [
            'order_id' => $orderId,
            'gross_amount' => $totalHarga
        ],
        'item_details' => [[
            'id' => 'villa-' . $idVilla,
            'price' => $hargaPerMalam,
            'quantity' => $jumlahMalam,
            'name' => 'Omah Noto Cijeruk - ' . $jenisPaket
        ]],
        'customer_details' => [
            'first_name' => $nama,
            'phone' => $whatsapp
        ]
    ];

    $snap = \Midtrans\Snap::createTransaction($params);

    $conn->commit();

    echo json_encode([
        'success' => true,
        'booking_id' => $idBooking,
        'kode_booking' => $kodeBooking,
        'token' => $snap->token,
        'redirect_url' => $snap->redirect_url
    ]);

} catch (Throwable $e) {
    if (isset($conn) && $conn->connect_errno === 0) {
        try {
            $conn->rollback();
        } catch (Throwable $ignored) {}
    }

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
