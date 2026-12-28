<?php
require __DIR__.'/lib.php';                 // koneksi database dan fungsi

header('Content-Type: application/json');   // jawaban berbentuk JSON

// fungsi untuk mengirim jawaban JSON beserta kode statusnya
function jawab($kode, $data) {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$route  = get('r');

// GET api.php?r=units  -> daftar slot kosong
if ($method === 'GET' && $route === 'units') {
    // slot() ada di lib.php: memeriksa tanggal, jam, dan durasi
    $waktu = slot(get('date'), (int)get('start'), (int)get('hours'));
    if (!$waktu) {
        jawab(422, ['galat' => 'Jadwal tidak valid. Buka 09.00-24.00.']);
    }
    $kosong = freeUnits((int)get('cat'), $waktu[0], $waktu[1]);
    jawab(200, ['jumlah' => count($kosong), 'slot' => $kosong]);
}

// POST api.php?r=bookings  -> membuat booking
if ($method === 'POST' && $route === 'bookings') {
    // 1. Siapa yang meminta? Email dan password dikirim lewat curl -u
    $email = strtolower($_SERVER['PHP_AUTH_USER'] ?? '');
    $pass  = $_SERVER['PHP_AUTH_PW'] ?? '';
    $gagal = q("SELECT COUNT(*) FROM activity_logs WHERE action='login_gagal' AND detail=? AND created_at>?",
               [$email, date('Y-m-d H:i:s', time() - 900)])->fetchColumn();
    if ($gagal >= 5) jawab(429, ['galat' => 'Terlalu banyak percobaan. Tunggu 15 menit.']);
    $u = q("SELECT * FROM users WHERE email=? AND active=1 AND role='pelanggan'", [$email])->fetch();
    if (!$u || !password_verify($pass, $u['password'])) {
        if ($email) logact('login_gagal', $email);
        jawab(401, ['galat' => 'Email atau password pelanggan salah.']);
    }

    // 2. Validasi input di server
    $unit  = (int) in('unit');
    $jam   = (int) in('hours');
    $waktu = slot(in('date'), (int) in('start'), $jam);
    if (!$waktu) jawab(422, ['galat' => 'Jadwal tidak valid. Buka 09.00-24.00.']);
        if ($jam < 2) jawab(422, ['galat' => 'Minimal sewa lewat API adalah 2 jam.']);
    if (!in_array(in('method'), ['qris', 'transfer'], true))
        jawab(422, ['galat' => 'Metode harus qris atau transfer.']);
    if (!q('SELECT id FROM room_units WHERE id=? AND active=1', [$unit])->fetch())
        jawab(422, ['galat' => 'Unit tidak ditemukan.']);

    // 3. Simpan lewat fungsi di lib.php
    $_SESSION['uid'] = $u['id'];
    $id = createBooking('online', $u['name'], $u['id'], $unit, $waktu[0], $waktu[1], $jam, in('method'));
    unset($_SESSION['uid']);
    if (!$id) jawab(409, ['galat' => 'Unit sudah dibooking pada jam itu.']);
    jawab(201, ['id' => (int) $id, 'status' => 'pending', 'pesan' => 'Booking dibuat.']);
}

// harus paling bawah: hanya jalan kalau tidak ada route yang cocok
jawab(404, ['galat' => 'Route tidak ditemukan']);