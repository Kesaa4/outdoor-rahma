# ALUR PENGEMBALIAN ALAT - SUDAH FIXED

## Struktur Database Terbaru
Tabel `peminjaman` memiliki 3 kolom status terpisah:
1. **status_validasi** → Validasi peminjaman oleh petugas
   - `pending` = Menunggu persetujuan
   - `disetujui` = Peminjaman disetujui
   - `ditolak` = Peminjaman ditolak

2. **status** → Status alat
   - `dipinjam` = Sedang dipinjam
   - `dikembalikan` = Sudah dikembalikan
   - `terlambat` = Terlambat (belum digunakan)

3. **status_pengembalian** → Validasi pengembalian oleh petugas
   - `belum_ajukan` = Peminjam belum ajukan pengembalian
   - `menunggu_validasi` = Peminjam sudah ajukan, tunggu validasi petugas
   - `selesai` = Sudah divalidasi petugas

## Alur Lengkap

### 1. PEMINJAM MENGAJUKAN PEMINJAMAN
- Status: `status_validasi='pending'`, `status='dipinjam'`, `status_pengembalian='belum_ajukan'`
- Stok alat langsung berkurang
- Sisa bayar = total harga
- Tampilan: "Menunggu Persetujuan" (kuning)

### 2. PETUGAS APPROVE/REJECT
**Jika APPROVE:**
- Status: `status_validasi='disetujui'`, `status='dipinjam'`, `status_pengembalian='belum_ajukan'`
- Tampilan: "Sedang Dipinjam" (biru)
- Notifikasi ke peminjam

**Jika REJECT:**
- Status: `status_validasi='ditolak'`
- Stok dikembalikan otomatis
- Tampilan: "Ditolak" (merah)
- Notifikasi ke peminjam

### 3. PEMINJAM BAYAR KE PETUGAS
- Petugas input pembayaran (bisa DP atau lunas)
- Sisa bayar berkurang sesuai jumlah bayar
- Status pembayaran: `belum_bayar` → `dp` → `lunas`

### 4. PEMINJAM AJUKAN PENGEMBALIAN
**Syarat:** Pembayaran harus lunas
- Klik tombol "Ajukan Pengembalian"
- Status: `status_pengembalian='menunggu_validasi'`
- Tampilan: "Menunggu Validasi Pengembalian" (kuning)
- Notifikasi ke semua admin/petugas

### 5. PETUGAS VALIDASI PENGEMBALIAN
- Klik tombol "Validasi Pengembalian"
- Pilih kondisi alat: Baik / Rusak / Hilang
- Jika rusak/hilang → input denda kerusakan
- Denda kerusakan ditambahkan ke sisa_bayar
- Stok dikembalikan (kecuali hilang)
- Status: `status='dikembalikan'`, `status_pengembalian='selesai'`
- Tampilan: "Selesai" (hijau)
- Notifikasi ke peminjam

## Tombol yang Muncul

### PEMINJAM
- **Status "Sedang Dipinjam" + Belum Lunas** → Tombol "Kembalikan (Belum Lunas)" (disabled, alert)
- **Status "Sedang Dipinjam" + Lunas** → Tombol "Ajukan Pengembalian" (hijau)
- **Status "Menunggu Validasi Pengembalian"** → Badge "Menunggu Validasi Petugas"

### PETUGAS/ADMIN
- **Status "Menunggu Persetujuan"** → Tombol "Setujui" & "Tolak"
- **Status "Menunggu Validasi Pengembalian"** → Tombol "Validasi Pengembalian" (kuning)
- **Sisa Bayar > 0** → Tombol "Bayar" (biru)

### ADMIN (Khusus)
- **Status "Sedang Dipinjam"** → Tombol "Test Ajukan Kembali" (biru, untuk testing)
- Tombol "Edit" & "Hapus"
- Debug info: menampilkan semua status

## File SQL untuk Fix
1. `fix_all_status.sql` → Memperbaiki status yang kosong
2. `fix_validasi_pengembalian.sql` → Menambah kolom status_pengembalian (sudah dijalankan)

## Status Saat Ini
✅ Database sudah lengkap dengan kolom status_pengembalian
✅ Data lama sudah diperbaiki (status tidak kosong lagi)
✅ Kode sudah menggunakan 3 kolom status terpisah
✅ Tombol validasi pengembalian sudah muncul dengan kondisi yang benar
✅ Denda kerusakan sudah terintegrasi

## Testing
1. Login sebagai admin
2. Cari data dengan status "Sedang Dipinjam" dan pembayaran lunas
3. Klik tombol "Test Ajukan Kembali"
4. Tombol "Validasi Pengembalian" akan muncul
5. Klik tombol tersebut, pilih kondisi, input denda jika perlu
6. Status berubah menjadi "Selesai"
