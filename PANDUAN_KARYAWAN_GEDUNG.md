# 📘 PANDUAN LENGKAP - KARYAWAN GEDUNG

## 🎯 OVERVIEW SISTEM KARYAWAN GEDUNG

Sistem ini dirancang khusus untuk **Karyawan Gedung (Building Maintenance Staff)** agar dapat dengan mudah:

1. ✅ Melihat daftar pekerjaan yang perlu dikerjakan
2. ✅ Input data teknis perawatan (catatan, foto, sparepart)
3. ✅ Upload foto sebelum dan sesudah perawatan
4. ✅ Melacak status pekerjaan dan approval dari admin
5. ✅ Memperbaiki data jika ada rejection dari admin

---

## 👤 IDENTITAS KARYAWAN

### Login Credentials

```
Email:    karyawan@lpsk.go.id
Password: password123
Role:     karyawan-gedung
Theme:    Green (untuk membedakan dengan admin)
```

### Akses Menu

Setelah login, karyawan akan melihat menu:

-   📊 Dashboard
-   📋 Input Perawatan
-   📁 Laporan (opsional)

---

## 🏠 DASHBOARD KARYAWAN

### Apa yang Ditampilkan?

**1. Statistik Ringkas**

```
┌─────────────────┬──────────────────┬─────────────────────┐
│ ⏳ Pending      │ ⚙️ Sedang Proses │ ✅ Selesai Hari Ini │
│ 5 pekerjaan    │ 3 pekerjaan      │ 2 pekerjaan        │
└─────────────────┴──────────────────┴─────────────────────┘
```

**2. Daftar Pekerjaan Terbaru (Recent Tasks)**

```
Menampilkan 5 pekerjaan terakhir yang:
- Belum dikerjakan (pending)
- Sedang dikerjakan (proses)
- Diurutkan berdasarkan deadline
```

**3. Info Penting**

-   Mode: "⚠️ Mode Input Karyawan"
-   Nama User: Nama Anda
-   Role Badge: Green (Karyawan)

---

## 📋 HALAMAN INPUT PERAWATAN

### 1. DAFTAR PEKERJAAN (List View)

**Menampilkan Tabel:**

```
┌──────────┬──────────────────┬──────────────────┬──────────┬──────────┐
│ No.      │ Nama Aset         │ Aktivitas        │ Deadline │ Status   │
├──────────┼──────────────────┼──────────────────┼──────────┼──────────┤
│ 1        │ AC Unit Ruang 101 │ Pemeliharaan Rutin│ 25 Nov  │ ⏳ Pending│
│ 2        │ Pintu Utama       │ Perbaikan Rusak  │ 23 Nov  │ ⚙️ Proses │
│ 3        │ Lantai Lobby      │ Pembersihan Dalam│ 30 Nov  │ ⏳ Pending│
└──────────┴──────────────────┴──────────────────┴──────────┴──────────┘
```

**Informasi Setiap Baris:**

-   **Nama Aset**: Apa yang perlu dikerjakan (AC, Pintu, Lantai, dll)
-   **Aktivitas**: Jenis pekerjaan (Pemeliharaan, Perbaikan, Pembersihan, dll)
-   **Deadline**: Tanggal jatuh tempo pekerjaan
-   **Status**:
    -   🔴 **Overdue** = Sudah lewat deadline
    -   🟡 **Near Due** = Akan jatuh tempo 1-3 hari lagi
    -   🟢 **On Time** = Masih ada waktu

**Action Buttons:**

-   **Lihat Detail** = Buka form input
-   **Mulai Kerja** = Ubah status dari pending → proses

---

## 🔍 DETAIL PEKERJAAN (Show View)

### Struktur Form Input

