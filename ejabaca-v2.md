# Rancangan Sistem Perpustakaan Sekolah
## (Mode Self-Service Kiosk - Tanpa Login Siswa)

## 1. OVERVIEW SISTEM

Sistem informasi perpustakaan sekolah berbasis **self-service kiosk** menggunakan tablet/layar sentuh di perpustakaan. Siswa **tidak perlu login** dan dapat langsung menggunakan sistem dengan mengisi data diri saat melakukan aktivitas. Sistem memiliki dua akses:
- **Kiosk Mode** (Siswa) - Tanpa login, akses langsung
- **Admin Panel** (Admin) - Dengan login, untuk pengelolaan

---

## 2. BISNIS PROSES

### 2.1 Proses Buku Tamu & Aktivitas Siswa (Kiosk)

```
START - Tampilan Awal Kiosk
  ↓
═══════════════════════════════
   SELAMAT DATANG DI PERPUSTAKAAN
   Silakan Pilih Aktivitas Anda:
   
   [  Baca Buku  ]
   [ Pinjam Buku ]
   [Moving Class ]
═══════════════════════════════
  ↓
Siswa Pilih Salah Satu Menu
  ↓
Tampilkan Halaman Daftar Buku
  • Filter Kategori: X/XI/XII/Semua
  • Filter Judul: Search box
  • Tampilan: Judul, Penerbit, Tahun Terbit, Kode Buku, Stok
  ↓
Siswa Browse/Cari Buku
  ├─ Hanya Lihat Info → Kembali ke Menu Utama
  └─ Pilih Buku Tertentu ↓
  ↓
Tampilkan Form Data Diri (WAJIB):
  ┌─────────────────────────────┐
  │ Nama Lengkap      : [____]  │
  │ Nomor Siswa (NIS) : [____]  │
  │ Kelas             : [▼]     │
  │ Nomor HP          : [____]  │
  │ Email             : [____]  │
  │                             │
  │ Buku yang Dipilih:          │
  │ • Judul: [...]              │
  │ • Kode: [...]               │
  │                             │
  │      [ Konfirmasi ]         │
  └─────────────────────────────┘
  ↓
Validasi Form (Semua field wajib diisi)
  ├─ Ada field kosong → Tampilkan error
  └─ Semua terisi ↓
  ↓
Proses Sesuai Aktivitas:
  │
  ├─ BACA BUKU:
  │   • Simpan ke guest_book (aktivitas: Baca Buku)
  │   • Tampilkan: "Terima kasih! Selamat membaca"
  │   • Auto kembali ke menu utama (5 detik)
  │
  ├─ MOVING CLASS:
  │   • Simpan ke guest_book (aktivitas: Moving Class)
  │   • Tampilkan: "Terima kasih! Selamat belajar"
  │   • Auto kembali ke menu utama (5 detik)
  │
  └─ PINJAM BUKU:
      • Cek stok buku
      ├─ Stok habis → Tampilkan pesan maaf
      └─ Stok tersedia ↓
      • Simpan ke tabel loans
      • Update stok buku (-1)
      • Simpan ke guest_book (aktivitas: Pinjam Buku)
      • Generate kode peminjaman unik
      ↓
      Tampilkan Detail Peminjaman:
      ┌────────────────────────────────┐
      │    BUKTI PEMINJAMAN BUKU       │
      ├────────────────────────────────┤
      │ Kode Peminjaman: PM-20231120-001│
      │ Nama          : [Nama Siswa]   │
      │ NIS           : [123456]       │
      │ Kelas         : [XI IPA 2]     │
      │                                │
      │ Buku yang Dipinjam:            │
      │ • Judul : [Judul Buku]         │
      │ • Kode  : [BK-001]             │
      │                                │
      │ Tgl Pinjam    : 20 Nov 2025    │
      │ Tgl Kembali   : 27 Nov 2025    │
      │ (Maks 7 hari)                  │
      │                                │
      │ ⚠️  PENTING:                    │
      │ Keterlambatan dikenakan denda  │
      │ Rp 1.000/hari                  │
      │                                │
      │ [ Screenshot/Foto Bukti Ini ]  │
      └────────────────────────────────┘
      ↓
      • Opsi: Kirim bukti ke email (jika terisi)
      • Opsi: Print receipt (jika ada printer)
      • Auto kembali ke menu utama (15 detik)
      ↓
END - Kembali ke Tampilan Awal
```

