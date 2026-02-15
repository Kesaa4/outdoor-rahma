-- Fix untuk data peminjaman yang statusnya NULL atau kosong
-- Jalankan script ini untuk memperbaiki data lama

-- 1. Update semua status yang NULL menjadi sesuai dengan status_validasi
UPDATE peminjaman 
SET status = CASE 
    WHEN status_validasi = 'pending' THEN 'pending'
    WHEN status_validasi = 'ditolak' THEN 'ditolak'
    WHEN status_validasi = 'disetujui' AND tanggal_dikembalikan IS NOT NULL THEN 'dikembalikan'
    WHEN status_validasi = 'disetujui' AND tanggal_dikembalikan IS NULL THEN 'dipinjam'
    ELSE 'pending'
END
WHERE status IS NULL OR status = '';

-- 2. Pastikan kolom denda_kerusakan ada
ALTER TABLE peminjaman 
ADD COLUMN IF NOT EXISTS denda_kerusakan DECIMAL(10,2) DEFAULT 0 AFTER total_denda;

-- 3. Pastikan kolom tanggal_pengajuan_kembali ada
ALTER TABLE peminjaman 
ADD COLUMN IF NOT EXISTS tanggal_pengajuan_kembali DATETIME NULL AFTER tanggal_dikembalikan;

-- 4. Update denda_kerusakan yang NULL
UPDATE peminjaman SET denda_kerusakan = 0 WHERE denda_kerusakan IS NULL;

-- 5. Cek hasil
SELECT id, status_validasi, status, tanggal_dikembalikan, tanggal_pengajuan_kembali 
FROM peminjaman 
ORDER BY id DESC 
LIMIT 10;
