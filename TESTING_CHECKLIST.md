# ✅ TINDAKAN LANJUTAN - TESTING CHECKLIST

**Version:** 2.0 - Form Input Update
**Date:** 2025

---

## 🧪 PRE-LAUNCH TESTING

### Test 1: Page Load & Display ✓

-   [ ] Navigate to `/karyawan/gedung/tindak-lanjut`
-   [ ] Page load successfully
-   [ ] Summary cards display (Total, Pending, Berjalan, Selesai)
-   [ ] "➕ Tambah Tindakan" button visible in header
-   [ ] Search input & status filter visible
-   [ ] No errors in browser console

### Test 2: Toggle Add Form ✓

-   [ ] Click "➕ Tambah Tindakan" button
-   [ ] Form appear smoothly with animation
-   [ ] Form contain all 6 fields:
    -   [ ] Pilih Aktivitas (select dropdown)
    -   [ ] Vendor (text input)
    -   [ ] Jenis Perbaikan (text input)
    -   [ ] Biaya (currency input with Rp prefix)
    -   [ ] Status (select dropdown)
    -   [ ] Catatan (textarea)
-   [ ] Submit button say "Simpan Tindakan Lanjutan"
-   [ ] Cancel button work properly
-   [ ] Click "Batal" button → form hide
-   [ ] Click "➕ Tambah Tindakan" again → form appear again

### Test 3: Form Validation (Frontend) ✓

-   [ ] Leave "Pilih Aktivitas" empty
    -   [ ] Cannot submit (HTML5 required)
    -   [ ] Browser show "Please select an item"
-   [ ] Leave "Vendor" empty
    -   [ ] Cannot submit (HTML5 required)
-   [ ] Leave "Jenis Perbaikan" empty
    -   [ ] Cannot submit (HTML5 required)
-   [ ] Leave "Status" empty
    -   [ ] Cannot submit (HTML5 required)
-   [ ] Can leave "Biaya" empty ✅
-   [ ] Can leave "Catatan" empty ✅
-   [ ] Enter negative number in "Biaya"
    -   [ ] Input field should not allow (min:0 attribute)

### Test 4: Form Submission (Valid Data) ✓

-   [ ] Select aktivitas from dropdown
-   [ ] Enter vendor name: "PT. Mitra Teknis"
-   [ ] Enter jenis perbaikan: "Perbaikan AC Unit"
-   [ ] Enter biaya: "2500000"
-   [ ] Select status: "Pending" (or Berjalan, or Selesai)
-   [ ] Enter catatan: "Perlu koordinasi dengan tenant"
-   [ ] Click "Simpan Tindakan Lanjutan"
-   [ ] Form submit successfully
-   [ ] Page redirect to same page (/karyawan/gedung/tindak-lanjut)
-   [ ] Success message displayed:
    -   [ ] "✓ Tindakan lanjutan berhasil ditambahkan!"
-   [ ] Form reset/hide after submit
-   [ ] New tindakan appear in list below

### Test 5: Form Submission (Minimal Data) ✓

-   [ ] Fill only REQUIRED fields:
    -   [ ] Pilih Aktivitas (dropdown)
    -   [ ] Vendor (text)
    -   [ ] Jenis Perbaikan (text)
    -   [ ] Status (select)
-   [ ] Leave Biaya empty ✓
-   [ ] Leave Catatan empty ✓
-   [ ] Click "Simpan"
-   [ ] Should submit successfully
-   [ ] Biaya should be NULL in database
-   [ ] Catatan should be NULL in database

### Test 6: Activation Dropdown Populated ✓

-   [ ] Click "Pilih Aktivitas" dropdown
-   [ ] Should show list of all aktivitas
-   [ ] Each option should display:
    -   [ ] Aktivitas name (aktivitas_1)
    -   [ ] Aset name (nama_aset)
    -   [ ] Format: "Aktivitas - Asset"
-   [ ] Can select any aktivitas
-   [ ] Selection should stick (selected value visible)

### Test 7: Status Dropdown Options ✓