### 2.2 Proses Pengembalian Buku (Admin Panel)

```
START
  ↓
Admin Login ke Admin Panel
  ↓
Menu: Pengembalian Buku
  ↓
Tampilkan Daftar Peminjaman Aktif
  • Filter: Semua / Terlambat / Jatuh Tempo Hari Ini
  • Search: NIS, Nama, Kode Buku
  ↓
Admin Cari Siswa (by NIS/Nama/Kode Peminjaman)
  ↓
Tampilkan Detail Peminjaman:
  • Data Siswa
  • Buku yang Dipinjam
  • Tanggal Pinjam & Jatuh Tempo
  • Status Keterlambatan
  ↓
Admin Klik "Proses Pengembalian"
  ↓
Sistem Hitung Keterlambatan:
  selisih_hari = Hari_Ini - Tanggal_Kembali
  ↓
  ├─ selisih_hari <= 0 (Tepat Waktu):
  │   • denda = 0
  │   • status = "Dikembalikan Tepat Waktu"
  │   
  └─ selisih_hari > 0 (Terlambat):
      • denda = selisih_hari × 1000
      • status = "Terlambat"
      ↓
      Tampilkan Pop-up Notifikasi:
      ┌──────────────────────────────┐
      │   ⚠️  TERLAMBAT MENGEMBALIKAN│
      ├──────────────────────────────┤
      │ Nama      : [...]            │
      │ Buku      : [...]            │
      │ Terlambat : 3 hari           │
      │ Denda     : Rp 3.000         │
      │                              │
      │ [ Cetak Kwitansi ] [ OK ]    │
      └──────────────────────────────┘
      ↓
      Generate Kwitansi Denda:
      ┌────────────────────────────────┐
      │      KWITANSI DENDA            │
      │   PERPUSTAKAAN SMA [NAMA]      │
      ├────────────────────────────────┤
      │ No. Kwitansi : KW-2025110001   │
      │ Tanggal      : 20 Nov 2025     │
      │                                │
      │ Nama Siswa   : [...]           │
      │ NIS          : [...]           │
      │ Kelas        : [...]           │
      │                                │
      │ Judul Buku   : [...]           │
      │ Kode Buku    : [...]           │
      │                                │
      │ Tgl Pinjam   : 10 Nov 2025     │
      │ Tgl Kembali  : 17 Nov 2025     │
      │ Tgl Dikembalikan: 20 Nov 2025  │
      │                                │
      │ Keterlambatan: 3 hari          │
      │ Denda        : Rp 3.000        │
      │                                │
      │ Petugas      : [Nama Admin]    │
      │                                │
      │     [Tanda Tangan Siswa]       │
      └────────────────────────────────┘
  ↓
Update Database:
  • loans.status = "Dikembalikan"
  • loans.tanggal_dikembalikan = CURDATE()
  • loans.denda = [jumlah_denda]
  • books.stok_tersedia += 1
  ↓
Tampilkan Konfirmasi Sukses
  ↓
END
```

### 2.3 Proses Laporan Buku Tamu Bulanan (Admin)

