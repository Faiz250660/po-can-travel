# PO CAN Travel

Platform pemesanan tiket bus berbasis web yang efisien dan mudah digunakan. Pengguna dapat mencari jadwal, memilih kursi, dan memesan tiket bus dengan cepat.

Dibuat dengan **Laravel 10**, **MySQL**, **Eloquent ORM**, dan **Bootstrap 5**.

## Fitur

- Registrasi, login, dan logout
- Cari jadwal berdasarkan kota asal, kota tujuan, dan tanggal
- Pesan tiket untuk 1–5 penumpang sekaligus, dengan pilihan nomor kursi
- Pencegahan double booking kursi (transaksi database, row lock, dan unique key)
- Pembayaran (simulasi), pembatalan pesanan, dan riwayat tiket
- Validasi data di setiap input memakai Form Request

## ERD

![ERD PO CAN Travel](docs/ERD.png)

Relasi antar tabel:

| Relasi | Tipe |
|---|---|
| users → bookings | 1 : N |
| schedules → bookings | 1 : N |
| buses → schedules | 1 : N |
| bus_routes → schedules | 1 : N |
| bookings → tickets | 1 : N |
| schedules → tickets | 1 : N |

Kode diagram tersedia di `docs/ERD.mermaid`.

## Teknologi

- PHP 8.1+ dan Laravel 10
- MySQL
- Blade dan Bootstrap 5 (CDN, tanpa npm)

## Cara Menjalankan

Prasyarat: PHP >= 8.1, Composer, MySQL, dan Git. Jika memakai Laragon, semuanya sudah tersedia.

```bash
# 1. Clone repository
git clone https://github.com/Faiz250660/po-can-travel.git
cd po-can-travel

# 2. Pasang dependensi
composer install

# 3. Siapkan environment
copy .env.example .env      # Linux/Mac: cp .env.example .env
php artisan key:generate
```

Jika `composer install` ditolak karena security advisory Laravel 10, jalankan perintah ini lalu ulangi `composer install`:

```bash
composer config policy.advisories.block false
```

Buat database kosong, lalu atur koneksinya di `.env`:

```bash
mysql -u root -e "CREATE DATABASE po_can_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=po_can_travel
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration, seeder, dan server:

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000.

## Akun Demo

| Peran | Email | Password |
|---|---|---|
| Customer | `budi@pocan.test` | `password` |
| Admin | `admin@pocan.test` | `password` |

Seeder juga membuat 3 bus, rute antar 7 kota (Semarang, Jakarta, Surabaya, Yogyakarta, Bandung, Solo, Malang) dua arah, dan jadwal 30 hari ke depan.

## Alur Penggunaan

1. Daftar akun atau login.
2. Di beranda, pilih kota asal, kota tujuan, dan tanggal, lalu klik **Cari Tiket**.
3. Klik **Pesan** pada jadwal yang diinginkan.
4. Isi data penumpang (nama, NIK 16 digit, nomor kursi), lalu klik **Pesan Sekarang**.
5. Di halaman detail, klik **Bayar Sekarang** atau **Batalkan**.

## Struktur Utama

```
app/
  Http/Controllers/   AuthController, ScheduleController, BookingController
  Http/Requests/      RegisterRequest, LoginRequest, SearchScheduleRequest, StoreBookingRequest
  Models/             User, Bus, BusRoute, Schedule, Booking, Ticket
database/
  migrations/         6 migration
  seeders/            DatabaseSeeder
resources/views/      layouts, auth, schedules, bookings
routes/web.php
docs/                 ERD.png, ERD.mermaid
```

## Rencana Pengembangan

- Panel admin untuk mengelola bus, rute, dan jadwal (kolom `role` sudah tersedia)
- Integrasi payment gateway (Midtrans/Xendit)
- E-tiket PDF dengan QR code
- Pembatalan otomatis untuk pesanan pending yang kedaluwarsa
- Notifikasi email atau WhatsApp
- Rating dan ulasan perjalanan
