# 📊 ANALISIS SISTEM PENILAIAN SMK DARUT TAQWA PURWOSARI
## Berdasarkan SK Kriteria Kelulusan 2025/2026

---

## 🎯 EXECUTIVE SUMMARY

Berdasarkan SK Nomor 090/KS/SMK.DT/01/II/2026, sistem penilaian SMK Darut Taqwa menggunakan **3 komponen utama**:

1. **NR (Nilai Rapor)** - Rata-rata nilai semester 1-6
2. **NUSP (Nilai Ujian Satuan Pendidikan)** - Nilai ujian + nilai keterampilan semester akhir
3. **NSP (Nilai Satuan Pendidikan)** - Gabungan NR dan NUSP

---

## 📋 KRITERIA KELULUSAN

### Syarat Lulus:
✅ Menyelesaikan program pembelajaran kelas X-XII  
✅ Memiliki DKN (Daftar Kolektif Nilai) lengkap  
✅ Nilai sikap/perilaku minimal **BAIK**  
✅ Mengikuti Ujian Sekolah lengkap  
✅ Lulus USP dengan NUS minimal **60,00**  
✅ Melaksanakan PKL (Praktik Kerja Lapangan)  
✅ Lulus Uji Kompetensi Keahlian  
✅ Disetujui rapat pleno (minimal 2/3 guru hadir)  

### Konsekuensi Tidak Lulus:
❌ Wajib mengulang kelas XII tahun ajaran berikutnya

---

## 🔢 KOMPONEN PENILAIAN

### 1. NR (Nilai Rapor)

**Formula:**
```
NR = (Rata-rata NP Semester 1-6 × Bobot_NP) + (Rata-rata NK Semester 1-6 × Bobot_NK)
```

**Komponen:**
- **NP (Nilai Pengetahuan)**: Rata-rata semester 1-6
- **NK (Nilai Keterampilan)**: Rata-rata semester 1-6

**Karakteristik:**
- Mencakup **6 semester** (3 tahun)
- Per mata pelajaran sesuai struktur kurikulum
- Bobot ditentukan satuan pendidikan

**Contoh Perhitungan:**
```
Matematika:
- NP Sem 1: 80, Sem 2: 82, Sem 3: 85, Sem 4: 83, Sem 5: 87, Sem 6: 88
- Rata-rata NP = (80+82+85+83+87+88)/6 = 84,17

- NK Sem 1: 78, Sem 2: 80, Sem 3: 82, Sem 4: 85, Sem 5: 86, Sem 6: 87
- Rata-rata NK = (78+80+82+85+86+87)/6 = 83,00

Jika Bobot NP = 60%, Bobot NK = 40%:
NR = (84,17 × 0,6) + (83,00 × 0,4) = 50,50 + 33,20 = 83,70
```

---

### 2. NUSP (Nilai Ujian Satuan Pendidikan)

**Formula:**
```
NUSP = (Nilai_USP × Bobot_USP) + (NK_Semester_Akhir × Bobot_NK)
```

**Komponen:**
- **Nilai USP**: Nilai Ujian Satuan Pendidikan
- **NK Semester Akhir**: 
  - Semester 6 untuk mapel yang berakhir di semester genap
  - Semester 4 untuk mapel yang berakhir di semester 2 (kelas XI)

**Karakteristik:**
- Hanya untuk mata pelajaran yang diujikan
- Minimal NUS = **60,00** untuk lulus
- Bobot ditentukan satuan pendidikan

**Contoh Perhitungan:**
```
Matematika (berakhir semester 6):
- Nilai USP: 75
- NK Semester 6: 87

Jika Bobot USP = 70%, Bobot NK = 30%:
NUSP = (75 × 0,7) + (87 × 0,3) = 52,50 + 26,10 = 78,60
```

---

### 3. NSP (Nilai Satuan Pendidikan)

**Formula:**
```
NSP = (NR × Bobot_NR) + (NUSP × Bobot_NUSP)
```

