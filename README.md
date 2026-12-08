# 🎫 Website Pemesanan Tiket Wisata Jepara

Website pemesanan tiket wisata modern untuk destinasi wisata di Kota Jepara dengan sistem role-based (Admin & User), e-ticket QR Code, dan tampilan yang menarik seperti website Ancol.

## ✨ Fitur Utama

### 👤 Fitur Pengguna
- ✅ **Registrasi dan Login** - Sistem autentikasi yang aman
- 🏖️ **Melihat Daftar Wisata** - Katalog destinasi wisata Jepara
- 🎟️ **Pesan Tiket Wisata** - Pemesanan tiket domestik dan wisatawan asing
- 📜 **Riwayat Pemesanan** - Tracking semua pesanan yang pernah dibuat
- 📱 **E-Ticket QR Code** - Tiket digital dengan QR code untuk verifikasi

### 👨‍💼 Fitur Admin
- 🏝️ **Kelola Data Wisata** - CRUD destinasi wisata
- 💰 **Kelola Harga Tiket** - Atur harga tiket domestik dan asing
- 📦 **Kelola Pesanan** - Monitoring dan update status pesanan
- 📊 **Laporan Penjualan** - Analisis penjualan dengan filter tanggal

## 🚀 Teknologi

- **Framework**: Laravel 11
- **Database**: MySQL
- **Frontend**: Blade Templates, Vanilla CSS
- **QR Code**: API eksternal (qrserver.com)
- **Design**: Modern, Responsive, Gradient-based

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- XAMPP (atau web server lainnya)

## 🛠️ Instalasi

1. **Clone atau Download Project**
   ```bash
   cd d:\xampp\htdocs\Tiketpkl
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Environment**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   
   Edit file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tiket_wisata_jepara
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Buat Database**
   
   Buat database baru di phpMyAdmin atau MySQL:
   ```sql
   CREATE DATABASE tiket_wisata_jepara;
   ```

6. **Jalankan Migration & Seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Buat Storage Link**
   ```bash
   php artisan storage:link
   ```

8. **Jalankan Server**
   ```bash
   php artisan serve
   ```

9. **Akses Website**
   
   Buka browser dan akses: `http://127.0.0.1:8000`

## 👥 Akun Default

### Admin
- **Email**: admin@wisatajepara.com
- **Password**: admin123

### User
- **Email**: user@example.com
- **Password**: user123

## 📱 Halaman Website

### Public Pages
- **Home** (`/`) - Landing page dengan daftar wisata
- **Detail Wisata** (`/wisata/{id}`) - Informasi detail dan pemesanan tiket
- **Login** (`/login`) - Halaman login
- **Register** (`/register`) - Halaman registrasi

### User Pages (Authenticated)
- **Riwayat Pesanan** (`/pesanan`) - Daftar semua pesanan
- **Form Pemesanan** (`/pesanan/create`) - Form pesan tiket
- **E-Ticket** (`/pesanan/{id}`) - E-ticket dengan QR code

### Admin Pages
- **Dashboard** (`/admin/dashboard`) - Dashboard admin dengan statistik
- **Kelola Wisata** (`/admin/wisata`) - CRUD wisata
- **Kelola Pesanan** (`/admin/pesanan`) - Monitoring pesanan
- **Laporan** (`/admin/laporan`) - Laporan penjualan

## 🎨 Fitur Design

- ✨ **Modern UI/UX** - Design modern dengan gradient dan animasi
- 📱 **Responsive** - Tampilan optimal di semua device
- 🎭 **Micro-animations** - Hover effects dan smooth transitions
- 🌈 **Color Palette** - Gradient-based color scheme
- 🎯 **User-friendly** - Interface yang mudah digunakan

## 🎫 Jenis Tiket

Website mendukung 2 jenis tiket:

1. **Tiket Domestik** 🇮🇩
   - Untuk wisatawan lokal Indonesia
   - Harga lebih terjangkau

2. **Tiket Wisatawan Asing** 🌍
   - Untuk wisatawan mancanegara
   - Harga berbeda dari tiket domestik

## 📊 Database Schema

### Users
- id, name, email, password, role (admin/user), phone, address

### Wisata
- id, nama, deskripsi, lokasi, gambar, jam_buka, jam_tutup, status

### Tiket
- id, wisata_id, jenis (domestik/asing), harga, stok

### Pesanan
- id, kode_pesanan, user_id, tanggal_kunjungan, total_harga, status, qr_code

### Detail Pesanan
- id, pesanan_id, tiket_id, jumlah, harga_satuan, subtotal

## 🏖️ Destinasi Wisata Default

1. **Pantai Kartini** - Pantai dengan wahana permainan air
2. **Museum Kartini** - Museum sejarah R.A. Kartini
3. **Pulau Panjang** - Pulau eksotis di Karimunjawa
4. **Benteng Portugis** - Peninggalan bersejarah
5. **Taman Nasional Karimunjawa** - Kawasan konservasi laut

## 🔐 Keamanan

- Password di-hash menggunakan bcrypt
- CSRF Protection
- Authentication middleware
- Role-based access control
- Input validation

## 📝 Cara Penggunaan

### Sebagai User:
1. Register akun baru atau login
2. Browse destinasi wisata di homepage
3. Pilih wisata yang diinginkan
4. Pilih jenis tiket (Domestik/Asing)
5. Isi form pemesanan (tanggal & jumlah)
6. Konfirmasi pemesanan
7. Download/Print E-Ticket dengan QR Code

### Sebagai Admin:
1. Login dengan akun admin
2. Kelola destinasi wisata (tambah/edit/hapus)
3. Atur harga dan stok tiket
4. Monitor pesanan masuk
5. Update status pesanan
6. Lihat laporan penjualan

## 🎯 Roadmap

- [ ] Payment Gateway Integration
- [ ] Email Notification
- [ ] Review & Rating System
- [ ] Multi-language Support
- [ ] Mobile App

## 📞 Support

Untuk pertanyaan atau bantuan, hubungi:
- Email: info@wisatajepara.com
- Phone: +62 123 4567 890

## 📄 License

This project is open-sourced software.

---

**Dibuat dengan ❤️ untuk Wisata Jepara**
