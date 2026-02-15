<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-history"></i> Log Aktivitas</h1>
</div>

<?php 
$stats = $log->getStatistics();
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-list"></i></div>
        <div class="stat-details">
            <h3>Total Log</h3>
            <p class="stat-number"><?= number_format($stats['total_logs']) ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-details">
            <h3>Total User Aktif</h3>
            <p class="stat-number"><?= $stats['total_users'] ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar"></i></div>
        <div class="stat-details">
            <h3>Log Tertua</h3>
            <p class="stat-number"><?= date('d/m/Y', strtotime($stats['oldest_log'])) ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-details">
            <h3>Log Terbaru</h3>
            <p class="stat-number"><?= date('d/m/Y', strtotime($stats['newest_log'])) ?></p>
        </div>
    </div>
</div>

<div class="filter-section">
    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="log">
        
        <div class="form-group">
            <label>User</label>
            <select name="user_id">
                <option value="">Semua User</option>
                <?php while($row = $users->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?= $row['id'] ?>" <?= (isset($_GET['user_id']) && $_GET['user_id'] == $row['id']) ? 'selected' : '' ?>>
                        <?= $row['nama'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Aktivitas</label>
            <select name="aktivitas">
                <option value="">Semua Aktivitas</option>
                <option value="LOGIN" <?= (isset($_GET['aktivitas']) && $_GET['aktivitas'] == 'LOGIN') ? 'selected' : '' ?>>Login</option>
                <option value="LOGOUT" <?= (isset($_GET['aktivitas']) && $_GET['aktivitas'] == 'LOGOUT') ? 'selected' : '' ?>>Logout</option>
                <option value="CREATE" <?= (isset($_GET['aktivitas']) && $_GET['aktivitas'] == 'CREATE') ? 'selected' : '' ?>>Create</option>
                <option value="UPDATE" <?= (isset($_GET['aktivitas']) && $_GET['aktivitas'] == 'UPDATE') ? 'selected' : '' ?>>Update</option>
                <option value="DELETE" <?= (isset($_GET['aktivitas']) && $_GET['aktivitas'] == 'DELETE') ? 'selected' : '' ?>>Delete</option>
                <option value="VIEW" <?= (isset($_GET['aktivitas']) && $_GET['aktivitas'] == 'VIEW') ? 'selected' : '' ?>>View</option>
                <option value="PRINT" <?= (isset($_GET['aktivitas']) && $_GET['aktivitas'] == 'PRINT') ? 'selected' : '' ?>>Print</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Tanggal Dari</label>
            <input type="date" name="tanggal_dari" value="<?= $_GET['tanggal_dari'] ?? date('Y-m-d', strtotime('-30 days')) ?>">
        </div>
        
        <div class="form-group">
            <label>Tanggal Sampai</label>
            <input type="date" name="tanggal_sampai" value="<?= $_GET['tanggal_sampai'] ?? date('Y-m-d') ?>">
        </div>
        
        <div class="form-group">
            <label>Limit</label>
            <select name="limit">
                <option value="50" <?= (isset($_GET['limit']) && $_GET['limit'] == '50') ? 'selected' : '' ?>>50</option>
                <option value="100" <?= (isset($_GET['limit']) && $_GET['limit'] == '100') ? 'selected' : 'selected' ?>>100</option>
                <option value="200" <?= (isset($_GET['limit']) && $_GET['limit'] == '200') ? 'selected' : '' ?>>200</option>
                <option value="500" <?= (isset($_GET['limit']) && $_GET['limit'] == '500') ? 'selected' : '' ?>>500</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i> Filter
        </button>
        
        <button type="button" class="btn btn-danger" onclick="showClearModal()">
            <i class="fas fa-trash"></i> Hapus Log Lama
        </button>
    </form>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Waktu</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Deskripsi</th>
                <th>Tabel</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $logs->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= date('d/m/Y H:i:s', strtotime($row['created_at'])) ?></td>
                <td><?= $row['nama_user'] ?></td>
                <td>
                    <span class="badge badge-<?= strtolower($row['aktivitas']) ?>">
                        <?= $row['aktivitas'] ?>
                    </span>
                </td>
                <td><?= $row['deskripsi'] ?></td>
                <td><?= $row['tabel_terkait'] ?? '-' ?></td>
                <td><?= $row['ip_address'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal Clear Logs -->
<div id="clearModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeClearModal()">&times;</span>
        <h2><i class="fas fa-exclamation-triangle"></i> Hapus Log Lama</h2>
        <p>Hapus semua log aktivitas sebelum tanggal yang dipilih.</p>
        <form method="POST" action="index.php?page=log&action=clear">
            <div class="form-group">
                <label>Hapus Log Sebelum Tanggal</label>
                <input type="date" name="tanggal" value="<?= date('Y-m-d', strtotime('-90 days')) ?>" required>
            </div>
            
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <strong>Peringatan:</strong> Aksi ini tidak dapat dibatalkan!
            </div>
            
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus log lama?')">
                <i class="fas fa-trash"></i> Hapus Log
            </button>
        </form>
    </div>
</div>

<script>
function showClearModal() {
    document.getElementById('clearModal').style.display = 'block';
}

function closeClearModal() {
    document.getElementById('clearModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('clearModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
