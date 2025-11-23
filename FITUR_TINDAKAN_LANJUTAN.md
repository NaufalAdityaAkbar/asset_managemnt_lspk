# 📘 FITUR TINDAKAN LANJUTAN - DOKUMENTASI DEVELOPER

## 🎯 Overview

**Fitur Tindakan Lanjutan** adalah sistem untuk mendokumentasikan follow-up perbaikan yang diperlukan ketika ada bagian dari checklist maintenance yang gagal atau perlu dikerjakan oleh pihak eksternal (vendor/kontraktor).

### Use Case

```
Scenario:
1. Karyawan melakukan maintenance AC
2. Filter dibersihkan, tapi kompresor tidak berfungsi (GAGAL CHECK)
3. Karyawan membuat "Tindakan Lanjutan" untuk perbaikan kompresor
4. Vendor/Teknisi khusus akan mengerjakan perbaikan tersebut
5. Admin dapat track status dan biaya perbaikan
```

---

## 📁 STRUKTUR FILE

```
app/
├── Models/
│   └── TindakLanjut.php                    ✨ NEW

app/Http/Controllers/
├── TindakLanjutController.php              ✨ NEW

database/migrations/
└── 2025_11_22_120000_create_tindak_lanjuts_table.php    ✨ NEW

resources/views/karyawan/gedung/tindak-lanjut/
└── index.blade.php                        ✨ NEW

routes/
└── web.php                                 (UPDATED)
```

---

## 🗄️ DATABASE SCHEMA

### Tabel: `tindak_lanjuts`

```sql
CREATE TABLE tindak_lanjuts (
    id                      BIGINT PRIMARY KEY AUTO_INCREMENT,
    jadwal_aktivitas_id     BIGINT NOT NULL (FK),
    vendor                  VARCHAR(255) NOT NULL,
    jenis_perbaikan         VARCHAR(255) NOT NULL,
    biaya                   DECIMAL(12,2) NULL,
    status                  ENUM('pending', 'berjalan', 'selesai') DEFAULT 'pending',
    catatan                 TEXT NULL,
    created_at              TIMESTAMP,
    updated_at              TIMESTAMP,

    FOREIGN KEY (jadwal_aktivitas_id) REFERENCES jadwal_aktivitas(id) ON DELETE CASCADE,
    INDEX (jadwal_aktivitas_id),
    INDEX (status)
);
```

### Field Explanation

| Field                   | Type          | Required | Deskripsi                                                   |
| ----------------------- | ------------- | -------- | ----------------------------------------------------------- |
| **id**                  | BIGINT        | ✅       | Primary Key                                                 |
| **jadwal_aktivitas_id** | BIGINT        | ✅       | Referensi ke jadwal aktivitas yang memicu tindakan lanjutan |
| **vendor**              | VARCHAR(255)  | ✅       | Nama vendor/kontraktor yang akan mengerjakan perbaikan      |
| **jenis_perbaikan**     | VARCHAR(255)  | ✅       | Deskripsi perbaikan yang diperlukan                         |
| **biaya**               | DECIMAL(12,2) | ❌       | Biaya perbaikan (opsional, bisa diisi nanti)                |
| **status**              | ENUM          | ✅       | Status tindakan (pending/berjalan/selesai)                  |
| **catatan**             | TEXT          | ❌       | Catatan tambahan tentang perbaikan                          |
| **created_at**          | TIMESTAMP     | ✅       | Waktu pembuatan record                                      |
| **updated_at**          | TIMESTAMP     | ✅       | Waktu update terakhir                                       |

---

## 📦 MODEL: TindakLanjut

```php
<?php
namespace App\Models;

class TindakLanjut extends Model
{
    protected $table = 'tindak_lanjuts';

    protected $fillable = [
        'jadwal_aktivitas_id',
        'vendor',
        'jenis_perbaikan',
        'biaya',
        'status',
        'catatan',
    ];

    // Relationship ke JadwalAktivitas
    public function jadwalAktivitas()
    {
        return $this->belongsTo(JadwalAktivitas::class);
    }

    // Helper methods
    public function getStatusColor(): string { }      // Untuk badge UI
    public function getStatusDisplay(): string { }    // Format display
    public function scopeNotCompleted($query) { }     // Filter belum selesai
    public function scopeByStatus($query, $status) {} // Filter by status
}
```

### Usage dalam Controller/View

