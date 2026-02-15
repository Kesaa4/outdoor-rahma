<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><?= isset($alatData) ? 'Edit Alat' : 'Tambah Alat' ?></h1>
    <a href="index.php?page=alat&action=manage" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-container">
    <form method="POST" class="form-card">
        <?php if(isset($alatData)): ?>
            <input type="hidden" name="id" value="<?= $alatData['id'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" value="<?= $alatData['nama_alat'] ?? '' ?>" required>
        </div>
        
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while($row = $kategori->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?= $row['id'] ?>" <?= (isset($alatData) && $alatData['kategori_id'] == $row['id']) ? 'selected' : '' ?>>
                        <?= $row['nama_kategori'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="<?= $alatData['stok'] ?? 0 ?>" min="0" required>
        </div>
        
        <div class="form-group">
            <label>Harga per Hari</label>
            <input type="number" name="harga_per_hari" value="<?= $alatData['harga_per_hari'] ?? 0 ?>" min="0" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" required><?= $alatData['deskripsi'] ?? '' ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
