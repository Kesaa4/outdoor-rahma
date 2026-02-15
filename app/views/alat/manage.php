<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1>Manajemen Alat</h1>
    <a href="index.php?page=alat&action=create" class="btn btn-primary">Tambah Alat</a>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga/Hari</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $alat->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama_alat'] ?></td>
                <td><?= $row['nama_kategori'] ?></td>
                <td><?= $row['stok'] ?></td>
                <td>Rp <?= number_format($row['harga_per_hari'], 0, ',', '.') ?></td>
                <td>
                    <a href="index.php?page=alat&action=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="index.php?page=alat&action=delete" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus alat ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