```
START
  ↓
Admin Login → Menu Laporan
  ↓
Pilih: "Laporan Buku Tamu Bulanan"
  ↓
Input Filter:
  • Bulan: [Dropdown 1-12]
  • Tahun: [Dropdown]
  • Kelas: [X/XI/XII/Semua]
  ↓
Klik "Generate Laporan"
  ↓
Sistem Query Database:
  • Total kunjungan per aktivitas
  • Breakdown per kelas
  • Grafik trend harian
  • TOP 10 siswa paling aktif
  ↓
Tampilkan Laporan:
  ┌─────────────────────────────────────┐
  │  LAPORAN BUKU TAMU - November 2025  │
  ├─────────────────────────────────────┤
  │ Total Kunjungan: 342                │
  │   • Baca Buku    : 120 (35%)        │
  │   • Pinjam Buku  : 180 (53%)        │
  │   • Moving Class :  42 (12%)        │
  │                                     │
  │ [Pie Chart: Distribusi Aktivitas]   │
  │ [Line Chart: Trend Harian]          │
  │                                     │
  │ SISWA PALING AKTIF:                 │
  │ 1. Andi (XII IPA 1)   - 15x         │
  │ 2. Budi (XI IPS 2)    - 12x         │
  │ 3. Citra (X MIPA 3)   - 11x         │
  │ ...                                 │
  │                                     │
  │ [ Export PDF ] [ Export Excel ]     │
  └─────────────────────────────────────┘
  ↓
END
```

---

## 3. STRUKTUR DATABASE

### Tabel: admins
| Field | Type | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID admin |
| username | VARCHAR(50) | Username login |
| password | VARCHAR(255) | Password (hashed) |
| nama_lengkap | VARCHAR(100) | Nama admin |
| role | VARCHAR(20) | admin/superadmin |
| created_at | TIMESTAMP | Tanggal dibuat |

### Tabel: books
| Field | Type | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID buku |
| kode_buku | VARCHAR(20) UNIQUE | Kode unik buku (BK-001) |
| judul | VARCHAR(200) | Judul buku |
| penerbit | VARCHAR(100) | Nama penerbit |
| tahun_terbit | YEAR | Tahun terbit |
| kategori | ENUM('X','XI','XII') | Kategori kelas |
| stok_total | INT | Jumlah total buku |
| stok_tersedia | INT | Jumlah buku tersedia |
| created_at | TIMESTAMP | Tanggal input |

### Tabel: guest_book
| Field | Type | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID kunjungan |
| nama_lengkap | VARCHAR(100) | Nama siswa |
| nis | VARCHAR(20) | Nomor Induk Siswa |
| kelas | VARCHAR(20) | Kelas siswa |
| no_hp | VARCHAR(15) | Nomor HP |
| email | VARCHAR(100) | Email siswa |
| aktivitas | ENUM('Baca Buku','Pinjam Buku','Moving Class') | Jenis aktivitas |
| book_id | INT (FK, NULL) | ID buku (jika ada) |
| tanggal | DATE | Tanggal kunjungan |
| waktu | TIME | Waktu kunjungan |
| created_at | TIMESTAMP | Timestamp sistem |

### Tabel: loans
| Field | Type | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID peminjaman |
| kode_peminjaman | VARCHAR(30) UNIQUE | Kode unik (PM-YYYYMMDD-XXX) |
| nama_lengkap | VARCHAR(100) | Nama siswa |
| nis | VARCHAR(20) | NIS |
| kelas | VARCHAR(20) | Kelas |
| no_hp | VARCHAR(15) | Nomor HP |
| email | VARCHAR(100) | Email |
| book_id | INT (FK) | ID buku |
| tanggal_pinjam | DATE | Tanggal pinjam |
| tanggal_kembali | DATE | Tanggal harus kembali |
| tanggal_dikembalikan | DATE (NULL) | Tanggal dikembalikan |
| status | ENUM('Dipinjam','Dikembalikan') | Status |
| hari_terlambat | INT DEFAULT 0 | Jumlah hari terlambat |
| denda | DECIMAL(10,2) DEFAULT 0 | Denda keterlambatan |
| admin_id | INT (FK, NULL) | Admin yang proses pengembalian |
| created_at | TIMESTAMP | Timestamp sistem |

