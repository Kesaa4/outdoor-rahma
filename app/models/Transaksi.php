<?php
class Transaksi {
    private $conn;
    private $table = "transaksi";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (peminjaman_id, jumlah_bayar, metode_pembayaran, 
                   status_pembayaran, diproses_oleh, catatan) 
                  VALUES (:peminjaman_id, :jumlah_bayar, :metode_pembayaran, 
                          :status_pembayaran, :diproses_oleh, :catatan)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":peminjaman_id", $data['peminjaman_id']);
        $stmt->bindParam(":jumlah_bayar", $data['jumlah_bayar']);
        $stmt->bindParam(":metode_pembayaran", $data['metode_pembayaran']);
        $stmt->bindParam(":status_pembayaran", $data['status_pembayaran']);
        $stmt->bindParam(":diproses_oleh", $data['diproses_oleh']);
        $stmt->bindParam(":catatan", $data['catatan']);
        
        return $stmt->execute();
    }

    public function getByPeminjaman($peminjaman_id) {
        $query = "SELECT t.*, u.nama as nama_petugas 
                  FROM " . $this->table . " t
                  LEFT JOIN users u ON t.diproses_oleh = u.id
                  WHERE t.peminjaman_id = :peminjaman_id
                  ORDER BY t.tanggal_bayar DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":peminjaman_id", $peminjaman_id);
        $stmt->execute();
        return $stmt;
    }

    public function getTotalBayar($peminjaman_id) {
        $query = "SELECT SUM(jumlah_bayar) as total 
                  FROM " . $this->table . " 
                  WHERE peminjaman_id = :peminjaman_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":peminjaman_id", $peminjaman_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    public function getAll($tanggal_dari = null, $tanggal_sampai = null) {
        $query = "SELECT t.*, 
                         p.id as peminjaman_id, 
                         u.nama as nama_peminjam, 
                         a.nama_alat,
                         pt.nama as nama_petugas
                  FROM " . $this->table . " t
                  INNER JOIN peminjaman p ON t.peminjaman_id = p.id
                  INNER JOIN users u ON p.user_id = u.id
                  INNER JOIN alat a ON p.alat_id = a.id
                  LEFT JOIN users pt ON t.diproses_oleh = pt.id
                  WHERE 1=1";
        
        if($tanggal_dari && $tanggal_sampai) {
            $query .= " AND DATE(t.tanggal_bayar) BETWEEN :tanggal_dari AND :tanggal_sampai";
        }
        
        $query .= " ORDER BY t.tanggal_bayar DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if($tanggal_dari && $tanggal_sampai) {
            $stmt->bindParam(":tanggal_dari", $tanggal_dari);
            $stmt->bindParam(":tanggal_sampai", $tanggal_sampai);
        }
        
        $stmt->execute();
        return $stmt;
    }
}
