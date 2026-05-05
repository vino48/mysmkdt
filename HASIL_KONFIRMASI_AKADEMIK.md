# ✅ HASIL KONFIRMASI MODUL AKADEMIK - SMK DARUT TAQWA
## Dokumen Spesifikasi Teknis untuk Pengembangan Sistem

---

> **Tanggal:** 5 Mei 2026  
> **Sumber:** Waka Kurikulum SMK Darut Taqwa  
> **Status:** ✅ CONFIRMED - Siap Implementasi

---

## 📋 RINGKASAN EKSEKUTIF

### Fakta Kunci:
| Parameter | Nilai |
|-----------|-------|
| Kurikulum | **Kurikulum Merdeka** (semua tingkat) |
| Program | **3 Tahun** (Kelas X, XI, XII) |
| Hari Belajar | **6 hari** (Sabtu - Kamis) |
| JP per Hari | **8 JP** |
| Durasi JP | **40 menit** |
| Total JP/Minggu | **48 JP** (8 × 6 hari) |
| Konsentrasi | **6** (DPIB, TKR, TBSM, TKJ, DKV, BD) |
| Rombel per Konsentrasi | **1-3 kelas** (dinamis, bisa bertambah) |
| Kode Guru | **Mulai dari 101** (+ ID Kepegawaian untuk KPI) |
| Rapor | **Deskripsi Naratif per CP** (Kurikulum Merdeka) |

---

## 🕐 BAGIAN 1: TIME SLOT (FIXED/PATEN)

### Struktur Waktu Harian

```
┌─────────────────────────────────────────────────────────┐
│  SLOT 1  │ 07:00 - 07:40 │ 40 menit │ KBM              │
│  SLOT 2  │ 07:40 - 08:20 │ 40 menit │ KBM              │
│  SLOT 3  │ 08:20 - 09:00 │ 40 menit │ KBM              │
│  SLOT 4  │ 09:00 - 09:40 │ 40 menit │ KBM              │
├──────────┼───────────────┼──────────┼──────────────────┤
│ ISTIRAHAT│ 09:40 - 10:00 │ 20 menit │ Semua hari       │
├──────────┼───────────────┼──────────┼──────────────────┤
│  SLOT 5  │ 10:00 - 10:40 │ 40 menit │ KBM              │
│  SLOT 6  │ 10:40 - 11:20 │ 40 menit │ KBM              │
├──────────┼───────────────┼──────────┼──────────────────┤
│ SHOLAT   │ 11:20 - 11:50 │ 30 menit │ Semua KECUALI    │
│          │               │          │ Selasa           │
├──────────┼───────────────┼──────────┼──────────────────┤
│  SLOT 7  │ 11:50 - 12:30 │ 40 menit │ KBM              │
│  SLOT 8  │ 12:30 - 13:10 │ 40 menit │ KBM              │
└──────────┴───────────────┴──────────┴──────────────────┘
```

### Slot Khusus (Non-KBM) - Label Saja, Tanpa Absensi

| Hari | Slot | Kegiatan | Keterangan |
|------|------|----------|------------|
| **Sabtu** | JP-1 (07:00-07:40) | RELIGI/DISIPLIN | Kegiatan bersama, tidak perlu guru khusus |
| **Selasa** | JP-7 & JP-8 (11:50-13:10) | KEAGAMAAN | Semua guru terlibat (bukan hanya guru agama) |

### Catatan Penting:
- ⚠️ **Selasa TIDAK ADA jam sholat** (11:20-11:50) → langsung KBM
- ⚠️ **Hari dimulai dari SABTU** (bisa di-custom urutan harinya)
- ⚠️ Slot non-KBM = **label informasi saja** (tidak perlu absensi/penilaian)

---

## 🏫 BAGIAN 2: KONSENTRASI KEAHLIAN & ROMBEL

### Daftar Konsentrasi

| No | Kode | Nama Konsentrasi | Rombel (Dinamis) |
|----|------|------------------|------------------|
| 1 | DPIB | Desain Pemodelan dan Informasi Bangunan | 1-3 kelas |
| 2 | TKR | Teknik Kendaraan Ringan | 1-3 kelas |
| 3 | TBSM | Teknik dan Bisnis Sepeda Motor | 1-3 kelas |
| 4 | TKJ | Teknik Komputer dan Jaringan | 1-3 kelas |
| 5 | DKV | Desain Komunikasi Visual | 1-3 kelas |
| 6 | BD | Bisnis Digital | 1-3 kelas |

