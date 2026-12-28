<?php
require __DIR__.'/lib.php';                 // koneksi database dan fungsi

header('Content-Type: application/json');   // jawaban berbentuk JSON
http_response_code(200);                    // kode "berhasil"
echo json_encode(['pesan' => 'API Gaming Room aktif']);