```php
// Get tindakan lanjutan untuk jadwal tertentu
$jadwal = JadwalAktivitas::with('tindakLanjuts')->find(1);
$items = $jadwal->tindakLanjuts; // Collection of TindakLanjut

// Filter tindakan yang belum selesai
$pending = $jadwal->tindakLanjuts()->notCompleted()->get();

// Get specific status
$selesai = $jadwal->tindakLanjuts()->byStatus('selesai')->get();

// Get badge color untuk UI
$color = $item->getStatusColor();      // 'yellow', 'blue', 'green'
$display = $item->getStatusDisplay();  // '⏳ Pending', '⚙️ Berjalan', '✅ Selesai'
```

---

## 🎮 CONTROLLER: TindakLanjutController

```php
<?php
namespace App\Http\Controllers;

class TindakLanjutController extends Controller
{
    /**
     * Tampilkan halaman tindakan lanjutan untuk jadwal tertentu
     * GET /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut
     */
    public function index(JadwalAktivitas $jadwal)

    /**
     * Simpan tindakan lanjutan baru
     * POST /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut
     */
    public function store(Request $request, JadwalAktivitas $jadwal)

    /**
     * Update tindakan lanjutan yang ada
     * PUT /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}
     */
    public function update(Request $request, JadwalAktivitas $jadwal, TindakLanjut $tindakLanjut)

    /**
     * Hapus tindakan lanjutan
     * DELETE /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}
     */
    public function destroy(JadwalAktivitas $jadwal, TindakLanjut $tindakLanjut)

    /**
     * Get data untuk AJAX edit (API endpoint)
     * GET /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}/edit
     */
    public function edit(JadwalAktivitas $jadwal, TindakLanjut $tindakLanjut)
}
```

### Validation Rules

```php
// store() & update()
[
    'vendor'              => 'required|string|max:255',
    'jenis_perbaikan'     => 'required|string|max:255',
    'biaya'               => 'nullable|numeric|min:0',
    'status'              => 'required|in:pending,berjalan,selesai',
    'catatan'             => 'nullable|string|max:1000',
]
```

---

## 🎨 VIEW: karyawan/gedung/tindak-lanjut/index.blade.php

### Layout Structure

```
┌─────────────────────────────────────────────┐
│ Header & Navigation                         │
├─────────────────────────────────────────────┤
│ Info Aset (Read-only)                       │
│ ├─ Nama Aset                                │
│ ├─ Lokasi                                   │
│ ├─ Aktivitas Perawatan                      │
│ └─ Status Pekerjaan                         │
├─────────────────────────────────────────────┤
│ Summary Stats (3 columns)                   │
│ ├─ ⏳ Pending Count                        │
│ ├─ ⚙️ Berjalan Count                       │
│ └─ ✅ Selesai Count                        │
├─────────────────────────────────────────────┤
│ Form Tambah Tindakan Lanjutan               │
│ ├─ Input vendor (wajib)                     │
│ ├─ Jenis perbaikan (wajib)                  │
│ ├─ Biaya (optional)                         │
│ ├─ Status (radio: pending/berjalan/selesai)│
│ ├─ Catatan (textarea, optional)             │
│ └─ [Tambah Tindakan] button                 │
├─────────────────────────────────────────────┤
│ Daftar Tindakan Lanjutan (List View)        │
│ ├─ Card per item                            │
│ │  ├─ Jenis perbaikan + Status badge        │
│ │  ├─ Vendor                                │
│ │  ├─ Biaya (jika ada)                      │
│ │  ├─ Catatan (jika ada)                    │
│ │  ├─ [Edit] [Hapus] buttons                │
│ │  └─ Color border: yellow/blue/green       │
│ └─ Empty state (jika tidak ada)             │
├─────────────────────────────────────────────┤
│ Modal Edit (Hidden by default)              │
│ └─ Form sama seperti tambah                 │
└─────────────────────────────────────────────┘
```

### Theme & Styling

```
Dark Theme:
- Background: bg-gray-900 (utama), bg-gray-800 (card)
- Text: text-white, text-gray-300, text-gray-400
- Border: border-gray-700
- Accent: Green (karyawan theme) - text-green-400, bg-green-600

Status Colors:
- Pending (⏳): yellow border/badge (bg-yellow-900, border-yellow-700)
- Berjalan (⚙️): blue border/badge (bg-blue-900, border-blue-700)
- Selesai (✅): green border/badge (bg-green-900, border-green-700)

Button Styles:
- Primary: bg-green-600 hover:bg-green-700 (warna karyawan)
- Secondary: bg-blue-600 hover:bg-blue-700 (edit)
- Danger: bg-red-600 hover:bg-red-700 (delete)
- Neutral: bg-gray-600 hover:bg-gray-700 (cancel)
```

### Responsive Design

```
Mobile (< 768px):
- Single column layout
- Full-width forms
- Stack buttons vertically

Tablet/Desktop (≥ 768px):
- Grid layout where applicable
- Inline buttons
- Multi-column info displays
```

