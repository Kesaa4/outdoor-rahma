-- FIX SEMUA STATUS PEMINJAMAN
-- Jalankan SQL ini untuk memperbaiki data yang status-nya kosong atau NULL

-- 1. Update status yang kosong/NULL berdasarkan kondisi
UPDATE peminjaman 
SET status = CASE 
    WHEN status_validasi = 'pending' THEN 'dipinjam'
    WHEN status_validasi = 'ditolak' THEN 'dipinjam'
    WHEN status_validasi = 'disetujui' AND tanggal_dikembalikan IS NOT NULL THEN 'dikembalikan'
    WHEN status_validasi = 'disetujui' AND tanggal_dikembalikan IS NULL THEN 'dipinjam'
    ELSE 'dipinjam'
END
WHERE status IS NULL OR status = '';

-- 2. Cek hasil
SELECT id, status, status_validasi, status_pengembalian, status_pembayaran, sisa_bayar 
FROM peminjaman 
ORDER BY id DESC;
