<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Alat.php';
require_once __DIR__ . '/../models/Peminjaman.php';
require_once __DIR__ . '/../models/Notifikasi.php';

class DashboardController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index() {
        $alatModel = new Alat($this->db);
        $peminjamanModel = new Peminjaman($this->db);
        $notifikasiModel = new Notifikasi($this->db);

        // Statistik
        $query = "SELECT COUNT(*) as total FROM alat";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $totalAlat = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $query = "SELECT COUNT(*) as total FROM peminjaman WHERE status_validasi = 'pending'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $pendingPeminjaman = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $query = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $aktivePeminjaman = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $query = "SELECT COUNT(*) as total FROM users WHERE role = 'peminjam'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $totalPeminjam = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Peminjaman yang akan jatuh tempo
        $jatuhTempo = $peminjamanModel->getJatuhTempo(3);

        // Peminjaman terlambat
        $terlambat = $peminjamanModel->getTerlambat();

        // Notifikasi
        $notifikasi = $notifikasiModel->getByUser($_SESSION['user_id'], 5);
        $unreadCount = $notifikasiModel->getUnreadCount($_SESSION['user_id']);

        // Pendapatan bulan ini
        $query = "SELECT SUM(total_harga) as total FROM peminjaman 
                  WHERE MONTH(tanggal_pinjam) = MONTH(CURDATE()) 
                  AND YEAR(tanggal_pinjam) = YEAR(CURDATE())
                  AND status_validasi = 'disetujui'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $pendapatanBulanIni = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        include __DIR__ . '/../views/dashboard/index.php';
    }
}
