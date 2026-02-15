<?php
session_start();

$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';

// Routing
switch($page) {
    case 'login':
        require_once '../app/controllers/AuthController.php';
        $controller = new AuthController();
        if($action == 'process') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
        
    case 'logout':
        require_once '../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'dashboard':
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        require_once '../app/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
        
    case 'alat':
        require_once '../app/controllers/AlatController.php';
        $controller = new AlatController();
        
        switch($action) {
            case 'detail':
                $controller->detail();
                break;
            case 'manage':
                $controller->manage();
                break;
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'peminjaman':
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        require_once '../app/controllers/PeminjamanController.php';
        $controller = new PeminjamanController();
        
        switch($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'approve':
                $controller->approve();
                break;
            case 'reject':
                $controller->reject();
                break;
            case 'return':
                $controller->returnItem();
                break;
            case 'returnByPeminjam':
                $controller->returnByPeminjam();
                break;
            case 'simulateReturn':
                $controller->simulateReturn();
                break;
            case 'uploadBuktiDenda':
                $controller->uploadBuktiDenda();
                break;
            case 'verifikasiDenda':
                $controller->verifikasiDenda();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'user':
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        
        switch($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'kategori':
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        require_once '../app/controllers/KategoriController.php';
        $controller = new KategoriController();
        
        switch($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'laporan':
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        require_once '../app/controllers/LaporanController.php';
        $controller = new LaporanController();
        
        if($action == 'cetak') {
            $controller->cetak();
        } else {
            $controller->index();
        }
        break;
        
    case 'log':
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        require_once '../app/controllers/LogController.php';
        $controller = new LogController();
        
        if($action == 'clear') {
            $controller->clear();
        } else {
            $controller->index();
        }
        break;
        
    case 'transaksi':
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit();
        }
        require_once '../app/controllers/TransaksiController.php';
        $controller = new TransaksiController();
        
        if($action == 'create') {
            $controller->create();
        } else {
            $controller->index();
        }
        break;
        
    default:
        header("Location: index.php?page=login");
        exit();
}
