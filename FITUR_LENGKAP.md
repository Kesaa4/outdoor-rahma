# Dokumentasi Fitur Lengkap Sistem Peminjaman Alat Outdoor

## Tabel Fitur Berdasarkan Role

| Fitur | Admin | Petugas | Peminjam |
|-------|-------|---------|----------|
| Login | ✅ | ✅ | ✅ |
| Logout | ✅ | ✅ | ✅ |
| CRUD User | ✅ | ❌ | ❌ |
| CRUD Alat | ✅ | ❌ | ❌ |
| CRUD Kategori | ✅ | ❌ | ❌ |
| CRUD Data Peminjaman | ✅ | ❌ | ❌ |
| CRUD Pengembalian | ✅ | ❌ | ❌ |
| Log Aktivitas | ✅ | ❌ | ❌ |
| Menyetujui Peminjaman | ❌ | ✅ | ❌ |
| Memantau Pengembalian | ❌ | ✅ | ❌ |
| Mencetak Laporan | ❌ | ✅ | ❌ |
| Melihat Daftar Alat | ❌ | ❌ | ✅ |
| Mengajukan Peminjaman | ❌ | ❌ | ✅ |
| Mengembalikan Alat | ❌ | ❌ | ✅ |

## Detail Fitur Per Role

### 1. ADMIN

#### 1.1 Login & Logout
- **URL**: `index.php?page=login`
- **Akses**: Semua role
- **Fitur**: 
  - Login dengan email dan password
  - Session management
  - Redirect ke dashboard setelah login
  - Logout dengan clear session

#### 1.2 CRUD User
- **URL**: `index.php?page=user`
- **Akses**: Admin only
- **Fitur**:
  - **Create**: Tambah user baru dengan role (admin/petugas/peminjam)
  - **Read**: Lihat daftar semua user
  - **Update**: Edit data user (nama, email, password, role)
  - **Delete**: Hapus user (tidak bisa hapus diri sendiri)
- **File**:
  - Controller: `app/controllers/UserController.php`
  - Model: `app/models/User.php`
  - View: `app/views/user/index.php`, `app/views/user/form.php`

#### 1.3 CRUD Alat
- **URL**: `index.php?page=alat&action=manage`
- **Akses**: Admin only
- **Fitur**:
  - **Create**: Tambah alat baru dengan kategori, stok, harga, deskripsi
  - **Read**: Lihat daftar semua alat
  - **Update**: Edit data alat
  - **Delete**: Hapus alat
- **File**:
  - Controller: `app/controllers/AlatController.php`
  - Model: `app/models/Alat.php`
  - View: `app/views/alat/manage.php`, `app/views/alat/form.php`

#### 1.4 CRUD Kategori
- **URL**: `index.php?page=kategori`
- **Akses**: Admin only
- **Fitur**:
  - **Create**: Tambah kategori baru
  - **Read**: Lihat daftar kategori
  - **Update**: Edit nama kategori
  - **Delete**: Hapus kategori
- **File**:
  - Controller: `app/controllers/KategoriController.php`
  - Model: `app/models/Kategori.php`
  - View: `app/views/kategori/index.php`, `app/views/kategori/form.php`

#### 1.5 CRUD Data Peminjaman
- **URL**: `index.php?page=peminjaman`
- **Akses**: Admin only
- **Fitur**:
  - **Create**: Dilakukan oleh peminjam
  - **Read**: Lihat semua data peminjaman
  - **Update**: Edit data peminjaman (alat, jumlah, tanggal, keperluan)
  - **Delete**: Hapus data peminjaman
- **File**:
  - Controller: `app/controllers/PeminjamanController.php`
  - Model: `app/models/Peminjaman.php`
  - View: `app/views/peminjaman/index.php`, `app/views/peminjaman/edit.php`

#### 1.6 CRUD Pengembalian
- **URL**: `index.php?page=peminjaman&action=return`
- **Akses**: Admin only
- **Fitur**:
  - Proses pengembalian alat
  - Catat kondisi alat (baik/rusak/hilang)
  - Update stok otomatis
  - Tambah catatan pengembalian
- **File**:
  - Controller: `app/controllers/PeminjamanController.php`
  - Model: `app/models/Peminjaman.php`
  - View: `app/views/peminjaman/index.php` (modal)

#### 1.7 Log Aktivitas
- **URL**: Terintegrasi di semua fitur
- **Akses**: Admin only
- **Fitur**:
  - Tracking semua aktivitas user
  - Catat IP address dan user agent
  - Timestamp otomatis
  - Filter berdasarkan user dan aktivitas