```
┌─────────────────────────────────────────────────────────────┐
│                  DETAIL PEKERJAAN                           │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  📋 INFORMASI ASET                                          │
│  ├─ Nama Aset:        AC Unit Ruang 101                    │
│  ├─ Lokasi:           Gedung A, Lantai 2                   │
│  ├─ Kategori:         A (Prioritas Tinggi)                 │
│  ├─ Brand/Merk:       Daikin                                │
│  └─ Nomor Seri:       AST-2025-00001                        │
│                                                              │
│  🔧 AKTIVITAS PERAWATAN                                     │
│  ├─ Jenis Aktivitas:  Pemeliharaan Rutin                    │
│  ├─ Periode:          Bulanan                               │
│  └─ Detail:           Bersihkan filter, cek refrigeran      │
│                                                              │
│  📅 JADWAL PEKERJAAN                                        │
│  ├─ Tanggal Jadwal:   22 Nov 2025                          │
│  ├─ Deadline:         25 Nov 2025                          │
│  ├─ Status Saat Ini:  Pending / Proses / Selesai           │
│  └─ Progress:         0% (jika pending), 50% (jika proses) │
│                                                              │
│  ═══════════════════════════════════════════════════════════│
│                                                              │
│  🎯 FORM INPUT DATA TEKNIS (Bagian Utama)                  │
│                                                              │
│  1️⃣ CATATAN TEKNIS (WAJIB ⭐)                             │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Text Area - Tuliskan hasil observasi & pekerjaan:   │  │
│  │                                                      │  │
│  │ Contoh:                                             │  │
│  │ - Filter AC sudah kotor, sudah dibersihkan         │  │
│  │ - Refrigeran masih cukup, tekanan normal            │  │
│  │ - Fan tidak ada bunyi aneh                          │  │
│  │ - Semua komponen berfungsi normal                   │  │
│  │                                                      │  │
│  │ Karakter: 0 / 2000 karakter maks                    │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  2️⃣ FOTO SEBELUM (WAJIB ⭐)                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ 📸 Upload Foto Sebelum Perawatan                    │  │
│  │                                                      │  │
│  │ Klik untuk pilih file atau drag & drop              │  │
│  │ Format: JPG, PNG, JPEG                              │  │
│  │ Max Size: 5 MB                                       │  │
│  │                                                      │  │
│  │ [Preview Foto Jika Sudah Upload]                    │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  3️⃣ FOTO SESUDAH (OPSIONAL)                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ 📸 Upload Foto Sesudah Perawatan                    │  │
│  │                                                      │  │
│  │ Klik untuk pilih file atau drag & drop              │  │
│  │ Format: JPG, PNG, JPEG                              │  │
│  │ Max Size: 5 MB                                       │  │
│  │                                                      │  │
│  │ [Preview Foto Jika Sudah Upload]                    │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  4️⃣ KETERANGAN SPAREPART (OPSIONAL)                      │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Text Area - Jika menggunakan sparepart:             │  │
│  │                                                      │  │
│  │ Contoh:                                             │  │
│  │ - Filter AC Daikin OEM (Part No: 1234567)           │  │
│  │ - Harga: Rp 150.000                                 │  │
│  │ - Qty: 1 unit                                        │  │
│  │ - Sumber: Dari stok gudang                          │  │
│  │                                                      │  │
│  │ Karakter: 0 / 2000 karakter maks                    │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  5️⃣ STATUS PEKERJAAN (WAJIB)                            │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ ○ ⏳ Pending      (Belum mulai)                      │  │
│  │ ○ ⚙️  Proses      (Sedang dikerjakan)                │  │
│  │ ○ ✅ Selesai      (Sudah selesai)                    │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  6️⃣ PERSENTASE SELESAI (WAJIB)                          │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Slider: [▪▪▪▪▪░░░░░] 50%                             │  │
│  │ atau Input Angka: [50] %                             │  │
│  │                                                      │  │
│  │ Guidance:                                            │  │
│  │ - 0%: Belum mulai                                    │  │
│  │ - 25%: Baru dimulai                                  │  │
│  │ - 50%: Setengah jalan                                │  │
│  │ - 75%: Hampir selesai                                │  │
│  │ - 100%: Selesai total                                │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  ═══════════════════════════════════════════════════════════│
│                                                              │
│  📊 STATUS APPROVAL DARI ADMIN                             │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Status: 🟢 APPROVED / 🔴 REJECTED / 🟡 PENDING      │  │
│  │                                                      │  │
│  │ Jika REJECTED:                                       │  │
│  │ ┌─────────────────────────────────────────────────┐ │  │
│  │ │ ⚠️ ALASAN REJECTION:                           │ │  │
│  │ │                                                 │ │  │
│  │ │ "Filter AC tidak terlihat dibersihkan dengan   │ │  │
│  │ │ benar. Mohon upload ulang foto dan pastikan   │ │  │
│  │ │ filter terlihat jelas di foto sesudah."        │ │  │
│  │ │                                                 │ │  │
│  │ │ Disetujui Oleh: Admin Gedung                   │ │  │
│  │ │ Waktu: 22 Nov 2025, 14:30                      │ │  │
│  │ └─────────────────────────────────────────────────┘ │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  ═══════════════════════════════════════════════════════════│
│                                                              │
│  [💾 Simpan Data Teknis] [❌ Batal]                        │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔄 WORKFLOW STEP-BY-STEP

### STEP 1: LIHAT DAFTAR PEKERJAAN

**Lokasi**: Menu → Input Perawatan → Daftar Pekerjaan

**Apa yang Anda Lihat:**

```
Tabel berisi semua pekerjaan dengan kolom:
- Nama Aset
- Aktivitas
- Deadline
- Status (⏳ Pending / ⚙️ Proses / ✅ Selesai)
```

**Apa yang Perlu Anda Lakukan:**

1. 👀 Lihat daftar pekerjaan
2. 🎯 Pilih pekerjaan yang akan dikerjakan
3. 🔗 Klik tombol "Lihat Detail" atau nama aset

---

### STEP 2: BUKA DETAIL PEKERJAAN

**Lokasi**: Menu → Input Perawatan → Klik Detail

**Apa yang Anda Lihat:**

```
- Informasi Aset (Nama, Lokasi, Brand, Serial)
- Informasi Aktivitas (Jenis, Periode, Deskripsi)
- Form Input Data Teknis (Kosong)
- Status Approval (PENDING jika baru)
```

**Jika Pekerjaan Belum Dikerjakan:**

```
Klik Tombol: "🔴 MULAI KERJA"
↓
Status akan berubah dari PENDING → PROSES
↓
Form akan unlock dan siap untuk diisi
```

---

### STEP 3: ISI FORM DATA TEKNIS

**A. CATATAN TEKNIS (WAJIB ⭐)**

```
📝 Apa yang harus ditulis:
- Hasil observasi sebelum bekerja
- Apa yang sudah Anda lakukan
- Kondisi aset setelah pekerjaan
- Temuan masalah (jika ada)
- Solusi yang diaplikasikan