### Aturan Rombel:
- ✅ **Dinamis** - bisa bertambah/berkurang (terutama saat PPDB)
- ✅ **Minimal 1, Maksimal 3** kelas per konsentrasi per tingkat (saat ini)
- ✅ Perubahan rombel → **jadwal harus diubah di awal tahun**
- ✅ Sistem harus support **penambahan konsentrasi baru** di masa depan

---

## 🔄 BAGIAN 3: WORKFLOW PENYUSUNAN JADWAL

### 4 Tahap Wajib (Semua Perlu Diperbaiki di Sistem)

```
┌─────────────────────────────────────────────────────────────────┐
│ TAHAP 1: SURAT KESANGGUPAN MENGAJAR (Form Online)              │
├─────────────────────────────────────────────────────────────────┤
│ Pelaku    : GURU (isi form di sistem)                           │
│ Format    : Ditentukan oleh Akademik (Waka Kurikulum)           │
│ Isi Form  :                                                     │
│   ✅ Hari yang bersedia mengajar (minimal 4 hari dari 6)        │
│   ✅ Jam/slot yang bersedia                                     │
│ Tujuan    : Mengakomodasi guru PART-TIME dan yang punya         │
│             keterbatasan waktu                                   │
│ Output    : Data kesanggupan guru → input untuk Tahap 3 & 4     │
│ Dokumen   : Surat Pernyataan (bisa di-print dari sistem)        │
└─────────────────────────────────────────────────────────────────┘
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│ TAHAP 2: PERUMUSAN MATA PELAJARAN                               │
├─────────────────────────────────────────────────────────────────┤
│ Pelaku    : WAKA KURIKULUM                                      │
│ Sumber    : Struktur Kurikulum Merdeka (dokumen resmi)          │
│ Proses    :                                                     │
│   ✅ Ambil daftar mapel dari struktur kurikulum                 │
│   ✅ Tentukan JP per mapel per tingkat                          │
│   ✅ Hitung total alokasi jam yang dibutuhkan                   │
│   ✅ Sesuaikan dengan jumlah rombel                             │
│ Output    : Daftar mapel + total JP yang dibutuhkan             │
│ Contoh    : Matematika Kelas X = 4 JP × 6 rombel = 24 JP total │
└─────────────────────────────────────────────────────────────────┘
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│ TAHAP 3: ALOKASI JAM MENGAJAR                                   │
├─────────────────────────────────────────────────────────────────┤
│ Pelaku    : WAKA KURIKULUM                                      │
│ Proses    :                                                     │
│   ✅ Cocokkan guru + mapel + kelas                              │
│   ✅ Berdasarkan kesanggupan guru (dari Tahap 1)                │
│   ✅ Pastikan total JP guru sesuai standar                      │
│   ✅ Distribusi merata                                          │
│ Constraint:                                                     │
│   - Guru mapel umum → bisa lintas konsentrasi                   │
│   - Guru mapel kejuruan → biasanya 1 konsentrasi                │
│ Output    : Tabel (Guru → Mapel → Kelas → JP per minggu)        │
└─────────────────────────────────────────────────────────────────┘
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│ TAHAP 4: PENYUSUNAN JADWAL                                      │
├─────────────────────────────────────────────────────────────────┤
│ Pelaku    : WAKA KURIKULUM                                      │
│ Proses    :                                                     │
│   ✅ Masukkan alokasi ke slot waktu (drag & drop)               │
│   ✅ Cek konflik otomatis                                       │
│   ✅ Sesuaikan dengan kesanggupan hari/jam guru                 │
│   ✅ Atur JP berturut sesuai aturan                             │
│ Constraint Utama:                                               │
│   🔴 PRIORITAS 1: Guru tidak boleh bentrok                     │
│   🟡 Ruang sharing tidak boleh bentrok                          │
│   🟡 Kesanggupan hari/jam guru harus dipenuhi                   │
│   🟡 JP berturut: Kejuruan 3-4 JP, Umum maks 2 JP              │
│ Approval  : Perlu approval KEPALA SEKOLAH                       │
│ Perubahan : Bisa diubah kapan saja oleh Waka Kurikulum          │
│ Output    : Jadwal final (publish ke semua user)                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📊 BAGIAN 4: ATURAN PENJADWALAN

### 4.1 JP Berturut (Consecutive Slots)

| Kelompok Mapel | Min JP Berturut | Max JP Berturut | Contoh |
|----------------|-----------------|-----------------|--------|
| **Umum** (Kelompok A) | 1 JP | **2 JP** | Matematika: 2×40 = 80 menit |
| **Kejuruan** (Kelompok B) | 2 JP | **4 JP** | Praktik TKJ: 4×40 = 160 menit |

### 4.2 Constraint Penjadwalan (Prioritas)

| Prioritas | Constraint | Tipe |
|-----------|-----------|------|
| 🔴 **P1** | Guru tidak boleh di 2 tempat bersamaan | HARD (wajib) |
| 🟠 **P2** | Ruang sharing tidak boleh bentrok | HARD (wajib) |
| 🟡 **P3** | Sesuai kesanggupan hari/jam guru | SOFT (usahakan) |
| 🟢 **P4** | JP berturut sesuai aturan | SOFT (usahakan) |

### 4.3 Ruang yang Perlu Dijadwalkan (Sharing)

| No | Ruang | Keterangan |
|----|-------|------------|
| 1 | Ruang Praktik Umum | Dipakai bergantian antar konsentrasi |
| 2 | Aula/Hall | Untuk kegiatan besar |
| 3 | Perpustakaan | Untuk mapel tertentu |

### 4.4 Guru Lintas Konsentrasi

- ✅ **Guru mapel umum** (Matematika, B.Indonesia, B.Inggris, dll) → mengajar di **BANYAK konsentrasi**
- ✅ **Guru mapel kejuruan** → biasanya **1 konsentrasi** saja
- ✅ Ini yang membuat penjadwalan kompleks (guru umum paling sering bentrok)

---

## 📝 BAGIAN 5: SISTEM PENILAIAN

### 5.1 Komponen Penilaian (CUSTOM/Fleksibel)

**Prinsip:** Komponen penilaian harus bisa di-custom karena bisa berubah sewaktu-waktu.

**Komponen Standar Saat Ini:**
- ✅ Sumatif Harian (SH)
- ✅ Sumatif Tengah Semester (STS)
- ✅ Sumatif Akhir Semester (SAS)

**Tapi sistem harus support:**
- ✅ Tambah/hapus komponen penilaian
- ✅ Ubah nama komponen
- ✅ Ubah bobot per komponen
- ✅ Berbeda per mapel/kelompok jika diperlukan

### 5.2 Bobot Penilaian

**Sumber:** File pedoman penilaian dan kriteria kelulusan (di folder KETENTUAN)

**Sistem harus:**
- ✅ Bisa set bobot per komponen
- ✅ Bisa berbeda per mapel/kelompok
- ✅ Total bobot = 100%
- ✅ Bisa diubah per tahun ajaran

### 5.3 Format Rapor

| Aspek | Keterangan |
|-------|------------|
| Format | **Kurikulum Merdeka** |
| Isi | **Deskripsi Naratif per Capaian Pembelajaran (CP)** |
| Skala | Sesuai pedoman Merdeka |
| Output | PDF (bisa diakses online) |

---

## 👨‍🏫 BAGIAN 6: IDENTITAS GURU

### Dual Identity System

| Field | Keterangan | Contoh |
|-------|------------|--------|
| **ID Kepegawaian** | Untuk administrasi & KPI | NIP/NUPTK/ID internal |
| **Kode Guru** | Untuk penjadwalan | 101, 102, 103, ... |

**Catatan:**
- Kode guru dimulai dari **101** (format baru)
- Kode lama (84, 23, 60, dst) akan **diganti**
- ID Kepegawaian terhubung ke **modul KPI/Kepegawaian**
- Kode Guru dipakai di **jadwal** (lebih ringkas)

---

## 📤 BAGIAN 7: OUTPUT JADWAL

### Format Export yang Dibutuhkan

| No | Format | Keterangan |
|----|--------|------------|
| 1 | **Excel** | Format seperti yang ditunjukkan (matrix hari × slot × kelas) |
| 2 | **PDF per Kelas** | Jadwal 1 kelas untuk ditempel di ruang kelas |
| 3 | **PDF per Guru** | Jadwal mengajar 1 guru |
| 4 | **PDF Jadwal Besar** | Jadwal lengkap semua kelas (untuk ditempel di papan) |

### Format Excel (Referensi)

```
HARI | JAM | DURASI      | DPIB-1 | TKR-1 | TKR-2 | TKR-3 | TBSM-1 | TBSM-2 | TKJ-1 | TKJ-2 | DKV-1 | DKV-2 | BD-1 | BD-2 | BD-3
─────┼─────┼─────────────┼────────┼───────┼───────┼───────┼────────┼────────┼───────┼───────┼───────┼───────┼──────┼──────┼──────
SAB  | 1   | 07:00-07:40 | ---    | ---   | ---   | ---   | ---    | ---    | ---   | ---   | ---   | ---   | ---  | ---  | ---   ← RELIGI
SAB  | 2   | 07:40-08:20 | 101    | 102   | 103   | 104   | 105    | 106    | 107   | 108   | 109   | 110   | 111  | 112  | 113
...
```

**Keterangan:**
- Angka = Kode Guru
- `---` = Slot non-KBM (Religi/Keagamaan)
- Kosong = Tidak ada jadwal

---

## 🚫 BAGIAN 8: FITUR YANG TIDAK DIPERLUKAN

| Fitur | Status | Alasan |
|-------|--------|--------|
| Substitusi Guru (otomatis) | ❌ Tidak perlu | Cukup manual |
| K13 Support | ❌ Tidak perlu | Semua sudah Merdeka |
| Absensi slot non-KBM | ❌ Tidak perlu | Cukup label saja |

---

## 🎯 BAGIAN 9: PRIORITAS IMPLEMENTASI

### Urutan Pengerjaan (Berdasarkan Workflow)

| Prioritas | Fitur | Status Saat Ini | Target |
|-----------|-------|-----------------|--------|
| 🔴 **1** | Form Surat Kesanggupan Mengajar (Tahap 1) | ❌ Belum ada | Buat baru |
| 🔴 **2** | Perumusan Mata Pelajaran + Alokasi JP (Tahap 2) | ⚠️ Ada tapi belum sesuai | Perbaiki |
| 🔴 **3** | Alokasi Jam Mengajar (Tahap 3) | ⚠️ Ada tapi belum sesuai | Perbaiki |
| 🔴 **4** | Penyusunan Jadwal + Constraint (Tahap 4) | ⚠️ Ada tapi belum sesuai | Perbaiki |
| 🟡 **5** | Time Slot sesuai aturan sekolah | ⚠️ Ada tapi perlu update | Update |
| 🟡 **6** | Export Excel/PDF | ⚠️ Sebagian ada | Lengkapi |
| 🟡 **7** | Approval Kepala Sekolah | ⚠️ Belum ada | Buat baru |
| 🟢 **8** | Sistem Penilaian (Custom) | ⚠️ Ada tapi perlu fleksibilitas | Perbaiki |
| 🟢 **9** | Rapor Merdeka (Deskripsi Naratif) | ⚠️ Ada tapi perlu sesuaikan | Perbaiki |

---

## 🔧 BAGIAN 10: SPESIFIKASI TEKNIS UNTUK DEVELOPER

### 10.1 Database Changes Needed

```sql
-- 1. Tabel baru: teacher_availabilities (Surat Kesanggupan)
CREATE TABLE teacher_availabilities (
    id BIGINT PRIMARY KEY,
    teacher_id BIGINT NOT NULL,
    academic_year_id BIGINT NOT NULL,
    day_of_week VARCHAR(10) NOT NULL, -- sabtu/minggu/senin/selasa/rabu/kamis
    slot_start INT, -- slot mulai (1-8), NULL = semua slot
    slot_end INT,   -- slot akhir (1-8), NULL = semua slot
    is_available BOOLEAN DEFAULT TRUE,
    submitted_at TIMESTAMP,
    status VARCHAR(20) DEFAULT 'draft', -- draft/submitted/approved
    notes TEXT,
    UNIQUE(teacher_id, academic_year_id, day_of_week)
);