---

## 🔄 ROUTES

### Routes dalam `routes/web.php`

```php
// Group: Karyawan Gedung (auth + role:karyawan-gedung)
Route::middleware(['auth', 'role:karyawan-gedung'])->prefix('karyawan/gedung')->name('karyawan.gedung.')->group(function () {

    // Tindakan Lanjutan Routes
    Route::get('/aktivitas/{jadwal}/tindak-lanjut', [TindakLanjutController::class, 'index'])
        ->name('tindak-lanjut.index');

    Route::post('/aktivitas/{jadwal}/tindak-lanjut', [TindakLanjutController::class, 'store'])
        ->name('tindak-lanjut.store');

    Route::put('/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}', [TindakLanjutController::class, 'update'])
        ->name('tindak-lanjut.update');

    Route::delete('/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}', [TindakLanjutController::class, 'destroy'])
        ->name('tindak-lanjut.destroy');

    Route::get('/aktivitas/{jadwal}/tindak-lanjut/{tindakLanjut}/edit', [TindakLanjutController::class, 'edit'])
        ->name('tindak-lanjut.edit');
});
```

### Route Mapping

| Method | Route                                                         | Action           | Name                                    |
| ------ | ------------------------------------------------------------- | ---------------- | --------------------------------------- |
| GET    | `/karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut`           | Show list & form | `karyawan.gedung.tindak-lanjut.index`   |
| POST   | `/karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut`           | Store new        | `karyawan.gedung.tindak-lanjut.store`   |
| PUT    | `/karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{id}`      | Update item      | `karyawan.gedung.tindak-lanjut.update`  |
| DELETE | `/karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{id}`      | Delete item      | `karyawan.gedung.tindak-lanjut.destroy` |
| GET    | `/karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{id}/edit` | Get data (API)   | `karyawan.gedung.tindak-lanjut.edit`    |

---

## 🔐 SECURITY & ACCESS CONTROL

### Middleware

```
- auth: User harus login
- role:karyawan-gedung: Hanya karyawan gedung yang akses
```

### Validasi Ownership

```php
// Di controller update() dan destroy():
if ($tindakLanjut->jadwal_aktivitas_id !== $jadwal->id) {
    return back()->with('error', 'Data tidak valid');
}
// Memastikan user hanya bisa edit/delete tindak lanjut milik jadwal yang benar
```

### Mass Assignment Protection

```php
protected $fillable = [
    'jadwal_aktivitas_id',  // Set via controller, tidak dari user input
    'vendor',
    'jenis_perbaikan',
    'biaya',
    'status',
    'catatan',
];
```

---

## 📊 RELATIONSHIP DIAGRAM

```
JadwalAktivitas (1)
    ↓
    ├─→ hasMany(TindakLanjut)
    └─→ Multiple TindakLanjut records

TindakLanjut (Many)
    ↓
    └─→ belongsTo(JadwalAktivitas)
        └─→ Back to parent activity
```

### Cascade Delete

```
Ketika JadwalAktivitas dihapus:
→ Semua TindakLanjut terkait OTOMATIS dihapus
  (onDelete('cascade'))
```

---

## 🚀 USAGE WORKFLOW

### Dari Perspektif Karyawan

```
1. Karyawan login & masuk ke "Input Perawatan"

2. Karyawan buka detail aktivitas yang sedang dikerjakan

3. Karyawan input data teknis (catatan, foto, dll)

4. Ketika ada checklist yang GAGAL:
   ↓
   Karyawan klik link "⚠️ Tindakan Lanjutan"

5. View terbuka menampilkan:
   - Form untuk tambah tindakan lanjutan
   - Daftar tindakan lanjutan yang sudah ada

6. Karyawan isi form:
   - Vendor: Siapa yang akan mengerjakan
   - Jenis Perbaikan: Apa yang perlu diperbaiki
   - Biaya: Berapa biayanya (opsional)
   - Status: Pending (default)
   - Catatan: Info tambahan

7. Karyawan klik "Tambah Tindakan Lanjutan"

8. Record terbuat, muncul di daftar

9. Karyawan bisa EDIT atau DELETE sebelum di-review admin
```

### Dari Perspektif Admin (Future)

```
Admin bisa:
1. Lihat tindakan lanjutan dari detail aktivitas
2. Track status (pending → berjalan → selesai)
3. Monitor biaya perbaikan
4. Approve final (optional)
```

---

## 💾 MIGRATION

### Menjalankan Migration

```bash
# Jalankan semua pending migrations
php artisan migrate

# Atau migrasi file spesifik
php artisan migrate --path=database/migrations/2025_11_22_120000_create_tindak_lanjuts_table.php

# Rollback jika perlu
php artisan migrate:rollback
```