-   [ ] Click "Status" dropdown
-   [ ] Show 3 options:
    -   [ ] ⏳ Pending
    -   [ ] ⚙️ Berjalan
    -   [ ] ✅ Selesai
-   [ ] Default selected = Pending (first time)
-   [ ] Can change to any option
-   [ ] Selection should stick

### Test 8: Search Functionality ✓

-   [ ] Add multiple tindakan with different vendors
-   [ ] Type vendor name in search input
    -   [ ] Example: type "Mitra"
    -   [ ] List filter in real-time
    -   [ ] Show only tindakan with vendor containing "Mitra"
-   [ ] Clear search input
    -   [ ] List show all tindakan again
-   [ ] Search is case-insensitive
    -   [ ] Type "mitra" (lowercase) → match "Mitra"
-   [ ] Search by jenis_perbaikan
    -   [ ] Type "AC" → show AC-related repairs
-   [ ] Search by aset name
    -   [ ] Type aset name → show matching tindakan

### Test 9: Status Filter ✓

-   [ ] Add tindakan with different statuses
-   [ ] Click "Semua Status" dropdown
-   [ ] Default = "Semua Status" (show all)
-   [ ] Select "⏳ Pending"
    -   [ ] List show only pending tindakan
-   [ ] Select "⚙️ Berjalan"
    -   [ ] List show only berjalan tindakan
-   [ ] Select "✅ Selesai"
    -   [ ] List show only selesai tindakan
-   [ ] Select "Semua Status"
    -   [ ] List show all tindakan again

### Test 10: Combined Search + Filter ✓

-   [ ] Type vendor name in search
-   [ ] Select status from filter
-   [ ] Both filters should apply together
    -   [ ] Show only tindakan matching BOTH conditions
-   [ ] Example:
    -   [ ] Search: "Mitra"
    -   [ ] Status: "Pending"
    -   [ ] Should show only pending tindakan from vendor "Mitra"

### Test 11: List Display ✓

-   [ ] Each tindakan in list show:
    -   [ ] Status badge (color-coded)
    -   [ ] Jenis perbaikan (large text)
    -   [ ] Vendor name
    -   [ ] Biaya (formatted as Rp 1.000.000)
    -   [ ] Created date & time
    -   [ ] Catatan (if exists)
-   [ ] List grouped by aktivitas
    -   [ ] Each aktivitas group have header with:
        -   [ ] Aktivitas name
        -   [ ] Aset name
        -   [ ] Jadwal date
        -   [ ] "Lihat Detail" button

### Test 12: Quick Action Buttons ✓

-   [ ] Each tindakan show 2 buttons on right:
    -   [ ] ✏️ Edit button
    -   [ ] 🗑️ Delete button
-   [ ] Click ✏️ Edit
    -   [ ] Navigate to detail page
    -   [ ] Should allow edit
-   [ ] Click 🗑️ Delete
    -   [ ] Show confirmation
    -   [ ] On confirm, delete tindakan
    -   [ ] List update

### Test 13: Summary Cards Update ✓

-   [ ] Add new tindakan with status "Pending"
-   [ ] "⏳ Pending" card count increase by 1
-   [ ] "TOTAL" card count increase by 1
-   [ ] Add tindakan with status "Berjalan"
-   [ ] "⚙️ Berjalan" card count increase by 1
-   [ ] Add tindakan with status "Selesai"
-   [ ] "✅ Selesai" card count increase by 1

### Test 14: Responsive Design ✓

-   [ ] Test on Desktop (1920px width)
    -   [ ] Form layout = 2 columns
    -   [ ] Summary cards = 4 columns
    -   [ ] List = full width
-   [ ] Test on Tablet (768px width)
    -   [ ] Form layout = 2 columns (responsive)
    -   [ ] Summary cards = maybe wrap
    -   [ ] List = readable
-   [ ] Test on Mobile (375px width)
    -   [ ] Form layout = 1 column
    -   [ ] Summary cards = stack vertically
    -   [ ] List = readable
    -   [ ] Button text = visible
    -   [ ] Search input = full width

