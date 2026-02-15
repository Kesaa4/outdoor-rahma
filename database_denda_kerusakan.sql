-- Tambah kolom denda_kerusakan ke tabel peminjaman
ALTER TABLE peminjaman 
ADD COLUMN denda_kerusakan DECIMAL(10,2) DEFAULT 0 AFTER total_denda;

-- Tambah kolom tanggal_pengajuan_kembali untuk tracking kapan peminjam mengajukan pengembalian
ALTER TABLE peminjaman 
ADD COLUMN tanggal_pengajuan_kembali DATETIME NULL AFTER tanggal_dikembalikan;

-- Update existing records
UPDATE peminjaman SET denda_kerusakan = 0 WHERE denda_kerusakan IS NULL;

-- Catatan: Status peminjaman sekarang bisa:
-- 'dipinjam' = sedang dipinjam
-- 'menunggu_validasi_pengembalian' = peminjam sudah ajukan pengembalian, tunggu validasi petugas
-- 'dikembalikan' = sudah divalidasi dan selesai
