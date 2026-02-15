-- Solusi: Tambah kolom status_pengembalian untuk memisahkan validasi pengembalian
-- Jalankan SQL ini di phpMyAdmin

-- 1. Tambah kolom status_pengembalian
ALTER TABLE peminjaman 
ADD COLUMN status_pengembalian ENUM('belum_ajukan', 'menunggu_validasi', 'selesai') 
DEFAULT 'belum_ajukan' 
AFTER status;

-- 2. Tambah kolom tanggal_pengajuan_kembali
ALTER TABLE peminjaman 
ADD COLUMN tanggal_pengajuan_kembali DATETIME NULL 
AFTER tanggal_dikembalikan;

-- 3. Tambah kolom denda_kerusakan
ALTER TABLE peminjaman 
ADD COLUMN denda_kerusakan DECIMAL(10,2) DEFAULT 0 
AFTER denda;

-- 4. Update data lama yang sudah dikembalikan
UPDATE peminjaman 
SET status_pengembalian = 'selesai' 
WHERE status = 'dikembalikan';

-- 5. Cek hasil
SELECT id, status, status_validasi, status_pengembalian, tanggal_dikembalikan 
FROM peminjaman 
ORDER BY id DESC 
LIMIT 10;
