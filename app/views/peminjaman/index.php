<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1>Data Peminjaman</h1>
    <?php if($_SESSION['role'] == 'peminjam'): ?>
        <a href="index.php?page=alat" class="btn btn-primary">Pinjam Alat</a>
    <?php endif; ?>
</div>

<?php if($_SESSION['role'] != 'peminjam'): ?>
<div class="filter-section">
    <a href="index.php?page=peminjaman" class="btn <?= !isset($_GET['status']) ? 'btn-primary' : 'btn-secondary' ?>">Semua</a>
    <a href="index.php?page=peminjaman&status=pending" class="btn <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'btn-primary' : 'btn-secondary' ?>">Pending</a>
    <a href="index.php?page=peminjaman&status=disetujui" class="btn <?= (isset($_GET['status']) && $_GET['status'] == 'disetujui') ? 'btn-primary' : 'btn-secondary' ?>">Disetujui</a>
    <a href="index.php?page=peminjaman&status=ditolak" class="btn <?= (isset($_GET['status']) && $_GET['status'] == 'ditolak') ? 'btn-primary' : 'btn-secondary' ?>">Ditolak</a>
</div>
<?php endif; ?>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <?php if($_SESSION['role'] != 'peminjam'): ?>
                <th>Peminjam</th>
                <?php endif; ?>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Status Pembayaran</th>
                <th>Sisa Bayar</th>
                <th>Total Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $peminjaman->fetch(PDO::FETCH_ASSOC)): ?>
            <?php 
            // Deklarasi variabel status di awal untuk digunakan di seluruh row
            $status = $row['status'] ?? 'dipinjam';
            $status_validasi = $row['status_validasi'] ?? 'pending';
            $status_pengembalian = $row['status_pengembalian'] ?? 'belum_ajukan';
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <?php if($_SESSION['role'] != 'peminjam'): ?>
                <td><?= $row['nama_peminjam'] ?></td>
                <?php endif; ?>
                <td><?= $row['nama_alat'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                    <?php 
                    // Gabungkan status validasi dan status peminjaman
                    if($status_validasi == 'pending') {
                        $statusText = 'Menunggu Persetujuan';
                        $badgeClass = 'warning';
                    } elseif($status_validasi == 'ditolak') {
                        $statusText = 'Ditolak';
                        $badgeClass = 'danger';
                    } elseif($status_pengembalian == 'menunggu_validasi') {
                        $statusText = 'Menunggu Validasi Pengembalian';
                        $badgeClass = 'warning';
                    } elseif($status == 'dipinjam') {
                        $statusText = 'Sedang Dipinjam';
                        $badgeClass = 'primary';
                    } elseif($status == 'dikembalikan') {
                        $statusText = 'Selesai';
                        $badgeClass = 'success';
                    } else {
                        $statusText = ucfirst($status);
                        $badgeClass = 'secondary';
                    }
                    ?>
                    <span class="badge badge-<?= $badgeClass ?>">
                        <?= $statusText ?>
                    </span>
                </td>
                <td>
                    <?php 
                    $statusBayar = $row['status_pembayaran'] ?? 'belum_bayar';
                    $badgeClass = $statusBayar == 'lunas' ? 'success' : ($statusBayar == 'dp' ? 'warning' : 'danger');
                    ?>
                    <span class="badge badge-<?= $badgeClass ?>">
                        <?= $statusBayar == 'belum_bayar' ? 'Belum Bayar' : ($statusBayar == 'dp' ? 'DP' : 'Lunas') ?>
                    </span>
                </td>
                <td>
                    <?php 
                    // Tampilkan sisa bayar untuk semua status kecuali ditolak
                    if($status_validasi == 'ditolak') {
                        echo '<span class="text-muted">-</span>';
                    } else {
                        $sisaBayar = $row['sisa_bayar'] ?? $row['total_harga'];
                        if($sisaBayar > 0): 
                    ?>
                            <strong class="text-danger">Rp <?= number_format($sisaBayar, 0, ',', '.') ?></strong>
                    <?php 
                        else: 
                    ?>
                            <span class="text-success"><strong>Lunas</strong></span>
                    <?php 
                        endif;
                    }
                    ?>
                </td>
                <td>
                    <?php 
                    // Tampilkan total denda (keterlambatan + kerusakan)
                    $total_denda = $row['total_denda'] ?? 0;
                    $status_pembayaran_denda = $row['status_pembayaran_denda'] ?? 'belum_bayar';
                    
                    if($total_denda > 0): 
                    ?>
                        <strong class="text-danger">Rp <?= number_format($total_denda, 0, ',', '.') ?></strong>
                        <?php if(($row['denda_kerusakan'] ?? 0) > 0): ?>
                            <br><small class="text-muted">Kerusakan: Rp <?= number_format($row['denda_kerusakan'], 0, ',', '.') ?></small>
                        <?php endif; ?>
                        <br>
                        <?php if($status_pembayaran_denda == 'belum_bayar'): ?>
                            <span class="badge badge-danger">Belum Bayar</span>
                        <?php elseif($status_pembayaran_denda == 'menunggu_verifikasi'): ?>
                            <span class="badge badge-warning">Menunggu Verifikasi</span>
                        <?php else: ?>
                            <span class="badge badge-success">Lunas</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($_SESSION['role'] != 'peminjam' && $status_validasi == 'pending'): ?>
                        <form method="POST" action="index.php?page=peminjaman&action=approve" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui peminjaman ini?')">Setujui</button>
                        </form>
                        <form method="POST" action="index.php?page=peminjaman&action=reject" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                        </form>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] != 'peminjam' && $status_pengembalian == 'menunggu_validasi'): ?>
                        <button onclick="showReturnModal(<?= $row['id'] ?>)" class="btn btn-warning btn-sm">
                            <i class="fas fa-check-circle"></i> Validasi Pengembalian
                        </button>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] != 'peminjam' && ($row['sisa_bayar'] ?? $row['total_harga']) > 0 && $status_validasi != 'ditolak' && $status != 'dikembalikan'): ?>
                        <a href="index.php?page=transaksi&action=create&peminjaman_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-money-bill-wave"></i> Bayar
                        </a>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] == 'peminjam' && $status == 'dipinjam' && $status_validasi == 'disetujui'): ?>
                        <?php 
                        $sisaBayar = $row['sisa_bayar'] ?? $row['total_harga'];
                        if($sisaBayar > 0): 
                        ?>
                            <button type="button" class="btn btn-warning btn-sm" onclick="alert('Pembayaran belum lunas!\n\nSisa tagihan: Rp <?= number_format($sisaBayar, 0, ',', '.') ?>\n\nSilakan lunasi pembayaran ke petugas terlebih dahulu sebelum mengembalikan alat.')">
                                <i class="fas fa-exclamation-triangle"></i> Kembalikan (Belum Lunas)
                            </button>
                        <?php else: ?>
                            <form method="POST" action="index.php?page=peminjaman&action=returnByPeminjam" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Ajukan pengembalian alat ini?\n\nPetugas akan memvalidasi kondisi alat.')">
                                    <i class="fas fa-undo"></i> Ajukan Pengembalian
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] == 'peminjam' && $status_pengembalian == 'menunggu_validasi'): ?>
                        <span class="badge badge-warning">
                            <i class="fas fa-clock"></i> Menunggu Validasi Petugas
                        </span>
                    <?php endif; ?>
                    
                    <?php 
                    // Tombol upload bukti pembayaran denda untuk peminjam
                    $total_denda = $row['total_denda'] ?? 0;
                    $status_pembayaran_denda = $row['status_pembayaran_denda'] ?? 'belum_bayar';
                    
                    if($_SESSION['role'] == 'peminjam' && $total_denda > 0 && $status_pembayaran_denda == 'belum_bayar'): 
                    ?>
                        <button onclick="showUploadDendaModal(<?= $row['id'] ?>, <?= $total_denda ?>)" class="btn btn-warning btn-sm">
                            <i class="fas fa-upload"></i> Upload Bukti Bayar Denda
                        </button>
                    <?php endif; ?>
                    
                    <?php 
                    // Tombol verifikasi pembayaran denda untuk petugas
                    if($_SESSION['role'] != 'peminjam' && $total_denda > 0 && $status_pembayaran_denda == 'menunggu_verifikasi'): 
                    ?>
                        <button onclick="showVerifikasiDendaModal(<?= $row['id'] ?>, '<?= $row['bukti_pembayaran_denda'] ?>')" class="btn btn-info btn-sm">
                            <i class="fas fa-check"></i> Verifikasi Pembayaran Denda
                        </button>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="index.php?page=peminjaman&action=edit&id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="index.php?page=peminjaman&action=delete" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                        <?php if($status == 'dipinjam' && $status_validasi == 'disetujui'): ?>
                            <form method="POST" action="index.php?page=peminjaman&action=simulateReturn" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-info btn-sm" onclick="return confirm('Simulasi pengajuan pengembalian?')">
                                    <i class="fas fa-flask"></i> Test Ajukan Kembali
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="index.php?page=peminjaman&action=edit&id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="index.php?page=peminjaman&action=delete" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="returnModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeReturnModal()">&times;</span>
        <h2>Validasi Pengembalian Alat</h2>
        <form method="POST" action="index.php?page=peminjaman&action=return">
            <input type="hidden" name="id" id="return_id">
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Periksa kondisi alat yang dikembalikan oleh peminjam
            </div>
            
            <div class="form-group">
                <label>Kondisi Alat <span class="text-danger">*</span></label>
                <select name="kondisi" id="kondisi" required onchange="toggleDendaKerusakan()">
                    <option value="baik">Baik</option>
                    <option value="rusak">Rusak</option>
                    <option value="hilang">Hilang</option>
                </select>
            </div>
            
            <div class="form-group" id="dendaKerusakanGroup" style="display:none;">
                <label>Denda Kerusakan/Kehilangan <span class="text-danger">*</span></label>
                <input type="number" name="denda_kerusakan" id="denda_kerusakan" min="0" step="1000" placeholder="Masukkan nominal denda">
                <small class="text-muted">Denda akan dicatat terpisah dari sisa pembayaran. Peminjam harus membayar denda ini ke petugas.</small>
            </div>
            
            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Validasi Pengembalian</button>
        </form>
    </div>