### Tabel: fines (Opsional - untuk tracking pembayaran denda)
| Field | Type | Keterangan |
|-------|------|------------|
| id | INT (PK) | ID denda |
| kode_kwitansi | VARCHAR(30) UNIQUE | Kode kwitansi (KW-YYYYMMDDHHMM) |
| loan_id | INT (FK) | ID peminjaman |
| nama_siswa | VARCHAR(100) | Nama siswa |
| nis | VARCHAR(20) | NIS |
| jumlah_denda | DECIMAL(10,2) | Jumlah denda |
| status_bayar | ENUM('Belum','Lunas') | Status pembayaran |
| tanggal_bayar | DATE (NULL) | Tanggal bayar |
| admin_id | INT (FK) | Admin yang proses |
| created_at | TIMESTAMP | Tanggal dibuat |

---

## 4. RANCANGAN UI/UX KIOSK

### 4.1 Tampilan Awal (Home Screen)

```
┌────────────────────────────────────────────┐
│                                            │
│         🏫 PERPUSTAKAAN SMA [NAMA]         │
│                                            │
│      Selamat Datang di Perpustakaan!      │
│       Silakan Pilih Aktivitas Anda:       │
│                                            │
│   ┌──────────────┐  ┌──────────────┐      │
│   │              │  │              │      │
│   │   📖 BACA    │  │  📚 PINJAM   │      │
│   │     BUKU     │  │     BUKU     │      │
│   │              │  │              │      │
│   └──────────────┘  └──────────────┘      │
│                                            │
│          ┌──────────────┐                  │
│          │              │                  │
│          │ 🚶 MOVING    │                  │
│          │    CLASS     │                  │
│          │              │                  │
│          └──────────────┘                  │
│                                            │
│                                            │
│        [Sentuh tombol untuk memulai]      │
│                                            │
│                                  [Admin]   │
└────────────────────────────────────────────┘
```

**Fitur:**
- Tombol besar dan mudah disentuh (min 150x150px)
- Animasi subtle untuk menarik perhatian
- Auto-reset ke halaman ini setelah idle 30 detik
- Tombol "Admin" kecil di pojok untuk masuk panel admin

---

### 4.2 Halaman Daftar Buku

```
┌────────────────────────────────────────────┐
│  [← Kembali]        DAFTAR BUKU            │
├────────────────────────────────────────────┤
│                                            │
│  Filter Kategori: [X] [XI] [XII] [Semua]  │
│  Cari Judul: [____________] 🔍            │
│                                            │
├────────────────────────────────────────────┤
│                                            │
│  ┌──────────────────────────────────────┐ │
│  │ BK-001 | Fisika untuk SMA Kelas X    │ │
│  │ Penerbit: Erlangga | Tahun: 2023     │ │
│  │ Kategori: X | Stok: 5 tersedia       │ │
│  │                      [ Pilih Buku ]  │ │
│  └──────────────────────────────────────┘ │
│                                            │
│  ┌──────────────────────────────────────┐ │
│  │ BK-045 | Matematika Lanjut XI IPA    │ │
│  │ Penerbit: Gramedia | Tahun: 2024     │ │
│  │ Kategori: XI | Stok: 3 tersedia      │ │
│  │                      [ Pilih Buku ]  │ │
│  └──────────────────────────────────────┘ │
│                                            │
│  ┌──────────────────────────────────────┐ │
│  │ BK-089 | Sejarah Indonesia XII       │ │
│  │ Penerbit: Balai Pustaka | 2023       │ │
│  │ Kategori: XII | Stok: HABIS          │ │
│  │                      [  Tidak Tersedia ]│
│  └──────────────────────────────────────┘ │
│                                            │
│              [Halaman 1 dari 5]            │
└────────────────────────────────────────────┘
```

**Fitur:**
- Filter kategori dengan tab switching
- Search real-time (ketik langsung filter)
- Indikator stok jelas (hijau/merah)
- Tombol disabled untuk buku habis
- Scroll/swipe untuk navigasi

