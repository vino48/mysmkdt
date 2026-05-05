# 📚 Panduan Manajemen Tahun Ajaran & Semester

## 🎯 Konsep Dasar

### Sistem Menggunakan: **AKTIF PER SEMESTER**

```
┌─────────────────────────────────────────────────────────────┐
│                    TAHUN AJARAN 2024/2025                   │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────────────┐      ┌─────────────────────┐     │
│  │  SEMESTER 1 (Ganjil)│      │  SEMESTER 2 (Genap) │     │
│  │  Juli - Desember    │      │  Januari - Juni     │     │
│  │  ✓ AKTIF            │      │  ○ TIDAK AKTIF      │     │
│  └─────────────────────┘      └─────────────────────┘     │
│                                                             │
└─────────────────────────────────────────────────────────────┘

ATURAN:
✓ Hanya 1 semester yang aktif dalam 1 waktu
✓ Semua fitur mengikuti semester aktif
✓ Data terpisah per semester
```

> 💡 **FITUR BARU:** Untuk sekolah yang menggunakan jadwal sama sepanjang tahun, gunakan fitur **"Salin dari Semester Lain"** untuk menyalin jadwal semester 1 ke semester 2. Lihat [FITUR_SALIN_JADWAL.md](FITUR_SALIN_JADWAL.md) untuk panduan lengkap.

---

## 📅 Timeline Operasional

### **Semester 1 (Ganjil) - Juli s/d Desember**

```
BULAN         AKTIVITAS
─────────────────────────────────────────────────────
Juni          • Persiapan tahun ajaran baru
              • Buat data: 2024/2025 - Semester 1
              • Status: Belum aktif

Juli          • AKTIFKAN: 2024/2025 - Semester 1
              • Buat alokasi jam mengajar
              • Buat jadwal pelajaran
              • Input data siswa baru

Agustus       • Mulai KBM
              • Absensi siswa & guru
              • Input nilai

September     • KBM berjalan
- November    • Input nilai berkala

Desember      • UAS Semester 1
              • Input nilai akhir
              • Cetak rapor Semester 1
              • NONAKTIFKAN Semester 1
```

### **Semester 2 (Genap) - Januari s/d Juni**

```
BULAN         AKTIVITAS
─────────────────────────────────────────────────────
Desember      • Persiapan semester 2
              • Buat data: 2024/2025 - Semester 2
              • Status: Belum aktif

Januari       • AKTIFKAN: 2024/2025 - Semester 2
              • OPSI A: Buat alokasi & jadwal baru
              • OPSI B: Salin dari Semester 1 (lihat panduan)
              • Cek data siswa

Februari      • Mulai KBM Semester 2
- Mei         • Absensi & nilai berkala

Juni          • UAS Semester 2
              • Input nilai akhir
              • Cetak rapor Semester 2
              • Kenaikan kelas
              • NONAKTIFKAN Semester 2
```

---

## 🔄 Workflow Lengkap

### **1. Persiapan Awal Tahun Ajaran**

```sql
-- Buat 2 semester sekaligus di awal tahun ajaran
INSERT INTO academic_years (tahun_ajaran, semester, tanggal_mulai, tanggal_selesai, is_active)
VALUES 
  ('2024/2025', 1, '2024-07-15', '2024-12-31', false),
  ('2024/2025', 2, '2025-01-06', '2025-06-30', false);
```

**Kenapa buat 2 semester sekaligus?**
- ✅ Perencanaan lebih baik
- ✅ Tidak lupa buat semester 2
- ✅ Bisa lihat timeline lengkap

---

### **2. Aktivasi Semester 1 (Juli)**

**Via UI:**
```
1. Masuk menu: Pengaturan → Tahun Ajaran
2. Pilih: 2024/2025 - Semester 1
3. Klik: "Aktifkan"
4. Sistem otomatis:
   - Nonaktifkan semester lain
   - Set is_active = true
   - Redirect ke dashboard
```

**Via Code:**
```php
$semester1 = AcademicYear::where('tahun_ajaran', '2024/2025')
    ->where('semester', 1)
    ->first();

$semester1->activate(); // Otomatis nonaktifkan yang lain
```

---

### **3. Setup Semester 1**

**Langkah-langkah:**

```
A. ALOKASI JAM MENGAJAR
   └─ Menu: Akademik → Waka Kurikulum → Alokasi Jam Mengajar
   └─ Tambah alokasi untuk setiap guru
   └─ Status: Draft → Submit → Approve → Active

B. BUAT JADWAL PELAJARAN
   └─ Menu: Akademik → Waka Kurikulum → Pembuat Jadwal
   └─ Pilih kelas
   └─ Drag & drop alokasi ke grid
   └─ Simpan jadwal

C. INPUT DATA SISWA
   └─ Menu: Kesiswaan → Data Siswa
   └─ Tambah siswa baru (kelas X)
   └─ Update data siswa lama

D. MULAI KBM
   └─ Guru mulai absensi mengajar
   └─ Input jurnal mengajar
   └─ Input nilai siswa
```

---

### **4. Akhir Semester 1 (Desember)**

**Checklist:**

