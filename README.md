# REST API Perpustakaan

REST API sederhana untuk data buku, dibuat dengan PHP (PDO) dan MySQL/MariaDB. Proyek latihan mata kuliah Pengembangan Sistem Backend.

## Fitur

- CRUD buku (GET, POST, PUT, DELETE)
- API key untuk membaca data
- Token Bearer (berlaku 1 jam) untuk mengubah data
- Validasi input dan respons JSON

## Struktur

| File | Fungsi |
| --- | --- |
| `koneksi.php` | Koneksi database dan fungsi bantu |
| `buku.php` | Endpoint buku |
| `login.php` | Login dan pembuatan token |
| `database.sql` | Skema dan data awal |
| `.htaccess` | Meneruskan header Authorization di Apache |
| `postman_collection.json` | Koleksi pengujian |
| `latihanjson.php` | Latihan `json_encode` dan `json_decode` |

## Instalasi (XAMPP)

1. Salin folder proyek ke `htdocs/perpustakaan api`.
2. Jalankan Apache dan MySQL.
3. Import `database.sql` (database `perpustakaan_db`).
4. Sesuaikan user dan password database di `koneksi.php` bila perlu.

Alamat dasar: `http://localhost/perpustakaan%20api`

## Endpoint

| Metode | URL | Autentikasi | Sukses |
| --- | --- | --- | --- |
| POST | `/login.php` | - | 200 |
| GET | `/buku.php` | API key | 200 |
| GET | `/buku.php?id=1` | API key | 200 |
| POST | `/buku.php` | Token | 201 |
| PUT | `/buku.php?id=1` | Token | 200 |
| DELETE | `/buku.php?id=1` | Token | 200 |

Kode error: `400` data wajib kosong, `401` autentikasi gagal, `404` data tidak ditemukan, `405` metode tidak diizinkan, `422` tahun tidak valid, `500` kesalahan server.

## Contoh Penggunaan

Ambil semua buku:

```bash
curl http://localhost/perpustakaan%20api/buku.php -H "X-API-Key: abc123"
```

Login:

```bash
curl -X POST http://localhost/perpustakaan%20api/login.php \
  -d '{"username":"admin","password":"rahasia123"}'
```

Tambah buku (ganti `<token>` dengan hasil login):

```bash
curl -X POST http://localhost/perpustakaan%20api/buku.php \
  -H "Authorization: Bearer <token>" \
  -d '{"judul":"Ronggeng Dukuh Paruk","penulis":"Ahmad Tohari","tahun":"1982"}'
```

## Pengujian

Import `postman_collection.json` ke Postman, lalu jalankan request secara berurutan.

## Catatan Keamanan

API key `abc123` dan akun `admin` / `rahasia123` hanya untuk latihan di komputer lokal. Ganti semuanya sebelum dipakai di server publik.