✅ Contoh Catatan Baik:
"Observasi awal: Filter AC terlihat kotor, debu terakumulasi
sekitar 2-3 mm. Kipas berbunyi normal, refrigeran cukup.
Pekerjaan: Membersihkan filter dengan penyedot debu dan
vacuum cleaner. Membersihkan coil dengan chemical cleaner.
Mengecek tekanan refrigeran dengan manifold gauge.
Hasil: Filter bersih, kipas berjalan lancar, tekanan normal
(pressure 4-5 bar), AC mendingin optimal."

❌ Contoh Catatan Buruk:
"Sudah dibersihkan."  (Terlalu singkat & tidak detail)
"AC OK"               (Tidak jelas apa yang dikerjakan)
```

**B. FOTO SEBELUM (WAJIB ⭐)**

```
📸 Persyaratan:
- Format: JPG, PNG, JPEG
- Ukuran: Max 5 MB
- Resolusi: Min 640x480 (untuk clarity)
- Harus menampilkan aset yang akan dikerjakan

✅ Foto Baik:
- Foto jernih, pencahayaan cukup
- Aset terlihat jelas dari berbagai sudut
- Jika ada kerusakan/kotoran, terlihat dengan jelas
- Background tidak terlalu berantakan (focus pada aset)

❌ Foto Buruk:
- Foto buram/blur
- Terlalu gelap atau terlalu terang
- Aset tidak jelas atau tertutup
- Foto tidak relevant dengan aset
```

**C. FOTO SESUDAH (OPSIONAL)**

```
📸 Keterangan:
- Sama seperti foto sebelum
- Diambil SETELAH pekerjaan selesai
- Untuk menunjukkan hasil pekerjaan Anda
- Sebaiknya di-upload untuk dokumentasi lengkap

