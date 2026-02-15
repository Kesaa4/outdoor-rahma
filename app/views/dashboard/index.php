<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-home"></i> Dashboard</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-box"></i></div>
        <div class="stat-details">
            <h3>Total Alat</h3>
            <p class="stat-number"><?= $totalAlat ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-details">
            <h3>Peminjaman Pending</h3>
            <p class="stat-number"><?= $pendingPeminjaman ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-handshake"></i></div>
        <div class="stat-details">
            <h3>Sedang Dipinjam</h3>
            <p class="stat-number"><?= $aktivePeminjaman ?></p>
        </div>
    </div>
    
    <?php if($_SESSION['role'] != 'peminjam'): ?>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-details">
            <h3>Total Peminjam</h3>
            <p class="stat-number"><?= $totalPeminjam ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-details">
            <h3>Pendapatan Bulan Ini</h3>
            <p class="stat-number">Rp <?= number_format($pendapatanBulanIni, 0, ',', '.') ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="dashboard-content">
    <h2>Selamat Datang, <?= $_SESSION['nama'] ?>!</h2>
    <p>Role: <span class="badge"><?= ucfirst($_SESSION['role']) ?></span></p>
    
    <div class="quick-links">
        <a href="index.php?page=alat" class="btn btn-primary">
            <i class="fas fa-box"></i> Lihat Katalog Alat
        </a>
        <a href="index.php?page=peminjaman" class="btn btn-secondary">
            <i class="fas fa-handshake"></i> Kelola Peminjaman
        </a>
        <?php if($_SESSION['role'] != 'peminjam'): ?>
        <a href="index.php?page=laporan" class="btn btn-success">
            <i class="fas fa-file-alt"></i> Lihat Laporan
        </a>
        <?php endif; ?>
    </div>
</div>

<?php if($_SESSION['role'] != 'peminjam'): ?>
<!-- Peminjaman Jatuh Tempo -->
<?php if($jatuhTempo->rowCount() > 0): ?>
<div class="alert-section">
    <h3><i class="fas fa-exclamation-triangle"></i> Peminjaman Akan Jatuh Tempo</h3>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tanggal Kembali</th>
                    <th>Sisa Hari</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $jatuhTempo->fetch(PDO::FETCH_ASSOC)): 
                    $sisa_hari = (new DateTime($row['tanggal_kembali']))->diff(new DateTime())->days;
                ?>
                <tr>
                    <td><?= $row['nama_peminjam'] ?></td>
                    <td><?= $row['nama_alat'] ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                    <td><span class="badge badge-warning"><?= $sisa_hari ?> hari</span></td>
                    <td>
                        <a href="index.php?page=peminjaman" class="btn btn-sm btn-primary">Detail</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Peminjaman Terlambat -->
<?php if($terlambat->rowCount() > 0): ?>
<div class="alert-section alert-danger">
    <h3><i class="fas fa-exclamation-circle"></i> Peminjaman Terlambat</h3>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tanggal Kembali</th>
                    <th>Terlambat</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $terlambat->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $row['nama_peminjam'] ?></td>
                    <td><?= $row['nama_alat'] ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                    <td><span class="badge badge-danger"><?= $row['hari_terlambat'] ?> hari</span></td>
                    <td><strong class="text-danger">Rp <?= number_format($row['denda_terhitung'], 0, ',', '.') ?></strong></td>
                    <td>
                        <a href="index.php?page=peminjaman" class="btn btn-sm btn-danger">Proses</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Notifikasi -->
<?php if($notifikasi->rowCount() > 0): ?>
<div class="notification-section">
    <h3><i class="fas fa-bell"></i> Notifikasi Terbaru</h3>
    <div class="notification-list">
        <?php while($row = $notifikasi->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="notification-item <?= $row['is_read'] ? 'read' : 'unread' ?>">
            <div class="notification-icon notification-<?= $row['tipe'] ?>">
                <i class="fas fa-<?= $row['tipe'] == 'warning' ? 'exclamation-triangle' : ($row['tipe'] == 'danger' ? 'exclamation-circle' : ($row['tipe'] == 'success' ? 'check-circle' : 'info-circle')) ?>"></i>
            </div>
            <div class="notification-content">
                <h4><?= $row['judul'] ?></h4>
                <p><?= $row['pesan'] ?></p>
                <small><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></small>
            </div>
            <?php if($row['link']): ?>
            <a href="<?= $row['link'] ?>" class="notification-link">
                <i class="fas fa-arrow-right"></i>
            </a>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
