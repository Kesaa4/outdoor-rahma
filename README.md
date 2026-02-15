# Sistem Peminjaman Alat Outdoor - MVC OOP

Aplikasi web berbasis PHP dengan arsitektur MVC (Model-View-Controller) dan paradigma OOP (Object-Oriented Programming) untuk mengelola peminjaman alat outdoor.

## 🎯 Fitur Lengkap

### Fitur Berdasarkan Role

#### Admin
- ✅ Login & Logout
- ✅ CRUD User
- ✅ CRUD Alat
- ✅ CRUD Kategori
- ✅ CRUD Data Peminjaman
- ✅ CRUD Pengembalian
- ✅ Log Aktivitas (dengan filter & hapus log lama)
- ✅ Transaksi Pembayaran
- ✅ Dashboard Lengkap dengan Statistik

#### Petugas
- ✅ Login & Logout
- ✅ Menyetujui Peminjaman
- ✅ Memantau Pengembalian
- ✅ Mencetak Laporan
- ✅ Catat Transaksi Pembayaran
- ✅ Riwayat Transaksi

#### Peminjam
- ✅ Login & Logout
- ✅ Melihat Daftar Alat
- ✅ Mengajukan Peminjaman
- ✅ Mengembalikan Alat
- ✅ Notifikasi Real-time

## 🆕 Fitur Terbaru

### 1. Sistem Transaksi Pembayaran
- **Catat Pembayaran**: Admin/Petugas dapat mencatat pembayaran dari peminjam
- **Metode Pembayaran**: Tunai, Transfer Bank, E-Wallet
- **Pembayaran Bertahap**: Mendukung DP dan cicilan
- **Riwayat Transaksi**: Lihat semua transaksi dengan filter periode
- **Status Pembayaran**: Belum Bayar, DP, Lunas

### 2. Sistem Denda Otomatis
- **Hitung Denda Otomatis**: Sistem menghitung denda keterlambatan
- **Denda Per Hari**: Rp 10.000/hari (dapat dikonfigurasi)
- **Notifikasi Denda**: Peminjam mendapat notifikasi jika terlambat
- **Integrasi Pembayaran**: Denda otomatis masuk ke tagihan

### 3. Dashboard Informatif
- **Statistik Real-time**: Total alat, peminjaman aktif, pending, dll
- **Pendapatan Bulan Ini**: Tracking pendapatan bulanan
- **Peminjaman Jatuh Tempo**: Alert peminjaman yang akan jatuh tempo (3 hari)
- **Peminjaman Terlambat**: List peminjaman terlambat dengan denda
- **Quick Actions**: Akses cepat ke fitur utama

### 4. Sistem Notifikasi
- **Notifikasi Real-time**: Peminjam mendapat notifikasi otomatis
- **Jenis Notifikasi**:
  - Peminjaman disetujui/ditolak
  - Pengingat jatuh tempo
  - Konfirmasi pembayaran
  - Peringatan keterlambatan
- **Badge Unread**: Indikator notifikasi belum dibaca
- **Link Langsung**: Klik notifikasi langsung ke halaman terkait

### 5. Sistem Review & Rating (Coming Soon)
- Review alat setelah peminjaman
- Rating 1-5 bintang
- Komentar dan feedback
- Rating rata-rata per alat

## 📊 Alur Sistem Lengkap

```
1. PEMINJAM mengajukan peminjaman
   ↓
2. Status: PENDING (belum bayar)
   ↓
3. PETUGAS/ADMIN menyetujui
   ↓
4. Status: DISETUJUI (sisa bayar = total harga)
   ↓
5. PEMINJAM melakukan pembayaran (DP/Lunas)
   ↓
6. PETUGAS catat pembayaran
   ↓
7. Status Pembayaran: DP/LUNAS
   ↓
8. Alat dipinjam (stok berkurang)
   ↓
9. Sistem cek jatuh tempo:
   - 3 hari sebelum: Notifikasi pengingat
   - Lewat tanggal: Hitung denda otomatis
   ↓
10. PEMINJAM mengembalikan alat
    ↓
11. PETUGAS proses pengembalian
    - Catat kondisi alat (baik/rusak/hilang)
    - Hitung denda jika terlambat
    - Update stok (kecuali hilang)
    ↓
12. Jika ada denda: Tambah ke tagihan
    ↓
13. PEMINJAM bayar sisa tagihan + denda
    ↓
14. Status: SELESAI
```

## 💾 Instalasi

### 1. Import Database
```bash
# Import database utama
mysql -u root -p < db_outdoor.sql

# Import update fitur baru
mysql -u root -p db_outdoor < database_update.sql
```

### 2. Konfigurasi Database
Edit `app/config/Database.php`:
```php
private $host = "localhost";
private $db_name = "db_outdoor";
private $username = "root";
private $password = "";
```

### 3. Jalankan Aplikasi
```bash
cd public
php -S localhost:8000
```

### 4. Akses Aplikasi
Buka browser: `http://localhost:8000`

## 🔐 Akun Demo

- **Admin**: admin@gmail.com / admin123
- **Petugas**: petugas@gmail.com / petugas123
- **Peminjam**: peminjam@gmail.com / peminjam123

## 📁 Struktur Database

### Tabel Utama
- `users` - Data user dengan role
- `kategori` - Kategori alat outdoor
- `alat` - Data alat dengan stok, harga, rating
- `peminjaman` - Transaksi peminjaman dengan denda
- `transaksi` - Riwayat pembayaran
- `notifikasi` - Notifikasi untuk user
- `review` - Review dan rating alat
- `log_aktivitas` - Log semua aktivitas sistem

### Field Penting Peminjaman
- `total_harga` - Total harga sewa
- `denda_per_hari` - Denda per hari (default: 10000)
- `total_denda` - Total denda keterlambatan
- `total_bayar` - Total yang sudah dibayar
- `sisa_bayar` - Sisa yang harus dibayar
- `status_pembayaran` - belum_bayar/dp/lunas

## 🎨 Teknologi

- **Backend**: PHP 7.4+ dengan OOP
- **Database**: MySQL/MariaDB dengan PDO
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Icons**: Font Awesome 6.0
- **Arsitektur**: MVC (Model-View-Controller)
- **Security**: Password hashing, prepared statements, session management

## 🔒 Keamanan

1. **Password Hashing**: Menggunakan `password_hash()` PHP
2. **SQL Injection Prevention**: Prepared statements PDO
3. **Session Management**: Validasi session di setiap halaman
4. **Role-Based Access Control**: Pembatasan akses berdasarkan role
5. **Input Validation**: Validasi semua input user
6. **XSS Prevention**: Escape output dengan `htmlspecialchars()`

## 📱 Responsive Design

- Desktop: Sidebar penuh (260px)
- Tablet: Sidebar collapsed (70px)
- Mobile: Sidebar hidden dengan toggle button

## 🚀 Fitur Unggulan

1. **Sidebar Navigation**: Modern sidebar dengan collapse/expand
2. **Real-time Notifications**: Notifikasi otomatis untuk semua aktivitas
3. **Auto Denda Calculation**: Hitung denda keterlambatan otomatis
4. **Payment Tracking**: Tracking pembayaran dengan detail lengkap
5. **Dashboard Analytics**: Statistik dan grafik real-time
6. **Activity Logging**: Log semua aktivitas dengan detail IP dan user agent
7. **Alert System**: Alert untuk jatuh tempo dan keterlambatan
8. **Multi-payment Method**: Tunai, Transfer, E-Wallet

## 📞 Support

Untuk pertanyaan dan dukungan, silakan hubungi administrator sistem.

## 📄 Lisensi

MIT License
