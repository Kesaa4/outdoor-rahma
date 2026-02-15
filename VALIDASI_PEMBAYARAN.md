# Validasi Pembayaran Sebelum Pengembalian

## 🎯 Fitur Baru

### Validasi Pembayaran Lunas
Peminjam **TIDAK BISA** mengembalikan alat jika pembayaran belum lunas.

## 📋 Implementasi

### 1. Validasi di Controller (Server-Side)

**File: `app/controllers/PeminjamanController.php`**

```php
public function returnByPeminjam() {
    // Ambil data peminjaman
    $peminjamanData = $this->peminjaman->getById($id);
    
    // VALIDASI: Cek apakah pembayaran sudah lunas
    if($peminjamanData['sisa_bayar'] > 0) {
        $_SESSION['error'] = "Pembayaran belum lunas! 
                              Sisa tagihan: Rp XXX. 
                              Silakan lunasi pembayaran ke petugas 
                              terlebih dahulu sebelum mengembalikan alat.";
        header("Location: index.php?page=peminjaman");
        exit();
    }
    
    // Jika lunas, proses pengembalian
    // ...
}
```

### 2. Validasi di View (Client-Side)

**File: `app/views/peminjaman/index.php`**

```php
<?php if($_SESSION['role'] == 'peminjam' && $row['status'] == 'dipinjam'): ?>
    <?php if($row['sisa_bayar'] > 0): ?>
        <!-- Tombol DISABLED jika belum lunas -->
        <button type="button" class="btn btn-warning btn-sm" 
                onclick="alert('Pembayaran belum lunas!\n\n
                               Sisa tagihan: Rp XXX\n\n
                               Silakan lunasi pembayaran ke petugas 
                               terlebih dahulu.')">
            <i class="fas fa-exclamation-triangle"></i> 
            Kembalikan (Belum Lunas)
        </button>
    <?php else: ?>
        <!-- Tombol AKTIF jika sudah lunas -->
        <form method="POST" action="...returnByPeminjam">
            <button type="submit" class="btn btn-success btn-sm">
                <i class="fas fa-check-circle"></i> 
                Kembalikan
            </button>
        </form>
    <?php endif; ?>
<?php endif; ?>
```

### 3. Tampilan Status Pembayaran

**Kolom Tambahan di Tabel:**
- **Status Pembayaran**: Belum Bayar / DP / Lunas
- **Sisa Bayar**: Jumlah yang harus dibayar

```
┌─────────────────────────────────────────────────────┐
│ Status Pembayaran │ Sisa Bayar    │ Aksi           │
├───────────────────┼───────────────┼────────────────┤
│ 🔴 Belum Bayar    │ Rp 300.000    │ ⚠️ Belum Lunas │
│ 🟡 DP             │ Rp 150.000    │ ⚠️ Belum Lunas │
│ 🟢 Lunas          │ Lunas         │ ✅ Kembalikan  │
└─────────────────────────────────────────────────────┘
```

## 🔄 Alur Lengkap

### Skenario 1: Pembayaran Belum Lunas

```
1. Peminjam ajukan peminjaman
   - Total: Rp 300.000
   - Status Pembayaran: Belum Bayar
   - Sisa Bayar: Rp 300.000
   ↓
2. Admin setujui peminjaman
   ↓
3. Peminjam bayar DP Rp 150.000
   - Status Pembayaran: DP
   - Sisa Bayar: Rp 150.000
   ↓
4. Peminjam coba kembalikan alat
   ↓
5. ❌ DITOLAK!
   Alert: "Pembayaran belum lunas!
           Sisa tagihan: Rp 150.000
           Silakan lunasi ke petugas"
   ↓
6. Peminjam bayar sisa Rp 150.000
   - Status Pembayaran: Lunas
   - Sisa Bayar: Rp 0
   ↓
7. Peminjam kembalikan alat
   ↓
8. ✅ BERHASIL!
```

### Skenario 2: Pembayaran Lunas

```
1. Peminjam ajukan peminjaman
   - Total: Rp 300.000
   ↓
2. Admin setujui
   ↓
3. Peminjam bayar LUNAS Rp 300.000
   - Status Pembayaran: Lunas
   - Sisa Bayar: Rp 0
   ↓
4. Peminjam kembalikan alat
   ↓
5. ✅ BERHASIL!
```

### Skenario 3: Ada Denda

```
1. Peminjam terlambat 2 hari
   - Denda: Rp 20.000 (Rp 10.000/hari)
   ↓
2. Sistem hitung total tagihan
   - Total Harga: Rp 300.000
   - Denda: Rp 20.000
   - Total Tagihan: Rp 320.000
   - Sudah Bayar: Rp 300.000
   - Sisa Bayar: Rp 20.000
   ↓
3. Peminjam coba kembalikan
   ↓
4. ❌ DITOLAK!
   Alert: "Pembayaran belum lunas!
           Sisa tagihan: Rp 20.000 (termasuk denda)
           Silakan lunasi ke petugas"
   ↓
5. Peminjam bayar denda Rp 20.000
   ↓
6. Peminjam kembalikan alat
   ↓
7. ✅ BERHASIL!
```

