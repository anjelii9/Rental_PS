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

jawab(404, ['galat' => 'Route tidak ditemukan']);