<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1>Manajemen User</h1>
    <a href="index.php?page=user&action=create" class="btn btn-primary">Tambah User</a>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Last Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $users->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><span class="badge"><?= ucfirst($row['role']) ?></span></td>
                <td><?= $row['last_login'] ? date('d/m/Y H:i', strtotime($row['last_login'])) : '-' ?></td>
                <td>
                    <a href="index.php?page=user&action=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <?php if($row['id'] != $_SESSION['user_id']): ?>
                    <form method="POST" action="index.php?page=user&action=delete" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">Hapus</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
