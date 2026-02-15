<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1>Edit Data Peminjaman</h1>
    <a href="index.php?page=peminjaman" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-container">
    <form method="POST" class="form-card">
        <input type="hidden" name="id" value="<?= $peminjamanData['id'] ?>">
        
        <div class="form-group">
            <label>Alat</label>
            <select name="alat_id" required>
                <?php while($row = $alat->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?= $row['id'] ?>" <?= $peminjamanData['alat_id'] == $row['id'] ? 'selected' : '' ?>>
                        <?= $row['nama_alat'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" value="<?= $peminjamanData['jumlah'] ?>" min="1" required>
        </div>
        
        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="<?= $peminjamanData['tanggal_pinjam'] ?>" required>
        </div>
        
        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="<?= $peminjamanData['tanggal_kembali'] ?>" required>
        </div>
        
        <div class="form-group">
            <label>Keperluan</label>
            <textarea name="keperluan" rows="4" required><?= $peminjamanData['keperluan'] ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg">Update</button>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
