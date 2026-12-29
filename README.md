# Gaming Room - Sistem Booking Online & Manajemen Rental PS

Aplikasi web PHP Native + MySQL bergaya glossy untuk mengelola rental PlayStation, baik booking online maupun walk-in. Memiliki tiga role (Admin, Karyawan, Pelanggan) dan 35 unit ruangan yang sudah di-seed.

## Permasalahan yang ingin diselesaikan:
- Pemesanan rental PS secara manual membutuhkan waktu dan berisiko terjadi kesalahan pencatatan.
- Pelanggan kesulitan mengetahui ketersediaan ruangan dan jadwal rental.
- Risiko terjadinya jadwal booking ganda.
- Pengelolaan pembayaran dan bukti transfer kurang praktis.
- Admin kesulitan memantau transaksi, pendapatan, dan aktivitas rental secara terpusat.

## Solusi melalui website Gaming Room:
- Menyediakan sistem booking online sehingga pelanggan bisa memesan tanpa datang langsung.
- Menampilkan ketersediaan slot berdasarkan tanggal dan jam.
- Mencegah pemesanan ganda pada unit dan waktu yang sama.
- Menyediakan unggah bukti pembayaran dan verifikasi oleh admin.
- Menyediakan dashboard admin dan karyawan untuk mengelola jadwal, transaksi, dan penyewaan.

## Tech Stack

* PHP Native (8.0+)
* MySQL (database)
* PDO prepared statements
* HTML, CSS, JavaScript (frontend)
* Laragon (server lokal)

## Screenshot

Beranda
<img width="1895" height="803" alt="image" src="https://github.com/user-attachments/assets/b882b2b0-0897-4b3a-aae1-696993263b9e" />
<img width="1901" height="840" alt="image" src="https://github.com/user-attachments/assets/2c7d8b60-03f3-485b-899a-e6a84a566c1b" />
<img width="1897" height="817" alt="image" src="https://github.com/user-attachments/assets/cf520abc-711a-4ee6-8df9-3beb231a7353" />
<img width="1892" height="340" alt="image" src="https://github.com/user-attachments/assets/5a579205-a205-46db-b032-e4375f90ea4d" />


Dashboard Admin
<img width="1902" height="798" alt="image" src="https://github.com/user-attachments/assets/1a5bc63b-56df-450d-9784-a34af46bd7f2" />
<img width="1896" height="847" alt="image" src="https://github.com/user-attachments/assets/8173cb0b-ffaf-413e-9a0a-94a6631ee4e6" />
<img width="1902" height="771" alt="image" src="https://github.com/user-attachments/assets/699cc4a8-a9b5-45b6-8d9a-d51ccb213f97" />

Dashboard Karyawan
<img width="1896" height="908" alt="image" src="https://github.com/user-attachments/assets/f8d01f7b-b320-43d2-9460-e8ac963f8253" />
<img width="1917" height="737" alt="image" src="https://github.com/user-attachments/assets/3cd5e9cc-20dd-4e12-bc0c-9c773693c4bf" />

Booking
<img width="1895" height="892" alt="image" src="https://github.com/user-attachments/assets/f98a9632-4baf-47cd-819b-70e63ad3ee53" />
<img width="517" height="796" alt="image" src="https://github.com/user-attachments/assets/0691f5b9-d81e-43ce-ab68-149070a2af81" />

Aku akan menambahkan bagian **permasalahan, solusi melalui website Gaming Room, dan akun demo** agar presentasimu lebih meyakinkan dan penilai bisa memahami manfaat proyek yang kamu buat.

### **1. Permasalahan dan solusi website**

**Permasalahan yang ingin diselesaikan:**

- Pemesanan rental PS secara manual membutuhkan waktu dan berisiko terjadi kesalahan pencatatan.
- Pelanggan kesulitan mengetahui ketersediaan ruangan dan jadwal rental.
- Risiko terjadinya jadwal booking ganda.
- Pengelolaan pembayaran dan bukti transfer kurang praktis.
- Admin kesulitan memantau transaksi, pendapatan, dan aktivitas rental secara terpusat.

**Solusi melalui website Gaming Room:**

- Menyediakan sistem booking online sehingga pelanggan bisa memesan tanpa datang langsung.
- Menampilkan ketersediaan slot berdasarkan tanggal dan jam.
- Mencegah pemesanan ganda pada unit dan waktu yang sama.
- Menyediakan unggah bukti pembayaran dan verifikasi oleh admin.
- Menyediakan dashboard admin dan karyawan untuk mengelola jadwal, transaksi, dan penyewaan.

