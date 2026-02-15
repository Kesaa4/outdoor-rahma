-- Tambah kolom untuk pembayaran denda
-- Jalankan SQL ini di phpMyAdmin

-- 1. Tambah kolom status pembayaran denda
ALTER TABLE peminjaman 
ADD COLUMN status_pembayaran_denda ENUM('belum_bayar', 'menunggu_verifikasi', 'lunas') 
DEFAULT 'belum_bayar' 
AFTER status_pembayaran;

-- 2. Tambah kolom bukti pembayaran denda (nama file)
ALTER TABLE peminjaman 
ADD COLUMN bukti_pembayaran_denda VARCHAR(255) NULL 
AFTER status_pembayaran_denda;

-- 3. Tambah kolom tanggal upload bukti
ALTER TABLE peminjaman 
ADD COLUMN tanggal_upload_bukti_denda DATETIME NULL 
AFTER bukti_pembayaran_denda;

-- 4. Tambah kolom verifikasi denda oleh petugas
ALTER TABLE peminjaman 
ADD COLUMN denda_verified_by INT(11) NULL 
AFTER tanggal_upload_bukti_denda;

-- 5. Tambah kolom tanggal verifikasi denda
ALTER TABLE peminjaman 
ADD COLUMN denda_verified_at DATETIME NULL 
AFTER denda_verified_by;

-- 6. Cek hasil
SELECT id, total_denda, status_pembayaran_denda, bukti_pembayaran_denda 
FROM peminjaman 
WHERE total_denda > 0 
ORDER BY id DESC;