---

### 4.3 Form Data Diri

```
┌────────────────────────────────────────────┐
│  [← Kembali]      ISI DATA DIRI            │
├────────────────────────────────────────────┤
│                                            │
│  Buku yang Dipilih:                        │
│  📚 Fisika untuk SMA Kelas X (BK-001)      │
│                                            │
├────────────────────────────────────────────┤
│                                            │
│  Nama Lengkap *                            │
│  [_____________________________________]   │
│                                            │
│  Nomor Induk Siswa (NIS) *                 │
│  [_____________________________________]   │
│                                            │
│  Kelas *                                   │
│  [ Pilih Kelas ▼ ]                         │
│    - X MIPA 1, X MIPA 2, X IPS 1...        │
│    - XI MIPA 1, XI MIPA 2, XI IPS 1...     │
│    - XII MIPA 1, XII MIPA 2, XII IPS 1...  │
│                                            │
│  Nomor HP *                                │
│  [_____________________________________]   │
│                                            │
│  Email *                                   │
│  [_____________________________________]   │
│                                            │
│  * Wajib diisi                             │
│                                            │
│           [ BATAL ]    [ KONFIRMASI ]      │
│                                            │
└────────────────────────────────────────────┘
```

**Validasi:**
- Nama: Min 3 karakter, hanya huruf dan spasi
- NIS: Numeric, 5-10 digit
- Kelas: Wajib pilih dari dropdown
- No HP: Numeric, 10-13 digit, diawali 08
- Email: Format email valid (xxx@xxx.xxx)

---

### 4.4 Bukti Peminjaman

```
┌────────────────────────────────────────────┐
│          ✅ PEMINJAMAN BERHASIL!           │
├────────────────────────────────────────────┤
│                                            │
│         📄 BUKTI PEMINJAMAN BUKU           │
│                                            │
│  Kode Peminjaman: PM-20251120-042          │
│                                            │
│  Nama          : Andi Prasetyo             │
│  NIS           : 1234567890                │
│  Kelas         : XI MIPA 2                 │
│  No HP         : 081234567890              │
│                                            │
│  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━  │
│                                            │
│  Buku yang Dipinjam:                       │
│  📚 Fisika untuk SMA Kelas X               │
│  Kode Buku: BK-001                         │
│                                            │
│  📅 Tanggal Pinjam : 20 November 2025      │
│  📅 Tanggal Kembali: 27 November 2025      │
│      (Maksimal 7 hari)                     │
│                                            │
│  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━  │
│                                            │
│  ⚠️  PERHATIAN:                             │
│  • Keterlambatan dikenakan denda          │
│    Rp 1.000 per hari                       │
│  • Simpan bukti ini untuk pengembalian    │
│                                            │
│  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━  │
│                                            │
│         [ 📸 Screenshot Bukti Ini ]        │
│         [ 📧 Kirim ke Email ]              │
│                                            │
│  Kembali ke menu utama dalam 15 detik...  │
│                                            │
└────────────────────────────────────────────┘
```

**Fitur:**
- Countdown timer auto-redirect
- Opsi screenshot (browser API)
- Opsi kirim email otomatis
- Print-friendly design

---

## 5. RANCANGAN ADMIN PANEL

### 5.1 Dashboard Admin