Kapan dibutuhkan:
- Jika ada pembersihan/perubahan visual yang signifikan
- Jika ada perbaikan komponen (ganti filter, dll)
- Untuk bukti hasil pekerjaan yang baik
```

**D. KETERANGAN SPAREPART (OPSIONAL)**

```
📝 Untuk Diisi Jika:
- Menggunakan sparepart/komponen baru
- Mengganti bagian yang rusak
- Menggunakan material apapun

⚙️ Informasi yang Perlu Dicatat:
- Nama sparepart/komponen
- Part number (jika ada)
- Harga satuan
- Jumlah yang digunakan
- Sumber (stok gudang / beli baru / dll)

✅ Contoh Lengkap:
"Filter AC Daikin OEM (Part No: ACDP0086)
- Harga: Rp 150.000
- Qty: 1 unit
- Sumber: Stok gudang
- Dipasang pukul 14:30"
```

**E. STATUS PEKERJAAN (WAJIB)**

```
Pilihan Status:
1. ⏳ PENDING
   - Belum dikerjakan
   - Baru menerima pekerjaan
   - Siap untuk dimulai

2. ⚙️ PROSES
   - Sedang dikerjakan
   - Belum selesai 100%
   - Masih dalam pengerjaan

3. ✅ SELESAI
   - Pekerjaan sudah 100% selesai
   - Semua task selesai
   - Siap untuk di-review admin
```

**F. PERSENTASE SELESAI (WAJIB)**

```
Interpretasi Persentase:
- 0%   = Belum mulai (Status: PENDING)
- 25%  = Baru dimulai (Status: PROSES)
- 50%  = Setengah jalan (Status: PROSES)
- 75%  = Hampir selesai (Status: PROSES)
- 100% = Selesai total (Status: SELESAI)

Aturan:
- Tidak boleh melebihi 100%
- Minimal 0%
- Harus logical dengan status yang dipilih
- Jika status SELESAI → otomatis jadi 100%
```

---

### STEP 4: SUBMIT FORM

**Tombol: "💾 SIMPAN DATA TEKNIS"**

**Apa yang Terjadi:**

```
1. Sistem validasi form
   ├─ Catatan teknis ≥ 10 karakter? ✓
   ├─ Photo before di-upload? ✓
   ├─ Status dipilih? ✓
   └─ Persentase valid (0-100)? ✓

2. Jika validasi PASS → Lanjut ke step 3
   Jika FAIL → Muncul error message

3. Upload photo ke server
   ├─ Photo before → /storage/perawatan/before/
   └─ Photo after → /storage/perawatan/after/

4. Data disimpan ke database
   ├─ Catatan teknis
   ├─ Path foto
   ├─ Sparepart info
   ├─ Status pekerjaan
   ├─ Persentase selesai
   └─ approval_status = PENDING (reset)

5. Redirect ke halaman detail
   ├─ Muncul pesan: "✓ Data teknis berhasil diperbarui"
   ├─ approval_status berubah jadi: 🟡 PENDING
   └─ Menunggu review dari admin
