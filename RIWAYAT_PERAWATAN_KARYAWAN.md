# Riwayat Perawatan - Fitur Karyawan Gedung

## Overview

Fitur **Riwayat Perawatan** memungkinkan karyawan gedung untuk melihat history lengkap perawatan aset dan export data ke PDF.

---

## 📁 Struktur File

```
app/Http/Controllers/
├── RiwayatPerawatanController.php    ← Controller utama

resources/views/karyawan/gedung/
├── riwayat-perawatan/
│   ├── index.blade.php               ← Halaman utama
│   └── pdf.blade.php                 ← Template PDF export
└── layouts/
    └── sidebar.blade.php             ← Menu navigasi (sudah diupdate)

routes/
└── web.php                           ← Routes (sudah diupdate)
```

---

## 🚀 Fitur

### 1. **Lihat Riwayat Perawatan**

-   Menampilkan list semua jadwal aktivitas perawatan
-   Menampilkan status (Pending, Proses, Selesai)
-   Summary cards: Total, Selesai, Proses, Pending
-   Detail per aktivitas dengan tindakan lanjutan

### 2. **Tindakan Lanjutan**

-   Melihat semua tindakan lanjutan per aktivitas
-   Vendor, jenis perbaikan, biaya
-   Status per tindakan

### 3. **Export PDF**

-   Export seluruh riwayat perawatan ke file PDF
-   Includes: Summary, detail aktivitas, tindakan lanjutan
-   Auto-named: `Riwayat-Perawatan-YYYY-MM-DD.pdf`

---

## 📌 Controller Methods

### `RiwayatPerawatanController`

#### `index()`

```php
GET /karyawan/gedung/riwayat-perawatan
```

Menampilkan halaman riwayat perawatan dengan pagination.

**Data yang dikirim:**

-   `$riwayat` - Koleksi JadwalAktivitas dengan relasi
-   `$summary` - Array dengan total, selesai, proses, pending

#### `store()` [Unused untuk karyawan]

```php
POST /karyawan/gedung/riwayat-perawatan
```

Menyimpan checklist/item baru (untuk admin integration).

#### `update()`

```php
PATCH /karyawan/gedung/riwayat-perawatan/{id}
```

Update status tindakan lanjutan.

#### `destroy()`

```php
DELETE /karyawan/gedung/riwayat-perawatan/{id}
```

Hapus item dari riwayat.

#### `exportPDF()`

```php
GET /karyawan/gedung/riwayat-perawatan/export/pdf
```

Export seluruh riwayat ke PDF dan download otomatis.

---

## 🔄 Routes

Tambahkan ke `routes/web.php` dalam middleware karyawan-gedung:

```php
// Riwayat Perawatan - History perawatan aset
Route::get('/riwayat-perawatan', [RiwayatPerawatanController::class, 'index'])
    ->name('riwayat-perawatan.index');
Route::post('/riwayat-perawatan', [RiwayatPerawatanController::class, 'store'])
    ->name('riwayat-perawatan.store');
Route::patch('/riwayat-perawatan/{tindakLanjut}', [RiwayatPerawatanController::class, 'update'])
    ->name('riwayat-perawatan.update');
Route::delete('/riwayat-perawatan/{tindakLanjut}', [RiwayatPerawatanController::class, 'destroy'])
    ->name('riwayat-perawatan.destroy');
Route::get('/riwayat-perawatan/export/pdf', [RiwayatPerawatanController::class, 'exportPDF'])
    ->name('riwayat-perawatan.export');
```

---

## 🎨 UI Layout

### Summary Cards (4 Columns)

-   **Total** - Jumlah total aktivitas
-   **Selesai** - Aktivitas selesai (hijau)
-   **Proses** - Aktivitas sedang berlangsung (biru)
-   **Pending** - Aktivitas menunggu (kuning)

### Detail List

Setiap item menampilkan:

-   Nama aktivitas + status badge
-   Aset + lokasi
-   Jadwal + jatuh tempo + progress
-   Tindakan lanjutan (jika ada)
-   Link ke detail aktivitas

### Export PDF

-   Tabel ringkas semua aktivitas
-   Summary stats
-   Detail per aktivitas dengan tindakan lanjutan
-   Timestamp otomatis

---

## 📊 Data Flow

```
User Akses /riwayat-perawatan
    ↓
RiwayatPerawatanController::index()
    ↓
Query JadwalAktivitas dengan relasi
    ↓
Hitung summary stats
    ↓
Pass ke view: index.blade.php
    ↓
Render halaman dengan data
```

### Export PDF Flow

```
User klik "Download PDF"
    ↓
GET /riwayat-perawatan/export/pdf
    ↓
RiwayatPerawatanController::exportPDF()
    ↓
Load view: pdf.blade.php
    ↓
Generate PDF dengan DOMPDFv
    ↓
Download otomatis ke client
```

---

## 🔗 Database Relations

```
JadwalAktivitas
├── aktivitasPerawatan (BelongsTo)
│   └── asetGedung (BelongsTo)
└── tindakLanjuts (HasMany)
```

---

## ⚙️ Konfigurasi

### PDF Export

Menggunakan **Laravel DOMPDF** (sudah built-in):

```php
PDF::loadView('view-name', $data)
    ->download('filename.pdf');
```

### Pagination

Default 20 items per halaman (dapat disesuaikan di controller).

---

## 🔐 Keamanan

-   **Authentication**: Hanya untuk role `karyawan-gedung`
-   **Authorization**: Karyawan hanya melihat riwayat aplikasi (global)
-   **Validation**: Input divalidasi sebelum disimpan
-   **CSRF Protection**: Semua form dilindungi

---

## 🧪 Testing Checklist

-   [ ] Akses halaman Riwayat Perawatan
-   [ ] Lihat summary cards terupdate
-   [ ] Lihat list riwayat dengan pagination
-   [ ] Klik link "Lihat Detail" menuju aktivitas
-   [ ] Download PDF berfungsi
-   [ ] PDF berisi semua data dengan format benar
-   [ ] Mobile responsive design

---

## 📝 Catatan Penting

1. **Data Reuse**: Menggunakan model `JadwalAktivitas` dan `TindakLanjut` yang sudah ada
2. **Tidak ada tabel baru**: Semua data tersimpan di tabel existing
3. **Admin untouched**: Fitur admin tidak dimodifikasi
4. **Isolated scope**: Hanya di direktori `karyawan/gedung`

---

## 📞 Support

Untuk pertanyaan atau perubahan, refer ke controller dan views:

-   Controller: `app/Http/Controllers/RiwayatPerawatanController.php`
-   View Index: `resources/views/karyawan/gedung/riwayat-perawatan/index.blade.php`
-   View PDF: `resources/views/karyawan/gedung/riwayat-perawatan/pdf.blade.php`
