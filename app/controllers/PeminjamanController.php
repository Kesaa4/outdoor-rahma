<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Peminjaman.php';
require_once __DIR__ . '/../models/Alat.php';
require_once __DIR__ . '/../models/LogAktivitas.php';

class PeminjamanController {
    private $db;
    private $peminjaman;
    private $alat;
    private $log;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->peminjaman = new Peminjaman($this->db);
        $this->alat = new Alat($this->db);
        $this->log = new LogAktivitas($this->db);
    }

    public function index() {
        if($_SESSION['role'] == 'peminjam') {
            $peminjaman = $this->peminjaman->getByUser($_SESSION['user_id']);
        } else {
            $status = $_GET['status'] ?? null;
            $peminjaman = $this->peminjaman->getAll($status);
        }

        include __DIR__ . '/../views/peminjaman/index.php';
    }

    public function edit() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_GET['id'] ?? null;

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $alat_id = $_POST['alat_id'];
            $jumlah = $_POST['jumlah'];
            $tanggal_pinjam = $_POST['tanggal_pinjam'];
            $tanggal_kembali = $_POST['tanggal_kembali'];
            $keperluan = $_POST['keperluan'];

            $alatData = $this->alat->getById($alat_id);
            
            $date1 = new DateTime($tanggal_pinjam);
            $date2 = new DateTime($tanggal_kembali);
            $hari = $date2->diff($date1)->days;
            $total_harga = $hari * $alatData['harga_per_hari'] * $jumlah;

            $data = [
                'id' => $id,
                'alat_id' => $alat_id,
                'jumlah' => $jumlah,
                'tanggal_pinjam' => $tanggal_pinjam,
                'tanggal_kembali' => $tanggal_kembali,
                'total_harga' => $total_harga,
                'keperluan' => $keperluan
            ];

            if($this->peminjaman->update($data)) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Mengupdate data peminjaman ID: {$id}",
                    'peminjaman',
                    $id
                );
                $_SESSION['success'] = "Data peminjaman berhasil diupdate!";
            } else {
                $_SESSION['error'] = "Gagal mengupdate data peminjaman!";
            }

            header("Location: index.php?page=peminjaman");
            exit();
        }

        $peminjamanData = $this->peminjaman->getById($id);
        $alat = $this->alat->getAll();
        
        include __DIR__ . '/../views/peminjaman/edit.php';
    }

    public function delete() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;

        if($id && $this->peminjaman->delete($id)) {
            $this->log->create(
                $_SESSION['user_id'],
                'DELETE',
                "Menghapus data peminjaman ID: {$id}",
                'peminjaman',
                $id
            );
            $_SESSION['success'] = "Data peminjaman berhasil dihapus!";
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }

    public function simulateReturn() {
        if($_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;

        if($id) {
            // Update status_pengembalian menjadi "menunggu_validasi" (simulasi pengajuan dari peminjam)
            $query = "UPDATE peminjaman 
                      SET status_pengembalian = 'menunggu_validasi',
                          tanggal_pengajuan_kembali = NOW()
                      WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id);
            
            if($stmt->execute()) {
                $_SESSION['success'] = "Status berhasil diubah menjadi 'menunggu_validasi'. Sekarang tombol validasi akan muncul!";
            } else {
                $_SESSION['error'] = "Gagal mengubah status!";
            }
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }

    public function returnByPeminjam() {
        if($_SESSION['role'] != 'peminjam') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;

        if($id) {
            $peminjamanData = $this->peminjaman->getById($id);
            
            if($peminjamanData['user_id'] != $_SESSION['user_id']) {
                $_SESSION['error'] = "Akses ditolak!";
                header("Location: index.php?page=peminjaman");
                exit();
            }

            // VALIDASI: Cek apakah pembayaran sudah lunas
            $sisaBayar = $peminjamanData['sisa_bayar'] ?? $peminjamanData['total_harga'];
            if($sisaBayar > 0) {
                $_SESSION['error'] = "Pembayaran belum lunas! Sisa tagihan: Rp " . number_format($sisaBayar, 0, ',', '.') . ". Silakan lunasi pembayaran ke petugas terlebih dahulu sebelum mengembalikan alat.";
                header("Location: index.php?page=peminjaman");
                exit();
            }

            // Update status_pengembalian menjadi "menunggu_validasi"
            $query = "UPDATE peminjaman 
                      SET status_pengembalian = 'menunggu_validasi',
                          tanggal_pengajuan_kembali = NOW()
                      WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id);
            
            if($stmt->execute()) {
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Mengajukan pengembalian alat: {$peminjamanData['nama_alat']}",
                    'peminjaman',
                    $id
                );

                // Buat notifikasi untuk admin/petugas
                require_once __DIR__ . '/../models/Notifikasi.php';
                $notifikasiModel = new Notifikasi($this->db);
                
                // Kirim notifikasi ke semua admin dan petugas
                $queryUsers = "SELECT id FROM users WHERE role IN ('admin', 'petugas')";
                $stmtUsers = $this->db->prepare($queryUsers);
                $stmtUsers->execute();
                
                while($user = $stmtUsers->fetch(PDO::FETCH_ASSOC)) {
                    $notifikasiModel->create(
                        $user['id'],
                        'Pengajuan Pengembalian Alat',
                        "Peminjam {$peminjamanData['nama_peminjam']} mengajukan pengembalian alat {$peminjamanData['nama_alat']}. Silakan validasi kondisi alat.",
                        'warning',
                        'index.php?page=peminjaman'
                    );
                }

                $_SESSION['success'] = "Pengajuan pengembalian berhasil! Silakan tunggu petugas memvalidasi kondisi alat.";
            }
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }

    public function uploadBuktiDenda() {
        if($_SESSION['role'] != 'peminjam') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;
        $catatan = $_POST['catatan_denda'] ?? null;

        if($id && isset($_FILES['bukti_denda'])) {
            $peminjamanData = $this->peminjaman->getById($id);
            
            // Validasi: hanya peminjam yang bersangkutan
            if($peminjamanData['user_id'] != $_SESSION['user_id']) {
                $_SESSION['error'] = "Akses ditolak!";
                header("Location: index.php?page=peminjaman");
                exit();
            }

            // Validasi: harus ada denda
            if(($peminjamanData['total_denda'] ?? 0) <= 0) {
                $_SESSION['error'] = "Tidak ada denda yang harus dibayar!";
                header("Location: index.php?page=peminjaman");
                exit();
            }

            // Upload file
            $file = $_FILES['bukti_denda'];
            $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
            $filename = $file['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if(!in_array($ext, $allowed)) {
                $_SESSION['error'] = "Format file tidak valid! Gunakan JPG, PNG, atau PDF.";
                header("Location: index.php?page=peminjaman");
                exit();
            }

            if($file['size'] > 2097152) { // 2MB
                $_SESSION['error'] = "Ukuran file terlalu besar! Maksimal 2MB.";
                header("Location: index.php?page=peminjaman");
                exit();
            }

            // Generate nama file unik
            $newFilename = 'denda_' . $id . '_' . time() . '.' . $ext;
            $uploadPath = __DIR__ . '/../../public/uploads/bukti_denda/' . $newFilename;

            if(move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Update database
                $query = "UPDATE peminjaman 
                          SET status_pembayaran_denda = 'menunggu_verifikasi',
                              bukti_pembayaran_denda = :bukti,
                              tanggal_upload_bukti_denda = NOW()
                          WHERE id = :id";
                
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(":bukti", $newFilename);
                $stmt->bindParam(":id", $id);
                
                if($stmt->execute()) {
                    $this->log->create(
                        $_SESSION['user_id'],
                        'UPDATE',
                        "Upload bukti pembayaran denda ID: {$id}",
                        'peminjaman',
                        $id
                    );

                    // Notifikasi ke admin/petugas
                    require_once __DIR__ . '/../models/Notifikasi.php';
                    $notifikasiModel = new Notifikasi($this->db);
                    
                    $queryUsers = "SELECT id FROM users WHERE role IN ('admin', 'petugas')";
                    $stmtUsers = $this->db->prepare($queryUsers);
                    $stmtUsers->execute();
                    
                    while($user = $stmtUsers->fetch(PDO::FETCH_ASSOC)) {
                        $notifikasiModel->create(
                            $user['id'],
                            'Bukti Pembayaran Denda Diupload',
                            "Peminjam {$peminjamanData['nama_peminjam']} telah mengupload bukti pembayaran denda. Silakan verifikasi.",
                            'info',
                            'index.php?page=peminjaman'
                        );
                    }

                    $_SESSION['success'] = "Bukti pembayaran denda berhasil diupload! Silakan tunggu verifikasi dari petugas.";
                } else {
                    $_SESSION['error'] = "Gagal menyimpan data!";
                }
            } else {
                $_SESSION['error'] = "Gagal mengupload file!";
            }
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }

    public function verifikasiDenda() {
        if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;
        $status_verifikasi = $_POST['status_verifikasi'] ?? null;
        $catatan = $_POST['catatan_verifikasi'] ?? null;

        if($id && $status_verifikasi) {
            $peminjamanData = $this->peminjaman->getById($id);
            
            if($status_verifikasi == 'terima') {
                // Terima pembayaran
                $query = "UPDATE peminjaman 
                          SET status_pembayaran_denda = 'lunas',
                              denda_verified_by = :verified_by,
                              denda_verified_at = NOW()
                          WHERE id = :id";
                
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(":verified_by", $_SESSION['user_id']);
                $stmt->bindParam(":id", $id);
                
                if($stmt->execute()) {
                    // Catat transaksi pembayaran denda
                    require_once __DIR__ . '/../models/Transaksi.php';
                    $transaksiModel = new Transaksi($this->db);
                    
                    $total_denda = floatval($peminjamanData['total_denda'] ?? 0);
                    
                    if($total_denda > 0) {
                        $dataTransaksi = [
                            'peminjaman_id' => $id,
                            'jumlah_bayar' => $total_denda,
                            'metode_pembayaran' => 'transfer', // Karena upload bukti
                            'status_pembayaran' => 'lunas',
                            'diproses_oleh' => $_SESSION['user_id'],
                            'catatan' => 'Pembayaran denda (keterlambatan + kerusakan)'
                        ];
                        
                        $transaksiModel->create($dataTransaksi);
                    }
                    
                    $this->log->create(
                        $_SESSION['user_id'],
                        'UPDATE',
                        "Memverifikasi pembayaran denda ID: {$id} - Diterima - Rp " . number_format($total_denda, 0, ',', '.'),
                        'peminjaman',
                        $id
                    );

                    // Notifikasi ke peminjam
                    require_once __DIR__ . '/../models/Notifikasi.php';
                    $notifikasiModel = new Notifikasi($this->db);
                    $notifikasiModel->create(
                        $peminjamanData['user_id'],
                        'Pembayaran Denda Diverifikasi',
                        "Pembayaran denda Anda sebesar Rp " . number_format($total_denda, 0, ',', '.') . " telah diverifikasi dan diterima. Terima kasih.",
                        'success',
                        'index.php?page=peminjaman'
                    );

                    $_SESSION['success'] = "Pembayaran denda berhasil diverifikasi dan tercatat di riwayat transaksi!";
                }
            } else {
                // Tolak pembayaran
                $query = "UPDATE peminjaman 
                          SET status_pembayaran_denda = 'belum_bayar',
                              bukti_pembayaran_denda = NULL,
                              tanggal_upload_bukti_denda = NULL
                          WHERE id = :id";
                
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(":id", $id);
                
                if($stmt->execute()) {
                    $this->log->create(
                        $_SESSION['user_id'],
                        'UPDATE',
                        "Menolak pembayaran denda ID: {$id} - {$catatan}",
                        'peminjaman',
                        $id
                    );

                    // Notifikasi ke peminjam
                    require_once __DIR__ . '/../models/Notifikasi.php';
                    $notifikasiModel = new Notifikasi($this->db);
                    $notifikasiModel->create(
                        $peminjamanData['user_id'],
                        'Pembayaran Denda Ditolak',
                        "Pembayaran denda Anda ditolak. Alasan: {$catatan}. Silakan upload ulang bukti pembayaran yang valid.",
                        'danger',
                        'index.php?page=peminjaman'
                    );

                    $_SESSION['success'] = "Pembayaran denda ditolak. Peminjam harus upload ulang bukti.";
                }
            }
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $alat_id = $_POST['alat_id'];
            $jumlah = $_POST['jumlah'];
            $tanggal_pinjam = $_POST['tanggal_pinjam'];
            $tanggal_kembali = $_POST['tanggal_kembali'];
            $keperluan = $_POST['keperluan'];

            $alatData = $this->alat->getById($alat_id);
            
            // Validasi stok
            if($alatData['stok'] < $jumlah) {
                $_SESSION['error'] = "Stok tidak mencukupi! Stok tersedia: " . $alatData['stok'];
                header("Location: index.php?page=alat&action=detail&id=" . $alat_id);
                exit();
            }

            // Hitung total harga
            $date1 = new DateTime($tanggal_pinjam);
            $date2 = new DateTime($tanggal_kembali);
            $hari = $date2->diff($date1)->days;
            
            if($hari <= 0) {
                $_SESSION['error'] = "Tanggal kembali harus lebih dari tanggal pinjam!";
                header("Location: index.php?page=peminjaman&action=create&alat_id=" . $alat_id);
                exit();
            }
            
            $total_harga = $hari * $alatData['harga_per_hari'] * $jumlah;

            $data = [
                'user_id' => $_SESSION['user_id'],
                'alat_id' => $alat_id,
                'jumlah' => $jumlah,
                'tanggal_pinjam' => $tanggal_pinjam,
                'tanggal_kembali' => $tanggal_kembali,
                'total_harga' => $total_harga,
                'keperluan' => $keperluan
            ];

            if($this->peminjaman->create($data)) {
                // STOK BERKURANG SAAT PENGAJUAN (BUKAN SAAT DISETUJUI)
                $this->alat->updateStok($alat_id, $jumlah, 'kurang');
                
                // Buat notifikasi untuk peminjam
                require_once __DIR__ . '/../models/Notifikasi.php';
                $notifikasiModel = new Notifikasi($this->db);
                $notifikasiModel->create(
                    $_SESSION['user_id'],
                    'Peminjaman Berhasil Diajukan',
                    "Peminjaman alat {$alatData['nama_alat']} berhasil diajukan. Total biaya: Rp " . number_format($total_harga, 0, ',', '.') . ". Silakan lakukan pembayaran ke petugas untuk memproses peminjaman Anda.",
                    'warning',
                    'index.php?page=peminjaman'
                );
                
                $this->log->create(
                    $_SESSION['user_id'],
                    'CREATE',
                    "Mengajukan peminjaman alat: {$alatData['nama_alat']} ({$jumlah} unit) - Total: Rp " . number_format($total_harga, 0, ',', '.'),
                    'peminjaman',
                    null
                );

                $_SESSION['success'] = "Peminjaman berhasil diajukan! Total biaya: Rp " . number_format($total_harga, 0, ',', '.') . ". Silakan lakukan pembayaran ke petugas.";
            } else {
                $_SESSION['error'] = "Gagal mengajukan peminjaman!";
            }

            header("Location: index.php?page=peminjaman");
            exit();
        }

        $alat_id = $_GET['alat_id'] ?? null;
        $alat = $alat_id ? $this->alat->getById($alat_id) : null;
        
        include __DIR__ . '/../views/peminjaman/form.php';
    }

    public function approve() {
        if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;
        $catatan = $_POST['catatan'] ?? null;

        if($id) {
            $peminjamanData = $this->peminjaman->getById($id);
            
            if($this->peminjaman->approve($id, $_SESSION['user_id'], $catatan)) {
                // CATATAN: Stok TIDAK dikurangi di sini karena sudah dikurangi saat pengajuan
                
                // Buat notifikasi untuk peminjam
                require_once __DIR__ . '/../models/Notifikasi.php';
                $notifikasiModel = new Notifikasi($this->db);
                $notifikasiModel->create(
                    $peminjamanData['user_id'],
                    'Peminjaman Disetujui',
                    "Peminjaman alat {$peminjamanData['nama_alat']} telah disetujui. Anda dapat mengambil alat sesuai jadwal yang telah ditentukan.",
                    'success',
                    'index.php?page=peminjaman'
                );
                
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Menyetujui peminjaman ID: {$id} - {$peminjamanData['nama_alat']}",
                    'peminjaman',
                    $id
                );

                $_SESSION['success'] = "Peminjaman berhasil disetujui!";
            }
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }

    public function reject() {
        if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;
        $catatan = $_POST['catatan'] ?? 'Peminjaman ditolak';

        if($id) {
            $peminjamanData = $this->peminjaman->getById($id);
            
            if($this->peminjaman->reject($id, $_SESSION['user_id'], $catatan)) {
                // Stok sudah dikembalikan di model
                
                // Buat notifikasi untuk peminjam
                require_once __DIR__ . '/../models/Notifikasi.php';
                $notifikasiModel = new Notifikasi($this->db);
                $notifikasiModel->create(
                    $peminjamanData['user_id'],
                    'Peminjaman Ditolak',
                    "Peminjaman alat {$peminjamanData['nama_alat']} ditolak. Alasan: {$catatan}. Stok telah dikembalikan.",
                    'danger',
                    'index.php?page=peminjaman'
                );
                
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Menolak peminjaman ID: {$id} - {$peminjamanData['nama_alat']} (Stok dikembalikan)",
                    'peminjaman',
                    $id
                );

                $_SESSION['success'] = "Peminjaman ditolak dan stok dikembalikan!";
            }
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }

    public function returnItem() {
        if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: index.php?page=dashboard");
            exit();
        }

        $id = $_POST['id'] ?? null;
        $kondisi = $_POST['kondisi'] ?? 'baik';
        $catatan = $_POST['catatan'] ?? null;
        $denda_kerusakan = floatval($_POST['denda_kerusakan'] ?? 0);

        if($id) {
            $peminjamanData = $this->peminjaman->getById($id);
            
            // Validasi: hanya bisa memproses yang status_pengembalian-nya "menunggu_validasi"
            if(($peminjamanData['status_pengembalian'] ?? 'belum_ajukan') != 'menunggu_validasi') {
                $_SESSION['error'] = "Peminjaman ini belum diajukan untuk pengembalian!";
                header("Location: index.php?page=peminjaman");
                exit();
            }
            
            if($this->peminjaman->returnItem($id, $_SESSION['user_id'], $kondisi, $catatan, $denda_kerusakan)) {
                if($kondisi != 'hilang') {
                    $this->alat->updateStok($peminjamanData['alat_id'], $peminjamanData['jumlah'], 'tambah');
                }

                // Buat notifikasi untuk peminjam
                require_once __DIR__ . '/../models/Notifikasi.php';
                $notifikasiModel = new Notifikasi($this->db);
                
                $pesanNotif = "Pengembalian alat {$peminjamanData['nama_alat']} telah divalidasi. Kondisi: {$kondisi}.";
                if($denda_kerusakan > 0) {
                    $pesanNotif .= " Denda kerusakan: Rp " . number_format($denda_kerusakan, 0, ',', '.') . ". Silakan bayar denda ke petugas.";
                }
                
                $notifikasiModel->create(
                    $peminjamanData['user_id'],
                    'Pengembalian Divalidasi',
                    $pesanNotif,
                    $denda_kerusakan > 0 ? 'warning' : 'success',
                    'index.php?page=peminjaman'
                );

                $dendaInfo = $denda_kerusakan > 0 ? " - Denda kerusakan: Rp " . number_format($denda_kerusakan, 0, ',', '.') : "";
                $this->log->create(
                    $_SESSION['user_id'],
                    'UPDATE',
                    "Memvalidasi pengembalian ID: {$id} - Kondisi: {$kondisi}{$dendaInfo}",
                    'peminjaman',
                    $id
                );

                $successMsg = "Pengembalian berhasil divalidasi!";
                if($denda_kerusakan > 0) {
                    $successMsg .= " Denda kerusakan Rp " . number_format($denda_kerusakan, 0, ',', '.') . " tercatat. Peminjam harus membayar denda ini secara terpisah.";
                }
                $_SESSION['success'] = $successMsg;
            }
        }

        header("Location: index.php?page=peminjaman");
        exit();
    }
}
