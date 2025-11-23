# 📚 DOKUMENTASI LENGKAP - SISTEM ASSET MANAGEMENT LPSK

## 🎯 Ringkasan Project

**Nama Project:** Asset Management LPSK  
**Framework:** Laravel 12  
**Database:** MySQL  
**Frontend:** Blade Templates + Tailwind CSS  
**Role Management:** Spatie Laravel Permission  
**Versi:** 1.0.0  
**Status:** Development

---

## 🏗️ ARSITEKTUR SISTEM

### Teknologi Stack

```
Backend:
├── PHP 8.2+
├── Laravel 12.0
├── MySQL Database
├── Spatie Laravel Permission (Role & Permissions)
└── Eloquent ORM

Frontend:
├── Blade Templating
├── Tailwind CSS 3.1+
├── Vite 7.0+ (Asset Bundler)
└── Laravel Vite Plugin

Build & Development:
├── Composer (PHP Dependency Manager)
├── NPM (Node Package Manager)
├── Concurrently (Run multiple commands)
└── Laravel Pail (Log Viewer)
```

### Struktur Folder

```
project-root/
├── app/
│   ├── Console/
│   │   └── Kernel.php (Scheduled Tasks)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Autentikasi
│   │   │   ├── AktivitasController.php     # Admin Gedung
│   │   │   ├── GedungController.php        # Admin Gedung (CRUD Aset)
│   │   │   ├── KaryawanGedungController.php # Karyawan Input Data
│   │   │   ├── AtkController.php           # Admin ATK
│   │   │   ├── Atk_MasterController.php    # ATK Master Data
│   │   │   ├── Atk_ItemTypeController.php  # ATK Item Types
│   │   │   ├── SuperAdminController.php    # Super Admin
│   │   │   └── Controller.php              # Base Controller
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php                        # User Model dengan Roles
│   │   ├── AsetGedung.php                  # Asset Gedung Model
│   │   ├── AktivitasPerawatan.php          # Maintenance Activity Model
│   │   └── JadwalAktivitas.php             # Schedule Model
│   ├── Providers/
│   │   └── AppServiceProvider.php          # Service Registration
│   └── View/
│       └── Components/                     # Reusable Blade Components
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2025_11_19_040302_create_permission_tables.php     # Spatie
│   │   ├── 2025_11_21_121020_create_aset_gedungs_table.php    # Aset
│   │   ├── 2025_11_21_123108_create_aktivitas_perawatans_table.php
│   │   ├── 2025_11_21_140000_create_jadwal_aktivitas_table.php
│   │   ├── 2025_11_22_000001_create_atk_stok_barang_table.php
│   │   ├── 2025_11_22_000002_create_atk_items_table.php
│   │   ├── 2025_11_22_000003_create_atk_stock_movements_table.php
│   │   ├── 2025_11_22_000004_create_atk_item_types_table.php
│   │   ├── 2025_11_22_000005_alter_atk_items_add_jenis_id.php
│   │   ├── 2025_11_22_024254_add_technical_details_to_jadwal_aktivitas_table.php
│   │   └── 2025_11_22_025126_add_approval_fields_to_jadwal_aktivitas_table.php
│   ├── factories/
│   │   └── UserFactory.php
│   └── seeders/
├── resources/
│   ├── css/
│   │   └── app.css                         # Global Styles
│   ├── js/                                 # JavaScript
│   └── views/
│       ├── auth/                           # Login Form
│       ├── superadmin/                     # Super Admin Views
│       ├── admin/
│       │   └── gedung/                     # Admin Gedung Views
│       └── karyawan/
│           └── gedung/                     # Karyawan Gedung Views
├── routes/
│   ├── web.php                             # Web Routes
│   └── console.php                         # Console Commands
├── storage/
│   ├── app/
│   │   └── public/                         # File Storage (Photos, etc)
│   ├── framework/
│   └── logs/
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   ├── permission.php                      # Spatie Permission Config
│   └── ...
├── tests/
│   ├── Feature/
│   └── Unit/
├── vendor/                                 # PHP Dependencies
├── node_modules/                           # NPM Dependencies
├── public/                                 # Web Root
├── .env                                    # Environment Variables
├── composer.json                           # PHP Dependencies
├── package.json                            # NPM Dependencies
├── phpunit.xml                             # PHP Unit Test Config
├── vite.config.js                          # Vite Config
├── tailwind.config.js                      # Tailwind Config
├── postcss.config.js                       # PostCSS Config
└── artisan                                 # Laravel CLI
```

