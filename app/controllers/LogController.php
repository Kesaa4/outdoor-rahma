<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/LogAktivitas.php';

class LogController {
    private $db;
    private $log;

    public function __construct() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->log = new LogAktivitas($this->db);
    }

    public function index() {
        $user_id = $_GET['user_id'] ?? null;
        $aktivitas = $_GET['aktivitas'] ?? null;
        $tanggal_dari = $_GET['tanggal_dari'] ?? date('Y-m-d', strtotime('-30 days'));
        $tanggal_sampai = $_GET['tanggal_sampai'] ?? date('Y-m-d');
        $limit = $_GET['limit'] ?? 100;

        $logs = $this->log->getFiltered($user_id, $aktivitas, $tanggal_dari, $tanggal_sampai, $limit);
        
        // Get statistics
        $stats = $this->log->getStatistics();
        
        // Get all users for filter
        $query = "SELECT id, nama FROM users ORDER BY nama ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $users = $stmt;
        
        // Pass $log variable to view
        $log = $this->log;

        include __DIR__ . '/../views/log/index.php';
    }

    public function clear() {
        $tanggal = $_POST['tanggal'] ?? null;

        if($tanggal) {
            if($this->log->clearOldLogs($tanggal)) {
                $_SESSION['success'] = "Log aktivitas sebelum tanggal {$tanggal} berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus log aktivitas!";
            }
        }

        header("Location: index.php?page=log");
        exit();
    }
}