```
┌─────────────────────────────────────────────┐
│  PERPUSTAKAAN - Admin Panel    [Logout]     │
├─────────────────────────────────────────────┤
│                                             │
│  Dashboard  | Daftar Buku | Pengembalian | │
│  Laporan    | Pengaturan                    │
│                                             │
├─────────────────────────────────────────────┤
│                                             │
│  📊 STATISTIK HARI INI                      │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐    │
│  │    25    │ │    12    │ │    8     │    │
│  │Kunjungan │ │Peminjaman│ │Terlambat │    │
│  └──────────┘ └──────────┘ └──────────┘    │
│                                             │
│  📈 Grafik Kunjungan 7 Hari Terakhir        │
│  [Line Chart]                               │
│                                             │
│  ⚠️  PEMINJAMAN JATUH TEMPO HARI INI (3)    │
│  • Budi (XI IPA 1) - Matematika XII         │
│  • Citra (X MIPA 2) - Fisika X              │
│  • Dedi (XII IPS 1) - Sejarah Indonesia     │
│                                             │
│  🚨 PEMINJAMAN TERLAMBAT (8)                │
│  • Andi (XII IPA 2) - 3 hari terlambat      │
│  • Eka (XI IPS 1) - 5 hari terlambat        │
│  ...                                        │
│                                             │
└─────────────────────────────────────────────┘
```

### 5.2 Halaman Pengembalian Buku

```
┌─────────────────────────────────────────────┐
│  PENGEMBALIAN BUKU                          │
├─────────────────────────────────────────────┤
│                                             │
│  Filter: [Semua ▼] [Terlambat] [Hari Ini]  │
│  Cari: [NIS/Nama/Kode] 🔍                   │
│                                             │
├─────────────────────────────────────────────┤
│                                             │
│  DAFTAR PEMINJAMAN AKTIF                    │
│                                             │
│  ┌───────────────────────────────────────┐ │
│  │ 🔴 TERLAMBAT 3 HARI                    │ │
│  │ Kode: PM-20251110-021                  │ │
│  │ Andi Prasetyo (1234567890) - XII IPA 2│ │
│  │ Buku: Matematika XII (BK-055)          │ │
│  │ Pinjam: 10 Nov | Kembali: 17 Nov 2025  │ │
│  │ Denda: Rp 3.000                        │ │
│  │                  [ PROSES PENGEMBALIAN ]│ │
│  └───────────────────────────────────────┘ │
│                                             │
│  ┌───────────────────────────────────────┐ │
│  │ 🟡 JATUH TEMPO HARI INI                │ │
│  │ Kode: PM-20251113-015                  │ │
│  │ Budi Santoso (9876543210) - XI IPA 1  │ │
│  │ Buku: Fisika XI (BK-032)               │ │
│  │ Pinjam: 13 Nov | Kembali: 20 Nov 2025  │ │
│  │                  [ PROSES PENGEMBALIAN ]│ │
│  └───────────────────────────────────────┘ │
│                                             │
│  ┌───────────────────────────────────────┐ │
│  │ 🟢 NORMAL                              │ │
│  │ Kode: PM-20251118-008                  │ │
│  │ Citra Dewi (1122334455) - X MIPA 2    │ │
│  │ Buku: Biologi X (BK-012)               │ │
│  │ Pinjam: 18 Nov | Kembali: 25 Nov 2025  │ │
│  │                  [ PROSES PENGEMBALIAN ]│ │
│  └───────────────────────────────────────┘ │
│                                             │
└─────────────────────────────────────────────┘
```

### 5.3 Modal Proses Pengembalian (Terlambat)

```
┌─────────────────────────────────────────────┐
│  ⚠️  PEMINJAMAN TERLAMBAT                   │
├─────────────────────────────────────────────┤
│                                             │
│  Data Siswa:                                │
│  Nama  : Andi Prasetyo                      │
│  NIS   : 1234567890                         │
│  Kelas : XII IPA 2                          │
│  HP    : 081234567890                       │
│                                             │
│  Data Peminjaman:                           │
│  Buku         : Matematika XII (BK-055)     │
│  Kode Pinjam  : PM-20251110-021             │
│  Tgl Pinjam   : 10 November 2025            │
│  Tgl Kembali  : 17 November 2025            │
│  Tgl Dikembalikan: 20 November 2025         │
│                                             │
│  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━   │
│                                             │
│  ⏰ KETERLAMBATAN: 3 hari                   │
│  💰 DENDA: Rp 3.000                         │
│      (Rp 1.000 × 3 hari)                    │
│                                             │
│  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━