# 🔗 DIAGRAM INTEGRASI TINDAKAN LANJUTAN

## 1. STRUKTUR NAVIGASI

```
┌─────────────────────────────────────────┐
│  KARYAWAN GEDUNG LAYOUT                │
├─────────────────────────────────────────┤
│                                         │
│  SIDEBAR (GREEN)                        │
│  ├─ 🏠 Dashboard                        │
│  ├─ 📋 Input Perawatan                 │
│  └─ ✅ Tindakan Lanjutan ◄── NEW!     │
│                                         │
│  MAIN CONTENT                           │
│  ├─ Header                              │
│  ├─ Breadcrumb                          │
│  └─ Page Content (dynamic)              │
│      └─ Tab-based (untuk show.php)      │
│                                         │
└─────────────────────────────────────────┘
```

---

## 2. FLOW: DARI SIDEBAR KE MASTER VIEW

```
User memilih "Tindakan Lanjutan" di sidebar
                    ↓
Route: GET /karyawan/gedung/tindak-lanjut
                    ↓
TindakLanjutController::allIndex()
                    ↓
Fetch data:
  - Semua JadwalAktivitas (with relationships)
  - Count by status (pending/berjalan/selesai)
                    ↓
Render: all-index.blade.php
                    ↓
┌─────────────────────────────────────────┐
│ MASTER VIEW - Tindakan Lanjutan        │
├─────────────────────────────────────────┤
│ 📊 Summary Cards (4)                    │
│ 🔍 Search & Filter Bar                  │
│ 📋 List by Aktivitas                    │
│    ├─ Aktivitas 1                       │
│    │  ├─ Tindakan 1 [Edit] [Delete]   │
│    │  ├─ Tindakan 2 [Edit] [Delete]   │
│    │  └─ ...                           │
│    ├─ Aktivitas 2                       │
│    └─ ...                               │
└─────────────────────────────────────────┘
```

---

## 3. FLOW: DARI DETAIL AKTIVITAS (TAB)

```
User buka detail aktivitas
(route: GET /karyawan/gedung/aktivitas/{id})
                    ↓
KaryawanGedungController::show()
                    ↓
Render: show.blade.php
                    ↓
┌─────────────────────────────────────────┐
│ DETAIL AKTIVITAS PAGE                  │
├─────────────────────────────────────────┤
│ TAB NAVIGATION:                         │
│ [📝 Data Teknis] [✅ Tindakan Lanjutan]│
├─────────────────────────────────────────┤
│                                         │
│ TAB CONTENT 1 (VISIBLE):                │
│ ┌─────────────────────────────────────┐ │
│ │ Form Input Data Teknis              │ │
│ │ - Catatan Teknis                    │ │
│ │ - Photo Before/After                │ │
│ │ - Keterangan Sparepart              │ │
│ │ - Status/Persentase                 │ │
│ │ [💾 Simpan Data Teknis]             │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ TAB CONTENT 2 (HIDDEN):                 │
│ ┌─────────────────────────────────────┐ │
│ │ (Hidden by default, show via JS)    │ │
│ │ - Summary Stats                     │ │
│ │ - List Tindakan Lanjutan            │ │
│ │ - [Kelola Tindakan Lanjutan] CTA    │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ JavaScript:                             │
│ switchTab('data-teknis')                │
│ switchTab('tindakan-lanjutan')          │
│                                         │
└─────────────────────────────────────────┘
                    ↓
User klik tab "✅ Tindakan Lanjutan"
                    ↓
JavaScript: switchTab('tindakan-lanjutan')
  - Hide #tab-content-data-teknis
  - Show #tab-content-tindakan-lanjutan
  - Update tab button styling
                    ↓
@include('karyawan.gedung.tindak-lanjut.tab-content')
                    ↓
┌──────────────────────────────────────────┐
│ TAB CONTENT: Tindakan Lanjutan          │
├──────────────────────────────────────────┤
│ ℹ️ Info Box                              │
│ 📊 Summary Stats (3 cards)               │
│ [➕ Kelola Tindakan Lanjutan] → link   │
│ 📋 List Tindakan untuk aktivitas ini     │
│    ├─ Tindakan 1 [✏️] [🗑️]            │
│    ├─ Tindakan 2 [✏️] [🗑️]            │
│    └─ ...                               │
│ 💡 Tip Box                              │
└──────────────────────────────────────────┘
                    ↓
User klik "Kelola Tindakan Lanjutan" button
                    ↓
Link to: route('karyawan.gedung.tindak-lanjut.index', $jadwal->id)
                    ↓
Route: GET /karyawan/gedung/aktivitas/{id}/tindak-lanjut
                    ↓
TindakLanjutController::index($jadwal)
                    ↓
Render: index.blade.php (detail view dengan form lengkap)
```

