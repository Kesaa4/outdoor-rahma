<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-money-bill-wave"></i> Catat Pembayaran</h1>
    <a href="index.php?page=peminjaman" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-container">
    <div class="info-card">
        <h3>Detail Peminjaman</h3>
        <table class="detail-table">
            <tr>
                <td>Peminjam</td>
                <td><strong><?= $peminjamanData['nama_peminjam'] ?></strong></td>
            </tr>
            <tr>
                <td>Alat</td>
                <td><strong><?= $peminjamanData['nama_alat'] ?></strong></td>
            </tr>
            <tr>
                <td>Total Harga</td>
                <td><strong>Rp <?= number_format($peminjamanData['total_harga'], 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td>Total Denda</td>
                <td><strong class="text-danger">Rp <?= number_format($peminjamanData['total_denda'] ?? 0, 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td>Total Tagihan</td>
                <td><strong>Rp <?= number_format($peminjamanData['total_harga'] + ($peminjamanData['total_denda'] ?? 0), 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td>Sudah Dibayar</td>
                <td><strong class="text-success">Rp <?= number_format($peminjamanData['total_bayar'] ?? 0, 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td>Sisa Tagihan</td>
                <td><strong class="text-warning">Rp <?= number_format($peminjamanData['sisa_bayar'] ?? 0, 0, ',', '.') ?></strong></td>
            </tr>
        </table>
    </div>

    <form method="POST" class="form-card">
        <input type="hidden" name="peminjaman_id" value="<?= $peminjamanData['id'] ?>">
        
        <div class="form-group">
            <label>Jumlah Bayar</label>
            <input type="number" name="jumlah_bayar" min="1" max="<?= $peminjamanData['sisa_bayar'] ?>" 
                   value="<?= $peminjamanData['sisa_bayar'] ?>" required>
            <small>Maksimal: Rp <?= number_format($peminjamanData['sisa_bayar'], 0, ',', '.') ?></small>
        </div>
        
        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" required>
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer Bank</option>
                <option value="e-wallet">E-Wallet</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" rows="3" placeholder="Catatan pembayaran (opsional)"></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-save"></i> Catat Pembayaran
        </button>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
