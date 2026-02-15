<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <h1><?= isset($userData) ? 'Edit User' : 'Tambah User' ?></h1>
    <a href="index.php?page=user" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-container">
    <form method="POST" class="form-card">
        <?php if(isset($userData)): ?>
            <input type="hidden" name="id" value="<?= $userData['id'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $userData['nama'] ?? '' ?>" required>
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= $userData['email'] ?? '' ?>" required>
        </div>
        
        <div class="form-group">
            <label>Password <?= isset($userData) ? '(Kosongkan jika tidak diubah)' : '' ?></label>
            <input type="password" name="password" <?= !isset($userData) ? 'required' : '' ?>>
        </div>
        
        <div class="form-group">
            <label>Role</label>
            <select name="role" required>
                <option value="admin" <?= (isset($userData) && $userData['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                <option value="petugas" <?= (isset($userData) && $userData['role'] == 'petugas') ? 'selected' : '' ?>>Petugas</option>
                <option value="peminjam" <?= (isset($userData) && $userData['role'] == 'peminjam') ? 'selected' : '' ?>>Peminjam</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