```
☐ Semua nilai sudah diinput
☐ Rapor sudah dicetak
☐ Data sudah di-backup
☐ Siap nonaktifkan Semester 1
```

**Nonaktifkan Semester 1:**
```
1. Menu: Pengaturan → Tahun Ajaran
2. Pilih: 2024/2025 - Semester 1
3. Klik: "Nonaktifkan"
4. Status: is_active = false
```

---

### **5. Aktivasi Semester 2 (Januari)**

**Langkah sama seperti Semester 1:**

```
1. Aktifkan: 2024/2025 - Semester 2
2. Buat alokasi jam mengajar BARU
   (Guru/mapel bisa berubah!)
3. Buat jadwal pelajaran BARU
   (Jadwal bisa berbeda total!)
4. Mulai KBM Semester 2
```

---

## ⚠️ Pencegahan Human Error

### **Proteksi di Sistem:**

```php
// 1. Hanya 1 semester aktif
public function activate(): bool
{
    DB::transaction(function () {
        // Nonaktifkan semua
        AcademicYear::where('id', '!=', $this->id)
            ->update(['is_active' => false]);
        
        // Aktifkan ini
        $this->update(['is_active' => true]);
    });
}

// 2. Validasi sebelum input data
if (!AcademicYear::active()->exists()) {
    throw new Exception('Tidak ada semester aktif! Aktifkan semester terlebih dahulu.');
}

// 3. Filter otomatis di semua query
$allocations = TeacherWorkloadAllocation::where('academic_year_id', 
    AcademicYear::active()->first()->id
)->get();
```

### **UI Indicators:**

```
┌─────────────────────────────────────────┐
│ 🟢 SEMESTER AKTIF                       │
│ 2024/2025 - Semester 1 (Ganjil)        │
│ Juli 2024 - Desember 2024              │
└─────────────────────────────────────────┘

Tampilkan di:
- Header setiap halaman
- Dashboard
- Form input data
```

---

## 🎓 Contoh Kasus Nyata

### **Kasus 1: Guru Pindah Mapel di Semester 2**

```
SEMESTER 1:
Pak Budi → Matematika → Kelas X-1 → 6 jam/minggu

SEMESTER 2:
Pak Budi → Fisika → Kelas X-2 → 4 jam/minggu
           (Pindah mapel & kelas!)

SOLUSI:
✓ Buat alokasi BARU di Semester 2
✓ Jadwal otomatis berbeda
✓ Data Semester 1 tetap tersimpan
```

### **Kasus 2: Kelas Bergabung di Semester 2**

```
SEMESTER 1:
- Kelas X-1 (30 siswa)
- Kelas X-2 (25 siswa)

SEMESTER 2:
- Kelas X-1 (digabung jadi 55 siswa)
- Kelas X-2 (dihapus)

SOLUSI:
✓ Update data kelas di Semester 2
✓ Buat jadwal baru untuk kelas gabungan
✓ Data Semester 1 tetap utuh
```

---

## 📊 Laporan & Rapor

### **Rapor Per Semester:**

```php
// Rapor Semester 1
$rapor = Rapor::where('academic_year_id', $semester1->id)
    ->where('student_id', $studentId)
    ->first();

// Rapor Semester 2
$rapor = Rapor::where('academic_year_id', $semester2->id)
    ->where('student_id', $studentId)
    ->first();

// Rapor 1 Tahun (gabungan)
$raporTahun = [
    'semester_1' => $raporSemester1,
    'semester_2' => $raporSemester2,
    'rata_rata' => ($raporSemester1->nilai + $raporSemester2->nilai) / 2
];
```

---

## 🔧 Maintenance

### **Backup Data:**

```bash
# Backup sebelum ganti semester
php artisan backup:run

# Backup per semester
mysqldump siakad > backup_2024_semester_1.sql
```

### **Cleanup Data Lama:**

```php
// Hapus data semester > 3 tahun
AcademicYear::where('tanggal_selesai', '<', now()->subYears(3))
    ->whereDoesntHave('schedules') // Pastikan tidak ada relasi
    ->delete();
```

---

## ✅ Kesimpulan

### **Kenapa Per Semester?**

1. ✅ **Realistis**: Sesuai operasional sekolah
2. ✅ **Fleksibel**: Guru/jadwal bisa berubah
3. ✅ **Aman**: Hanya 1 semester aktif, hindari error
4. ✅ **Sesuai kurikulum**: Rapor per semester
5. ✅ **Mudah maintenance**: Fokus 1 semester

### **Workflow Sederhana:**

```
Juli      → Aktifkan Semester 1 → Setup → KBM
Desember  → Nonaktifkan Semester 1
Januari   → Aktifkan Semester 2 → Setup → KBM
Juni      → Nonaktifkan Semester 2
```

### **Proteksi Error:**

```
✓ Hanya 1 semester aktif (enforced by code)
✓ UI indicator semester aktif
✓ Validasi sebelum input data
✓ Filter otomatis di semua query
```

---

**Rekomendasi Final:** Gunakan sistem **AKTIF PER SEMESTER** dengan proteksi yang sudah saya buat di model `AcademicYear`. Ini adalah best practice untuk sistem akademik sekolah! 🎯