---

## 👥 SISTEM ROLE & AUTENTIKASI

### Role Mapping

| Role                | Deskripsi            | Akses                                          |
| ------------------- | -------------------- | ---------------------------------------------- |
| **superadmin**      | Administrator Sistem | Manage semua admin (gedung, atk, bmn)          |
| **admin-gedung**    | Admin Gedung         | Read-only laporan + approve/reject data teknis |
| **karyawan-gedung** | Karyawan Gedung      | Input data teknis perawatan                    |
| **admin-atk**       | Admin ATK/BMN        | Manage stok ATK dan barang                     |
| **admin-bmn**       | Admin BMN            | (Belum diimplementasikan)                      |

### User Default (Seeder)

```
1. Super Admin
   Email: superadmin@lpsk.go.id
   Password: password123
   Role: superadmin

2. Admin Gedung
   Email: admin-gedung@lpsk.go.id
   Password: password123
   Role: admin-gedung

3. Karyawan Gedung
   Email: karyawan@lpsk.go.id
   Password: password123
   Role: karyawan-gedung
```

### Authentikasi Flow

```
┌─────────────────────────────────────────────┐
│ Login Page (auth.login)                     │
│ - Email & Password Input                    │
│ - Remember Me Option                        │
└────────────┬────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────┐
│ AuthController::login()                     │
│ - Validate email & password                 │
│ - Check credentials with Auth::attempt()    │
└────────────┬────────────────────────────────┘
             │
    ┌────────┴─────────┐
    │                  │
    ▼                  ▼
┌─────────┐      ┌────────────┐
│ Success │      │   Failed   │
│ (200)   │      │ (401)      │
└────┬────┘      └────┬───────┘
     │                │
     ▼                ▼
┌──────────────┐  Back with Error
│ Check Role & │
│ Redirect:    │
│ - superadmin │
│ - admin-*    │
│ - karyawan-* │
└──────────────┘
```

---

## 📊 STRUKTUR DATABASE

### 1. **Users Table**

```sql
id                          BIGINT PRIMARY KEY
name                        VARCHAR(255)
email                       VARCHAR(255) UNIQUE
email_verified_at           TIMESTAMP NULL
password                    VARCHAR(255)
remember_token              VARCHAR(100) NULL
created_at                  TIMESTAMP
updated_at                  TIMESTAMP
```

### 2. **Roles & Permissions (Spatie)**

```
roles
├── id
├── name                     (superadmin, admin-gedung, etc)
├── guard_name              (web)
└── timestamps

permissions
├── id
├── name
├── guard_name
└── timestamps

role_has_permissions        (Pivot Table)
├── role_id
└── permission_id
```

### 3. **AsetGedung (Building Assets)**

```sql
id                          BIGINT PRIMARY KEY
jenis_aset                  VARCHAR(255)       # Type (AC, Door, Floor, etc)
lokasi_aset                 VARCHAR(255)       # Location (Building, Floor)
nama_aset                   VARCHAR(255)       # Asset Name
kategori                    ENUM(A, B, C)     # Category
merk                        VARCHAR(255) NULL  # Brand
nomor_seri                  VARCHAR(255) NULL  # Serial Number
kode_bmn                    VARCHAR(255) UNIQUE # BMN Code
area_penempatan             VARCHAR(255)       # Placement Area
tahun_pemasangan            YEAR NULL          # Installation Year
manual_book                 VARCHAR(255) NULL  # Path to Manual
foto_aset                   VARCHAR(255) NULL  # Path to Photo
created_at                  TIMESTAMP
updated_at                  TIMESTAMP
```

### 4. **AktivitasPerawatan (Maintenance Activities)**

