# ArenaBooking - Sistem Booking Lapangan

ArenaBooking adalah platform berbasis web untuk melayani pemesanan slot jadwal lapangan secara langsung, transparan, dan efisien. Pelanggan dapat membuat booking secara online, mengunggah bukti pembayaran, dan administrator dapat menindaklanjuti serta mengelola operasional lapangan secara dinamis.

![Tampilan Sistem](public/assets/img/sc1.webp)

---

## Fitur Utama

### Sisi Pelanggan (Landing Page)
- Desain Minimalis Modern: Tampilan yang rapi, modern, dengan perpaduan warna premium, orange aksen, serta tipografi sans-serif.
- Cek Ketersediaan Jadwal (Filter Tanggal): Pelanggan dapat melihat slot waktu mana saja yang sudah dipesan (terisi) untuk tanggal tertentu sebelum memesan.
- Form Pemesanan: Mengisi detail tanggal sewa, jam mulai, jam selesai, serta memilih metode pembayaran yang aktif.
- Dashboard Pelanggan: Melacak riwayat pemesanan secara realtime (Pending, Disetujui, Ditolak), mengunggah bukti transfer, melihat detail nomor rekening/scan QRIS tujuan pembayaran, serta mengubah profil dan password lewat menu sidebar.

### Sisi Admin (Dashboard dan Control Panel)
- Sidebar Panel Dashboard: Tampilan modern dengan sidebar kiri untuk akses menu administrasi secara efisien dan konsisten.
- Verifikasi Bukti Pembayaran: Administrator dapat memeriksa bukti transfer sewa dari pelanggan, menyetujui (approve), atau menolak (reject) pemesanan disertai catatan admin.
- Kelola Pengguna (CRUD): CRUD lengkap untuk mengelola pengguna beserta peran (Role) admin/user biasa.
- Kelola Lapangan (CRUD): Menambahkan lapangan baru dengan foto, tipe olahraga, tarif sewa per jam, serta detail deskripsi.
- Kelola Metode Pembayaran (CRUD): Mengatur rekening bank aktif (nomor rekening dan nama pemilik) atau mengunggah berkas gambar QRIS untuk scan langsung oleh user.
- Pengaturan Global: Menyesuaikan nama aplikasi/arena serta kontak WhatsApp secara dinamis.

---

## Stack Teknologi

- Backend: Laravel 13
- Database: MySQL (Eloquent ORM)
- PHP Version: PHP 8.3
- Frontend: Blade Templating, Tailwind CSS v4, FontAwesome v6, Google Fonts (Plus Jakarta Sans)
- Build Tool: Vite

---

## Panduan Instalasi dan Penggunaan

### 1. Klon dan Setup Environment
Pastikan Anda memiliki PHP (>= 8.3) dan Composer terpasang di sistem.

```bash
# Klon repositori
git clone https://github.com/danendra-nr/sistem-booking-lapangan
cd sistem-booking-lapangan

# Pasang dependensi PHP
composer install

# Pasang dependensi Javascript
npm install

# Salin konfigurasi env
cp .env.example .env
```

Buka berkas `.env` yang baru disalin, cari bagian koneksi database dan sesuaikan nilainya (misal, buat database di MySQL bernama `db_sistem_booking_lapangan` lalu ubah kolom `DB_DATABASE=db_` menjadi nama database tersebut):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sistem_booking_lapangan
DB_USERNAME=root
DB_PASSWORD=root
```

Setelah itu, buat application key:

```bash
# Generate Key aplikasi
php artisan key:generate
```

### 2. Migrasi dan Seeder Database
Menjalankan migrasi tabel sekaligus mengisi data pengujian awal.

```bash
# Hubungkan link storage publik untuk unggahan berkas
php artisan storage:link

# Jalankan migrasi dan seeder
php artisan migrate --seed
```

### 3. Kompilasi Aset Frontend
```bash
npm run build
```

### 4. Menjalankan Server Lokal
```bash
php artisan serve
```
Aplikasi dapat diakses di http://127.0.0.1:8000/.

---

## Kredensial Akses Pengujian

### Akun Administrator
Gunakan informasi berikut untuk masuk ke portal administrator (http://127.0.0.1:8000/login):
- Email: admin@gmail.com
- Password: admin123

### Akun Pelanggan (User)
Gunakan informasi berikut untuk masuk sebagai pelanggan biasa:
- Email: user@gmail.com
- Password: user123