### Rollback & Retry

```bash
# Rollback last batch
php artisan migrate:rollback

# Rollback all
php artisan migrate:reset

# Refresh (rollback + migrate)
php artisan migrate:refresh
```

---

## 🧪 TESTING MANUAL

### Test Checklist

```
✅ Create (Store)
  1. Buka halaman tindak lanjutan
  2. Isi semua field wajib
  3. Submit form
  4. Cek record muncul di daftar

✅ Read (Index)
  1. Halaman menampilkan semua tindakan
  2. Status badge color benar
  3. Biaya format mata uang benar

✅ Update (Edit)
  1. Klik edit, modal muncul
  2. Data ter-fill dengan benar
  3. Edit data
  4. Submit, data terupdate

✅ Delete (Destroy)
  1. Klik hapus
  2. Confirm dialog muncul
  3. Confirm, record dihapus
  4. Record hilang dari daftar

✅ Validation
  1. Submit form kosong
  2. Error message muncul
  3. Field required ter-highlight

✅ Security
  1. Try direct URL tanpa login
  2. Redirect ke login
  3. Try dengan role berbeda
  4. Access denied
```

---

## 📝 QUERY EXAMPLES

### Artisan Tinker

```php
// Get specific tindak lanjut
$tl = TindakLanjut::find(1);

// Get tindak lanjuts untuk jadwal tertentu
$jadwal = JadwalAktivitas::find(1);
$tindakLanjuts = $jadwal->tindakLanjuts;

// Get pending tindakan
$pending = TindakLanjut::byStatus('pending')->get();

// Get completed tindakan dengan biaya
$completed = TindakLanjut::byStatus('selesai')
    ->where('biaya', '>', 0)
    ->orderBy('biaya', 'desc')
    ->get();

// Get total biaya untuk jadwal
$total = $jadwal->tindakLanjuts()
    ->whereNotNull('biaya')
    ->sum('biaya');

// Count by status
$stats = [
    'pending' => TindakLanjut::byStatus('pending')->count(),
    'berjalan' => TindakLanjut::byStatus('berjalan')->count(),
    'selesai' => TindakLanjut::byStatus('selesai')->count(),
];
```

---

## 🔗 LINKING DARI VIEW AKTIVITAS

### Untuk menampilkan link ke Tindakan Lanjutan di halaman detail aktivitas:

```blade
<!-- Di resources/views/karyawan/gedung/aktivitas/show.blade.php -->

@if ($jadwal->status === 'proses' || $jadwal->status === 'selesai')
    <div class="mt-4">
        <a href="{{ route('karyawan.gedung.tindak-lanjut.index', $jadwal->id) }}"
           class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg">
            ⚠️ Kelola Tindakan Lanjutan
            @if ($jadwal->tindakLanjuts->count() > 0)
                <span class="ml-2 bg-yellow-900 px-2 py-1 rounded-full text-xs">
                    {{ $jadwal->tindakLanjuts->count() }}
                </span>
            @endif
        </a>
    </div>
@endif
```

---

## 🎯 FUTURE ENHANCEMENTS

Potential fitur yang bisa ditambahkan nanti:

1. **Admin Review Panel**

    - Admin bisa review & approve tindakan lanjutan
    - Tracking siapa yang approve dan kapan

2. **Notifikasi**

    - Notifikasi ketika tindakan dibuat
    - Notifikasi ketika status berubah

3. **Reporting**

    - Report biaya perbaikan per vendor
    - Report efektivitas maintenance

4. **Integration**

    - Sync dengan sistem inventory (untuk sparepart)
    - Invoice generation untuk vendor

5. **Mobile Friendly**
    - Optimize form untuk mobile input
    - Offline capability untuk karyawan

---

## 📞 SUPPORT & TROUBLESHOOTING

### Issue: Migration gagal

```
Error: Table already exists

Solution:
1. Check apakah tabel sudah ada
2. Hapus tabel jika belum digunakan
3. Atau rename migration jika konfliks timestamp
```

### Issue: Route not found

```
Error: Route [karyawan.gedung.tindak-lanjut.index] not defined

Solution:
1. Cek routes/web.php sudah update
2. Clear route cache: php artisan route:clear
3. Cek controller namespace benar
```

### Issue: Relationship error

```
Error: Call to undefined method

Solution:
1. Cek relationship dideklarasikan di model
2. Cek return type (hasMany, belongsTo)
3. Cek foreign key name benar
```

---

**Dokumentasi Created:** 22 Nov 2025  
**Version:** 1.0.0  
**Status:** Ready for Production

---

Mari mulai develop & testing! 🚀