```sql
id                          BIGINT PRIMARY KEY
aset_gedung_id              BIGINT FK          # Reference to AsetGedung
aktivitas_1                 VARCHAR(255)       # Primary Activity
aktivitas_2                 VARCHAR(255) NULL  # Secondary Activity
periode                     VARCHAR(255)       # Period (mingguan, bulanan, tahunan)
tanggal_mulai               DATE               # Start Date
created_at                  TIMESTAMP
updated_at                  TIMESTAMP
```

### 5. **JadwalAktivitas (Activity Schedule)**

```sql
id                          BIGINT PRIMARY KEY
aktivitas_perawatan_id      BIGINT FK          # Reference to AktivitasPerawatan
tanggal_jadwal              DATE               # Scheduled Date
tanggal_jatuh_tempo         DATE               # Due Date
status                      ENUM(pending, proses, selesai) # Status
catatan                     TEXT NULL          # Notes
tanggal_selesai             TIMESTAMP NULL     # Completion Date
persentase_selesai          INT DEFAULT 0     # Completion %

-- Technical Data Fields (Added 2025-11-22)
catatan_teknis              TEXT NULL          # Technical Notes
photo_before                VARCHAR(255) NULL  # Path to Before Photo
photo_after                 VARCHAR(255) NULL  # Path to After Photo
keterangan_sparepart        TEXT NULL          # Sparepart Description

-- Approval System Fields (Added 2025-11-22)
approval_status             ENUM(pending, approved, rejected) DEFAULT pending
rejection_reason            TEXT NULL          # Reason if rejected
approved_at                 TIMESTAMP NULL     # Approval Time
approved_by                 BIGINT FK NULL     # Admin who approved

created_at                  TIMESTAMP
updated_at                  TIMESTAMP

INDEXES:
- tanggal_jadwal
- tanggal_jatuh_tempo
- status
```

### 6. **ATK Tables (Stock Management)**

```sql
atk_item_types              # Item type master
├── id
├── nama_jenis             # Type name
└── timestamps

atk_items                   # Item master
├── id
├── nama_barang            # Item name
├── jenis_id               # Reference to atk_item_types
├── satuan                 # Unit (pcs, box, etc)
├── harga_satuan           # Unit price
└── timestamps

atk_stok_barargs           # Stock balance
├── id
├── atk_item_id            # Reference to atk_items
├── jumlah_stok            # Current stock
└── timestamps

atk_stock_movements        # Stock movements log
├── id
├── atk_item_id
├── tipe_gerakan           # masuk/keluar
├── jumlah                 # Quantity
├── alasan                 # Reason
└── timestamps
```

---

## 🚀 ROUTES MAPPING

### Public Routes

```php
GET  /login                  # Show login form
POST /login                  # Process login
POST /logout                 # Process logout
```

### Super Admin Routes

```
Prefix: /superadmin
Middleware: auth, role:superadmin

GET  /dashboard              # Dashboard
GET  /gedung                 # List admin-gedung
GET  /gedung/create          # Create admin-gedung
POST /admin                  # Store admin
DELETE /admin/{user}         # Delete admin

Similar routes for:
- /atk (Admin ATK)
- /bmn (Admin BMN)
```

### Admin Gedung Routes (Read-Only)

```
Prefix: /gedung
Middleware: auth, role:admin-gedung

GET  /dashboard              # Dashboard
GET  /aktivitas              # List activities
GET  /aktivitas/{jadwal}     # View detail (READ-ONLY)
POST /aktivitas/{jadwal}/approve      # Approve data teknis
POST /aktivitas/{jadwal}/reject       # Reject data teknis
GET  /aktivitas/filter/status         # Filter by status
GET  /aktivitas/near-due-date         # Near due activities
GET  /aktivitas/overdue               # Overdue activities
GET  /api/aktivitas/sidebar           # Sidebar data (API)

GET  /aset                   # List assets
GET  /aset/create            # Create asset form
POST /aset                   # Store asset
GET  /aset/{aset}/edit       # Edit asset form
PUT  /aset/{aset}            # Update asset
DELETE /aset/{aset}          # Delete asset

GET  /perawatan              # List maintenance activities
GET  /perawatan/create       # Create form
POST /perawatan              # Store
GET  /perawatan/{perawatan}/edit
PUT  /perawatan/{perawatan}
DELETE /perawatan/{perawatan}
```

