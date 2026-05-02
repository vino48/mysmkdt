# SIAKAD — SMK Darut Taqwa Purwosari

Sistem Informasi Akademik (SIAKAD) untuk SMK Darut Taqwa Purwosari, Pasuruan, Jawa Timur.

## Tech Stack

- **Backend:** Laravel 13.7.0, PHP 8.4.12
- **Database:** SQLite (dev) / PostgreSQL (production)
- **Frontend:** Tailwind CSS (CDN) + Alpine.js (via Livewire) + Material Symbols
- **Auth:** Spatie Laravel Permission (6 roles, 35 permissions)
- **PDF:** barryvdh/laravel-dompdf
- **Excel:** maatwebsite/excel

COLOR BRANDING /COMPONENT

#033E8C WARNA UTAMA
#048ABF WARNA SKUNDER
#F2B90C AKSEN, PENGUAT, NOTIF
#8B3A8C PENDUKUNG

#048ABF #F2B90C BAHAN GRADASI WARNA BISA BUAT APAPUN SEMUA COMPONENT DAN DISESUAIKAN
## Instalasi

```bash
# Clone & install
git clone <repo-url> siakad-smk
cd siakad-smk
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database (SQLite untuk development)
touch database/database.sqlite
# Edit .env: DB_CONNECTION=sqlite

# Migrate & Seed
php artisan migrate:fresh --seed

# Jalankan server
php artisan serve
```

## Login Credentials

| Email | Password | Role |
|-------|----------|------|
| admin@smkdaruttaqwa.sch.id | password | Super Admin |
| kepsek@smkdaruttaqwa.sch.id | password | Kepala Sekolah |
| kurikulum@smkdaruttaqwa.sch.id | password | Waka Kurikulum |
| bk@smkdaruttaqwa.sch.id | password | Guru BK |
| guru001@smkdaruttaqwa.sch.id | password | Guru Mapel (PAI) |

## Roles & Akses

| Role | Akses |
|------|-------|
| **super_admin** | Semua modul + pengaturan |
| **kepala_sekolah** | Monitoring, laporan, BK (read) |
| **waka_kurikulum** | Akademik, monitoring guru, kenaikan kelas |
| **guru_mapel** | Jadwal, jurnal, modul ajar, nilai, absensi siswa |
| **guru_bk** | Bimbingan konseling, rekap, follow-up |
| **tata_usaha** | Master data, surat, pembayaran, siswa |

## Modul Sistem

### Akademik
- **Jadwal Pelajaran** — CRUD + import Excel + cetak PDF per kelas
- **Jadwal Saya** — Personal schedule guru + cetak PDF
- **Absensi Mengajar** — Guru check-in per jam pelajaran + status oleh piket/waka
- **Jurnal Mengajar** — Catatan harian per jadwal
- **Modul Ajar (Kurikulum Merdeka)** — CP, TP, ATP, asesmen formatif/sumatif, P3, diferensiasi
- **Nilai Siswa** — Input batch (tugas/UTS/UAS/praktik) per kelas per mapel
- **E-Rapor** — Cetak rapor per siswa atau bulk per kelas (PDF)
- **Catatan Wali Kelas** — Multi-guru (wali + pengampu), bahan pertimbangan penilaian
- **Monitoring Guru** — Kelengkapan jurnal & modul ajar per guru
- **Kenaikan Kelas** — Proses naik/tinggal/lulus/pindah

### Kesiswaan
- **Data Siswa** — CRUD + search + filter + import Excel + export Excel
- **Absensi Siswa** — Input H/I/S/A per kelas + rekap bulanan + PDF
- **Pelanggaran/Tata Tertib** — Sistem poin (ringan/sedang/berat) + sanksi + top violators
- **Prestasi Siswa** — Akademik/non-akademik/keagamaan + tingkat (sekolah s/d internasional)
- **Bimbingan BK** — Catatan konseling + rekap + follow-up kasus
- **Surat Keterangan** — Generate nomor otomatis + cetak PDF (4 jenis)
- **Pembayaran SPP** — Jenis bayar, generate tagihan, verifikasi

