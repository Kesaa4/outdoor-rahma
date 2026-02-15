<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Peminjaman.php';
require_once __DIR__ . '/../models/LogAktivitas.php';

class LaporanController {
    private $db;
    private $peminjaman;
    private $log;

    public function __construct() {
        if($_SESSION['role'] != 'petugas' && $_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->peminjaman = new Peminjaman($this->db);
        $this->log = new LogAktivitas($this->db);
    }

    public function index() {
        $tanggal_dari = $_GET['tanggal_dari'] ?? date('Y-m-01');
        $tanggal_sampai = $_GET['tanggal_sampai'] ?? date('Y-m-d');
        $status = $_GET['status'] ?? null;

        $laporan = $this->peminjaman->getLaporan($tanggal_dari, $tanggal_sampai, $status);

        include __DIR__ . '/../views/laporan/index.php';
    }

    public function cetak() {
        $tanggal_dari = $_GET['tanggal_dari'] ?? date('Y-m-01');
        $tanggal_sampai = $_GET['tanggal_sampai'] ?? date('Y-m-d');
        $status = $_GET['status'] ?? null;

        $laporan = $this->peminjaman->getLaporan($tanggal_dari, $tanggal_sampai, $status);

        $this->log->create(
            $_SESSION['user_id'],
            'PRINT',
            "Mencetak laporan peminjaman periode {$tanggal_dari} s/d {$tanggal_sampai}",
            'peminjaman',
            null
        );

        include __DIR__ . '/../views/laporan/cetak.php';
    }
}