### Karyawan Gedung Routes (Input Data)

```
Prefix: /karyawan/gedung
Middleware: auth, role:karyawan-gedung

GET  /dashboard              # Dashboard
GET  /aktivitas              # List tasks
GET  /aktivitas/{jadwal}     # View detail (with form)
POST /aktivitas/{jadwal}/start                   # Start work
PUT  /aktivitas/{jadwal}/technical               # Update technical data
```

### Admin ATK Routes

```
Prefix: /atk
Middleware: auth, role:admin-atk

GET  /dashboard              # Dashboard
GET  /master                 # List items
GET  /master/create          # Create item form
POST /master                 # Store item
GET  /master/{id}/edit       # Edit form
PUT  /master/{id}            # Update item
DELETE /master/{id}          # Delete item

GET  /jenis                  # List item types
GET  /jenis/create
POST /jenis
GET  /jenis/{id}/edit
PUT  /jenis/{id}
DELETE /jenis/{id}
```

---

## 🔄 WORKFLOW DAN PROSES

### A. Workflow Persetujuan Data Teknis (Approval/Rejection)

```
START
 │
 ├─► KARYAWAN INPUT DATA
 │   ├─ Status: approval_status = 'pending'
 │   ├─ Isi: catatan_teknis, photo_before, etc
 │   └─ Submit Form
 │
 ├─► ADMIN REVIEW
 │   ├─ Buka detail aktivitas
 │   ├─ Review data teknis yang diinput
 │   └─ Pilih: APPROVE atau REJECT
 │
 ├─────┬──────────┬──────────┐
 │     │          │          │
 ▼     ▼          ▼          ▼
APPROVED  REJECTED  PENDING  WAIT
 │        │
 │        └─► approval_status = 'rejected'
 │            rejection_reason = "Alasan rejection"
 │            ↓
 │        KARYAWAN MELIHAT REJECTION
 │            ↓
 │        KARYAWAN PERBAIKI DATA
 │            ↓
 │        SUBMIT ULANG (Reset ke PENDING)
 │            ↓
 │        BACK TO ADMIN REVIEW
 │
 └─► approval_status = 'approved'
     approved_at = now()
     approved_by = admin.id
     ↓
     FINAL (Tidak bisa edit lagi)
     ↓
 END
```

### B. Status Approval Explanation

| Status       | Deskripsi             | Aksi Karyawan      | Aksi Admin                      |
| ------------ | --------------------- | ------------------ | ------------------------------- |
| **pending**  | Menunggu review admin | ✏️ Bisa edit       | 👁️ Bisa review & approve/reject |
| **approved** | Data sudah final      | ❌ Tidak bisa edit | ✅ Sudah selesai                |
| **rejected** | Data ditolak          | 🔧 HARUS perbaiki  | ⏳ Menunggu data baru           |

### C. Workflow Penyelesaian Pekerjaan

```
1. KARYAWAN LIHAT DETAIL AKTIVITAS
   ├─ Informasi Aset
   ├─ Deskripsi Pekerjaan
   ├─ Deadline (Tanggal Jatuh Tempo)
   └─ Status Approval Sebelumnya

2. KARYAWAN INPUT DATA TEKNIS (Form)
   ├─ Catatan Teknis (wajib)
   ├─ Photo Before (wajib)
   ├─ Photo After (opsional)
   ├─ Keterangan Sparepart (opsional)
   ├─ Status Pekerjaan: pending/proses/selesai
   └─ Persentase Selesai: 0-100%

3. KARYAWAN KLIK "SIMPAN DATA TEKNIS"
   ├─ Validasi form
   ├─ Upload photos ke storage/perawatan/before & after
   ├─ Reset approval_status ke 'pending' (fresh review)
   └─ Redirect ke detail aktivitas

4. ADMIN REVIEW
   ├─ Buka detail aktivitas
   ├─ Baca catatan teknis
   ├─ Lihat photos before/after
   ├─ Validate data lengkap
   └─ Klik APPROVE atau REJECT

5. JIKA APPROVED
   ├─ Status menjadi 'approved'
   ├─ Approved time & admin recorded
   ├─ Pekerjaan dianggap selesai (dari perspektif approval)
   └─ Karyawan tidak perlu input ulang

6. JIKA REJECTED
   ├─ Status menjadi 'rejected'
   ├─ Admin tulis alasan rejection
   ├─ Karyawan menerima notifikasi
   ├─ Karyawan buka form lagi
   ├─ Karyawan melihat alasan rejection
   ├─ Karyawan perbaiki data sesuai feedback
   └─ Karyawan submit ulang (LOOP kembali ke step 3)
```

