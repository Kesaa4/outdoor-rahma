<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-box"></i> Katalog Alat Outdoor</h1>
</div>

<div class="filter-section">
    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="alat">
        
        <div class="form-group" style="margin-bottom: 0;">
            <label><i class="fas fa-filter"></i> Kategori</label>
            <select name="kategori" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php while($row = $kategori->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?= $row['id'] ?>" <?= (isset($_GET['kategori']) && $_GET['kategori'] == $row['id']) ? 'selected' : '' ?>>
                        <?= $row['nama_kategori'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group" style="margin-bottom: 0;">
            <label><i class="fas fa-search"></i> Pencarian</label>
            <input type="text" name="search" placeholder="Cari nama alat..." value="<?= $_GET['search'] ?? '' ?>">
        </div>
        
        <button type="submit" class="btn btn-primary" style="margin-top: 24px;">
            <i class="fas fa-search"></i> Cari
        </button>
    </form>
</div>

<div class="alat-grid">
    <?php while($row = $alat->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="alat-card">
            <div class="alat-header">
                <h3><?= $row['nama_alat'] ?></h3>
                <span class="badge badge-primary"><?= $row['nama_kategori'] ?></span>
            </div>
            <div class="alat-body">
                <p><?= substr($row['deskripsi'], 0, 100) ?>...</p>
                <div class="alat-info">
                    <span class="price">Rp <?= number_format($row['harga_per_hari'], 0, ',', '.') ?>/hari</span>
                    <span class="stock <?= $row['stok'] > 0 ? 'available' : 'unavailable' ?>">
                        <i class="fas fa-<?= $row['stok'] > 0 ? 'check-circle' : 'times-circle' ?>"></i>
                        Stok: <?= $row['stok'] ?>
                    </span>
                </div>
            </div>
            <div class="alat-footer">
                <a href="index.php?page=alat&action=detail&id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-info-circle"></i> Detail
                </a>
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'peminjam' && $row['stok'] > 0): ?>
                    <a href="index.php?page=peminjaman&action=create&alat_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-shopping-cart"></i> Pinjam
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
