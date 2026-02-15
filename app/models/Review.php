<?php
class Review {
    private $conn;
    private $table = "review";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (peminjaman_id, user_id, alat_id, rating, komentar) 
                  VALUES (:peminjaman_id, :user_id, :alat_id, :rating, :komentar)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":peminjaman_id", $data['peminjaman_id']);
        $stmt->bindParam(":user_id", $data['user_id']);
        $stmt->bindParam(":alat_id", $data['alat_id']);
        $stmt->bindParam(":rating", $data['rating']);
        $stmt->bindParam(":komentar", $data['komentar']);
        
        if($stmt->execute()) {
            $this->updateAlatRating($data['alat_id']);
            return true;
        }
        return false;
    }

    public function getByAlat($alat_id) {
        $query = "SELECT r.*, u.nama as nama_user 
                  FROM " . $this->table . " r
                  LEFT JOIN users u ON r.user_id = u.id
                  WHERE r.alat_id = :alat_id
                  ORDER BY r.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":alat_id", $alat_id);
        $stmt->execute();
        return $stmt;
    }

    public function checkUserReview($peminjaman_id, $user_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                  WHERE peminjaman_id = :peminjaman_id AND user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":peminjaman_id", $peminjaman_id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] > 0;
    }

    private function updateAlatRating($alat_id) {
        $query = "UPDATE alat SET 
                  rating_avg = (SELECT AVG(rating) FROM review WHERE alat_id = :alat_id),
                  total_review = (SELECT COUNT(*) FROM review WHERE alat_id = :alat_id2)
                  WHERE id = :alat_id3";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":alat_id", $alat_id);
        $stmt->bindParam(":alat_id2", $alat_id);
        $stmt->bindParam(":alat_id3", $alat_id);
        return $stmt->execute();
    }
}