---

## 📁 PENJELASAN MODEL

### Model: User

```php
class User extends Authenticatable {
    use HasFactory, Notifiable, HasRoles;  // Spatie Roles

    // Attributes
    - name
    - email
    - password (hashed)

    // Methods
    - assignRole($role)      // Assign role ke user
    - hasRole($role)         // Check if user has role
}
```

### Model: AsetGedung

```php
class AsetGedung extends Model {
    // Attributes
    - jenis_aset             // AC, Pintu, Lantai, etc
    - lokasi_aset            // Bangunan, Lantai
    - nama_aset              // Specific asset name
    - kategori               // A, B, C (Priority)
    - merk                   // Brand/Manufacturer
    - nomor_seri             // Serial number (unique)
    - kode_bmn               // BMN Code
    - area_penempatan        // Placement location
    - tahun_pemasangan       // Year installed
    - manual_book            // Path to manual file
    - foto_aset              // Path to asset photo

    // Relationships
    - hasMany(AktivitasPerawatan)

    // Methods
    - generateSerialNumber() // Generate AST-YYYY-XXXXX
}
```

### Model: AktivitasPerawatan

```php
class AktivitasPerawatan extends Model {
    // Attributes
    - aset_gedung_id         // FK to AsetGedung
    - aktivitas_1            // Primary maintenance activity
    - aktivitas_2            // Secondary activity (optional)
    - periode                // mingguan/bulanan/tahunan/2-12 bulan
    - tanggal_mulai          // Start date

    // Relationships
    - belongsTo(AsetGedung)
    - hasMany(JadwalAktivitas)
}
```

### Model: JadwalAktivitas

```php
class JadwalAktivitas extends Model {
    // Schedule Fields
    - aktivitas_perawatan_id // FK to AktivitasPerawatan
    - tanggal_jadwal         // Scheduled date
    - tanggal_jatuh_tempo    // Due date
    - status                 // pending/proses/selesai
    - catatan                // General notes
    - tanggal_selesai        // Actual completion date
    - persentase_selesai     // Completion percentage (0-100)

    // Technical Data Fields (NEW)
    - catatan_teknis         // Technical notes from karyawan
    - photo_before           // Path to before photo
    - photo_after            // Path to after photo
    - keterangan_sparepart   // Sparepart details

    // Approval Fields (NEW)
    - approval_status        // pending/approved/rejected
    - rejection_reason       // Why rejected (if applicable)
    - approved_at            // When approved
    - approved_by            // Which admin approved

    // Relationships
    - belongsTo(AktivitasPerawatan)

    // Scopes
    - nearDueDate()          // Due in next 3 days
    - overdue()              // Past due date
    - byStatus($status)      // Filter by status

    // Methods
    - isOverdue()            // Boolean check
    - isNearDueDate()        // Boolean check
    - getStatusColor()       // For UI badges
    - getDueDateBadge()      // Color based on deadline
}
```

---

## 🎛️ PENJELASAN CONTROLLER

### AuthController

```php
// Responsibilities:
- showLoginForm()     // Display login form
- login()             // Process login, validate credentials
- logout()            // Process logout

// Features:
- Role-based redirect after login
- Session management
- Remember me functionality
```

### AktivitasController