```

---

### STEP 5: TUNGGU APPROVAL DARI ADMIN

**Status Pengawasan:**

```
🟡 PENDING (Default)
├─ Artinya: Admin belum mereview data Anda
├─ Waktu: Biasanya 1-2 hari kerja
├─ Yang bisa Anda lakukan: EDIT data jika ingin
└─ Yang bisa admin lakukan: APPROVE atau REJECT

🟢 APPROVED
├─ Artinya: Admin menyetujui data Anda
├─ Waktu approval: Terlihat di "Disetujui Pada: [date/time]"
├─ Approved by: Nama admin yang approve
├─ Yang bisa Anda lakukan: ❌ Tidak bisa edit lagi
└─ Status pekerjaan: FINAL ✅

🔴 REJECTED
├─ Artinya: Admin menolak data, ada yang perlu diperbaiki
├─ Alasan rejection: Admin akan menulis alasan detail
├─ Yang bisa Anda lakukan: 🔧 PERBAIKI dan submit ulang
└─ Setelah perbaiki → Status reset ke PENDING (kembali ke langkah 3)
```

---

## ❌ JIKA DATA DITOLAK (REJECTED)

### Apa yang Anda Lihat?

```
┌──────────────────────────────────────────────┐
│ 🔴 STATUS: REJECTED                         │
├──────────────────────────────────────────────┤
│                                              │
│ ⚠️ ALASAN REJECTION:                        │
│                                              │
│ "Filter AC tidak terlihat dibersihkan.      │
│  Mohon upload ulang foto yang lebih jelas   │
│  menunjukkan filter sudah bersih.           │
│  Juga pastikan catatan teknis menyebutkan   │
│  tekanan refrigeran yang Anda ukur."        │
│                                              │
│ Ditolak Pada: 22 Nov 2025, 15:45            │
│ Ditolak Oleh: Admin Gedung                  │
│                                              │
└──────────────────────────────────────────────┘
```

### Apa yang Perlu Anda Lakukan?

```
1. 📖 BACA ALASAN REJECTION DENGAN TELITI
   ├─ Pahami apa yang salah
   ├─ Identifikasi apa yang harus diperbaiki
   └─ Catat poin-poin yang disebutkan admin

2. 🔧 PERBAIKI DATA
   ├─ Klik form lagi
   ├─ Edit catatan teknis dengan lebih detail
   ├─ Upload foto yang lebih jelas
   ├─ Tambahkan informasi yang kurang
   └─ Pastikan semua poin admin sudah tercukupi

3. 💾 SUBMIT ULANG
   ├─ Klik "SIMPAN DATA TEKNIS" lagi
   ├─ Status akan reset ke PENDING
   ├─ Admin akan review kembali
   └─ Tunggu sampai APPROVED

4. 🔄 JIKA MASIH REJECTED
   ├─ Ulangi langkah 1-3
   ├─ Bisa juga tanya langsung ke admin
   └─ Minta klarifikasi jika kurang jelas
```

### Contoh Perbaikan

**Rejection Awal:**

```
"Filter AC tidak terlihat dibersihkan dengan benar.
 Foto tidak menunjukkan filter yang bersih."
```

**Perbaikan Data:**

```
CATATAN TEKNIS (SEBELUMNYA):
"Sudah dibersihkan filter AC"

CATATAN TEKNIS (SESUDAH DIPERBAIKI):
"Observasi: Filter AC kotor, debu terakumulasi ~3mm.
Pekerjaan: Membuka housing, melepas filter, membersihkan
dengan vacuum dan chemical cleaner. Filter dikeringkan.
Hasil: Filter bersih (terlihat warna putih asli),
tidak ada debu, air mengalir lancar saat di-vacuum."

FOTO SEBELUM:
[Upload foto baru menunjukkan filter kotor sebelum dibersihkan]

FOTO SESUDAH:
[Upload foto baru menunjukkan filter yang sudah bersih,
terang, jelas terlihat tidak ada debu]
```

---

## 📊 TRACKING STATUS & APPROVAL

### Dashboard View

Setiap kali login, Anda bisa lihat:

```
1. STATISTIK RINGKAS
   ├─ Total Pending: X pekerjaan
   ├─ Total Proses: Y pekerjaan
   └─ Selesai Hari Ini: Z pekerjaan

