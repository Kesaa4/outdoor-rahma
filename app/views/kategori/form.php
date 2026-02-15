<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><?= isset($kategoriData) ? 'Edit Kategori' : 'Tambah Kategori' ?></h1>
    <a href="index.php?page=kategori" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-container">
    <form method="POST" class="form-card">
        <?php if(isset($kategoriData)): ?>
            <input type="hidden" name="id" value="<?= $kategoriData['id'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= $kategoriData['nama_kategori'] ?? '' ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