### 2. Akun demo dan akses website
**Website Gaming Room**
[Buka Website Gaming Room](https://rental-ps.free.je/index.php?utm_source=chatgpt.com)

**Akun demo**

| Role      | Username            | Password            |
| --------- | ------------------- | ------------------- |
| Admin     | [admin@rental.test]    | [Admin#12345]    |
| Karyawan  | [karyawan@rental.test] | Karyawan#12345] |
| Pelanggan | [Rtes@contoh.invalid]  | [pelanggan123]  |


## Fitur

### Publik

* Landing page dengan panel 3D interaktif
* Kartu ruangan yang bergerak mengikuti kursor
* Sidebar geser pada tampilan mobile
* Footer informasi jam buka dan pembayaran

### Admin

* Dashboard ringkasan booking dan pendapatan
* Kelola akun karyawan
* Kelola kategori, unit ruangan, dan harga sewa
* Pengaturan QRIS dan rekening bank
* Verifikasi pembayaran secara manual
* Laporan transaksi dan log aktivitas

### Karyawan

* Melihat jadwal rental
* Melayani pelanggan walk-in
* Memperbarui status penyewaan

### Pelanggan

* Registrasi dan login
* Cek ketersediaan slot berdasarkan tanggal dan jam
* Booking online (QRIS atau transfer bank)
* Unggah bukti pembayaran
* Riwayat dan status booking

## Ruangan

| Kategori | Jumlah | Fasilitas | Harga per jam |
|---|---|---|---|
| Reguler | 20 slot | Open space, PS4 | Rp15.000 |
| VIP Room | 10 ruang | AC, sofa, PS5/PS5 Pro, TV 55-65 inci, soundbar | Rp35.000 |
| Suite / Party | 5 ruang | 8-10 orang, fasilitas VIP + Nintendo Switch | Rp50.000 |

## Cara Menjalankan

1. Salin folder project ke `C:\laragon\www\rental-ps`
2. Buka Laragon, klik **Start All**
3. Jalankan file `database.sql` lewat HeidiSQL (database `rental_ps` dibuat otomatis)
4. Sesuaikan `config.php` jika username/password MySQL bukan default (`root` tanpa password)
5. Buka `http://localhost/rental-ps/` di browser

## Konfigurasi Bisnis

* Jam buka: 09.00-24.00
* Durasi sewa: kelipatan 1 jam
* Booking online maksimal 30 hari ke depan
* Slot dilepas jika bukti bayar belum diunggah dalam 1 jam

## Akun

Akun awal admin dan karyawan dibuat oleh `database.sql`. Password tidak ditulis di sini; ganti segera setelah pemasangan. Pelanggan mendaftar sendiri.

## Keamanan

* Password di-hash dengan `password_hash()`
* Prepared statements, escaping output, dan proteksi CSRF
* Pemeriksaan hak akses berdasarkan role
* Batas percobaan login
* Validasi jenis dan ukuran file bukti pembayaran
* Pencegahan booking ganda pada unit dan waktu yang sama

## Struktur Database

8 tabel: `users`, `room_categories`, `room_units`, `bookings`, `payments`, `payment_settings`, `booking_status_logs`, dan `activity_logs`.

## Catatan

Belum tersedia: refund, hapus unit/kategori, tambah kategori, dan reset password pelanggan. Gambar QRIS diunggah sendiri oleh admin lewat menu Pembayaran.

## Peta Risiko (SEC-01)

Sistem yang dinilai: aplikasi Gaming Room di laptop sendiri (Laragon), dengan data contoh. Metode: membaca kode dan mengamati aplikasi, tanpa pemindaian atau percobaan serangan.

### Yang saya bangun/amati

Saya membangun Gaming Room, website rental PS dengan booking online dan walk-in, di laptop saya sendiri memakai Laragon. Ini **simulasi**, dengan saya berperan sebagai pengelola yang bertanya, "Kalau dananya terbatas, apa yang perlu diamankan dulu?" Tujuan saya adalah menemukan risiko terbesar pada akun, data pelanggan, jadwal, dan pembayaran. Saya merancang tiga jenis ruangan: Reguler 20 slot (Rp15.000/jam), VIP 10 ruang (Rp35.000/jam), dan Suite 5 ruang (Rp50.000/jam). Sewa dihitung per jam penuh. Saya juga menentukan rancangan database `rental_ps`, termasuk data pengguna, ruangan, booking, pembayaran, dan log aktivitas.

### Cara kerjanya

Pelanggan daftar dan login, memilih jenis ruangan, tanggal, jam, durasi, lalu slot yang kosong. Total harga dihitung di server. Booking online ditahan 1 jam sampai bukti QRIS atau transfer diunggah. Admin mencocokkan pembayaran, lalu menerima atau menolaknya. Kalau diterima, booking terkonfirmasi. Untuk walk-in, karyawan memasukkan nama dan jadwal tanpa pelanggan perlu akun. Pembayaran tunai langsung lunas, sedangkan QRIS atau transfer tetap diverifikasi admin. Jadwal yang bentrok pada unit yang sama ditolak.

### C1. Aset, ancaman, kerentanan, dampak

Aset: akun admin dan karyawan, data pelanggan (nama, email, nomor HP), bukti transfer, jadwal booking, catatan pembayaran, database `rental_ps`.

K = kerahasiaan, I = integritas, T = ketersediaan.

| ID | Aset | Ancaman | Kerentanan di sistem ini | Dampak | Bagian kode |
|---|---|---|---|---|---|
| R1 | Akun admin | Diambil alih | Password awal pernah dipublikasikan di GitHub; aturan password hanya panjang minimal 8 | K, I, T | `database.sql`, `index.php` (reset) |
| R2 | Database | Dibaca atau diubah orang yang memakai laptop | Akun MySQL bawaan tanpa password | K, I, T | `config.php` |
| R3 | Seluruh data | Hilang karena laptop atau database rusak | Belum ada backup | T | Tidak ada fitur backup |
| R4 | Password dan sesi | Disadap jika diakses lewat jaringan | Belum memakai HTTPS | K | Pengaturan server |
| R5 | Pembayaran | Bukti transfer palsu diterima | Verifikasi manual, bergantung pada ketelitian admin | I | `index.php` (verify) |
| R6 | Jadwal booking | Slot diborong tanpa dibayar | Tidak ada batas booking per akun, email tidak diverifikasi, slot ditahan 1 jam | T | `lib.php` (createBooking) |
| R7 | Akses admin | Sengaja dikunci orang lain | 5 login gagal mengunci email tersebut 15 menit, dari perangkat mana pun | T | `index.php` (login) |

### C2. Penilaian dan prioritas

Skor = kemungkinan (1-3) x dampak (1-3). Jika skor sama, dampak yang lebih besar didahulukan.

| Prioritas | Risiko | K | D | Skor | Alasan |
|---|---|---|---|---|---|
| 1 | R1 | 3 | 3 | 9 | Password awal ada di riwayat repo; admin menguasai semua data |
| 2 | R5 | 2 | 3 | 6 | Bukti gambar mudah diedit; rugi uang langsung |
| 3 | R3 | 2 | 3 | 6 | Semua data hanya ada di satu laptop |
| 4 | R6 | 3 | 2 | 6 | Siapa saja bisa daftar; pelanggan lain tidak kebagian slot |
| 5 | R7 | 2 | 2 | 4 | Cukup tahu email admin; pulih setelah 15 menit |
| 6 | R2 | 1 | 3 | 3 | Perlu akses ke laptop |
| 7 | R4 | 1 | 2 | 2 | Saat ini hanya diakses lokal |

### C3. Rekomendasi kontrol (belum diterapkan)

| Risiko | Kontrol | Mengapa menurunkan risiko | Keterbatasan / efek samping |
|---|---|---|---|
| R1 | Ganti semua password awal dengan frasa panjang; wajib ganti saat login pertama | Password lama di repo tidak berlaku lagi (kemungkinan turun) | Frasa panjang bisa terlupa |
| R5 | Cocokkan mutasi rekening dan catat nomor referensi sebelum menerima | Bukti palsu tidak punya mutasi (kemungkinan turun) | Verifikasi lebih lama |
| R3 | Ekspor database tiap hari ke media terpisah dan uji pemulihannya | Data bisa dikembalikan (dampak turun) | Data sejak backup terakhir tetap hilang; file backup perlu dilindungi |
| R6 | Maksimal 2 booking belum dibayar per akun | Slot tidak bisa diborong satu akun (kemungkinan turun) | Masih bisa memakai banyak akun; rombongan terbatasi |
| R7 | Batasi percobaan per gabungan email dan alamat perangkat | Orang lain tidak ikut mengunci admin (kemungkinan turun) | Penyerang bisa berganti alamat |
| R2 | Beri password pada MySQL dan buat akun khusus aplikasi | Akses database tidak terbuka (kemungkinan turun) | `config.php` harus disesuaikan dan dijaga |
| R4 | Pasang HTTPS sebelum dipakai lewat jaringan | Data terenkripsi saat dikirim (kemungkinan turun) | Perlu sertifikat |

### Satu keputusan teknis

Saya menangani R1 (akun admin) lebih dulu karena skornya paling tinggi. README pertama yang saya push ke GitHub publik memuat password awal admin dan karyawan. Siapa pun yang membacanya bisa masuk kalau password belum diganti, lalu melihat data pelanggan dan mengubah status pembayaran. Keputusan saya adalah mengganti password kedua akun dan menghapusnya dari README. Menghapus saja tidak cukup karena password lama masih ada di riwayat commit. Keterbatasannya, aplikasi belum memaksa ganti password saat login pertama. Bagian yang khas dari sistem saya adalah baris R1, karena berasal dari kejadian di repo saya sendiri.

### Penggunaan AI

Kode aplikasi, tampilan, README, dan draf tabel risiko dibuat dengan bantuan AI (Claude).

Saya menentukan jenis ruangan, harga, aturan sewa, peran pengguna, rancangan database, dan warna desain. Saya meminta perubahan pada tampilan yang masih kaku, mengganti emoji dengan ikon, mengubah animasi gelembung menjadi panel 3D, dan membuat sidebar untuk HP.

Pada draf tabel risiko, saya memeriksa R7 dengan salah memasukkan password akun karyawan saya sendiri lima kali. Setelah itu password yang benar pun ditolak, sehingga R7 memang ada di sistem saya. Saya tidak mengubah skornya karena akun bisa dipakai lagi setelah 15 menit.

  
## Portofolio Lengkap

Lihat portofolio lengkap saya di [Edusoft Portfolio](https://buktikarya.id/contributors/anjeli-afifah-darajati)
