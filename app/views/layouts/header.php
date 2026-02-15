<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Alat Outdoor</title>
    <meta name="description" content="Sistem Peminjaman Alat Outdoor - Kelola peminjaman alat outdoor dengan mudah">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <?php if(isset($_SESSION['user_id'])): ?>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-mountain"></i> Outdoor Rental</h3>
        </div>
        
        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="user-info">
                <h4><?= $_SESSION['nama'] ?></h4>
                <span class="user-role"><?= ucfirst($_SESSION['role']) ?></span>
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="index.php?page=dashboard" class="<?= ($page ?? '') == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li>
                <a href="index.php?page=alat" class="<?= ($page ?? '') == 'alat' && ($action ?? '') != 'manage' ? 'active' : '' ?>">
                    <i class="fas fa-box"></i>
                    <span>Katalog Alat</span>
                </a>
            </li>
            
            <li>
                <a href="index.php?page=peminjaman" class="<?= ($page ?? '') == 'peminjaman' ? 'active' : '' ?>">
                    <i class="fas fa-handshake"></i>
                    <span>Peminjaman</span>
                </a>
            </li>
            
            <?php if($_SESSION['role'] == 'admin'): ?>
            <li class="menu-divider">
                <span>MANAJEMEN</span>
            </li>
            
            <li>
                <a href="index.php?page=user" class="<?= ($page ?? '') == 'user' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>Kelola User</span>
                </a>
            </li>
            
            <li>
                <a href="index.php?page=kategori" class="<?= ($page ?? '') == 'kategori' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i>
                    <span>Kelola Kategori</span>
                </a>
            </li>
            
            <li>
                <a href="index.php?page=alat&action=manage" class="<?= ($page ?? '') == 'alat' && ($action ?? '') == 'manage' ? 'active' : '' ?>">
                    <i class="fas fa-boxes"></i>
                    <span>Kelola Alat</span>
                </a>
            </li>
            
            <li>
                <a href="index.php?page=log" class="<?= ($page ?? '') == 'log' ? 'active' : '' ?>">
                    <i class="fas fa-history"></i>
                    <span>Log Aktivitas</span>
                </a>
            </li>
            <?php endif; ?>
            
            <?php if($_SESSION['role'] == 'petugas' || $_SESSION['role'] == 'admin'): ?>
            <li class="menu-divider">
                <span>LAPORAN</span>
            </li>
            
            <li>
                <a href="index.php?page=laporan" class="<?= ($page ?? '') == 'laporan' ? 'active' : '' ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan Peminjaman</span>
                </a>
            </li>
            
            <li>
                <a href="index.php?page=transaksi" class="<?= ($page ?? '') == 'transaksi' ? 'active' : '' ?>">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Riwayat Transaksi</span>
                </a>
            </li>
            <?php endif; ?>
            
            <li class="menu-divider"></li>
            
            <li>
                <a href="index.php?page=logout" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="topbar">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-right">
                <span class="topbar-user">
                    <i class="fas fa-user"></i> <?= $_SESSION['nama'] ?>
                </span>
            </div>
        </div>
        
        <div class="content-wrapper">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $_SESSION['success'] ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $_SESSION['error'] ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
    <?php else: ?>
    <!-- Login Page - No Sidebar -->
    <div style="width: 100%;">
    <?php endif; ?>

