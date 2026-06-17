# Zeta

Fondasi awal sistem konsultasi teknologi berbasis PHP native MVC.

## Prasyarat

- PHP 8.x.
- Composer.
- MySQL atau MariaDB.
- Akun Midtrans Sandbox.
- Tunnel HTTPS publik untuk webhook Midtrans, misalnya ngrok, Cloudflare Tunnel, atau layanan tunnel lain.

## Local Setup

Jalankan semua command dari folder `v2.0`.

```bash
cd v2.0
```

### 1. Install Dependency

Project memakai SDK Midtrans dari Composer.

```bash
composer install
```

Jika folder `vendor/` sudah ada, command ini tetap aman untuk memastikan dependency sesuai `composer.lock`.

### 2. Siapkan Database

Buat database lokal:

```sql
CREATE DATABASE db_consultation_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Import struktur dan data awal:

```bash
mysql -u root db_consultation_v2 < database/schema.sql
mysql -u root db_consultation_v2 < database/seed.sql
```

Jika memakai phpMyAdmin, import `database/schema.sql` terlebih dahulu, lalu `database/seed.sql`.

### 3. Buat File `.env`

Salin `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Di Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Gunakan konfigurasi lokal seperti berikut, lalu isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` dari dashboard Midtrans Sandbox.

```env
APP_NAME="Zeta"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_consultation_v2
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4

PAYMENT_PROVIDER=midtrans
PAYMENT_MODE=sandbox
MIDTRANS_SERVER_KEY=isi_server_key_sandbox
MIDTRANS_CLIENT_KEY=isi_client_key_sandbox
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_NOTIFICATION_URL=https://domain-tunnel-anda/payments/midtrans/notification
MIDTRANS_FINISH_REDIRECT_URL=http://localhost:8000/payments/midtrans/finish
MIDTRANS_UNFINISH_REDIRECT_URL=http://localhost:8000/payments/midtrans/unfinish
MIDTRANS_ERROR_REDIRECT_URL=http://localhost:8000/payments/midtrans/error
```

Catatan:

- Jangan commit file `.env` karena berisi Midtrans Server Key.
- Untuk development lokal dengan PHP built-in server, gunakan `APP_URL=http://localhost:8000`.
- `MIDTRANS_NOTIFICATION_URL` harus memakai HTTPS publik karena dipanggil dari server Midtrans ke aplikasi lokal.

### 4. Jalankan Aplikasi

Jalankan server PHP dari folder `v2.0` dan arahkan document root ke `public/`.

```bash
php -S localhost:8000 -t public
```

Buka aplikasi:

```text
http://localhost:8000
```

### 5. Jalankan Tunnel untuk Webhook Midtrans

Webhook Midtrans tidak bisa memanggil `localhost`, jadi expose server lokal ke HTTPS publik.

Contoh dengan ngrok:

```bash
ngrok http 8000
```

Setelah mendapat URL HTTPS, update `.env`:

```env
MIDTRANS_NOTIFICATION_URL=https://domain-tunnel-anda/payments/midtrans/notification
```

Contoh:

```env
MIDTRANS_NOTIFICATION_URL=https://sublet-untimed-upbeat.ngrok-free.dev/payments/midtrans/notification
```

Restart server PHP setelah mengubah `.env`.

### 6. Konfigurasi Dashboard Midtrans Sandbox

Di dashboard Midtrans Sandbox, arahkan URL callback ke route aplikasi:

```text
Payment Notification URL:
https://domain-tunnel-anda/payments/midtrans/notification

Finish Redirect URL:
http://localhost:8000/payments/midtrans/finish

Unfinish Redirect URL:
http://localhost:8000/payments/midtrans/unfinish

Error Redirect URL:
http://localhost:8000/payments/midtrans/error
```

Pastikan mode dashboard dan `.env` sama-sama memakai Sandbox:

```env
PAYMENT_MODE=sandbox
MIDTRANS_IS_PRODUCTION=false
```

## Alur Testing Midtrans Sandbox

1. Jalankan MySQL, server PHP, dan tunnel HTTPS.
2. Login sebagai user.
3. Buat konsultasi dari halaman user.
4. Lanjutkan ke halaman pembayaran.
5. Klik tombol buat pembayaran Midtrans.
6. Selesaikan simulasi pembayaran lewat Snap Sandbox.
7. Pastikan Midtrans mengirim webhook ke `MIDTRANS_NOTIFICATION_URL`.
8. Cek status pembayaran di halaman user atau pipeline admin.

## Development Routes

- `GET /` menampilkan halaman verifikasi aplikasi.
- `GET /_dev/db-check` mengecek koneksi database saat `APP_ENV=development`.
- `GET /user/payments/{id}` menampilkan status pembayaran user.
- `GET /api/user/payments/{id}/status` mengecek status pembayaran via API internal.
- `POST /user/payments/{id}/refresh-status` meminta backend mengecek status terbaru ke Midtrans.
- `POST /payments/midtrans/notification` menerima webhook Midtrans.
- `GET /payments/midtrans/finish` redirect setelah pembayaran selesai.
- `GET /payments/midtrans/unfinish` redirect jika pembayaran belum selesai.
- `GET /payments/midtrans/error` redirect jika pembayaran gagal.

## Troubleshooting

- Snap tidak muncul: pastikan `MIDTRANS_CLIENT_KEY` terisi dan berasal dari Sandbox.
- Gagal membuat transaksi: pastikan `MIDTRANS_SERVER_KEY` terisi, Composer dependency sudah terpasang, dan server punya akses internet.
- Webhook tidak masuk: pastikan tunnel HTTPS aktif, URL di `.env` sama dengan dashboard Midtrans, dan route `/payments/midtrans/notification` bisa diakses publik.
- Redirect salah host: pastikan `APP_URL` dan redirect URL Midtrans memakai `http://localhost:8000` untuk development lokal.