</div>

<!-- Modal Upload Bukti Pembayaran Denda -->
<div id="uploadDendaModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeUploadDendaModal()">&times;</span>
        <h2>Upload Bukti Pembayaran Denda</h2>
        <form method="POST" action="index.php?page=peminjaman&action=uploadBuktiDenda" enctype="multipart/form-data">
            <input type="hidden" name="id" id="upload_denda_id">
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Total denda yang harus dibayar: <strong id="total_denda_display"></strong>
            </div>
            
            <div class="form-group">
                <label>Bukti Pembayaran (Foto/Screenshot) <span class="text-danger">*</span></label>
                <input type="file" name="bukti_denda" accept="image/*,.pdf" required>
                <small class="text-muted">Format: JPG, PNG, atau PDF. Maksimal 2MB</small>
            </div>
            
            <div class="form-group">
                <label>Catatan (Opsional)</label>
                <textarea name="catatan_denda" rows="3" placeholder="Tambahkan catatan jika diperlukan"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Upload Bukti Pembayaran</button>
        </form>
    </div>
</div>

<!-- Modal Verifikasi Pembayaran Denda -->
<div id="verifikasiDendaModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeVerifikasiDendaModal()">&times;</span>
        <h2>Verifikasi Pembayaran Denda</h2>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Periksa bukti pembayaran yang diupload peminjam
        </div>
        
        <div class="form-group">
            <label>Bukti Pembayaran:</label>
            <div id="bukti_preview" style="margin-top: 10px;">
                <!-- Preview akan dimuat via JavaScript -->
            </div>
        </div>
        
        <form method="POST" action="index.php?page=peminjaman&action=verifikasiDenda">
            <input type="hidden" name="id" id="verifikasi_denda_id">
            
            <div class="form-group">
                <label>Status Verifikasi <span class="text-danger">*</span></label>
                <select name="status_verifikasi" required>
                    <option value="terima">Terima - Pembayaran Valid</option>
                    <option value="tolak">Tolak - Pembayaran Tidak Valid</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan_verifikasi" rows="3" placeholder="Catatan verifikasi (opsional)"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Verifikasi</button>
        </form>
    </div>