2. RECENT TASKS (5 pekerjaan terakhir)
   Menampilkan: Nama aset, Deadline, Status, Approval Status

3. APPROVAL STATUS OVERVIEW
   ├─ Pending Review: X (menunggu admin)
   ├─ Approved: Y (sudah final)
   └─ Rejected: Z (perlu diperbaiki)
```

### List Aktivitas View

Lihat semua pekerjaan dengan detail:

```
Tabel Informatif:
┌──────┬──────────┬──────────┬──────────┬──────────┬──────────┐
│ NO.  │ ASET     │ DEADLINE │ STATUS   │ APPROVAL │ ACTION   │
├──────┼──────────┼──────────┼──────────┼──────────┼──────────┤
│ 1    │ AC Ruang │ 25 Nov   │ Proses   │ Pending  │ Lihat    │
│ 2    │ Pintu    │ 23 Nov   │ Selesai  │ Approved │ Lihat    │
│ 3    │ Lantai   │ 30 Nov   │ Pending  │ -        │ Mulai    │
└──────┴──────────┴──────────┴──────────┴──────────┴──────────┘

Approval Status:
- Kosong "-" = Belum diinput data (Status pending/baru)
- 🟡 Pending = Sudah diinput, menunggu review
- 🟢 Approved = Disetujui admin
- 🔴 Rejected = Ditolak, perlu diperbaiki
```

---

## 💡 TIPS & BEST PRACTICES

### ✅ TIPS AGAR DATA ANDA APPROVED

```
1. CATATAN TEKNIS
   ✓ Tulis dengan DETAIL dan JELAS
   ✓ Sebutkan KONDISI AWAL, PEKERJAAN, HASIL AKHIR
   ✓ Jika ada pengukuran, CATAT ANGKA KONKRETNYA
   ✓ Minimal 50 karakter, sebaiknya 200+ karakter

   ✓ CONTOH BAIK:
   "Observasi awal: AC unit terlihat kotor, filter debu
   terakumulasi. Pekerjaan: (1) Matikan AC dan buka panel.
   (2) Keluarkan dan bersihkan filter dengan air mengalir
   dan sabun. (3) Bersihkan coil fin dengan chemical cleaner.
   (4) Nyalakan AC dan ukur temp inlet/outlet. Hasil: Suhu
   ΔT = 12°C (normal), tekanan 4.5 bar, AC dingin optimal."

2. FOTO
   ✓ Ambil FOTO JERNIH dengan pencahayaan CUKUP
   ✓ Aset JELAS TERLIHAT dan FOKUS
   ✓ Jika ada masalah/kerusakan, pastikan TERLIHAT DI FOTO
   ✓ Ambil dari BERBAGAI SUDUT jika perlu

   ✓ FOTO BEFORE: Sebelum dimulai
   ✓ FOTO AFTER: Setelah pekerjaan selesai (sangat penting!)

3. KELENGKAPAN FORM
   ✓ Isi SEMUA field yang WAJIB (⭐)
   ✓ Jangan lewatkan field apapun
   ✓ Double-check sebelum submit

4. STATUS & PERSENTASE
   ✓ Jangan asal-asalan memilih status
   ✓ Pastikan persentase match dengan status
   ✓ Jika selesai → set 100%, jangan kurang

5. SPAREPART
   ✓ Jika pakai sparepart, WAJIB ditulis detail
   ✓ Sertakan part number jika ada
   ✓ Dokumentasi untuk tracking inventory
```

### ❌ KESALAHAN UMUM & CARA MENGHINDARINYA

```
❌ KESALAHAN:
"AC sudah diperbaiki"

