<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/LogAktivitas.php';

class AuthController {
    private $db;
    private $user;
    private $log;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
        $this->log = new LogAktivitas($this->db);
    }

    public function showLogin() {
        if(isset($_SESSION['user_id'])) {
            header("Location: index.php?page=dashboard");
            exit();
        }
        include __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $result = $this->user->login($email, $password);
            
            if($result) {
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['nama'] = $result['nama'];
                $_SESSION['email'] = $result['email'];
                $_SESSION['role'] = $result['role'];

                $this->log->create(
                    $result['id'],
                    'LOGIN',
                    "User {$result['nama']} berhasil login ke sistem",
                    'users',
                    $result['id']
                );

                header("Location: index.php?page=dashboard");
                exit();
            } else {
                $_SESSION['error'] = "Email atau password salah!";
                header("Location: index.php?page=login");
                exit();
            }
        }
    }

    public function logout() {
        if(isset($_SESSION['user_id'])) {
            $this->log->create(
                $_SESSION['user_id'],
                'LOGOUT',
                "User {$_SESSION['nama']} logout dari sistem",
                'users',
                $_SESSION['user_id']
            );
        }

        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }
}