---

## 4. DATA RELATIONSHIPS

```
┌──────────────────────────┐
│    JadwalAktivitas       │
├──────────────────────────┤
│ id                       │
│ aktivitas_perawatan_id   │
│ tanggal_jadwal           │
│ tanggal_jatuh_tempo      │
│ status                   │
│ catatan_teknis           │
│ ... (other fields)       │
└──────────────────────────┘
         │
         │ 1 : Many
         │
         ▼
┌──────────────────────────┐
│   TindakLanjut           │
├──────────────────────────┤
│ id                       │
│ jadwal_aktivitas_id  ◄──┘
│ vendor                   │
│ jenis_perbaikan          │
│ biaya                    │
│ status                   │
│ catatan                  │
│ created_at, updated_at   │
└──────────────────────────┘

Status Options:
- pending (⏳)
- berjalan (⚙️)
- selesai (✅)
```

---

## 5. COMPONENT HIERARCHY

```
app.blade.php (Main Layout)
├── sidebar.blade.php
│   └── [Link: Tindakan Lanjutan] ◄── HERE
│
└── [Dynamic Page Content]
    ├── show.blade.php (Detail Aktivitas)
    │   ├── Tab Navigation
    │   │   ├── Tab Button: Data Teknis
    │   │   └── Tab Button: Tindakan Lanjutan
    │   │
    │   ├── #tab-content-data-teknis
    │   │   └── [Form Input Data Teknis]
    │   │
    │   ├── #tab-content-tindakan-lanjutan (hidden)
    │   │   └── @include('...tab-content.blade.php') ◄── COMPONENT
    │   │       ├── Info Box
    │   │       ├── Summary Stats
    │   │       ├── Button: Kelola Tindakan Lanjutan
    │   │       └── List Preview
    │   │
    │   └── [Tab Switcher JavaScript]
    │
    └── all-index.blade.php (Master View)
        ├── Header
        ├── Summary Stats (4 cards)
        ├── Search & Filter
        ├── List by Aktivitas
        └── [Filter/Search JavaScript]
```

---

## 6. WORKFLOW DIAGRAM: CRUD OPERATIONS

```
┌─────────────────────────────────────────────────────────┐
│         TINDAKAN LANJUTAN - CRUD FLOW                  │
└─────────────────────────────────────────────────────────┘

┌─ CREATE ─────────────────────────────────────────────┐
│ User: Klik "Kelola Tindakan Lanjutan"               │
│ ↓                                                    │
│ GET /karyawan/gedung/aktivitas/{id}/tindak-lanjut  │
│ ↓                                                    │
│ Show: index.blade.php (dengan form)                │
│ ↓                                                    │
│ User: Isi form & klik "Tambah"                     │
│ ↓                                                    │
│ POST /karyawan/gedung/aktivitas/{id}/tindak-lanjut│
│ ↓                                                    │
│ TindakLanjutController::store()                    │
│ ├─ Validate input                                  │
│ ├─ Create record                                   │
│ └─ Redirect with success message                  │
│                                                    │
└────────────────────────────────────────────────────┘

┌─ READ ───────────────────────────────────────────────┐
│ Display in two views:                               │
│                                                     │
│ 1. TAB CONTENT (all-index.blade.php tab):         │
│    @include('...tab-content.blade.php')            │
│    - Shows list for this jadwal only               │
│                                                     │
│ 2. MASTER VIEW (all-index.blade.php):             │
│    - Shows all tindakan grouped by jadwal         │
│                                                     │
└────────────────────────────────────────────────────┘

┌─ UPDATE ─────────────────────────────────────────────┐
│ User: Klik edit button                              │
│ ↓                                                    │
│ GET /karyawan/gedung/aktivitas/{id}/tindak-lanjut│
│ /{id}/edit (returns JSON)                          │
│ ↓                                                    │
│ JavaScript: Populate modal form with data          │
│ ↓                                                    │
│ User: Edit form & submit                           │
│ ↓                                                    │
│ PUT /karyawan/gedung/aktivitas/{id}/tindak-lanjut│
│ /{id}                                              │
│ ↓                                                    │
│ TindakLanjutController::update()                   │
│ ├─ Validate ownership                              │
│ ├─ Validate input                                  │
│ ├─ Update record                                   │
│ └─ Redirect with success message                  │
│                                                    │
└────────────────────────────────────────────────────┘

┌─ DELETE ─────────────────────────────────────────────┐
│ User: Klik delete button (with confirmation)        │
│ ↓                                                    │
│ DELETE /karyawan/gedung/aktivitas/{id}/            │
│ tindak-lanjut/{id}                                  │
│ ↓                                                    │
│ TindakLanjutController::destroy()                  │
│ ├─ Validate ownership                              │
│ ├─ Delete record                                   │
│ └─ Redirect with success message                  │
│                                                    │
└────────────────────────────────────────────────────┘
```