✅ CARA YANG BENAR:
"AC unit rusak: kipas tidak menyala, kapasitor sudah
meledak (terlihat membengkak). Pekerjaan: Matikan power,
buka panel, lepas kapasitor lama (50 uF, 450V), pasang
kapasitor baru (50 uF, 450V) Part No: TDK-50-450-M.
Nyalakan AC, kipas menyala normal, AC mendingin optimal."

───────────────────────────────────────────────────────

❌ KESALAHAN:
Upload foto yang gelap/blur atau tidak sesuai aset

✅ CARA YANG BENAR:
Ambil foto di siang hari atau dengan cahaya cukup.
Foto harus jelas menunjukkan aset yang dikerjakan.
Jika ada detail kecil, zoom/close-up juga diperlukan.

───────────────────────────────────────────────────────

❌ KESALAHAN:
Tidak upload foto after (setelah pekerjaan)

✅ CARA YANG BENAR:
Upload KEDUA foto (before & after).
Ini penting untuk dokumentasi bahwa pekerjaan benar
terselesaikan dan ada hasil visual yang bisa dilihat.

───────────────────────────────────────────────────────

❌ KESALAHAN:
Status "Selesai" tapi persentase hanya 60%

✅ CARA YANG BENAR:
Jika status = SELESAI → persentase = 100%
Jika status = PROSES → persentase = 25% s/d 75%
Jika status = PENDING → persentase = 0%

───────────────────────────────────────────────────────

❌ KESALAHAN:
Mengabaikan alasan rejection, submit ulang tanpa perbaikan

✅ CARA YANG BENAR:
Baca alasan rejection dengan teliti.
Identifikasi apa yang kurang.
Perbaiki SEBELUM submit ulang.
```

---

## 🔧 TROUBLESHOOTING

### Q: Saya tidak bisa mulai pekerjaan (tombol "Mulai Kerja" tidak muncul)

**A:**

-   Refresh halaman
-   Cek browser cache (Ctrl+F5)
-   Pastikan sudah login sebagai karyawan
-   Hubungi admin jika masalah berlanjut

### Q: Upload foto gagal

**A:**

-   Cek ukuran file (max 5 MB)
-   Cek format file (JPG/PNG/JPEG saja)
-   Coba dengan file yang berbeda
-   Coba browser berbeda
-   Hubungi IT support

### Q: Data saya rejected, tapi saya tidak mengerti alasannya

**A:**

-   Baca alasan dengan teliti 2-3x
-   Coba tanya ke supervisor/admin sekali saja (jangan berulang)
-   Perbaiki berdasarkan understanding Anda
-   Submit ulang dan lihat apakah di-approve

### Q: Sudah perbaiki data tapi masih di-reject lagi

**A:**

-   Hubungi admin untuk klarifikasi
-   Minta contoh foto yang baik dari admin
-   Minta penjelasan lebih detail tentang standar yang diinginkan

### Q: Berapa lama admin me-review data saya?

**A:**

-   Biasanya 1-2 hari kerja
-   Jika sudah 3 hari belum reviewed, tanyakan ke admin
-   Urgent task bisa di-prioritaskan

---

## 📱 INFORMASI PENTING

### Contact & Support

```
Pertanyaan teknis tentang sistem:
→ IT Support / Admin Sistem
→ Email: [admin email]
→ Ext: [extension]

Pertanyaan tentang pekerjaan/approval:
→ Admin Gedung
→ Email: admin-gedung@lpsk.go.id
→ Nama: [Admin name]
```

### Data Security

```
❌ JANGAN BAGIKAN:
- Password akun Anda
- Link login ke orang lain
- Screenshot berisi data sensitif

✅ HARUS LAKUKAN:
- Ganti password secara berkala
- Logout setelah selesai bekerja
- Lapor jika ada aktivitas mencurigakan
```

### Konvensi Pelaporan

```
Catatan teknis harus:
- Objektif (fakta, bukan pendapat)
- Spesifik (detail, bukan general)
- Terukur (angka/data konkret)
- Terdokumentasi (foto/evidence)