- **File**:
  - Model: `app/models/LogAktivitas.php`

### 2. PETUGAS

#### 2.1 Menyetujui Peminjaman
- **URL**: `index.php?page=peminjaman&action=approve`
- **Akses**: Petugas & Admin
- **Fitur**:
  - Lihat daftar peminjaman pending
  - Setujui peminjaman
  - Tolak peminjaman dengan catatan
  - Stok berkurang otomatis saat disetujui
- **File**:
  - Controller: `app/controllers/PeminjamanController.php`
  - View: `app/views/peminjaman/index.php`

#### 2.2 Memantau Pengembalian
- **URL**: `index.php?page=peminjaman&action=return`
- **Akses**: Petugas & Admin
- **Fitur**:
  - Lihat daftar alat yang sedang dipinjam
  - Proses pengembalian
  - Catat kondisi alat
  - Update stok otomatis
- **File**:
  - Controller: `app/controllers/PeminjamanController.php`
  - View: `app/views/peminjaman/index.php`

#### 2.3 Mencetak Laporan
- **URL**: `index.php?page=laporan`
- **Akses**: Petugas & Admin
- **Fitur**:
  - Filter laporan berdasarkan periode
  - Filter berdasarkan status (dipinjam/dikembalikan)
  - Tampilkan total pendapatan
  - Cetak laporan (print-friendly)
- **File**:
  - Controller: `app/controllers/LaporanController.php`
  - View: `app/views/laporan/index.php`, `app/views/laporan/cetak.php`

### 3. PEMINJAM

#### 3.1 Melihat Daftar Alat
- **URL**: `index.php?page=alat`
- **Akses**: Semua role
- **Fitur**:
  - Browse katalog alat
  - Filter berdasarkan kategori
  - Search alat
  - Lihat detail alat (stok, harga, deskripsi)
- **File**:
  - Controller: `app/controllers/AlatController.php`
  - View: `app/views/alat/index.php`, `app/views/alat/detail.php`

#### 3.2 Mengajukan Peminjaman
- **URL**: `index.php?page=peminjaman&action=create`
- **Akses**: Peminjam only
- **Fitur**:
  - Pilih alat yang akan dipinjam
  - Tentukan jumlah dan durasi
  - Isi keperluan peminjaman
  - Hitung total harga otomatis
  - Validasi stok tersedia
- **File**:
  - Controller: `app/controllers/PeminjamanController.php`
  - View: `app/views/peminjaman/form.php`

#### 3.3 Mengembalikan Alat
- **URL**: `index.php?page=peminjaman&action=returnByPeminjam`
- **Akses**: Peminjam only
- **Fitur**:
  - Lihat riwayat peminjaman
  - Kembalikan alat yang sedang dipinjam
  - Stok otomatis bertambah
  - Status berubah menjadi "dikembalikan"
- **File**:
  - Controller: `app/controllers/PeminjamanController.php`
  - View: `app/views/peminjaman/index.php`

## Alur Proses Peminjaman

```
1. PEMINJAM mengajukan peminjaman
   ↓
2. Status: PENDING
   ↓
3. PETUGAS/ADMIN menyetujui atau menolak
   ↓
4a. Jika DISETUJUI:
    - Status: DIPINJAM
    - Stok berkurang
    ↓
5. PEMINJAM mengembalikan alat
   ↓
6. PETUGAS/ADMIN memproses pengembalian
   - Catat kondisi alat
   - Status: DIKEMBALIKAN
   - Stok bertambah (jika tidak hilang)

4b. Jika DITOLAK:
    - Status: DITOLAK
    - Proses selesai
```

## Keamanan & Validasi

1. **Session Management**: Setiap halaman memvalidasi session user
2. **Role-Based Access Control**: Fitur dibatasi berdasarkan role
3. **Password Hashing**: Password di-hash menggunakan `password_hash()`
4. **SQL Injection Prevention**: Menggunakan prepared statements PDO
5. **Validasi Stok**: Cek ketersediaan stok sebelum peminjaman
6. **Log Aktivitas**: Semua aktivitas tercatat dengan detail

## Database Schema

- **users**: Data user dengan role
- **kategori**: Kategori alat outdoor
- **alat**: Data alat dengan stok dan harga
- **peminjaman**: Transaksi peminjaman
- **log_aktivitas**: Log semua aktivitas sistem

## Teknologi

- **Backend**: PHP 7.4+ dengan OOP
- **Database**: MySQL/MariaDB dengan PDO
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Arsitektur**: MVC (Model-View-Controller)
- **Security**: Password hashing, prepared statements, session management
