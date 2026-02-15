# Update Fitur Peminjaman

## 🎯 Perubahan yang Dilakukan

### 1. Form Peminjaman dengan Hitung Total Otomatis

**Fitur Baru:**
- ✅ Hitung total harga secara real-time (JavaScript)
- ✅ Tampilkan ringkasan biaya lengkap:
  - Durasi peminjaman (hari)
  - Harga per hari
  - Jumlah alat
  - Total harga
- ✅ Validasi tanggal (tanggal kembali harus > tanggal pinjam)
- ✅ Validasi stok real-time
- ✅ Informasi pembayaran yang jelas

**Cara Kerja:**
```javascript
Total Harga = Durasi (hari) × Harga per Hari × Jumlah Alat
```

**Contoh:**
- Durasi: 3 hari
- Harga: Rp 50.000/hari
- Jumlah: 2 unit
- **Total: Rp 300.000**

### 2. Stok Berkurang Saat Pengajuan (Bukan Saat Disetujui)

**Alur Lama:**
```
Peminjam ajukan → Pending → Admin setujui → Stok berkurang
```

**Alur Baru:**
```
Peminjam ajukan → Stok berkurang → Pending → Admin setujui/tolak
```

**Keuntungan:**
- ✅ Stok lebih akurat (tidak ada double booking)
- ✅ Peminjam lain tidak bisa booking alat yang sudah diajukan
- ✅ Jika ditolak, stok otomatis dikembalikan

**Implementasi:**

**File: `app/controllers/PeminjamanController.php`**
```php
// Saat create (pengajuan)
if($this->peminjaman->create($data)) {
    // STOK BERKURANG DI SINI
    $this->alat->updateStok($alat_id, $jumlah, 'kurang');
}

// Saat approve (persetujuan)
if($this->peminjaman->approve($id, $_SESSION['user_id'], $catatan)) {
    // STOK TIDAK DIKURANGI LAGI (sudah dikurangi saat pengajuan)
}

// Saat reject (penolakan)
if($this->peminjaman->reject($id, $_SESSION['user_id'], $catatan)) {
    // STOK DIKEMBALIKAN OTOMATIS
}
```

### 3. Informasi Pembayaran di Form

**Keterangan yang Ditampilkan:**
- Setelah mengajukan peminjaman, silakan lakukan pembayaran ke petugas
- Pembayaran dapat dilakukan secara tunai, transfer bank, atau e-wallet
- Peminjaman akan diproses setelah pembayaran dikonfirmasi oleh petugas
- Stok alat akan dikurangi setelah Anda mengajukan peminjaman

**Tampilan:**
```
┌─────────────────────────────────────────┐
│ ℹ️ Informasi Pembayaran:                │
│                                         │
│ • Silakan lakukan pembayaran ke petugas │
│ • Metode: Tunai, Transfer, E-Wallet    │
│ • Stok dikurangi saat pengajuan        │
└─────────────────────────────────────────┘
```

### 4. Konfirmasi Sebelum Submit

**Validasi JavaScript:**
- Cek tanggal kembali > tanggal pinjam
- Cek jumlah tidak melebihi stok
- Konfirmasi dengan alert sebelum submit

**Pesan Konfirmasi:**
```
Yakin ingin mengajukan peminjaman ini?

Stok alat akan dikurangi setelah pengajuan.
Silakan lakukan pembayaran ke petugas.
```

## 📊 Alur Lengkap Sistem

### Alur Peminjaman Baru:

