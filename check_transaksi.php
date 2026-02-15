<?php
// File untuk debugging - cek data transaksi
require_once 'app/config/Database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h2>Debug Transaksi</h2>";

// Cek semua transaksi
$query = "SELECT * FROM transaksi ORDER BY tanggal_bayar DESC LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute();

echo "<h3>Data Transaksi (10 terakhir):</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Peminjaman ID</th><th>Jumlah Bayar</th><th>Metode</th><th>Status</th><th>Tanggal</th><th>Diproses Oleh</th></tr>";

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['peminjaman_id'] . "</td>";
    echo "<td>Rp " . number_format($row['jumlah_bayar'], 0, ',', '.') . "</td>";
    echo "<td>" . $row['metode_pembayaran'] . "</td>";
    echo "<td>" . $row['status_pembayaran'] . "</td>";
    echo "<td>" . $row['tanggal_bayar'] . "</td>";
    echo "<td>" . $row['diproses_oleh'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Cek dengan JOIN
echo "<h3>Data Transaksi dengan JOIN:</h3>";
$query2 = "SELECT t.*, 
                  p.id as peminjaman_id, 
                  u.nama as nama_peminjam, 
                  a.nama_alat,
                  pt.nama as nama_petugas
           FROM transaksi t
           INNER JOIN peminjaman p ON t.peminjaman_id = p.id
           INNER JOIN users u ON p.user_id = u.id
           INNER JOIN alat a ON p.alat_id = a.id
           LEFT JOIN users pt ON t.diproses_oleh = pt.id
           ORDER BY t.tanggal_bayar DESC LIMIT 10";

$stmt2 = $db->prepare($query2);
$stmt2->execute();

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Peminjam</th><th>Alat</th><th>Jumlah</th><th>Petugas</th><th>Tanggal</th></tr>";

while($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['nama_peminjam'] . "</td>";
    echo "<td>" . $row['nama_alat'] . "</td>";
    echo "<td>Rp " . number_format($row['jumlah_bayar'], 0, ',', '.') . "</td>";
    echo "<td>" . $row['nama_petugas'] . "</td>";
    echo "<td>" . $row['tanggal_bayar'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<p><a href='index.php?page=transaksi'>Kembali ke Riwayat Transaksi</a></p>";