Contoh BAIK:
"Tekanan refrigeran AC: 4.5 bar (normal range 4-5.5 bar)
Temperature delta: 12°C (normal range 10-15°C)
Ampere draw: 4.2A (normal range 3.5-5A)"

Contoh BURUK:
"AC OK lah"
"Tekanan normal aja"
"Berfungsi baik"
```

---

## 🎯 RINGKASAN WORKFLOW KARYAWAN

```
1. LOGIN
   ↓
2. LIHAT DASHBOARD
   ├─ Review statistik & recent tasks
   ↓
3. BUKA DAFTAR PEKERJAAN (Input Perawatan)
   ├─ Pilih pekerjaan yang akan dikerjakan
   ↓
4. BUKA DETAIL PEKERJAAN
   ├─ Review informasi aset
   ├─ Klik "MULAI KERJA" (status: pending → proses)
   ↓
5. ISI FORM DATA TEKNIS
   ├─ Catatan teknis (WAJIB) ⭐
   ├─ Upload foto before (WAJIB) ⭐
   ├─ Upload foto after (optional)
   ├─ Sparepart info (optional)
   ├─ Pilih status
   ├─ Set persentase selesai
   ↓
6. SUBMIT FORM
   ├─ Klik "SIMPAN DATA TEKNIS"
   ├─ Sistem validasi
   ├─ Data disimpan
   ├─ Status approval → PENDING
   ↓
7. TUNGGU APPROVAL ADMIN
   ├─ Jika APPROVED (🟢)
   │  └─ Pekerjaan final, selesai
   │
   ├─ Jika REJECTED (🔴)
   │  ├─ Baca alasan
   │  ├─ Perbaiki data
   │  └─ LOOP ke step 5
   │
   └─ Jika PENDING (🟡)
      └─ Tunggu 1-2 hari kerja
```

---

## 📞 CHECKLIST SEBELUM SUBMIT

Sebelum klik "SIMPAN DATA TEKNIS", pastikan:

```
[ ] Catatan teknis sudah diisi dengan DETAIL
    └─ Min 50 char, sebaiknya 200+ char

[ ] Foto SEBELUM sudah di-upload dan JELAS
    └─ Format JPG/PNG, Max 5MB

[ ] Foto SESUDAH sudah di-upload (jika hasil pekerjaan visual)
    └─ Format JPG/PNG, Max 5MB

[ ] Sparepart dicatat jika ada yang digunakan
    └─ Nama, part number, qty, harga

[ ] Status dipilih dengan TEPAT
    └─ Pending/Proses/Selesai

[ ] Persentase selesai sudah diset dengan LOGIS
    └─ 0-100%, match dengan status

[ ] Tidak ada field wajib (⭐) yang kosong
    └─ Catatan teknis + foto before HARUS ada

[ ] Data sudah di-review sekali lagi
    └─ Pastikan tidak ada typo/kesalahan

[ ] Siap klik SUBMIT!
    └─ Jangan ragu, data bisa diedit lagi nanti
```

---

## 📚 REFERENSI CEPAT

### Keyboard Shortcuts

```
N/A - Gunakan mouse untuk navigasi
```

### Common Terms

```
- Aset: Barang/equipment yang dirawat
- Jadwal Aktivitas: Pekerjaan yang harus dikerjakan
- Catatan Teknis: Laporan detail hasil pekerjaan
- Sparepart: Komponen/material yang dipakai
- Approval: Persetujuan dari admin
- Rejection: Penolakan data (perlu diperbaiki)
```

### Response Times

```
Form Upload: 5-10 detik
Photo Processing: 1-3 detik per foto
Admin Review: 1-2 hari kerja
Rejection Response: Submit ulang kapan saja
```

---

**Dokumentasi Ini Berlaku Untuk:** Karyawan Gedung (Building Maintenance Staff)  
**Versi:** 1.0  
**Updated:** 22 November 2025  
**Status:** Active & Ready to Use

---

Pertanyaan? Hubungi Admin Gedung di admin-gedung@lpsk.go.id