### Test 15: Error Handling ✓

-   [ ] Try to submit without selecting aktivitas
    -   [ ] Should show validation error
    -   [ ] Should NOT submit
-   [ ] Try to select non-existent aktivitas (hack URL)
    -   [ ] Should show error message
-   [ ] Network error during submit
    -   [ ] Should handle gracefully
    -   [ ] Show error message
    -   [ ] Form data should persist (not cleared)

### Test 16: Success Message ✓

-   [ ] After successful submission
    -   [ ] Green success banner appear at top
    -   [ ] Message: "✓ Tindakan lanjutan berhasil ditambahkan!"
    -   [ ] Banner disappear after page reload
-   [ ] After successful update
    -   [ ] Green success banner appear
    -   [ ] Message: "✓ Tindakan lanjutan berhasil diperbarui!"
-   [ ] After successful delete
    -   [ ] Green success banner appear
    -   [ ] Message: "✓ Tindakan lanjutan berhasil dihapus!"

### Test 17: Navigation & Links ✓

-   [ ] "Lihat Detail" button on aktivitas group
    -   [ ] Click → navigate to aktivitas detail page
    -   [ ] Should show detail page correctly
-   [ ] Sidebar "Tindakan Lanjutan" menu
    -   [ ] Click → come to /karyawan/gedung/tindak-lanjut
    -   [ ] Page load correctly
-   [ ] From aktivitas detail tab
    -   [ ] Click "✅ Tindakan Lanjutan" tab
    -   [ ] Show tab content (different view)

### Test 18: Session Messages ✓

-   [ ] Success messages persist across redirects
-   [ ] Error messages display properly
-   [ ] Messages clear after page reload
-   [ ] Multiple messages work correctly

### Test 19: Database Integrity ✓

-   [ ] After form submit, check database:
    -   [ ] New TindakLanjut record created
    -   [ ] All fields saved correctly
    -   [ ] jadwal_aktivitas_id = selected jadwal
    -   [ ] vendor = input value
    -   [ ] jenis_perbaikan = input value
    -   [ ] biaya = input value or NULL
    -   [ ] status = selected value
    -   [ ] catatan = input value or NULL
    -   [ ] created_at = current timestamp
    -   [ ] deleted_at = NULL (soft delete)

### Test 20: Permissions & Security ✓

-   [ ] Only logged-in users can access
-   [ ] Only karyawan-gedung role can access
-   [ ] Try access as admin user
    -   [ ] Should show 403 Forbidden
-   [ ] Try access as other role
    -   [ ] Should show 403 Forbidden

---

## 🎯 ACCEPTANCE CRITERIA

**All tests above must PASS before production deployment!**

-   ✅ Form input functional
-   ✅ Form validation working
-   ✅ Form submission successful
-   ✅ Database save correct
-   ✅ Search & filter functional
-   ✅ UI responsive
-   ✅ No console errors
-   ✅ Success messages display
-   ✅ List update after submit
-   ✅ Summary cards update

---

## 📝 NOTES

-   Form should use smooth scroll when toggled
-   Form should reset after successful submit
-   Form should hide after successful submit
-   List should refresh without page reload (ideally)
-   All timestamps should be readable format
-   Currency format should be "Rp 1.000.000"
-   Status badges should have proper colors

---

## 🚀 DEPLOYMENT CHECKLIST

Before deploying to production:

-   [ ] All tests above PASSED
-   [ ] Code reviewed & approved
-   [ ] Database migration run
-   [ ] Static assets compiled (Vite/Laravel Mix)
-   [ ] Environment variables set correctly
-   [ ] Cache cleared: `php artisan cache:clear`
-   [ ] Routes cached: `php artisan route:cache`
-   [ ] Config cached: `php artisan config:cache`
-   [ ] Backup database before deploy
-   [ ] Test on staging environment
-   [ ] Monitor logs after deployment
-   [ ] Verify functionality with real user

---

**Status: Ready for Testing Phase**