## 🎨 Tampilan UI

### Tombol Belum Lunas (Disabled)
```
┌──────────────────────────────────────┐
│ ⚠️ Kembalikan (Belum Lunas)         │
│ [Tombol kuning, tidak bisa diklik]  │
└──────────────────────────────────────┘
```

**Onclick:**
```
╔════════════════════════════════════╗
║  ⚠️ Pembayaran Belum Lunas!        ║
║                                    ║
║  Sisa tagihan: Rp 150.000         ║
║                                    ║
║  Silakan lunasi pembayaran ke     ║
║  petugas terlebih dahulu sebelum  ║
║  mengembalikan alat.              ║
║                                    ║
║           [OK]                     ║
╚════════════════════════════════════╝
```

### Tombol Lunas (Aktif)
```
┌──────────────────────────────────────┐
│ ✅ Kembalikan                        │
│ [Tombol hijau, bisa diklik]         │
└──────────────────────────────────────┘
```

**Onclick:**
```
╔════════════════════════════════════╗
║  Kembalikan alat ini?              ║
║                                    ║
║  Pastikan alat dalam kondisi baik. ║
║                                    ║
║      [Batal]    [Ya, Kembalikan]  ║
╚════════════════════════════════════╝
```

## 📊 Status Pembayaran

### Badge Colors

| Status | Badge | Warna | Keterangan |
|--------|-------|-------|------------|
| Belum Bayar | 🔴 | Merah | Belum ada pembayaran |
| DP | 🟡 | Kuning | Sudah bayar sebagian |
| Lunas | 🟢 | Hijau | Sudah bayar penuh |

## 🔒 Keamanan

### Double Validation

1. **Client-Side (JavaScript)**
   - Tombol disabled jika belum lunas
   - Alert informasi sisa tagihan
   - User-friendly

2. **Server-Side (PHP)**
   - Validasi ulang di controller
   - Cek sisa_bayar > 0
   - Redirect dengan error message
   - Prevent bypass

## 📝 Notifikasi

### Notifikasi Otomatis

1. **Saat Pengajuan**
   ```
   📢 Peminjaman Berhasil Diajukan
   
   Peminjaman alat [Nama Alat] berhasil diajukan.
   Total biaya: Rp XXX
   
   Silakan lakukan pembayaran ke petugas untuk 
   memproses peminjaman Anda.
   ```

2. **Saat Disetujui**
   ```
   ✅ Peminjaman Disetujui
   
   Peminjaman alat [Nama Alat] telah disetujui.
   Anda dapat mengambil alat sesuai jadwal.
   ```

3. **Saat Ditolak**
   ```
   ❌ Peminjaman Ditolak
   
   Peminjaman alat [Nama Alat] ditolak.
   Alasan: [Catatan]
   Stok telah dikembalikan.
   ```

4. **Pembayaran Diterima**
   ```
   💰 Pembayaran Diterima
   
   Pembayaran sebesar Rp XXX telah diterima.
   Sisa tagihan: Rp XXX
   ```

## 🧪 Testing

### Test Case 1: Belum Bayar Sama Sekali
```
Status Pembayaran: Belum Bayar
Sisa Bayar: Rp 300.000
Expected: ❌ Tidak bisa kembalikan
```

### Test Case 2: Sudah Bayar DP
```
Status Pembayaran: DP
Total: Rp 300.000
Sudah Bayar: Rp 150.000
Sisa Bayar: Rp 150.000
Expected: ❌ Tidak bisa kembalikan
```

### Test Case 3: Sudah Lunas
```
Status Pembayaran: Lunas
Sisa Bayar: Rp 0
Expected: ✅ Bisa kembalikan
```

### Test Case 4: Lunas + Ada Denda
```
Total Harga: Rp 300.000
Denda: Rp 20.000
Total Tagihan: Rp 320.000
Sudah Bayar: Rp 300.000
Sisa Bayar: Rp 20.000
Expected: ❌ Tidak bisa kembalikan (harus bayar denda dulu)
```

## 💡 Tips untuk Peminjam

1. ✅ Bayar lunas sebelum mengambil alat
2. ✅ Kembalikan tepat waktu (hindari denda)
3. ✅ Jaga kondisi alat tetap baik
4. ✅ Cek status pembayaran di halaman peminjaman
5. ✅ Hubungi petugas jika ada kendala

## 📞 Support

Jika ada pertanyaan tentang pembayaran atau pengembalian, silakan hubungi petugas.
