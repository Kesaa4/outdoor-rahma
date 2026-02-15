<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Alat Outdoor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
        }
        .info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .total {
            font-weight: bold;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMINJAMAN ALAT OUTDOOR</h2>
        <p>Periode: <?= date('d/m/Y', strtotime($tanggal_dari)) ?> s/d <?= date('d/m/Y', strtotime($tanggal_sampai)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Kondisi</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $total_pendapatan = 0;
            while($row = $laporan->fetch(PDO::FETCH_ASSOC)): 
                $total_pendapatan += $row['total_harga'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_peminjam'] ?></td>
                <td><?= $row['nama_alat'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td><?= ucfirst($row['status']) ?></td>
                <td><?= $row['kondisi_kembali'] ? ucfirst($row['kondisi_kembali']) : '-' ?></td>
                <td><?= $row['catatan_kembali'] ?? '-' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="total">Total Pendapatan:</td>
                <td colspan="4"><strong>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px;">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
        <p>Petugas: <?= $_SESSION['nama'] ?></p>
    </div>

    <button onclick="window.print()" class="no-print" style="padding: 10px 20px; background: #3498db; color: white; border: none; cursor: pointer; border-radius: 4px;">
        Cetak Laporan
    </button>
</body>
</html>