```php
// Responsibilities (Admin Gedung):
- index()             // List all jadwal aktivitas
- show()              // Show detail jadwal
- approveTechnicalData()  // Admin approve karyawan's data
- rejectTechnicalData()   // Admin reject with reason
- filterByStatus()    // Filter jadwal by status
- nearDueDate()       // Get activities near deadline
- overdue()           // Get overdue activities
- getSidebarData()    // Get data for sidebar (API)

// Permissions:
- Only admin-gedung can access
- READ-ONLY untuk aktivitas
- Can approve/reject technical data
```

### GedungController

```php
// Responsibilities:
- dashboard()         // Display dashboard with stats
- indexAset()         // List all assets
- createAset()        // Show create asset form
- storeAset()         // Save new asset
- editAset()          // Show edit form
- updateAset()        // Update asset
- destroyAset()       // Delete asset

- indexPerawatan()    // List maintenance activities
- createPerawatan()   // Create form
- storePerawatan()    // Store
- editPerawatan()     // Edit form
- updatePerawatan()   // Update
- destroyPerawatan()  // Delete

// Permissions:
- Only admin-gedung can access
- Full CRUD for assets and activities
```

### KaryawanGedungController

```php
// Responsibilities:
- dashboard()         // Show karyawan dashboard
- index()             // List aktivitas to work on
- show()              // Show detail + form for input
- updateTechnicalData()  // Save technical data & photos
- startWork()         // Start work on aktivitas

// Features:
- Photo upload (before/after)
- Form validation
- Status tracking
- Auto-reset approval status on update
- Redirect with success messages

// Permissions:
- Only karyawan-gedung can access
- Can update technical data
- Can upload photos
```

### SuperAdminController

```php
// Responsibilities:
- dashboard()         // Super admin dashboard
- indexGedung()       // List admin-gedung
- createGedung()      // Create admin-gedung form
- indexAtk()          // List admin-atk
- createAtk()         // Create admin-atk form
- indexBmn()          // List admin-bmn
- createBmn()         // Create admin-bmn form
- storeAdmin()        // Store new admin with role
- destroyAdmin()      // Delete admin

// Features:
- User creation with role assignment
- Password hashing
- User deletion
```

---

## 🎨 VIEW STRUCTURE

### Layout Hierarchy

```
auth/
├── login.blade.php                    # Login form

superadmin/
├── dashboard.blade.php
├── gedung/
│   ├── index.blade.php
│   └── create.blade.php
├── atk/
│   ├── index.blade.php
│   └── create.blade.php
└── bmn/

admin/
├── gedung/
│   ├── layouts/
│   │   ├── app.blade.php              # Main layout (Blue theme)
│   │   └── sidebar.blade.php          # Sidebar navigation
│   ├── dashboard.blade.php
│   ├── aktivitas/
│   │   ├── index.blade.php
│   │   └── show.blade.php             # READ-ONLY detail
│   ├── aset/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   └── perawatan/
│       ├── index.blade.php
│       ├── create.blade.php
│       ├── edit.blade.php
│       └── show.blade.php

karyawan/
└── gedung/
    ├── layouts/
    │   ├── app.blade.php              # Main layout (Green theme)
    │   └── sidebar.blade.php
    ├── dashboard.blade.php
    └── aktivitas/
        ├── index.blade.php
        └── show.blade.php             # Form untuk input data teknis
```

### Theme Differentiation

**Admin Gedung (Blue Theme)**

-   Sidebar: Blue gradient
-   Badge: "ℹ️ Mode Laporan"
-   Purpose: Read-only + Approve/Reject

**Karyawan Gedung (Green Theme)**

-   Sidebar: Green gradient
-   Badge: "⚠️ Mode Input Karyawan"
-   Purpose: Input technical data

---

## 📸 FITUR UPLOAD PHOTO

### Storage Configuration

```
Storage Disk: public
Base Path: storage/app/public/

Photo Before: perawatan/before/
Photo After: perawatan/after/

Access URL: /storage/perawatan/before/{filename}
```

### Validation Rules