### Kepegawaian
- **SDM & Pengajar** — CRUD guru/pegawai
- **Absensi Pegawai** — Check-in/out + rekap bulanan + PDF
- **Penggajian** — Komponen gaji, generate slip bulk, approve

### Pengaturan
- **Master Data** — Kompetensi keahlian, kelas, mata pelajaran, tahun ajaran
- **Pengumuman** — CRUD dengan kategori & prioritas
- **Laporan** — Executive summary semua modul

## Data Seeded

| Data | Jumlah |
|------|--------|
| Guru/Pegawai | 34 (4 admin + 30 guru mapel) |
| Siswa | 50 (10 kelas) |
| Kelas | 51 (17 per tingkat × 3) |
| Kompetensi Keahlian | 8 (DPIB, TKR, TBSM, TKJ, DKV, BD, MM, BDP) |
| Mata Pelajaran | 44 (8 normatif + 4 adaptif + 32 produktif) |
| Jadwal | 48 (X TKJ 1, 6 hari × 8 jam) |
| Jenis Pembayaran | 5 (SPP, DU, OSIS, UJN, PKL) |
| Pengumuman | 3 sample |

## Import/Export

| Jenis | Format | Fitur |
|-------|--------|-------|
| Import Jadwal | .xlsx | hari, jam_ke, kelas, kode_mapel, kode_guru |
| Import Siswa | .xlsx | nis, nama_lengkap, jenis_kelamin, kelas, dll |
| Export Siswa | .xlsx | Per kelas atau semua |
| Export Nilai | .xlsx | Per kelas per mapel |
| PDF Absensi Pegawai | A4 Landscape | Rekap bulanan |
| PDF Absensi Siswa | A4 Landscape | Rekap per kelas per bulan |
| PDF Jadwal Kelas | A4 Landscape | Per kelas |
| PDF Jadwal Guru | A4 Portrait | Per guru |
| PDF Rapor | A4 Portrait | Per siswa (nilai + predikat) |
| PDF Surat | A4 Portrait | 4 jenis (aktif/lulus/izin/pindah) |

## Database (27 Tables)

```
users, sessions, password_reset_tokens, cache, jobs, job_batches, failed_jobs
academic_years, competency_skills, classes, subjects, students, schedules
attendance_structural, attendance_teaching, student_attendances
teaching_journals, lesson_plans, student_scores
counseling_records, homeroom_notes
payment_types, payments, announcements, letters
student_violations, student_achievements
permissions, roles, model_has_permissions, model_has_roles, role_has_permissions
```

## Struktur Folder

```
app/
├── Http/Controllers/ (30 controllers)
├── Models/ (22 models)
├── Imports/ (2: ScheduleImport, StudentsImport)
├── Exports/ (2: StudentsExport, ScoresExport)
database/
├── migrations/ (25 files)
├── seeders/ (8 seeders)
resources/views/
├── layouts/ (app.blade.php)
├── auth/ (login)
├── dashboard.blade.php
├── master/ (students, teachers, classes, subjects, competency-skills, academic-years)
├── schedules/ (index, form, import)
├── attendance/ (index, report)
├── student-attendance/ (index, report)
├── journals/ (index, form)
├── lesson-plans/ (index, form)
├── scores/ (index, form)
├── rapor/ (index)
├── counseling/ (index, form, recap, follow-up)
├── homeroom/ (index, form)
├── payments/ (index, types)
├── announcements/ (index, form)
├── letters/ (index, form)
├── monitoring/ (index)
├── promotion/ (index, show)
├── reports/ (index)
├── profile/ (show)
├── my-schedule/ (index)
├── pdf/ (7 templates)
├── errors/ (403)
├── components/ (data-table)
```

## License

Proprietary — SMK Darut Taqwa Purwosari © 2026