---

## 7. ROUTE STRUCTURE (NESTED)

```
GET /karyawan/gedung/tindak-lanjut
├─ TindakLanjutController::allIndex()
│  └─ all-index.blade.php (Master View)

GET /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut
├─ TindakLanjutController::index($jadwal)
│  └─ index.blade.php (Detail View with Form)

POST /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut
├─ TindakLanjutController::store($jadwal)
│  └─ Back with success

GET /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{id}/edit
├─ TindakLanjutController::edit($jadwal, $tindakLanjut)
│  └─ Return JSON (for modal)

PUT /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{id}
├─ TindakLanjutController::update($jadwal, $tindakLanjut)
│  └─ Back with success

DELETE /karyawan/gedung/aktivitas/{jadwal}/tindak-lanjut/{id}
├─ TindakLanjutController::destroy($jadwal, $tindakLanjut)
│  └─ Back with success
```

---

## 8. PERMISSION & SECURITY

```
┌────────────────────────────────────────┐
│  ROUTE PROTECTION                      │
├────────────────────────────────────────┤
│                                        │
│ Middleware: auth (authenticated)       │
│ Middleware: role:karyawan-gedung       │
│                                        │
│ Result: Only karyawan-gedung can       │
│ access these routes                    │
│                                        │
└────────────────────────────────────────┘

┌────────────────────────────────────────┐
│  DATA VALIDATION                       │
├────────────────────────────────────────┤
│                                        │
│ 1. Ownership Check:                    │
│    if (tindakLanjut->jadwal_id ≠       │
│        jadwal->id)                     │
│       → Return 404 error               │
│                                        │
│ 2. Input Validation:                   │
│    - vendor: required, max 255         │
│    - jenis_perbaikan: required, 255    │
│    - biaya: nullable, numeric, min:0   │
│    - status: required, enum            │
│    - catatan: nullable, max 1000       │
│                                        │
└────────────────────────────────────────┘
```

---

## 9. UI/UX FLOW

```
┌─────────────────────────────────────────────────────────┐
│           KARYAWAN GEDUNG JOURNEY MAP                   │
└─────────────────────────────────────────────────────────┘

START: Dashboard
   │
   ├─→ Path 1: Via Sidebar Menu
   │   ├─→ Click "Tindakan Lanjutan"
   │   ├─→ Master View (all-index.blade.php)
   │   │   ├─→ Browse all tindakan
   │   │   ├─→ Search/Filter
   │   │   └─→ Click aktivitas → go to detail
   │   │
   │   └─→ Detail View (index.blade.php)
   │       ├─→ See form & list for this aktivitas
   │       ├─→ Create new
   │       ├─→ Edit existing
   │       └─→ Delete item
   │
   └─→ Path 2: Via Detail Aktivitas
       ├─→ Click "Input Perawatan"
       ├─→ Open detail aktivitas (show.blade.php)
       │
       ├─→ Tab 1: Data Teknis
       │   ├─→ Fill technical data form
       │   └─→ Submit
       │
       └─→ Tab 2: Tindakan Lanjutan
           ├─→ Preview tindakan untuk aktivitas ini
           ├─→ Click "Kelola Tindakan Lanjutan"
           ├─→ Detail View (index.blade.php)
           │   ├─→ Add new tindakan
           │   ├─→ Edit existing
           │   └─→ Delete item
           │
           └─→ Back to Master View (sidebar)
```

---

## 10. STATUS INTEGRATION

| Komponen          | File                   | Status   |
| ----------------- | ---------------------- | -------- |
| Sidebar Link      | sidebar.blade.php      | ✅ Ready |
| Tab Navigation    | show.blade.php         | ✅ Ready |
| Tab Content       | show.blade.php         | ✅ Ready |
| Component Include | show.blade.php         | ✅ Ready |
| Tab Component     | tab-content.blade.php  | ✅ Ready |
| Master View       | all-index.blade.php    | ✅ Ready |
| Search/Filter JS  | all-index.blade.php    | ✅ Ready |
| Route allIndex    | web.php                | ✅ Ready |
| Method allIndex   | TindakLanjutController | ✅ Ready |

---

**Diagram Created:** 22 November 2025  
**Version:** 1.0  
**Status:** COMPLETE ✅
