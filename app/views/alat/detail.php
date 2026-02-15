<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-box"></i> <?= $alat['nama_alat'] ?></h1>
    <a href="index.php?page=alat" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="detail-container">
    <div class="detail-card">
        <div class="detail-header">
            <span class="badge badge-primary"><i class="fas fa-tag"></i> <?= $alat['nama_kategori'] ?></span>
            <span class="stock-badge <?= $alat['stok'] > 0 ? 'available' : 'unavailable' ?>">
                <i class="fas fa-<?= $alat['stok'] > 0 ? 'check-circle' : 'times-circle' ?>"></i>
                Stok: <?= $alat['stok'] ?>
            </span>
        </div>
        
        <div class="detail-body">
            <h3><i class="fas fa-info-circle"></i> Deskripsi</h3>
            <p style="line-height: 1.8; color: #555;"><?= $alat['deskripsi'] ?></p>
            
            <div class="detail-info">
                <div class="info-item">
                    <label><i class="fas fa-money-bill-wave"></i> Harga per Hari:</label>
                    <span class="price">Rp <?= number_format($alat['harga_per_hari'], 0, ',', '.') ?></span>
                </div>
                
                <div class="info-item">
                    <label><i class="fas fa-boxes"></i> Stok Tersedia:</label>
                    <span><strong><?= $alat['stok'] ?></strong> unit</span>
                </div>
            </div>
        </div>
        
        <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'peminjam' && $alat['stok'] > 0): ?>
        <div class="detail-footer">
            <a href="index.php?page=peminjaman&action=create&alat_id=<?= $alat['id'] ?>" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-cart"></i> Ajukan Peminjaman
            </a>
        </div>
        <?php elseif(isset($_SESSION['user_id']) && $_SESSION['role'] == 'peminjam' && $alat['stok'] == 0): ?>
        <div class="detail-footer">
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> Maaf, stok alat ini sedang habis
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