```
1. PEMINJAM mengisi form peminjaman
   - Pilih alat
   - Tentukan jumlah
   - Pilih tanggal pinjam & kembali
   - Sistem hitung total otomatis
   ↓
2. PEMINJAM submit form
   - Validasi stok
   - Validasi tanggal
   - Konfirmasi
   ↓
3. SISTEM kurangi stok LANGSUNG
   - Status: PENDING
   - Stok: Berkurang
   - Sisa bayar: Total harga
   ↓
4. PEMINJAM lakukan pembayaran ke PETUGAS
   - Tunai / Transfer / E-Wallet
   ↓
5. PETUGAS catat pembayaran
   - Menu: Peminjaman → Tombol "Bayar"
   - Input jumlah bayar
   - Pilih metode pembayaran
   ↓
6. ADMIN/PETUGAS review peminjaman
   - Lihat detail peminjaman
   - Cek status pembayaran
   ↓
7a. Jika DISETUJUI:
    - Status: DISETUJUI
    - Status peminjaman: DIPINJAM
    - Stok: Tetap (sudah dikurangi)
    ↓
7b. Jika DITOLAK:
    - Status: DITOLAK
    - Stok: DIKEMBALIKAN otomatis
    - Pembayaran: Dikembalikan ke peminjam
    ↓
8. Alat dipinjam
   ↓
9. Pengembalian
   - Peminjam kembalikan alat
   - Petugas proses pengembalian
   - Stok bertambah (kecuali hilang)
   - Hitung denda jika terlambat
```

## 🔄 Perubahan File

### File yang Diubah:

1. **`app/views/peminjaman/form.php`**
   - Tambah JavaScript hitung total otomatis
   - Tambah ringkasan biaya
   - Tambah informasi pembayaran
   - Tambah validasi form

2. **`app/controllers/PeminjamanController.php`**
   - Pindahkan `updateStok()` dari `approve()` ke `create()`
   - Update pesan success dengan total harga
   - Tambah validasi durasi peminjaman

3. **`app/models/Peminjaman.php`**
   - Update method `reject()` untuk kembalikan stok
   - Tambah komentar untuk clarity

4. **`public/assets/css/style.css`**
   - Tambah style `.alert-info`

## 🧪 Testing

### Test Case 1: Pengajuan Normal
1. Login sebagai Peminjam
2. Pilih alat dengan stok 10
3. Ajukan peminjaman 2 unit
4. **Expected**: Stok berkurang jadi 8
5. **Expected**: Muncul pesan total harga

### Test Case 2: Peminjaman Ditolak
1. Admin tolak peminjaman
2. **Expected**: Stok kembali jadi 10
3. **Expected**: Status: DITOLAK

### Test Case 3: Hitung Total Otomatis
1. Pilih alat Rp 50.000/hari
2. Jumlah: 2 unit
3. Durasi: 3 hari (15-18 Feb)
4. **Expected**: Total = Rp 300.000

### Test Case 4: Validasi Stok
1. Pilih alat dengan stok 5
2. Input jumlah: 10
3. **Expected**: Error "Jumlah melebihi stok"

### Test Case 5: Validasi Tanggal
1. Tanggal pinjam: 15 Feb
2. Tanggal kembali: 15 Feb (sama)
3. **Expected**: Error "Tanggal kembali harus lebih dari tanggal pinjam"

## 📝 Catatan Penting

### Untuk Admin/Petugas:
- ⚠️ Stok sudah berkurang saat peminjam mengajukan
- ⚠️ Jika menolak peminjaman, stok otomatis dikembalikan
- ⚠️ Pastikan pembayaran sudah diterima sebelum menyetujui

### Untuk Peminjam:
- ℹ️ Stok akan berkurang setelah Anda submit form
- ℹ️ Segera lakukan pembayaran ke petugas
- ℹ️ Peminjaman akan diproses setelah pembayaran dikonfirmasi

### Untuk Developer:
- 💡 JavaScript validation di client-side
- 💡 PHP validation di server-side (double validation)
- 💡 Transaction handling untuk consistency
- 💡 Log semua aktivitas untuk audit trail

## 🚀 Keuntungan Update Ini

1. **User Experience Lebih Baik**
   - Peminjam tahu total biaya sebelum submit
   - Tidak ada surprise cost
   - Informasi jelas dan transparan

2. **Manajemen Stok Lebih Akurat**
   - Tidak ada double booking
   - Stok real-time
   - Auto rollback jika ditolak

3. **Proses Lebih Jelas**
   - Alur pembayaran jelas
   - Peminjam tahu harus bayar ke petugas
   - Admin/Petugas tahu stok sudah dikurangi

4. **Validasi Lebih Ketat**
   - Validasi tanggal
   - Validasi stok
   - Konfirmasi sebelum submit

## 📞 Support

Jika ada pertanyaan atau issue, silakan hubungi administrator sistem.
