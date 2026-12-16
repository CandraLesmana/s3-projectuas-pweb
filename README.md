# Project UAS – Aplikasi Kasir Sederhana (Laravel)

Aplikasi kasir berbasis Laravel 13: daftar produk, keranjang, checkout, dan cetak struk transaksi.

## Prasyarat

Pastikan sudah terpasang:

| Software   | Versi minimal | Cek dengan       |
|------------|---------------|------------------|
| PHP        | 8.3           | `php -v`         |
| Composer   | 2.x           | `composer -V`    |
| Node.js    | 20.x          | `node -v`        |
| npm        | 10.x          | `npm -v`         |
| PostgreSQL | 14+ (atau pakai SQLite) | `psql --version` |

Ekstensi PHP yang perlu aktif (cek di `php.ini`): `pdo_pgsql` / `pgsql` (untuk PostgreSQL) atau `pdo_sqlite` (untuk SQLite), `mbstring`, `openssl`, `fileinfo`.

## 1. Clone project

```bash
git clone <url-repository> project-uas
cd project-uas
```

## 2. Install dependency

```bash
composer install
npm install
```

## 3. Siapkan file `.env`

```bash
cp .env.example .env        # Windows CMD: copy .env.example .env
php artisan key:generate
```

## 4. Konfigurasi database

### Opsi A – PostgreSQL

1. Buat database baru:

   ```bash
   psql -U postgres -c "CREATE DATABASE db_projectuas;"
   ```

2. Ubah bagian database di `.env`:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=db_projectuas
   DB_USERNAME=postgres
   DB_PASSWORD=postgres
   ```

   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan akun PostgreSQL kamu.

### Opsi B – SQLite (tanpa install database server)

Biarkan `DB_CONNECTION=sqlite` di `.env`, lalu buat file database:

```bash
touch database/database.sqlite   # Windows PowerShell: New-Item database/database.sqlite
```

## 5. Migrasi dan isi data awal

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel (`users`, `products`, `cart_items`, `transactions`, dll.) dan mengisi 6 produk contoh serta 1 akun admin.

Ingin reset database dari awal:

```bash
php artisan migrate:fresh --seed
```

## 6. Jalankan aplikasi

Buka **dua terminal** di folder project:

```bash
# Terminal 1 – server Laravel
php artisan serve
```

```bash
# Terminal 2 – Vite (CSS/JS Tailwind)
npm run dev
```

Atau cukup satu perintah yang menjalankan semuanya sekaligus:

```bash
composer run dev
```

Buka di browser: **http://localhost:8000**

> Kalau tidak ingin menjalankan `npm run dev`, build asset sekali saja dengan `npm run build`, lalu cukup jalankan `php artisan serve`.

## 7. Login

| Email               | Password   |
|---------------------|------------|
| admin@example.com   | password   |

Halaman login: http://localhost:8000/login

## Fitur & Endpoint

| Method | URL                                | Keterangan              |
|--------|------------------------------------|-------------------------|
| GET    | `/`                                | Halaman kasir           |
| GET    | `/login`                           | Halaman login           |
| GET    | `/transactions/{id}/print`         | Cetak struk transaksi   |
| GET    | `/api/products`                    | Daftar produk           |
| GET    | `/api/cart`                        | Isi keranjang           |
| POST   | `/api/cart`                        | Tambah item ke keranjang|
| PUT    | `/api/cart/{id}`                   | Ubah jumlah item        |
| DELETE | `/api/cart/{id}`                   | Hapus item              |
| POST   | `/api/checkout`                    | Checkout transaksi      |

## Menjalankan test

```bash
php artisan test
```

## Troubleshooting

| Masalah | Solusi |
|---------|--------|
| `could not find driver` | Aktifkan `extension=pdo_pgsql` (atau `pdo_sqlite`) di `php.ini`, lalu restart terminal. |
| `SQLSTATE[08006] connection refused` | Pastikan service PostgreSQL berjalan dan isi `DB_*` di `.env` benar. |
| `No application encryption key` | Jalankan `php artisan key:generate`. |
| `Vite manifest not found` | Jalankan `npm run dev` atau `npm run build`. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`. |
