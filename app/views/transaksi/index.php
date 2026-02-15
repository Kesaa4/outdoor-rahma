<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-money-bill-wave"></i> Riwayat Transaksi</h1>
</div>

<div class="filter-section">
    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="transaksi">
        
        <div class="form-group">
            <label>Tanggal Dari</label>
            <input type="date" name="tanggal_dari" value="<?= $_GET['tanggal_dari'] ?? date('Y-01-01') ?>">
        </div>
        
        <div class="form-group">
            <label>Tanggal Sampai</label>
            <input type="date" name="tanggal_sampai" value="<?= $_GET['tanggal_sampai'] ?? date('Y-12-31') ?>">
        </div>
        
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i> Filter
        </button>
    </form>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Jenis</th>
                <th>Jumlah Bayar</th>
                <th>Metode</th>
                <th>Diproses Oleh</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            while($row = $transaksi->fetch(PDO::FETCH_ASSOC)): 
                $total += $row['jumlah_bayar'];
                
                // Tentukan jenis transaksi berdasarkan catatan
                $jenis = 'Pembayaran Sewa';
                if(stripos($row['catatan'], 'denda') !== false) {
                    $jenis = 'Pembayaran Denda';
                }
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['tanggal_bayar'])) ?></td>
                <td><?= $row['nama_peminjam'] ?></td>
                <td><?= $row['nama_alat'] ?></td>
                <td><span class="badge <?= $jenis == 'Pembayaran Denda' ? 'badge-warning' : 'badge-primary' ?>"><?= $jenis ?></span></td>
                <td>Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
                <td><span class="badge"><?= ucfirst($row['metode_pembayaran']) ?></span></td>
                <td><?= $row['nama_petugas'] ?></td>
                <td><?= $row['catatan'] ?? '-' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" style="text-align: right;">Total Transaksi:</th>
                <th colspan="4">Rp <?= number_format($total, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
