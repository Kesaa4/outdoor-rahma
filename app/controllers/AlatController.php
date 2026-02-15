<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Alat.php';
require_once __DIR__ . '/../models/Kategori.php';
require_once __DIR__ . '/../models/LogAktivitas.php';

class AlatController {
    private $db;
    private $alat;
    private $kategori;
    private $log;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->alat = new Alat($this->db);
        $this->kategori = new Kategori($this->db);
        $this->log = new LogAktivitas($this->db);
    }

    public function index() {
        $kategori_id = $_GET['kategori'] ?? null;
        $search = $_GET['search'] ?? null;

        $alat = $this->alat->getAll($kategori_id, $search);
        $kategori = $this->kategori->getAll();

        if(isset($_SESSION['user_id'])) {
            $this->log->create(
                $_SESSION['user_id'],
                'VIEW',
                $_SESSION['role'] == 'peminjam' ? 'Melihat katalog alat outdoor' : 'Melihat halaman data alat',
                'alat',
                null
            );
        }

        include __DIR__ . '/../views/alat/index.php';
    }

    public function create() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama_alat' => $_POST['nama_alat'],
                'kategori_id' => $_POST['kategori_id'],
                'stok' => $_POST['stok'],
                'harga_per_hari' => $_POST['harga_per_hari'],
                'deskripsi' => $_POST['deskripsi']
            ];

            if($this->alat->create($data)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'CREATE',
                    "Menambah alat: {$data['nama_alat']}",
                    'alat',
                    null
                );
                $_SESSION['success'] = "Alat berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan alat!";
            }

            header("Location: index.php?page=alat&action=manage");
            exit();
        }

        $kategori = $this->kategori->getAll();
        include __DIR__ . '/../views/alat/form.php';
    }

    public function edit() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_GET['id'] ?? null;

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'nama_alat' => $_POST['nama_alat'],
                'kategori_id' => $_POST['kategori_id'],
                'stok' => $_POST['stok'],
                'harga_per_hari' => $_POST['harga_per_hari'],
                'deskripsi' => $_POST['deskripsi']
            ];

            if($this->alat->update($data)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Mengupdate alat: {$data['nama_alat']}",
                    'alat',
                    $data['id']
                );
                $_SESSION['success'] = "Alat berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal mengupdate alat!";
            }

            header("Location: index.php?page=alat&action=manage");
            exit();
        }

        $alatData = $this->alat->getById($id);
        $kategori = $this->kategori->getAll();
        include __DIR__ . '/../views/alat/form.php';
    }

    public function delete() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;

        if($id) {
            $alatData = $this->alat->getById($id);
            
            if($this->alat->delete($id)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'DELETE',
                    "Menghapus alat: {$alatData['nama_alat']}",
                    'alat',
                    $id
                );
                $_SESSION['success'] = "Alat berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus alat!";
            }
        }

        header("Location: index.php?page=alat&action=manage");
        exit();
    }

    public function manage() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $alat = $this->alat->getAll();
        $kategori = $this->kategori->getAll();
        include __DIR__ . '/../views/alat/manage.php';
    }

    public function detail() {
        $id = $_GET['id'] ?? null;
        
        if(!$id) {
            header("Location: index.php?page=alat");
            exit();
        }

        $alat = $this->alat->getById($id);
        
        if(!$alat) {
            $_SESSION['error'] = "Alat tidak ditemukan!";
            header("Location: index.php?page=alat");
            exit();
        }

        if(isset($_SESSION['user_id'])) {
            $this->log->create(
                $_SESSION['user_id'],
                'VIEW',
                "Melihat detail alat: {$alat['nama_alat']}",
                'alat',
                $id
            );
        }

        include __DIR__ . '/../views/alat/detail.php';
    }
}
