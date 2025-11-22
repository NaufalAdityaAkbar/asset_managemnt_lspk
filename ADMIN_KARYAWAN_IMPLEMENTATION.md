# 📋 Implementasi Sistem Role Admin Gedung dan Karyawan Gedung

## 🎯 Ringkasan Perubahan

Sistem telah diupdate untuk memisahkan akses antara **Admin Gedung** (read-only untuk laporan + approve/reject) dan **Karyawan Gedung** (input data teknis perawatan).

### ✨ **Fitur Baru: Approve/Reject System**
- Admin dapat **approve** atau **reject** data teknis yang diinput karyawan
- Jika di-**reject**, karyawan harus **input ulang** dengan memperbaiki sesuai feedback
- Sistem tracking lengkap dengan alasan rejection dan timestamp approval

---

## 👥 Role dan Akses

### 1. **Admin Gedung** (Read-Only)
- **Email:** admin-gedung@lpsk.go.id
- **Password:** password123
- **Akses:**
  - ✅ Melihat dashboard dan statistik
  - ✅ Melihat daftar aktivitas perawatan
  - ✅ Melihat detail jadwal aktivitas
  - ✅ Melihat data teknis yang diinput karyawan (catatan teknis, photo before/after, keterangan sparepart)
  - ❌ **TIDAK BISA** melakukan input atau update data teknis
  - ❌ **TIDAK BISA** mengubah status aktivitas

### 2. **Karyawan Gedung** (Input Data)
- **Email:** karyawan@lpsk.go.id
- **Password:** password123
- **Akses:**
  - ✅ Melihat dashboard tugas
  - ✅ Melihat daftar aktivitas yang perlu dikerjakan
  - ✅ **Input data teknis:**
    - Catatan teknis
    - Photo before (sebelum perawatan)
    - Photo after (sesudah perawatan)
    - Keterangan sparepart
  - ✅ Mengubah status pekerjaan (pending/proses/selesai)
  - ✅ Update persentase penyelesaian

---

## 🗂️ Struktur Database

### Tabel: `jadwal_aktivitas`
Kolom baru yang ditambahkan:
```sql
-- Data Teknis
- catatan_teknis (TEXT, nullable) - Catatan teknis dari karyawan
- photo_before (VARCHAR, nullable) - Path foto sebelum perawatan
- photo_after (VARCHAR, nullable) - Path foto sesudah perawatan
- keterangan_sparepart (TEXT, nullable) - Keterangan sparepart yang digunakan

-- Approval System
- approval_status (ENUM: pending, approved, rejected, default: pending) - Status approval
- rejection_reason (TEXT, nullable) - Alasan rejection dari admin
- approved_at (TIMESTAMP, nullable) - Waktu approval
- approved_by (FOREIGN KEY users.id, nullable) - Admin yang approve
```

---

## 🚀 File-file yang Dibuat/Dimodifikasi

### ✨ File Baru

#### Controllers
1. `app/Http/Controllers/KaryawanGedungController.php`
   - Controller untuk karyawan gedung
   - Method: index, show, updateTechnicalData, dashboard

#### Views - Karyawan Gedung
1. `resources/views/karyawan/gedung/layouts/app.blade.php`
2. `resources/views/karyawan/gedung/layouts/sidebar.blade.php`
3. `resources/views/karyawan/gedung/dashboard.blade.php`
4. `resources/views/karyawan/gedung/aktivitas/index.blade.php`
5. `resources/views/karyawan/gedung/aktivitas/show.blade.php`

#### Database
1. `database/migrations/2025_11_22_024254_add_technical_details_to_jadwal_aktivitas_table.php`
2. `database/seeders/KaryawanGedungSeeder.php`

### 🔧 File yang Dimodifikasi

1. **routes/web.php**
   - Removed: `Route::put('/aktivitas/{jadwal}/status')` dari admin-gedung
   - Added: Routes untuk karyawan-gedung

2. **app/Models/JadwalAktivitas.php**
   - Added fillable fields: catatan_teknis, photo_before, photo_after, keterangan_sparepart

3. **app/Http/Controllers/AuthController.php**
   - Added redirect logic untuk karyawan-gedung role

4. **resources/views/admin/gedung/aktivitas/show.blade.php**
   - Removed: Form input untuk update status
   - Added: Read-only display untuk data teknis
   - Added: Info badge "Mode Laporan"

---

## 📸 Fitur Upload Photo

### Lokasi Penyimpanan
- Photo Before: `storage/app/public/perawatan/before/`
- Photo After: `storage/app/public/perawatan/after/`

### Validasi
- Format: JPG, PNG, JPEG
- Max size: 5MB (5120 KB)

### Cara Akses
```blade
<img src="{{ asset('storage/' . $jadwal->photo_before) }}" alt="Photo Before">
<img src="{{ asset('storage/' . $jadwal->photo_after) }}" alt="Photo After">
```

---

## 🔐 Routes

### Admin Gedung (Read-Only)
```php
Route::middleware(['auth', 'role:admin-gedung'])->prefix('gedung')->name('gedung.')->group(function () {
    Route::get('/dashboard', ...);
    Route::get('/aktivitas', ...);
    Route::get('/aktivitas/{jadwal}', ...); // READ-ONLY
    // NO UPDATE ROUTES
});
```

### Karyawan Gedung (Input Data)
```php
Route::middleware(['auth', 'role:karyawan-gedung'])->prefix('karyawan/gedung')->name('karyawan.gedung.')->group(function () {
    Route::get('/dashboard', ...);
    Route::get('/aktivitas', ...);
    Route::get('/aktivitas/{jadwal}', ...);
    Route::put('/aktivitas/{jadwal}/technical', ...); // UPDATE TECHNICAL DATA
});
```