```
- Format: JPG, PNG, JPEG
- Max Size: 5MB (5120 KB)
- Required: photo_before (wajib)
- Optional: photo_after
```

### Implementation

```php
// Upload
$file->store('perawatan/before', 'public');

// Access in View
<img src="{{ asset('storage/' . $jadwal->photo_before) }}">

// Delete old file
Storage::disk('public')->delete($jadwal->photo_before);
```

---

## 🔐 SECURITY FEATURES

### Authentication

-   Laravel's built-in Auth guard
-   Password hashing (bcrypt)
-   Session-based authentication
-   CSRF protection

### Authorization

-   Spatie Laravel Permission package
-   Role-based access control (RBAC)
-   Middleware: `role:admin-gedung`, `role:karyawan-gedung`, etc
-   Automatic redirect on unauthorized access

### Data Validation

-   Server-side validation on all forms
-   File type & size validation
-   Email uniqueness checking
-   Password requirements (min 8 characters)

### Database Safety

-   Foreign key constraints
-   Soft delete capable
-   Timestamps for audit trail
-   Cascading deletes

---

## 🛠️ SETUP & RUNNING

### Prerequisites

```bash
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL 8.0+
```

### Installation

```bash
# Clone repository
git clone <repo-url>
cd asset-management-lpsk

# PHP Dependencies
composer install

# Create .env file
cp .env.example .env
php artisan key:generate

# Database Setup
- Create database: asset_management_lpsk
- Configure DB in .env

# Run migrations
php artisan migrate

# Run seeders (create sample data)
php artisan db:seed

# NPM Dependencies
npm install

# Build assets
npm run build

# For development with hot reload
npm run dev
```

### Running

```bash
# Option 1: Using Artisan (Single command)
php artisan serve

# Option 2: Using Concurrently (Recommended for development)
composer run dev

# This will run:
# - PHP server on http://localhost:8000
# - Queue listener for background jobs
# - Log viewer (Pail)
# - Vite development server
```

### Access Application

```
URL: http://localhost:8000
Login: Use credentials from seeder
- superadmin@lpsk.go.id / password123
- admin-gedung@lpsk.go.id / password123
- karyawan@lpsk.go.id / password123
```

---

## 📝 BEST PRACTICES & CODING STANDARDS

### Naming Conventions

-   **Models**: Singular, PascalCase (User, AsetGedung, JadwalAktivitas)
-   **Tables**: Plural, snake_case (users, aset_gedungs, jadwal_aktivitas)
-   **Controllers**: PascalCase + "Controller" suffix (AuthController, GedungController)
-   **Methods**: camelCase, verb-based (createAset, storeAset, updateAset)
-   **Routes**: lowercase with hyphens (admin-gedung, admin-atk)
-   **Variables**: camelCase (jadwals, approved_at, rejection_reason)
-   **Constants**: UPPERCASE_SNAKE_CASE

### File Structure

-   **One model per file**
-   **One controller per resource** (mostly)
-   **Separate view folders by role/domain**
-   **Keep controllers focused** (single responsibility)

### Code Style

```php
// ✅ Good
public function approveTechnicalData(JadwalAktivitas $jadwal)
{
    if (!$jadwal->catatan_teknis || !$jadwal->photo_before) {
        return back()->with('error', 'Data belum lengkap');
    }

    $jadwal->update([...]);
    return back()->with('success', 'Approved!');
}

// ❌ Avoid
public function approve($id)  // Too generic
{
    $j = JadwalAktivitas::find($id);  // Unclear variable
    $j->update(['approval_status' => 'approved']);  // No validation
    return redirect('/aktivitas');  // No feedback
}
```

---

## 🧪 TESTING

### Available Test Commands

```bash
# Run all tests
composer run test

# Run specific test file
php artisan test tests/Feature/AuthTest.php

# Run tests with coverage
php artisan test --coverage
```

### Testing Workflow Approval

```bash
# 1. Create test data
- Create AsetGedung
- Create AktivitasPerawatan
- Create JadwalAktivitas

# 2. Test karyawan input
- Login as karyawan
- Upload photos
- Submit data

# 3. Test admin approval
- Login as admin
- Verify data
- Approve or reject
```

