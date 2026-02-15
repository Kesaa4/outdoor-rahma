<?php
class Peminjaman {
    private $conn;
    private $table = "peminjaman";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, alat_id, jumlah, tanggal_pinjam, tanggal_kembali, 
                   total_harga, keperluan, status_validasi, status, sisa_bayar) 
                  VALUES (:user_id, :alat_id, :jumlah, :tanggal_pinjam, 
                          :tanggal_kembali, :total_harga, :keperluan, 'pending', 'pending', :sisa_bayar)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $data['user_id']);
        $stmt->bindParam(":alat_id", $data['alat_id']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":tanggal_pinjam", $data['tanggal_pinjam']);
        $stmt->bindParam(":tanggal_kembali", $data['tanggal_kembali']);
        $stmt->bindParam(":total_harga", $data['total_harga']);
        $stmt->bindParam(":keperluan", $data['keperluan']);
        $stmt->bindParam(":sisa_bayar", $data['total_harga']); // Set sisa_bayar = total_harga saat create
        
        return $stmt->execute();
    }

    public function getByUser($user_id) {
        $query = "SELECT p.*, a.nama_alat, a.harga_per_hari, u.nama as nama_peminjam
                  FROM " . $this->table . " p
                  LEFT JOIN alat a ON p.alat_id = a.id
                  LEFT JOIN users u ON p.user_id = u.id
                  WHERE p.user_id = :user_id
                  ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function getAll($status_validasi = null) {
        $query = "SELECT p.*, a.nama_alat, a.harga_per_hari, u.nama as nama_peminjam
                  FROM " . $this->table . " p
                  LEFT JOIN alat a ON p.alat_id = a.id
                  LEFT JOIN users u ON p.user_id = u.id";
        
        if($status_validasi) {
            $query .= " WHERE p.status_validasi = :status_validasi";
        }
        
        $query .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if($status_validasi) {
            $stmt->bindParam(":status_validasi", $status_validasi);
        }
        
        $stmt->execute();
        return $stmt;
    }

    public function approve($id, $validated_by, $catatan = null) {
        $query = "UPDATE " . $this->table . " 
                  SET status_validasi = 'disetujui', 
                      validated_by = :validated_by,
                      validated_at = NOW(),
                      catatan_validasi = :catatan,
                      status = 'dipinjam'
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":validated_by", $validated_by);
        $stmt->bindParam(":catatan", $catatan);
        
        return $stmt->execute();
        // CATATAN: sisa_bayar sudah di-set saat create, tidak perlu update lagi
    }

    public function reject($id, $validated_by, $catatan) {
        // Ambil data peminjaman untuk kembalikan stok
        $peminjamanData = $this->getById($id);
        
        $query = "UPDATE " . $this->table . " 
                  SET status_validasi = 'ditolak',
                      validated_by = :validated_by,
                      validated_at = NOW(),
                      catatan_validasi = :catatan
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":validated_by", $validated_by);
        $stmt->bindParam(":catatan", $catatan);
        
        if($stmt->execute()) {
            // Kembalikan stok karena peminjaman ditolak
            $queryStok = "UPDATE alat SET stok = stok + :jumlah WHERE id = :alat_id";
            $stmtStok = $this->conn->prepare($queryStok);
            $stmtStok->bindParam(":jumlah", $peminjamanData['jumlah']);
            $stmtStok->bindParam(":alat_id", $peminjamanData['alat_id']);
            $stmtStok->execute();
            
            return true;
        }
        
        return false;
    }

    public function returnItem($id, $processed_by, $kondisi, $catatan = null, $denda_kerusakan = 0) {
        // Hitung denda jika terlambat
        $peminjaman = $this->getById($id);
        $tanggal_kembali = new DateTime($peminjaman['tanggal_kembali']);
        $tanggal_sekarang = new DateTime();
        $selisih = $tanggal_sekarang->diff($tanggal_kembali);
        
        // Pastikan denda_kerusakan adalah numeric
        $denda_kerusakan = floatval($denda_kerusakan);
        
        $denda_keterlambatan = 0;
        if($tanggal_sekarang > $tanggal_kembali) {
            $hari_terlambat = $selisih->days;
            $denda_keterlambatan = floatval($hari_terlambat * ($peminjaman['denda_per_hari'] ?? 10000));
        }
        
        // Total denda = denda keterlambatan + denda kerusakan
        $total_denda = $denda_keterlambatan + $denda_kerusakan;
        
        $query = "UPDATE " . $this->table . " 
                  SET status = 'dikembalikan',
                      status_pengembalian = 'selesai',
                      tanggal_dikembalikan = NOW(),
                      kondisi_kembali = :kondisi,
                      catatan_kembali = :catatan,
                      processed_by = :processed_by,
                      processed_at = NOW(),
                      total_denda = :denda,
                      denda_kerusakan = :denda_kerusakan
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":processed_by", $processed_by);
        $stmt->bindParam(":kondisi", $kondisi);
        $stmt->bindParam(":catatan", $catatan);
        $stmt->bindParam(":denda", $total_denda);
        $stmt->bindParam(":denda_kerusakan", $denda_kerusakan);
        
        return $stmt->execute();
    }

    public function getById($id) {
        $query = "SELECT p.*, a.nama_alat, a.harga_per_hari, u.nama as nama_peminjam
                  FROM " . $this->table . " p
                  LEFT JOIN alat a ON p.alat_id = a.id
                  LEFT JOIN users u ON p.user_id = u.id
                  WHERE p.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data) {
        $query = "UPDATE " . $this->table . " 
                  SET alat_id = :alat_id, 
                      jumlah = :jumlah, 
                      tanggal_pinjam = :tanggal_pinjam, 
                      tanggal_kembali = :tanggal_kembali, 
                      total_harga = :total_harga, 
                      keperluan = :keperluan 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $data['id']);
        $stmt->bindParam(":alat_id", $data['alat_id']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":tanggal_pinjam", $data['tanggal_pinjam']);
        $stmt->bindParam(":tanggal_kembali", $data['tanggal_kembali']);
        $stmt->bindParam(":total_harga", $data['total_harga']);
        $stmt->bindParam(":keperluan", $data['keperluan']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function getLaporan($tanggal_dari, $tanggal_sampai, $status = null) {
        $query = "SELECT p.*, a.nama_alat, a.harga_per_hari, u.nama as nama_peminjam,
                         v.nama as nama_validator, pr.nama as nama_processor
                  FROM " . $this->table . " p
                  LEFT JOIN alat a ON p.alat_id = a.id
                  LEFT JOIN users u ON p.user_id = u.id
                  LEFT JOIN users v ON p.validated_by = v.id
                  LEFT JOIN users pr ON p.processed_by = pr.id
                  WHERE p.tanggal_pinjam BETWEEN :tanggal_dari AND :tanggal_sampai";
        
        if($status) {
            $query .= " AND p.status = :status";
        }
        
        $query .= " ORDER BY p.tanggal_pinjam DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":tanggal_dari", $tanggal_dari);
        $stmt->bindParam(":tanggal_sampai", $tanggal_sampai);
        
        if($status) {
            $stmt->bindParam(":status", $status);
        }
        
        $stmt->execute();
        return $stmt;
    }

    public function getJatuhTempo($hari = 3) {
        $query = "SELECT p.*, a.nama_alat, u.nama as nama_peminjam, u.email
                  FROM " . $this->table . " p
                  LEFT JOIN alat a ON p.alat_id = a.id
                  LEFT JOIN users u ON p.user_id = u.id
                  WHERE p.status = 'dipinjam' 
                  AND p.status_validasi = 'disetujui'
                  AND DATEDIFF(p.tanggal_kembali, CURDATE()) <= :hari
                  AND DATEDIFF(p.tanggal_kembali, CURDATE()) >= 0
                  ORDER BY p.tanggal_kembali ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":hari", $hari);
        $stmt->execute();
        return $stmt;
    }

    public function getTerlambat() {
        $query = "SELECT p.*, a.nama_alat, u.nama as nama_peminjam,
                         DATEDIFF(CURDATE(), p.tanggal_kembali) as hari_terlambat,
                         (DATEDIFF(CURDATE(), p.tanggal_kembali) * p.denda_per_hari) as denda_terhitung
                  FROM " . $this->table . " p
                  LEFT JOIN alat a ON p.alat_id = a.id
                  LEFT JOIN users u ON p.user_id = u.id
                  WHERE p.status = 'dipinjam' 
                  AND p.status_validasi = 'disetujui'
                  AND p.tanggal_kembali < CURDATE()
                  ORDER BY hari_terlambat DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function updateStatusPembayaran($id, $status) {
        $query = "UPDATE " . $this->table . " 
                  SET status_pembayaran = :status 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":status", $status);
        return $stmt->execute();
    }

    public function updateSisaBayar($id, $jumlah_bayar) {
        $query = "UPDATE " . $this->table . " 
                  SET total_bayar = total_bayar + :jumlah_bayar,
                      sisa_bayar = sisa_bayar - :jumlah_bayar2
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":jumlah_bayar", $jumlah_bayar);
        $stmt->bindParam(":jumlah_bayar2", $jumlah_bayar);
        return $stmt->execute();
    }
}