-- 2. Update tabel subjects
ALTER TABLE subjects ADD COLUMN kelompok CHAR(1); -- 'A' = Umum, 'B' = Kejuruan
ALTER TABLE subjects ADD COLUMN max_consecutive_slots INT DEFAULT 2; -- Maks JP berturut
ALTER TABLE subjects ADD COLUMN jp_per_minggu_per_kelas INT; -- JP per kelas per minggu

-- 3. Update tabel teachers/users
ALTER TABLE users ADD COLUMN kode_guru VARCHAR(10); -- Kode guru (101, 102, ...)
ALTER TABLE users ADD COLUMN id_kepegawaian VARCHAR(50); -- ID Kepegawaian

-- 4. Tabel baru: shared_rooms (Ruang Sharing)
CREATE TABLE shared_rooms (
    id BIGINT PRIMARY KEY,
    room_name VARCHAR(100) NOT NULL,
    room_code VARCHAR(20),
    capacity INT,
    is_shared BOOLEAN DEFAULT TRUE,
    notes TEXT
);

-- 5. Update tabel schedules
ALTER TABLE schedules ADD COLUMN shared_room_id BIGINT; -- FK ke shared_rooms
ALTER TABLE schedules ADD COLUMN is_consecutive BOOLEAN DEFAULT FALSE;
ALTER TABLE schedules ADD COLUMN consecutive_group_id VARCHAR(50); -- Group JP berturut
```

### 10.2 Fitur Baru yang Harus Dibuat

| No | Fitur | Controller | View |
|----|-------|-----------|------|
| 1 | Form Kesanggupan Mengajar | `TeacherAvailabilityController` | `teacher-availability/form` |
| 2 | Dashboard Kesanggupan (Waka) | `TeacherAvailabilityController` | `teacher-availability/dashboard` |
| 3 | Print Surat Kesanggupan | `TeacherAvailabilityController` | `teacher-availability/print` |
| 4 | Perumusan Mapel + Alokasi JP | `SubjectAllocationController` | `subject-allocation/index` |
| 5 | Export Jadwal Excel | `ScheduleExportController` | - |
| 6 | Export Jadwal PDF (per kelas) | `ScheduleExportController` | `schedule-export/class-pdf` |
| 7 | Export Jadwal PDF (per guru) | `ScheduleExportController` | `schedule-export/teacher-pdf` |
| 8 | Export Jadwal PDF (besar) | `ScheduleExportController` | `schedule-export/full-pdf` |
| 9 | Approval Jadwal (Kepsek) | `ScheduleApprovalController` | `schedule-approval/index` |

### 10.3 Perbaikan Fitur Existing

| No | Fitur | Perbaikan |
|----|-------|-----------|
| 1 | Time Slot | Update ke format 40 menit, 8 slot, istirahat & sholat |
| 2 | Schedule Builder | Tambah constraint kesanggupan guru, JP berturut |
| 3 | Workload Allocation | Integrasi dengan kesanggupan guru |
| 4 | Conflict Detection | Tambah cek ruang sharing + kesanggupan |
| 5 | Scoring | Buat komponen penilaian CUSTOM (CRUD) |
| 6 | Report Card | Sesuaikan format Merdeka (deskripsi naratif per CP) |

---

## 📌 NEXT STEPS

Setelah dokumen ini disetujui:

1. **Fase 1 (Minggu 1-2):** Database migration + Model updates
2. **Fase 2 (Minggu 2-3):** Form Kesanggupan Mengajar (Tahap 1)
3. **Fase 3 (Minggu 3-4):** Perumusan Mapel & Alokasi (Tahap 2-3)
4. **Fase 4 (Minggu 4-6):** Perbaikan Schedule Builder (Tahap 4)
5. **Fase 5 (Minggu 6-7):** Export & Approval
6. **Fase 6 (Minggu 7-8):** Penilaian & Rapor

**Total Estimasi: 8 minggu**

---

> ⚠️ **CATATAN:** Dokumen ini adalah hasil konfirmasi langsung dengan Waka Kurikulum.
> Semua spesifikasi di atas sudah dikonfirmasi dan siap untuk diimplementasikan.
