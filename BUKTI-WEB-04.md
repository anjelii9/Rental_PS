## Bukti WEB-04: Logika Sisi Server

### Yang saya bangun/amati

Gaming Room adalah website rental PS milik saya sendiri (simulasi) untuk booking online dan walk-in. Saya menambahkan API kecil supaya slot kosong bisa dilihat dan booking bisa dibuat tanpa formulir website. Keluaran yang khas dari proyek saya: unit VIP 01-VIP 10, sewa per jam, minimal 2 jam lewat API, dan pesan galat tentang unit yang sudah dibooking. Semua diuji di localhost dengan data contoh.

### Kontribusi saya

Saya memasang kode `api.php` langkah demi langkah, menjalankan sendiri pengujian dengan `curl`, dan membuat commit tiap tahap. Saat `POST` booking menjawab 404, saya mengecek dengan `findstr` lalu memindahkan `jawab(404, ...)` ke paling bawah. Saya memutuskan sewa lewat API minimal 2 jam. Kodenya dibantu AI.

### C1. Route

Lokasi: `api.php` baris 16-25.

**Rute:** Melihat slot memakai `GET api.php?r=units` karena hanya membaca data, tidak mengubah apa pun. Saya memastikan route itu yang terpanggil karena responsnya berisi `jumlah` dan `slot`, sedangkan `r=salah` menjawab 404.

### C2. Validasi server

Lokasi: `api.php` baris 42-50.

**Validasi server:** Sewa lewat API minimal 2 jam, diperiksa dengan `if ($jam < 2)` dan dijawab 422. Validasi di browser saja tidak cukup karena request bisa dikirim langsung dengan `curl` tanpa formulir. Saya mengujinya dengan `hours=1` (ditolak) dan `hours=2` (diterima).

### C3. Pemisahan logika

Lokasi: handler `api.php` baris 52-57 dan `index.php` baris 32; logika `lib.php` baris 30-41.

**Lapisan:** Aturan pembuatan booking (harga, bentrok jadwal, dan transaksi database) ada di fungsi `createBooking()` di `lib.php`, dipakai oleh `api.php` dan `index.php`. Kalau aturan bentrok berubah, cukup diubah di satu tempat. Saya memastikan hasilnya sama dengan memesan lewat API lalu mengecek unit dan jam yang sama di website. [COBA DULU, lalu hapus tanda ini]

### C4. Response

Lokasi: `api.php` baris 7-11, 45-57, dan 61.

**Respons:** Booking berhasil dijawab 201, sedangkan unit yang sudah dipesan pada jam itu dijawab 409 dengan pesan "Unit sudah dibooking pada jam itu." Saya memilih 409 karena inputnya benar tetapi bentrok dengan data yang sudah ada. Galat itu saya picu dengan mengirim perintah booking yang sama dua kali.

### C5. Kontrak API

Lokasi: `API.md`.

**Kontrak API:** Semua galat memakai satu nama field, `galat`, supaya pembuat halaman depan cukup membaca satu field untuk menampilkan pesan. Saya memastikan kode sesuai dokumen dengan menjalankan contoh di `API.md`, lalu mencocokkan kode status, nama field, dan pesannya.

### Penggunaan AI

AI (Claude) membantu membuat kode website, `api.php`, draf `API.md`, dan draf penjelasan ini. Saya menjalankan pengujian di laptop sendiri dan mengecek hasilnya.