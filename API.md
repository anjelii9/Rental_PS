# Kontrak API Gaming Room

Alamat dasar (lokal): `http://localhost/rental-ps/api.php`

Semua jawaban berbentuk JSON. Galat berbentuk `{"galat": "pesan"}`.

## 1. GET api.php?r=units (lihat slot kosong, tanpa login)

| Input | Aturan |
|---|---|
| `cat` | 1 = Reguler, 2 = VIP, 3 = Suite |
| `date` | YYYY-MM-DD, maksimal 30 hari ke depan |
| `start` | jam mulai, paling awal 9, belum lewat |
| `hours` | minimal 1, selesai paling lambat jam 24 |

```
curl.exe -i "http://localhost/rental-ps/api.php?r=units&cat=2&date=2026-12-29&start=10&hours=2"
```

- **200**: `{"jumlah":10,"slot":[{"id":21,"code":"VIP 01"}]}` (dipotong)
- **422**: `{"galat":"Jadwal tidak valid. Buka 09.00-24.00."}`

## 2. POST api.php?r=bookings (buat booking)

Login akun pelanggan dengan `curl -u email` (hanya di lokal atau HTTPS).

| Input | Aturan |
|---|---|
| `unit` | id unit yang aktif |
| `date` | YYYY-MM-DD, maksimal 30 hari ke depan |
| `start` | jam mulai, paling awal 9 |
| `hours` | minimal 2, selesai paling lambat jam 24 |
| `method` | `qris` atau `transfer` |

```
curl.exe -i -X POST -u tes@contoh.invalid -d "unit=23&date=2026-12-29&start=10&hours=2&method=qris" "http://localhost/rental-ps/api.php?r=bookings"
```

- **201**: `{"id":10,"status":"pending","pesan":"Booking dibuat."}`

| Kode | Pesan |
|---|---|
| 401 | Email atau password pelanggan salah. |
| 429 | Terlalu banyak percobaan. Tunggu 15 menit. |
| 422 | Jadwal tidak valid. Buka 09.00-24.00. |
| 422 | Minimal sewa lewat API adalah 2 jam. |
| 422 | Metode harus qris atau transfer. |
| 422 | Unit tidak ditemukan. |
| 409 | Unit sudah dibooking pada jam itu. |

## 3. Route tidak dikenal

- **404**: `{"galat":"Route tidak ditemukan"}`