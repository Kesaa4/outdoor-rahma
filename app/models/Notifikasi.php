<?php
class Notifikasi {
    private $conn;
    private $table = "notifikasi";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $judul, $pesan, $tipe = 'info', $link = null) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, judul, pesan, tipe, link) 
                  VALUES (:user_id, :judul, :pesan, :tipe, :link)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":judul", $judul);
        $stmt->bindParam(":pesan", $pesan);
        $stmt->bindParam(":tipe", $tipe);
        $stmt->bindParam(":link", $link);
        
        return $stmt->execute();
    }

    public function getByUser($user_id, $limit = 10) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getUnreadCount($user_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE user_id = :user_id AND is_read = 0";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function markAsRead($id) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function markAllAsRead($user_id) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    public function createForJatuhTempo() {
        // Notifikasi untuk peminjaman yang akan jatuh tempo dalam 2 hari
        $query = "SELECT p.*, u.nama, u.id as user_id, a.nama_alat
                  FROM peminjaman p
                  LEFT JOIN users u ON p.user_id = u.id
                  LEFT JOIN alat a ON p.alat_id = a.id
                  WHERE p.status = 'dipinjam' 
                  AND p.status_validasi = 'disetujui'
                  AND DATEDIFF(p.tanggal_kembali, CURDATE()) <= 2
                  AND DATEDIFF(p.tanggal_kembali, CURDATE()) >= 0";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hari = (new DateTime($row['tanggal_kembali']))->diff(new DateTime())->days;
            $pesan = "Peminjaman alat {$row['nama_alat']} akan jatuh tempo dalam {$hari} hari. Segera kembalikan!";
            
            $this->create(
                $row['user_id'],
                'Pengingat Jatuh Tempo',
                $pesan,
                'warning',
                'index.php?page=peminjaman'
            );
        }
    }
}