---

## 🎨 Design Differences

### Admin Gedung
- **Theme:** Blue gradient sidebar
- **Badge:** "ℹ️ Mode Laporan"
- **User Avatar:** Blue gradient

### Karyawan Gedung
- **Theme:** Green gradient sidebar
- **Badge:** "⚠️ Mode Input Karyawan"
- **User Avatar:** Green gradient

---

## 📝 Cara Penggunaan

### Untuk Admin Gedung:
1. Login dengan email: `admin-gedung@lpsk.go.id`
2. Buka menu "List Aktivitas"
3. Klik detail aktivitas untuk melihat laporan
4. Lihat data teknis yang sudah diinput karyawan:
   - Catatan teknis
   - Photo before/after
   - Keterangan sparepart
5. **Review dan Approve/Reject:**
   - Jika data sudah benar: Klik tombol **"Approve Data Teknis"**
   - Jika data perlu diperbaiki: Klik tombol **"Reject & Minta Input Ulang"**
   - Masukkan alasan rejection agar karyawan tahu apa yang harus diperbaiki
   - Karyawan akan menerima notifikasi rejection dan harus input ulang

### Untuk Karyawan Gedung:
1. Login dengan email: `karyawan@lpsk.go.id`
2. Buka menu "Input Perawatan"
3. Pilih aktivitas yang akan dikerjakan
4. Klik tombol "Input" 
5. **Perhatikan Status Approval:**
   - 🟢 **Approved**: Data Anda sudah disetujui admin
   - 🔴 **Rejected**: Data ditolak, baca alasan rejection dan perbaiki
   - 🟡 **Pending**: Menunggu review dari admin
6. Isi form:
   - Catatan teknis (wajib)
   - Upload photo before (wajib)
   - Upload photo after (opsional)
   - Keterangan sparepart (opsional)
   - Pilih status (pending/proses/selesai)
   - Set persentase penyelesaian
7. Klik "Simpan Data Teknis"
8. **Jika Di-Reject:**
   - Baca alasan rejection dengan teliti
   - Perbaiki data sesuai feedback admin
   - Submit ulang form
   - Status akan kembali ke "Pending" dan menunggu review ulang

---

## 🔄 Workflow Approve/Reject

### Alur Kerja Lengkap:

```
1. KARYAWAN INPUT DATA
   ↓
   Status: approval_status = 'pending'
   ↓
2. ADMIN REVIEW DATA
   ↓
   ┌─────────────┬─────────────┐
   │   APPROVE   │   REJECT    │
   └─────────────┴─────────────┘
         ↓              ↓
   approval_status  approval_status
   = 'approved'     = 'rejected'
         ↓              ↓
   approved_at      rejection_reason
   = now()          = "alasan..."
         ↓              ↓
   approved_by      KARYAWAN PERBAIKI
   = admin.id            ↓
         ↓         approval_status
   SELESAI        = 'pending' (reset)
                        ↓
                  KEMBALI KE STEP 2
```

### Status Approval:

| Status | Deskripsi | Aksi Karyawan | Aksi Admin |
|--------|-----------|---------------|------------|
| **pending** | Menunggu review admin | Bisa edit | Bisa approve/reject |
| **approved** | Data disetujui | Tidak perlu edit | Sudah final |
| **rejected** | Data ditolak | **HARUS INPUT ULANG** | Menunggu perbaikan |

### Validasi Approval:

Admin **HANYA BISA** approve jika:
- ✅ `catatan_teknis` sudah diisi
- ✅ `photo_before` sudah diupload

Jika belum lengkap, akan muncul error message.

### Reset Approval:

Setiap kali karyawan submit data (baik baru atau update):
- `approval_status` → reset ke `'pending'`
- `rejection_reason` → dihapus (null)
- `approved_at` → dihapus (null)
- `approved_by` → dihapus (null)

Ini memastikan admin harus review ulang setiap perubahan.

---

## ⚠️ Catatan Penting

1. **Admin Gedung tidak bisa mengubah data** - Hanya bisa melihat laporan dan approve/reject
2. **Karyawan bertanggung jawab** untuk input data teknis
3. **Photo before wajib diupload** sebelum memulai pekerjaan
4. **Photo after** sebaiknya diupload setelah pekerjaan selesai
5. **Keterangan sparepart** penting untuk tracking penggunaan material
6. **Alasan rejection harus jelas** agar karyawan tahu apa yang harus diperbaiki
7. **Data yang di-reject HARUS diinput ulang** - tidak bisa langsung di-approve

---

## 🔄 Migration

Jalankan migration untuk menambahkan kolom baru:
```bash
php artisan migrate
```

Jalankan seeder untuk membuat user karyawan:
```bash
php artisan db:seed --class=KaryawanGedungSeeder
```

---

## 🧪 Testing

### Test Admin Gedung (Read-Only)
1. Login sebagai admin-gedung
2. Coba akses halaman detail aktivitas
3. Pastikan tidak ada form input
4. Pastikan hanya ada display data teknis

### Test Karyawan Gedung (Input)
1. Login sebagai karyawan
2. Akses halaman input perawatan
3. Upload photo dan isi form
4. Submit dan cek apakah data tersimpan
5. Login kembali sebagai admin-gedung
6. Cek apakah data yang diinput karyawan terlihat

---

## 📞 Support

Jika ada pertanyaan atau issue, silakan hubungi tim development.

**Created:** 2025-11-22
**Version:** 1.0.0
