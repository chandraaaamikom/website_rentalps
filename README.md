# Website Rental PS

Website Rental PS adalah aplikasi berbasis web untuk mengelola layanan penyewaan PlayStation. Aplikasi ini dibuat menggunakan Laravel dan memiliki fitur utama seperti booking room, pembayaran, upload bukti pembayaran, manajemen paket harga, pengelolaan room, tipe room, data user, kontak customer, serta dashboard admin.

Project ini dibuat untuk membantu proses reservasi rental PlayStation agar lebih teratur, digital, dan mudah dipantau oleh admin maupun customer.

## Fitur Utama

### User

* Registrasi dan login user
* Melihat halaman utama website rental PS
* Melakukan booking room PlayStation
* Memilih tipe room dan unit room yang tersedia
* Memilih paket harga atau durasi per jam
* Melihat estimasi total pembayaran
* Melakukan pembayaran melalui halaman payment
* Upload bukti pembayaran
* Melihat riwayat booking
* Mengirim pesan melalui halaman contact

### Admin

* Dashboard admin
* Mengelola data booking
* Melihat detail booking customer
* Approve dan reject bukti pembayaran
* Mengubah status booking
* Mengelola paket harga
* Mengelola tipe room
* Mengelola room
* Mengelola data user
* Mengelola pesan/contact dari customer
* Melihat statistik booking dan pembayaran

## Teknologi yang Digunakan

* Laravel
* PHP
* MySQL
* Blade Template
* Bootstrap
* JavaScript
* Git & GitHub

## Struktur Fitur

### 1. Booking System

User dapat memilih tipe room, unit ruangan, tanggal, jam mulai, dan durasi sewa. Sistem akan menghitung total harga berdasarkan harga per jam atau paket harga yang dipilih.

### 2. Payment System

Setelah booking berhasil, user diarahkan ke halaman pembayaran. User dapat mengupload bukti pembayaran, lalu admin akan melakukan verifikasi.

Status pembayaran:

* Waiting
* Uploaded
* Approved
* Rejected
* Expired

### 3. Admin Panel

Admin memiliki halaman khusus untuk mengelola seluruh data utama, seperti booking, room, tipe room, paket harga, user, dan pesan customer.

### 4. Package Management

Admin dapat membuat paket harga seperti:

* Paket 1 Jam
* Paket 3 Jam
* Paket Malam
* Paket promo sesuai tipe room

Paket aktif akan muncul di halaman booking user.

## Cara Install Project

Clone repository:

```bash
git clone https://github.com/chandraaaamikom/website_rentalps.git
```

Masuk ke folder project:

```bash
cd website_rentalps
```

Install dependency Laravel:

```bash
composer install
```

Copy file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Atur konfigurasi database di file `.env`:

```env
DB_DATABASE=rental_ps1
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration:

```bash
php artisan migrate
```

Jalankan seeder jika tersedia:

```bash
php artisan db:seed
```

Buat storage link untuk upload bukti pembayaran:

```bash
php artisan storage:link
```

Jalankan server lokal:

```bash
php artisan serve
```

Akses website:

```text
http://127.0.0.1:8000
```

## Akun Login

Contoh akun admin:

```text
Email    : admin@rentalps.com
Password : password
```

Contoh akun user:

```text
Email    : umar@gmail.com
Password : password
```

Catatan: sesuaikan akun login dengan data yang ada pada database/seeder project.

## Halaman Penting

```text
/                       Halaman utama
/reserve                Halaman booking user
/history                Riwayat booking user
/contact                Halaman kontak user
/admin/dashboard        Dashboard admin
/admin/bookings         Data booking admin
/admin/packages         Data paket harga admin
/admin/rooms            Data room admin
/admin/room-types       Data tipe room admin
/admin/users            Data user admin
/admin/contacts         Data pesan customer
```

## Status Project

Project ini sudah memiliki fitur utama untuk sistem rental PlayStation, mulai dari booking, payment, upload bukti pembayaran, verifikasi admin, manajemen paket harga, sampai dashboard admin.

## Pengembang

Project ini dikembangkan oleh:

```text
Chandra Pratama Wahana Putra
Universitas AMIKOM Yogyakarta
Sistem Informasi
```

## Lisensi

Project ini dibuat untuk kebutuhan pembelajaran dan pengembangan sistem informasi rental PlayStation.