**Komponen:**
- **NR**: Nilai Rapor (dari perhitungan #1)
- **NUSP**: Nilai Ujian Satuan Pendidikan (dari perhitungan #2)

**Karakteristik:**
- Nilai akhir yang menentukan kelulusan
- Bobot ditentukan satuan pendidikan
- Tercantum dalam ijazah/SKHUN

**Contoh Perhitungan:**
```
Matematika:
- NR: 83,70
- NUSP: 78,60

Jika Bobot NR = 60%, Bobot NUSP = 40%:
NSP = (83,70 × 0,6) + (78,60 × 0,4) = 50,22 + 31,44 = 81,66
```

---

## ⚙️ BOBOT YANG PERLU DITENTUKAN

Berdasarkan SK, satuan pendidikan harus menentukan **5 bobot**:

### Bobot Level 1: Komponen NR
1. **Bobot NP (Nilai Pengetahuan)** dalam NR
2. **Bobot NK (Nilai Keterampilan)** dalam NR

**Rekomendasi:**
- NP: 60% (pengetahuan lebih dominan)
- NK: 40% (keterampilan tetap penting)
- Total: 100%

### Bobot Level 2: Komponen NUSP
3. **Bobot Nilai USP** dalam NUSP
4. **Bobot NK Semester Akhir** dalam NUSP

**Rekomendasi:**
- Nilai USP: 70% (ujian lebih dominan)
- NK Semester Akhir: 30% (keterampilan pelengkap)
- Total: 100%

### Bobot Level 3: Komponen NSP
5. **Bobot NR** dalam NSP
6. **Bobot NUSP** dalam NSP

**Rekomendasi:**
- NR: 60% (proses pembelajaran 3 tahun)
- NUSP: 40% (hasil ujian akhir)
- Total: 100%

---

## 🗄️ DATABASE SCHEMA YANG DIBUTUHKAN

### Tabel Baru yang Harus Dibuat:

#### 1. `grading_weights` - Pengaturan Bobot Penilaian
```sql
CREATE TABLE grading_weights (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    academic_year_id BIGINT NOT NULL,
    
    -- Bobot untuk NR
    nr_knowledge_weight DECIMAL(5,2) DEFAULT 60.00,  -- Bobot NP dalam NR
    nr_skill_weight DECIMAL(5,2) DEFAULT 40.00,      -- Bobot NK dalam NR
    
    -- Bobot untuk NUSP
    nusp_exam_weight DECIMAL(5,2) DEFAULT 70.00,     -- Bobot USP dalam NUSP
    nusp_skill_weight DECIMAL(5,2) DEFAULT 30.00,    -- Bobot NK akhir dalam NUSP
    
    -- Bobot untuk NSP
    nsp_nr_weight DECIMAL(5,2) DEFAULT 60.00,        -- Bobot NR dalam NSP
    nsp_nusp_weight DECIMAL(5,2) DEFAULT 40.00,      -- Bobot NUSP dalam NSP
    
    -- Kriteria kelulusan
    minimum_nus DECIMAL(5,2) DEFAULT 60.00,          -- NUS minimal
    minimum_attitude VARCHAR(20) DEFAULT 'baik',     -- Sikap minimal
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    UNIQUE KEY unique_year (academic_year_id)
);
```

#### 2. `student_scores` - Nilai Siswa Per Semester
```sql
CREATE TABLE student_scores (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    subject_id BIGINT NOT NULL,
    academic_year_id BIGINT NOT NULL,
    semester TINYINT NOT NULL,  -- 1-6
    
    -- Nilai Pengetahuan
    knowledge_score DECIMAL(5,2),
    
    -- Nilai Keterampilan
    skill_score DECIMAL(5,2),
    
    -- Nilai Sikap (per semester)
    attitude_score VARCHAR(20),  -- 'sangat_baik', 'baik', 'cukup', 'kurang'
    
    -- Metadata
    teacher_id BIGINT,
    input_date DATE,
    notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_score (student_id, subject_id, academic_year_id, semester)
);
```

#### 3. `usp_scores` - Nilai Ujian Satuan Pendidikan
```sql
CREATE TABLE usp_scores (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    subject_id BIGINT NOT NULL,
    academic_year_id BIGINT NOT NULL,  -- Tahun ajaran ujian (kelas XII)
    
    -- Nilai USP
    usp_score DECIMAL(5,2) NOT NULL,
    
    -- Nilai Keterampilan Semester Akhir (untuk NUSP)
    final_skill_score DECIMAL(5,2),
    final_semester TINYINT,  -- 4 atau 6
    
    -- Tanggal ujian
    exam_date DATE,
    
    -- Status
    is_passed BOOLEAN DEFAULT FALSE,  -- Lulus jika >= 60
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_usp (student_id, subject_id, academic_year_id)
);
```

#### 4. `final_grades` - Nilai Akhir (NR, NUSP, NSP)
```sql
CREATE TABLE final_grades (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    subject_id BIGINT NOT NULL,
    graduation_year_id BIGINT NOT NULL,  -- Tahun ajaran kelulusan
    
    -- Komponen NR
    avg_knowledge_score DECIMAL(5,2),    -- Rata-rata NP semester 1-6
    avg_skill_score DECIMAL(5,2),        -- Rata-rata NK semester 1-6
    nr_score DECIMAL(5,2),               -- Nilai Rapor (NR)
    
    -- Komponen NUSP
    usp_score DECIMAL(5,2),              -- Nilai USP
    final_skill_score DECIMAL(5,2),      -- NK semester akhir
    nusp_score DECIMAL(5,2),             -- Nilai USP (NUSP)
    
    -- Nilai Akhir
    nsp_score DECIMAL(5,2),              -- Nilai Satuan Pendidikan (NSP)
    
    -- Metadata
    calculated_at TIMESTAMP,
    is_finalized BOOLEAN DEFAULT FALSE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (graduation_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_final_grade (student_id, subject_id, graduation_year_id)
);
```

#### 5. `graduation_status` - Status Kelulusan Siswa
```sql
CREATE TABLE graduation_status (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    graduation_year_id BIGINT NOT NULL,
    
    -- Checklist Syarat Kelulusan
    has_complete_dkn BOOLEAN DEFAULT FALSE,
    has_minimum_attitude BOOLEAN DEFAULT FALSE,
    has_attended_exams BOOLEAN DEFAULT FALSE,
    has_passed_usp BOOLEAN DEFAULT FALSE,
    has_pkl_certificate BOOLEAN DEFAULT FALSE,
    has_passed_ukk BOOLEAN DEFAULT FALSE,
    
    -- Status Kelulusan
    is_graduated BOOLEAN DEFAULT FALSE,
    graduation_decision_date DATE,
    plenary_meeting_date DATE,
    
    -- Catatan
    notes TEXT,
    reason_not_graduated TEXT,
    
    -- Metadata
    decided_by BIGINT,  -- User ID yang memutuskan
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (graduation_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    FOREIGN KEY (decided_by) REFERENCES users(id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_graduation (student_id, graduation_year_id)
);
```

#### 6. `pkl_records` - Catatan PKL
```sql
CREATE TABLE pkl_records (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    
    -- Tempat PKL
    company_name VARCHAR(255) NOT NULL,
    company_address TEXT,
    
    -- Periode
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    duration_days INT,
    
    -- Sertifikat
    certificate_number VARCHAR(100),
    certificate_date DATE,
    certificate_file VARCHAR(255),
    
    -- Penilaian
    score DECIMAL(5,2),
    notes TEXT,
    
    -- Status
    is_completed BOOLEAN DEFAULT FALSE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
```

#### 7. `ukk_results` - Hasil Uji Kompetensi Keahlian
```sql
CREATE TABLE ukk_results (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    student_id BIGINT NOT NULL,
    academic_year_id BIGINT NOT NULL,
    
    -- Hasil UKK
    score DECIMAL(5,2) NOT NULL,
    grade VARCHAR(10),  -- 'A', 'B', 'C', 'D'
    is_passed BOOLEAN DEFAULT FALSE,
    
    -- Tanggal
    exam_date DATE,
    
    -- Sertifikat
    certificate_number VARCHAR(100),
    certificate_file VARCHAR(255),
    
    -- Penguji
    examiner_internal VARCHAR(255),
    examiner_external VARCHAR(255),
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_ukk (student_id, academic_year_id)
);
```

---

## 🔄 ALUR KERJA SISTEM PENILAIAN

### Fase 1: Input Nilai Semester (Kelas X-XII)
```
Guru Mapel → Input Nilai per Semester
├── Nilai Pengetahuan (NP)
├── Nilai Keterampilan (NK)
└── Nilai Sikap

Disimpan di: student_scores
Frekuensi: 6 kali (semester 1-6)
```

### Fase 2: Input Nilai USP (Kelas XII)
```
Panitia Ujian → Input Nilai USP
├── Nilai Ujian Satuan Pendidikan
└── Ambil NK Semester Akhir (otomatis dari student_scores)

Disimpan di: usp_scores
Frekuensi: 1 kali (akhir kelas XII)
```

### Fase 3: Perhitungan Otomatis
```
Sistem → Hitung Nilai Akhir
├── Hitung NR (rata-rata semester 1-6)
├── Hitung NUSP (USP + NK akhir)
└── Hitung NSP (NR + NUSP)

Disimpan di: final_grades
Trigger: Setelah semua nilai lengkap
```

### Fase 4: Verifikasi Syarat Kelulusan
```
Sistem → Cek Syarat Kelulusan
├── DKN lengkap? ✓
├── Sikap minimal baik? ✓
├── Ikut ujian lengkap? ✓
├── NUS >= 60? ✓
├── Ada sertifikat PKL? ✓
└── Lulus UKK? ✓

Disimpan di: graduation_status
Status: Pending approval
```

### Fase 5: Rapat Pleno Kelulusan
```
Kepala Sekolah + Guru → Rapat Pleno
├── Review status kelulusan
├── Diskusi kasus khusus
└── Keputusan final

Update: graduation_status.is_graduated
Syarat: Minimal 2/3 guru hadir
```

### Fase 6: Generate Output
```
Sistem → Generate Dokumen
├── Ijazah
├── SKHUN
├── Rapor Akhir
└── Transkrip Nilai

Format: PDF
Data: Dari final_grades + graduation_status
```

---

## 📊 CONTOH PERHITUNGAN LENGKAP

### Data Siswa: Ahmad (NIS: 12345)
### Mata Pelajaran: Matematika

#### Step 1: Nilai Semester 1-6
```
Semester 1: NP=80, NK=78
Semester 2: NP=82, NK=80
Semester 3: NP=85, NK=82
Semester 4: NP=83, NK=85
Semester 5: NP=87, NK=86
Semester 6: NP=88, NK=87
```

#### Step 2: Hitung Rata-rata
```
Rata-rata NP = (80+82+85+83+87+88) / 6 = 84,17
Rata-rata NK = (78+80+82+85+86+87) / 6 = 83,00
```

#### Step 3: Hitung NR (Bobot: NP=60%, NK=40%)
```
NR = (84,17 × 0,6) + (83,00 × 0,4)
NR = 50,50 + 33,20
NR = 83,70
```

#### Step 4: Nilai USP
```
Nilai USP = 75
NK Semester 6 = 87
```

#### Step 5: Hitung NUSP (Bobot: USP=70%, NK=30%)
```
NUSP = (75 × 0,7) + (87 × 0,3)
NUSP = 52,50 + 26,10
NUSP = 78,60
```

#### Step 6: Hitung NSP (Bobot: NR=60%, NUSP=40%)
```
NSP = (83,70 × 0,6) + (78,60 × 0,4)
NSP = 50,22 + 31,44
NSP = 81,66
```

#### Step 7: Verifikasi Kelulusan
```
✅ DKN lengkap: Ya
✅ Sikap: Baik
✅ Ikut ujian: Ya
✅ NUS >= 60: Ya (78,60 >= 60)
✅ PKL: Ada sertifikat
✅ UKK: Lulus (nilai 85)

KEPUTUSAN: LULUS ✅
NSP AKHIR: 81,66
```

---

## 🎯 REKOMENDASI IMPLEMENTASI

### Priority 1: Database & Models
1. ✅ Buat 7 tabel baru (migration)
2. ✅ Buat 7 model Laravel
3. ✅ Setup relasi antar model
4. ✅ Buat seeder untuk grading_weights

### Priority 2: Input Nilai
1. ✅ Form input nilai semester (guru)
2. ✅ Form input nilai USP (panitia)
3. ✅ Form input PKL
4. ✅ Form input UKK
5. ✅ Validasi input

### Priority 3: Perhitungan Otomatis
1. ✅ Service class untuk hitung NR
2. ✅ Service class untuk hitung NUSP
3. ✅ Service class untuk hitung NSP
4. ✅ Trigger otomatis saat nilai lengkap
5. ✅ Caching hasil perhitungan

### Priority 4: Verifikasi Kelulusan
1. ✅ Dashboard status kelulusan
2. ✅ Checklist syarat kelulusan
3. ✅ Alert untuk siswa yang belum lengkap
4. ✅ Laporan per kelas

### Priority 5: Rapat Pleno
1. ✅ Interface rapat pleno
2. ✅ Daftar siswa yang akan dibahas
3. ✅ Form keputusan kelulusan
4. ✅ Absensi guru (minimal 2/3)
5. ✅ Berita acara rapat

### Priority 6: Output/Laporan
1. ✅ Template ijazah
2. ✅ Template SKHUN
3. ✅ Template rapor akhir
4. ✅ Template transkrip nilai
5. ✅ Export PDF

---

## 🔐 ROLE & PERMISSION

### Guru Mapel
- ✅ Input nilai semester (NP, NK, Sikap)
- ✅ Lihat nilai siswa di kelasnya
- ❌ Edit nilai yang sudah difinalisasi

### Waka Kurikulum
- ✅ Lihat semua nilai
- ✅ Input nilai USP
- ✅ Finalisasi nilai semester
- ✅ Generate laporan
- ❌ Keputusan kelulusan final

### Kepala Sekolah
- ✅ Lihat semua nilai
- ✅ Lihat status kelulusan
- ✅ Pimpin rapat pleno
- ✅ Keputusan kelulusan final
- ✅ Generate ijazah/SKHUN

### Tata Usaha
- ✅ Input data PKL
- ✅ Input data UKK
- ✅ Cetak dokumen
- ❌ Edit nilai

---

## 📈 METRICS & MONITORING

### Dashboard Waka Kurikulum
```
┌─────────────────────────────────────────┐
│  MONITORING NILAI SEMESTER BERJALAN     │
├─────────────────────────────────────────┤
│  Kelas X:  85% nilai sudah diinput      │
│  Kelas XI: 92% nilai sudah diinput      │
│  Kelas XII: 78% nilai sudah diinput     │
│                                         │
│  Guru yang belum input: 5 orang         │
│  Mata pelajaran pending: 12 mapel       │
└─────────────────────────────────────────┘
```

### Dashboard Kelulusan (Kelas XII)
```
┌─────────────────────────────────────────┐
│  STATUS KELULUSAN KELAS XII             │
├─────────────────────────────────────────┤
│  Total siswa: 120 siswa                 │
│  Memenuhi syarat: 115 siswa (96%)       │
│  Belum lengkap: 5 siswa (4%)            │
│                                         │
│  Belum lengkap karena:                  │
│  - PKL: 2 siswa                         │
│  - UKK: 1 siswa                         │
│  - NUS < 60: 2 siswa                    │
└─────────────────────────────────────────┘
```

---

## ⚠️ EDGE CASES & HANDLING

### Case 1: Siswa Pindahan (Masuk Kelas XI/XII)
**Problem:** Tidak punya nilai semester sebelumnya  
**Solution:** 
- Input manual nilai semester sebelumnya dari rapor sekolah asal
- Atau hitung NR hanya dari semester yang ada di sekolah ini
- Tandai sebagai "siswa pindahan" untuk audit

### Case 2: Mata Pelajaran Berakhir di Semester 4
**Problem:** Tidak ada nilai semester 5-6  
**Solution:**
- NR hitung dari semester 1-4 saja
- NUSP ambil NK semester 4 (bukan semester 6)
- Tandai di database: `final_semester = 4`

### Case 3: Siswa Tidak Lulus USP (NUS < 60)
**Problem:** Tidak memenuhi syarat kelulusan  
**Solution:**
- Status: `is_graduated = FALSE`
- Reason: "NUS di bawah 60"
- Wajib mengulang kelas XII
- Bisa ikut ujian susulan (jika ada kebijakan)

### Case 4: Siswa Tidak Lulus UKK
**Problem:** Tidak memenuhi syarat kelulusan  
**Solution:**
- Status: `is_graduated = FALSE`
- Reason: "Tidak lulus UKK"
- Wajib mengulang UKK tahun depan
- Atau ikut UKK susulan

### Case 5: Perubahan Bobot di Tengah Tahun
**Problem:** Bobot berubah setelah beberapa nilai diinput  
**Solution:**
- Simpan bobot per tahun ajaran di `grading_weights`
- Recalculate semua nilai dengan bobot baru
- Log perubahan untuk audit trail

---

## 🚀 NEXT STEPS

### Minggu 1: Database Setup
- [ ] Buat migration 7 tabel
- [ ] Buat model + relasi
- [ ] Buat seeder bobot default
- [ ] Test relasi database

### Minggu 2: Input Nilai Semester
- [ ] Form input nilai (guru)
- [ ] Validasi input
- [ ] Bulk import dari Excel
- [ ] Dashboard monitoring input

### Minggu 3: Input USP & Perhitungan
- [ ] Form input USP
- [ ] Service perhitungan NR, NUSP, NSP
- [ ] Trigger otomatis
- [ ] Unit test perhitungan

### Minggu 4: Verifikasi & Kelulusan
- [ ] Dashboard status kelulusan
- [ ] Checklist syarat
- [ ] Interface rapat pleno
- [ ] Keputusan final

### Minggu 5: Output & Laporan
- [ ] Template ijazah
- [ ] Template SKHUN
- [ ] Export PDF
- [ ] Bulk print

---

## 📞 PERTANYAAN UNTUK STAKEHOLDER

Sebelum implementasi, perlu konfirmasi:

1. **Bobot Penilaian:**
   - Berapa bobot NP dan NK dalam NR? (Rekomendasi: 60:40)
   - Berapa bobot USP dan NK dalam NUSP? (Rekomendasi: 70:30)
   - Berapa bobot NR dan NUSP dalam NSP? (Rekomendasi: 60:40)

2. **Kriteria Sikap:**
   - Skala sikap: Sangat Baik, Baik, Cukup, Kurang?
   - Minimal "Baik" untuk lulus?
   - Sikap per mapel atau sikap umum?

3. **Ujian Susulan:**
   - Apakah ada ujian susulan untuk USP?
   - Apakah ada ujian susulan untuk UKK?
   - Berapa kali maksimal ujian susulan?

4. **Siswa Pindahan:**
   - Bagaimana hitung NR untuk siswa pindahan?
   - Apakah perlu konversi nilai dari sekolah asal?

5. **Pembulatan:**
   - Pembulatan ke berapa desimal? (Rekomendasi: 2 desimal)
   - Aturan pembulatan: matematika standar atau ke atas?

---

**Dokumen ini dibuat:** 5 Mei 2026  
**Berdasarkan:** SK Nomor 090/KS/SMK.DT/01/II/2026  
**Status:** ✅ Ready for Implementation  
**Next Action:** Konfirmasi bobot dengan stakeholder → Start development