---

## 📊 DATABASE SCHEMA SUMMARY

```
┌─────────────────────────────────────────────────┐
│ Users (Authentication)                          │
└──────────────────────┬──────────────────────────┘
                       │ hasRoles
                       │ (Spatie)
                       ▼
┌─────────────────────────────────────────────────┐
│ Roles (superadmin, admin-gedung, karyawan-*)   │
└──────────────────────┬──────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────┐
│ AsetGedung (Assets)                             │
└──────────────────────┬──────────────────────────┘
                       │ hasMany
                       ▼
┌─────────────────────────────────────────────────┐
│ AktivitasPerawatan (Maintenance Activities)     │
└──────────────────────┬──────────────────────────┘
                       │ hasMany
                       ▼
┌─────────────────────────────────────────────────┐
│ JadwalAktivitas (Schedules)                    │
│ - Status (pending/proses/selesai)              │
│ - Approval (pending/approved/rejected)         │
│ - Technical Data (notes, photos, spareparts)   │
│ - Approval Tracking (who approved, when)       │
└─────────────────────────────────────────────────┘
```

---

## 🎯 DEVELOPMENT WORKFLOW

### Feature Development Checklist

```
1. Database Layer
   ☐ Create migration
   ☐ Update Model (fillable, casts, relationships)
   ☐ Test migration

2. Backend Logic
   ☐ Create/update Controller method
   ☐ Add validation
   ☐ Add error handling
   ☐ Test with Artisan tinker

3. Frontend
   ☐ Create/update Blade template
   ☐ Add form or display
   ☐ Link routes
   ☐ Add error messages

4. Routes
   ☐ Add route in web.php
   ☐ Apply correct middleware
   ☐ Name route for helper functions

5. Testing
   ☐ Manual testing via browser
   ☐ Test with different roles
   ☐ Test error cases
   ☐ Check file uploads work

6. Documentation
   ☐ Update this file
   ☐ Add inline code comments
   ☐ Document API endpoints if applicable
```

### Common Commands

```bash
# Create migration
php artisan make:migration create_table_name

# Create model with migration
php artisan make:model ModelName -m

# Create controller
php artisan make:controller ControllerName

# Create seeder
php artisan make:seeder SeederName

# Database
php artisan migrate               # Run migrations
php artisan migrate:rollback      # Rollback last batch
php artisan migrate:refresh       # Reset & re-run
php artisan db:seed               # Run all seeders

# Cache
php artisan cache:clear
php artisan config:cache

# Tinker (Interactive CLI)
php artisan tinker
> $user = User::find(1);
> $user->assignRole('admin-gedung');
```

---

## 📞 COMMON ISSUES & SOLUTIONS

### Issue: Photos not showing

```
Solution:
1. Check file path in database
2. Verify storage/app/public/ folder exists
3. Run: php artisan storage:link
4. Check public/storage symlink points to storage/app/public
```

### Issue: Role not applying

```
Solution:
1. Check user has role: $user->roles
2. Clear cache: php artisan cache:clear
3. Verify middleware: role:admin-gedung
4. Check route middleware applied
```

### Issue: Migration fails

```
Solution:
1. Check table already exists
2. Check foreign key references exist
3. Use --force flag: php artisan migrate --force
4. Check database collation matches
```

### Issue: Upload fails

```
Solution:
1. Check storage/app/public/ permissions (755)
2. Verify disk config in config/filesystems.php
3. Check max file size: php.ini upload_max_filesize
4. Check form enctype: enctype="multipart/form-data"
```

---

## 📚 RESOURCES

-   **Laravel Documentation**: https://laravel.com/docs
-   **Spatie Permission**: https://spatie.be/docs/laravel-permission
-   **Blade Templates**: https://laravel.com/docs/blade
-   **Eloquent ORM**: https://laravel.com/docs/eloquent

---

**Last Updated**: 2025-11-22  
**Version**: 1.0.0  
**Status**: Development Complete (Initial Phase)

---

Dokumentasi ini akan terus diupdate seiring pengembangan project lebih lanjut.
