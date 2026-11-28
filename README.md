# PO CAN Travel — Sistem Pemesanan Tiket Bus (Laravel 10)

Fitur: Register, Login/Logout, Cari Jadwal, Pesan Tiket (multi-penumpang + pilih kursi),
Bayar (simulasi), Batalkan, Riwayat Tiket. Validasi lewat Form Request, Eloquent ORM, Migration & Seeder.
ERD: `docs/ERD.mermaid` (lihat https://mermaid.live atau render otomatis di GitHub).

## ERD
![ERD PO CAN Travel](docs/ERD.png)

## Instalasi
Prasyarat: PHP >= 8.1, Composer, MySQL.

```bash
composer create-project laravel/laravel:^10.0 po-can-travel
cd po-can-travel
# salin isi folder overlay ini (app, database, resources, routes, docs, README.md) ke dalam project, timpa file yang sama
```

1. Atur database di `.env` (`DB_DATABASE=po_can_travel`, dst.) lalu buat database kosongnya.
2. Ubah `app/Providers/RouteServiceProvider.php`: `public const HOME = '/';`
3. Jalankan:
```bash
php artisan migrate --seed
php artisan serve
```
Akun demo: `budi@pocan.test` / `password` (customer), `admin@pocan.test` / `password` (admin).

## Upload ke GitHub
```bash
git init
git add .
git commit -m "feat: PO CAN Travel - auth & ticket booking"
git branch -M main
git remote add origin https://github.com/<username>/po-can-travel.git
git push -u origin main
```

## Ide pengembangan
Panel admin (CRUD bus/rute/jadwal, role sudah ada di tabel users), payment gateway (Midtrans/Xendit),
e-tiket PDF/QR code, kadaluarsa pemesanan pending (scheduled command), notifikasi email/WhatsApp, rating & ulasan.
