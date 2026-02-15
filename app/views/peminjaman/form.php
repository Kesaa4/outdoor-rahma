<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1>Ajukan Peminjaman</h1>
    <a href="index.php?page=alat" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-container">
    <?php if($alat): ?>
    <div class="info-card">
        <h3><i class="fas fa-info-circle"></i> Informasi Alat</h3>
        <table class="detail-table">
            <tr>
                <td>Nama Alat</td>
                <td><strong><?= $alat['nama_alat'] ?></strong></td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td><?= $alat['nama_kategori'] ?></td>
            </tr>
            <tr>
                <td>Harga per Hari</td>
                <td><strong class="text-success">Rp <?= number_format($alat['harga_per_hari'], 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td>Stok Tersedia</td>
                <td><strong><?= $alat['stok'] ?> unit</strong></td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=peminjaman&action=create" class="form-card" id="formPeminjaman">
        <?php if($alat): ?>
            <input type="hidden" name="alat_id" value="<?= $alat['id'] ?>" id="alat_id">
            <input type="hidden" id="harga_per_hari" value="<?= $alat['harga_per_hari'] ?>">
            <input type="hidden" id="stok_tersedia" value="<?= $alat['stok'] ?>">
        <?php else: ?>
            <div class="form-group">
                <label>Pilih Alat</label>
                <select name="alat_id" id="alat_id" required onchange="updateHargaAlat()">
                    <option value="">-- Pilih Alat --</option>
                    <?php
                    require_once __DIR__ . '/../../config/Database.php';
                    require_once __DIR__ . '/../../models/Alat.php';
                    $database = new Database();
                    $db = $database->getConnection();
                    $alatModel = new Alat($db);
                    $alatList = $alatModel->getAll();
                    while($row = $alatList->fetch(PDO::FETCH_ASSOC)):
                        if($row['stok'] > 0):
                    ?>
                        <option value="<?= $row['id'] ?>" 
                                data-harga="<?= $row['harga_per_hari'] ?>"
                                data-stok="<?= $row['stok'] ?>">
                            <?= $row['nama_alat'] ?> (Stok: <?= $row['stok'] ?>) - Rp <?= number_format($row['harga_per_hari'], 0, ',', '.') ?>/hari
                        </option>
                    <?php 
                        endif;
                    endwhile; 
                    ?>
                </select>
            </div>
        <?php endif; ?>
        
        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" min="1" max="<?= $alat ? $alat['stok'] : 100 ?>" value="1" required onchange="hitungTotal()">
            <small id="stok-info">Maksimal: <?= $alat ? $alat['stok'] : '-' ?> unit</small>
        </div>
        
        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required onchange="hitungTotal()">
        </div>
        
        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required onchange="hitungTotal()">
        </div>
        
        <div class="form-group">
            <label>Keperluan</label>
            <textarea name="keperluan" rows="4" required placeholder="Jelaskan keperluan peminjaman..."></textarea>
        </div>

        <!-- Ringkasan Biaya -->
        <div class="info-card ringkasan-biaya">
            <h3><i class="fas fa-calculator"></i> Ringkasan Biaya</h3>
            <table class="detail-table">
                <tr>
                    <td>Durasi Peminjaman</td>
                    <td><strong id="durasi">0 hari</strong></td>
                </tr>
                <tr>
                    <td>Harga per Hari</td>
                    <td><strong id="display_harga">Rp 0</strong></td>
                </tr>
                <tr>
                    <td>Jumlah Alat</td>
                    <td><strong id="display_jumlah">0 unit</strong></td>
                </tr>
                <tr class="total-row">
                    <td><strong>TOTAL HARGA</strong></td>
                    <td><strong class="text-success total-price" id="total_harga">Rp 0</strong></td>
                </tr>
            </table>
        </div>

        <!-- Informasi Pembayaran -->
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Informasi Pembayaran:</strong>
            <ul style="margin: 10px 0 0 20px;">
                <li>Setelah mengajukan peminjaman, silakan lakukan pembayaran ke petugas</li>
                <li>Pembayaran dapat dilakukan secara tunai, transfer bank, atau e-wallet</li>
                <li>Peminjaman akan diproses setelah pembayaran dikonfirmasi oleh petugas</li>
                <li>Stok alat akan dikurangi setelah Anda mengajukan peminjaman</li>
            </ul>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg" id="btnSubmit">
            <i class="fas fa-paper-plane"></i> Ajukan Peminjaman
        </button>
    </form>
</div>

<script>
function hitungTotal() {
    const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
    const tanggalKembali = document.getElementById('tanggal_kembali').value;
    const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
    
    let hargaPerHari = 0;
    <?php if($alat): ?>
        hargaPerHari = <?= $alat['harga_per_hari'] ?>;
    <?php else: ?>
        const selectAlat = document.getElementById('alat_id');
        if(selectAlat.value) {
            const selectedOption = selectAlat.options[selectAlat.selectedIndex];
            hargaPerHari = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
        }
    <?php endif; ?>
    
    if(tanggalPinjam && tanggalKembali && hargaPerHari > 0) {
        const date1 = new Date(tanggalPinjam);
        const date2 = new Date(tanggalKembali);
        const diffTime = Math.abs(date2 - date1);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        if(diffDays > 0) {
            const totalHarga = diffDays * hargaPerHari * jumlah;
            
            document.getElementById('durasi').textContent = diffDays + ' hari';
            document.getElementById('display_harga').textContent = 'Rp ' + hargaPerHari.toLocaleString('id-ID');
            document.getElementById('display_jumlah').textContent = jumlah + ' unit';
            document.getElementById('total_harga').textContent = 'Rp ' + totalHarga.toLocaleString('id-ID');
        }
    }
}

function updateHargaAlat() {
    const selectAlat = document.getElementById('alat_id');
    if(selectAlat.value) {
        const selectedOption = selectAlat.options[selectAlat.selectedIndex];
        const stok = selectedOption.getAttribute('data-stok');
        
        document.getElementById('jumlah').max = stok;
        document.getElementById('stok-info').textContent = 'Maksimal: ' + stok + ' unit';
        
        hitungTotal();
    }
}

// Validasi form sebelum submit
document.getElementById('formPeminjaman').addEventListener('submit', function(e) {
    const jumlah = parseInt(document.getElementById('jumlah').value);
    const tanggalPinjam = new Date(document.getElementById('tanggal_pinjam').value);
    const tanggalKembali = new Date(document.getElementById('tanggal_kembali').value);
    
    if(tanggalKembali <= tanggalPinjam) {
        e.preventDefault();
        alert('Tanggal kembali harus lebih dari tanggal pinjam!');
        return false;
    }
    
    <?php if(!$alat): ?>
    const selectAlat = document.getElementById('alat_id');
    if(!selectAlat.value) {
        e.preventDefault();
        alert('Silakan pilih alat terlebih dahulu!');
        return false;
    }
    
    const selectedOption = selectAlat.options[selectAlat.selectedIndex];
    const stok = parseInt(selectedOption.getAttribute('data-stok'));
    
    if(jumlah > stok) {
        e.preventDefault();
        alert('Jumlah melebihi stok yang tersedia!');
        return false;
    }
    <?php else: ?>
    const stok = parseInt(document.getElementById('stok_tersedia').value);
    if(jumlah > stok) {
        e.preventDefault();
        alert('Jumlah melebihi stok yang tersedia!');
        return false;
    }
    <?php endif; ?>
    
    return confirm('Yakin ingin mengajukan peminjaman ini?\n\nStok alat akan dikurangi setelah pengajuan.\nSilakan lakukan pembayaran ke petugas.');
});

// Hitung total saat halaman dimuat
window.addEventListener('load', function() {
    hitungTotal();
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
