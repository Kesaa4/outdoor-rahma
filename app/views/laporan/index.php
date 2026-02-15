<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1>Laporan Peminjaman</h1>
</div>

<div class="filter-section">
    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="laporan">
        
        <div class="form-group">
            <label>Tanggal Dari</label>
            <input type="date" name="tanggal_dari" value="<?= $_GET['tanggal_dari'] ?? date('Y-m-01') ?>">
        </div>
        
        <div class="form-group">
            <label>Tanggal Sampai</label>
            <input type="date" name="tanggal_sampai" value="<?= $_GET['tanggal_sampai'] ?? date('Y-m-d') ?>">
        </div>
        
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="dipinjam" <?= (isset($_GET['status']) && $_GET['status'] == 'dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                <option value="dikembalikan" <?= (isset($_GET['status']) && $_GET['status'] == 'dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="index.php?page=laporan&action=cetak&tanggal_dari=<?= $_GET['tanggal_dari'] ?? date('Y-m-01') ?>&tanggal_sampai=<?= $_GET['tanggal_sampai'] ?? date('Y-m-d') ?>&status=<?= $_GET['status'] ?? '' ?>" 
           class="btn btn-success" target="_blank">Cetak Laporan</a>
    </form>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Kondisi</th>
                <th>Catatan Kembali</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_pendapatan = 0;
            while($row = $laporan->fetch(PDO::FETCH_ASSOC)): 
                $total_pendapatan += $row['total_harga'];
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama_peminjam'] ?></td>
                <td><?= $row['nama_alat'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                <td><?= $row['kondisi_kembali'] ? ucfirst($row['kondisi_kembali']) : '-' ?></td>
                <td class="wrap-text"><?= $row['catatan_kembali'] ?? '-' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" style="text-align: right;">Total Pendapatan:</th>
                <th colspan="4">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
