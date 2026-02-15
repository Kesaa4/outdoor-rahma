<?php
class LogAktivitas {
    private $conn;
    private $table = "log_aktivitas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $aktivitas, $deskripsi, $tabel_terkait = null, $id_terkait = null) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, aktivitas, deskripsi, tabel_terkait, id_terkait, 
                   ip_address, user_agent) 
                  VALUES (:user_id, :aktivitas, :deskripsi, :tabel_terkait, 
                          :id_terkait, :ip_address, :user_agent)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":aktivitas", $aktivitas);
        $stmt->bindParam(":deskripsi", $deskripsi);
        $stmt->bindParam(":tabel_terkait", $tabel_terkait);
        $stmt->bindParam(":id_terkait", $id_terkait);
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        $stmt->bindParam(":ip_address", $ip);
        $stmt->bindParam(":user_agent", $user_agent);
        
        return $stmt->execute();
    }

    public function getRecent($limit = 50) {
        $query = "SELECT l.*, u.nama as nama_user 
                  FROM " . $this->table . " l
                  LEFT JOIN users u ON l.user_id = u.id
                  ORDER BY l.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getFiltered($user_id = null, $aktivitas = null, $tanggal_dari = null, $tanggal_sampai = null, $limit = 100) {
        $query = "SELECT l.*, u.nama as nama_user 
                  FROM " . $this->table . " l
                  LEFT JOIN users u ON l.user_id = u.id
                  WHERE 1=1";
        
        if($user_id) {
            $query .= " AND l.user_id = :user_id";
        }
        if($aktivitas) {
            $query .= " AND l.aktivitas = :aktivitas";
        }
        if($tanggal_dari && $tanggal_sampai) {
            $query .= " AND DATE(l.created_at) BETWEEN :tanggal_dari AND :tanggal_sampai";
        }
        
        $query .= " ORDER BY l.created_at DESC LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        
        if($user_id) {
            $stmt->bindParam(":user_id", $user_id);
        }
        if($aktivitas) {
            $stmt->bindParam(":aktivitas", $aktivitas);
        }
        if($tanggal_dari && $tanggal_sampai) {
            $stmt->bindParam(":tanggal_dari", $tanggal_dari);
            $stmt->bindParam(":tanggal_sampai", $tanggal_sampai);
        }
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt;
    }

    public function clearOldLogs($tanggal) {
        $query = "DELETE FROM " . $this->table . " WHERE DATE(created_at) < :tanggal";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":tanggal", $tanggal);
        return $stmt->execute();
    }

    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_logs,
                    COUNT(DISTINCT user_id) as total_users,
                    COUNT(DISTINCT aktivitas) as total_activities,
                    DATE(MIN(created_at)) as oldest_log,
                    DATE(MAX(created_at)) as newest_log
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