</div>

<script>
function showReturnModal(id) {
    document.getElementById('return_id').value = id;
    document.getElementById('returnModal').style.display = 'block';
    // Reset form
    document.getElementById('kondisi').value = 'baik';
    document.getElementById('denda_kerusakan').value = '';
    toggleDendaKerusakan();
}

function closeReturnModal() {
    document.getElementById('returnModal').style.display = 'none';
}

function toggleDendaKerusakan() {
    const kondisi = document.getElementById('kondisi').value;
    const dendaGroup = document.getElementById('dendaKerusakanGroup');
    const dendaInput = document.getElementById('denda_kerusakan');
    
    if(kondisi === 'rusak' || kondisi === 'hilang') {
        dendaGroup.style.display = 'block';
        dendaInput.required = true;
    } else {
        dendaGroup.style.display = 'none';
        dendaInput.required = false;
        dendaInput.value = '';
    }
}

function showUploadDendaModal(id, totalDenda) {
    document.getElementById('upload_denda_id').value = id;
    document.getElementById('total_denda_display').textContent = 'Rp ' + totalDenda.toLocaleString('id-ID');
    document.getElementById('uploadDendaModal').style.display = 'block';
}

function closeUploadDendaModal() {
    document.getElementById('uploadDendaModal').style.display = 'none';
}

function showVerifikasiDendaModal(id, buktiFoto) {
    document.getElementById('verifikasi_denda_id').value = id;
    
    // Tampilkan preview bukti
    const buktiPreview = document.getElementById('bukti_preview');
    if(buktiFoto) {
        const ext = buktiFoto.split('.').pop().toLowerCase();
        if(ext === 'pdf') {
            buktiPreview.innerHTML = '<a href="uploads/bukti_denda/' + buktiFoto + '" target="_blank" class="btn btn-secondary"><i class="fas fa-file-pdf"></i> Lihat PDF</a>';
        } else {
            buktiPreview.innerHTML = '<img src="uploads/bukti_denda/' + buktiFoto + '" style="max-width: 100%; max-height: 400px;" alt="Bukti Pembayaran">';
        }
    }
    
    document.getElementById('verifikasiDendaModal').style.display = 'block';
}

function closeVerifikasiDendaModal() {
    document.getElementById('verifikasiDendaModal').style.display = 'none';
}

window.onclick = function(event) {
    const returnModal = document.getElementById('returnModal');
    const uploadModal = document.getElementById('uploadDendaModal');
    const verifikasiModal = document.getElementById('verifikasiDendaModal');
    
    if (event.target == returnModal) {
        returnModal.style.display = 'none';
    }
    if (event.target == uploadModal) {
        uploadModal.style.display = 'none';
    }
    if (event.target == verifikasiModal) {
        verifikasiModal.style.display = 'none';
    }
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
