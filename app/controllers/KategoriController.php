<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Kategori.php';
require_once __DIR__ . '/../models/LogAktivitas.php';

class KategoriController {
    private $db;
    private $kategori;
    private $log;

    public function __construct() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->kategori = new Kategori($this->db);
        $this->log = new LogAktivitas($this->db);
    }

    public function index() {
        $kategori = $this->kategori->getAll();
        include __DIR__ . '/../views/kategori/index.php';
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama_kategori = $_POST['nama_kategori'];

            if($this->kategori->create($nama_kategori)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'CREATE',
                    "Menambah kategori: {$nama_kategori}",
                    'kategori',
                    null
                );
                $_SESSION['success'] = "Kategori berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan kategori!";
            }

            header("Location: index.php?page=kategori");
            exit();
        }

        include __DIR__ . '/../views/kategori/form.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $nama_kategori = $_POST['nama_kategori'];

            if($this->kategori->update($id, $nama_kategori)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Mengupdate kategori: {$nama_kategori}",
                    'kategori',
                    $id
                );
                $_SESSION['success'] = "Kategori berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal mengupdate kategori!";
            }

            header("Location: index.php?page=kategori");
            exit();
        }

        $kategoriData = $this->kategori->getById($id);
        include __DIR__ . '/../views/kategori/form.php';
    }

    public function delete() {
        $id = $_POST['id'] ?? null;

        if($id) {
            $kategoriData = $this->kategori->getById($id);
            
            if($this->kategori->delete($id)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'DELETE',
                    "Menghapus kategori: {$kategoriData['nama_kategori']}",
                    'kategori',
                    $id
                );
                $_SESSION['success'] = "Kategori berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus kategori!";
            }
        }

        header("Location: index.php?page=kategori");
        exit();
    }
}
