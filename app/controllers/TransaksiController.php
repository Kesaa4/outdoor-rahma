<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Transaksi.php';
require_once __DIR__ . '/../models/Peminjaman.php';
require_once __DIR__ . '/../models/LogAktivitas.php';
require_once __DIR__ . '/../models/Notifikasi.php';

class TransaksiController {
    private $db;
    private $transaksi;
    private $peminjaman;
    private $log;
    private $notifikasi;

    public function __construct() {
        if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->transaksi = new Transaksi($this->db);
        $this->peminjaman = new Peminjaman($this->db);
        $this->log = new LogAktivitas($this->db);
        $this->notifikasi = new Notifikasi($this->db);
    }

    public function index() {
        // Default: tampilkan semua transaksi (1 tahun terakhir)
        $tanggal_dari = $_GET['tanggal_dari'] ?? date('Y-01-01');
        $tanggal_sampai = $_GET['tanggal_sampai'] ?? date('Y-12-31');

        $transaksi = $this->transaksi->getAll($tanggal_dari, $tanggal_sampai);

        include __DIR__ . '/../views/transaksi/index.php';
    }

    public function create() {
        $peminjaman_id = $_GET['peminjaman_id'] ?? null;

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $peminjaman_id = $_POST['peminjaman_id'];
            $jumlah_bayar = $_POST['jumlah_bayar'];
            $metode_pembayaran = $_POST['metode_pembayaran'];
            $catatan = $_POST['catatan'] ?? null;

            $peminjamanData = $this->peminjaman->getById($peminjaman_id);
            
            if($jumlah_bayar > $peminjamanData['sisa_bayar']) {
                $_SESSION['error'] = "Jumlah bayar melebihi sisa tagihan!";
                header("Location: index.php?page=transaksi&action=create&peminjaman_id=" . $peminjaman_id);
                exit();
            }

            $data = [
                'peminjaman_id' => $peminjaman_id,
                'jumlah_bayar' => $jumlah_bayar,
                'metode_pembayaran' => $metode_pembayaran,
                'status_pembayaran' => 'lunas',
                'diproses_oleh' => $_SESSION['user_id'],
                'catatan' => $catatan
            ];

            if($this->transaksi->create($data)) {
                // Update sisa bayar
                $this->peminjaman->updateSisaBayar($peminjaman_id, $jumlah_bayar);

                // Update status pembayaran
                $sisa = $peminjamanData['sisa_bayar'] - $jumlah_bayar;
                if($sisa == 0) {
                    $this->peminjaman->updateStatusPembayaran($peminjaman_id, 'lunas');
                } else if($sisa < $peminjamanData['total_harga'] + $peminjamanData['total_denda']) {
                    $this->peminjaman->updateStatusPembayaran($peminjaman_id, 'dp');
                }

                // Notifikasi ke peminjam
                $this->notifikasi->create(
                    $peminjamanData['user_id'],
                    'Pembayaran Diterima',
                    "Pembayaran sebesar Rp " . number_format($jumlah_bayar, 0, ',', '.') . " telah diterima. Sisa tagihan: Rp " . number_format($sisa, 0, ',', '.'),
                    'success',
                    'index.php?page=peminjaman'
                );

                $this->log->create(
                    $_SESSION['user_id'],
                    'CREATE',
                    "Mencatat pembayaran Rp " . number_format($jumlah_bayar, 0, ',', '.') . " untuk peminjaman ID: {$peminjaman_id}",
                    'transaksi',
                    null
                );

                $_SESSION['success'] = "Pembayaran berhasil dicatat!";
                header("Location: index.php?page=peminjaman");
                exit();
            }
        }

        $peminjamanData = $this->peminjaman->getById($peminjaman_id);
        include __DIR__ . '/../views/transaksi/form.php';
    }
}
