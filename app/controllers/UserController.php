<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/LogAktivitas.php';

class UserController {
    private $db;
    private $user;
    private $log;

    public function __construct() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
        $this->log = new LogAktivitas($this->db);
    }

    public function index() {
        $users = $this->user->getAll();
        include __DIR__ . '/../views/user/index.php';
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama' => $_POST['nama'],
                'email' => $_POST['email'],
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'role' => $_POST['role']
            ];

            if($this->user->create($data)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'CREATE',
                    "Menambah user baru: {$data['nama']}",
                    'users',
                    null
                );
                $_SESSION['success'] = "User berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan user!";
            }

            header("Location: index.php?page=user");
            exit();
        }

        include __DIR__ . '/../views/user/form.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'nama' => $_POST['nama'],
                'email' => $_POST['email'],
                'role' => $_POST['role']
            ];

            if(!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            if($this->user->update($data)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Mengupdate user: {$data['nama']}",
                    'users',
                    $data['id']
                );
                $_SESSION['success'] = "User berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal mengupdate user!";
            }

            header("Location: index.php?page=user");
            exit();
        }

        $userData = $this->user->getById($id);
        include __DIR__ . '/../views/user/form.php';
    }

    public function delete() {
        $id = $_POST['id'] ?? null;

        if($id) {
            $userData = $this->user->getById($id);
            
            if($this->user->delete($id)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'DELETE',
                    "Menghapus user: {$userData['nama']}",
                    'users',
                    $id
                );
                $_SESSION['success'] = "User berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus user!";
            }
        }

        header("Location: index.php?page=user");
        exit();
    }
}
