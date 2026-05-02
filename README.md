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
#F2F2F2 WARNA DASAR ATAU CONTENT ATAU NETRAL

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

## Modul Sistem (8 Modul Utama)

### 📖 Akademik
- **Jadwal Pelajaran** — CRUD + import Excel + cetak PDF per kelas
- **Jadwal Saya** — Personal schedule guru + cetak PDF
- **Absensi Mengajar** — Guru check-in per jam pelajaran
- **Jurnal Mengajar** — Catatan harian per jadwal + Excel export
- **Modul Ajar (Kurikulum Merdeka)** — CP, TP, ATP, asesmen + approval workflow + PDF export
- **Nilai Siswa** — Input batch (tugas/UTS/UAS/praktik) per kelas per mapel
- **E-Rapor** — Cetak rapor per siswa atau bulk per kelas (PDF)
- **Catatan Wali Kelas** — Multi-guru (wali + pengampu)
- **Monitoring Guru** — Kelengkapan jurnal & RPP + detail drill-down per guru
- **Kenaikan Kelas** — Proses naik/tinggal/lulus/pindah

### 👥 Kesiswaan
- **Data Siswa** — CRUD + search + filter + import/export Excel
- **Absensi Siswa** — Input H/I/S/A per kelas + rekap bulanan + PDF + Excel
- **Pelanggaran** — Sistem poin (ringan/sedang/berat) + sanksi + CRUD + Excel
- **Prestasi** — Akademik/non-akademik/keagamaan + CRUD + Excel
- **Bimbingan BK** — Catatan konseling + rekap + follow-up + Excel
- **Surat Keterangan** — Generate nomor otomatis + cetak PDF (4 jenis)
- **Pembayaran SPP** — Jenis bayar, generate tagihan, verifikasi + Excel

### 🪪 Kepegawaian
- **SDM & Pengajar** — CRUD guru/pegawai + Excel export
- **Absensi Pegawai** — Check-in/out + rekap bulanan + PDF
- **Penggajian** — Komponen gaji, generate slip bulk, approve, PDF slip individual + Excel

### 🏢 Sarpras (Sarana & Prasarana)
- **Inventaris Aset** — CRUD + kategori + search/filter + summary stats
- **Peminjaman** — Pinjam/kembalikan + tracking status + terlambat detection
- **Maintenance** — Lapor kerusakan + update status + biaya tracking
- **Pengadaan** — Ajukan + approval workflow + tracking status

### 📢 Humas (Hubungan Masyarakat)
- **Event & Kegiatan** — CRUD + kategori + status workflow + anggaran
- **Database Alumni** — Tracer study (kuliah/bekerja/wirausaha) + search/filter
- **Kerjasama & MoU** — Data mitra (DU/DI, PT, Pemerintah) + tracking MoU

### 🧠 BK & DMS (Bimbingan Konseling + Document Management)
- **Dashboard BK** — 6 stat cards, quick actions, recent sessions, pending appointments, siswa perlu perhatian
- **Konseling** — Sesi individual/kelompok/klasikal/home visit + bidang (pribadi/sosial/belajar/karir) + status workflow + Excel + PDF
- **RPL (Rencana Pelayanan)** — 9 jenis layanan + semester/tahun ajaran + sasaran + evaluasi
- **Rujukan** — Rujuk ke psikolog/psikiater/dokter/lembaga sosial + tracking status + hasil + Excel
- **Janji Temu** — Scheduling + approve/decline/selesai/tidak hadir workflow
- **Arsip Dokumen (DMS)** — Upload file + folder management + kategori + visibility (public/private/restricted) + search

### ⚙️ Pengaturan
- **Master Data** — Kompetensi keahlian, kelas, mata pelajaran, tahun ajaran
- **Pengumuman** — CRUD dengan kategori & prioritas
- **Laporan** — Executive summary 14 section + Chart.js grafik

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
| Export Guru | .xlsx | Data lengkap guru/pegawai |
| Export Pelanggaran | .xlsx | Filter by kategori/status |
| Export Prestasi | .xlsx | Filter by jenis/tingkat |
| Export BK (lama) | .xlsx | Data konseling |
| Export BK Sessions | .xlsx | Sesi konseling BK (filter jenis/bidang/status) |
| Export BK Referrals | .xlsx | Data rujukan BK (filter status) |
| Export Jurnal | .xlsx | Jurnal mengajar |
| Export Pembayaran | .xlsx | Filter by bulan/kelas/status |
| Export Payroll | .xlsx | Per periode |
| Export Absensi Siswa | .xlsx | Per tanggal/kelas |
| PDF Absensi Pegawai | A4 Landscape | Rekap bulanan |
| PDF Absensi Siswa | A4 Landscape | Rekap per kelas per bulan |
| PDF Jadwal Kelas | A4 Landscape | Per kelas |
| PDF Jadwal Guru | A4 Portrait | Per guru |
| PDF Rapor | A4 Portrait | Per siswa + bulk per kelas |
| PDF Surat | A4 Portrait | 4 jenis surat keterangan |
| PDF Modul Ajar | A4 Portrait | Format Kurikulum Merdeka |
| PDF Slip Gaji | A4 Portrait | Per pegawai per periode |
| PDF Laporan BK | A4 Landscape | Rekap sesi konseling + ringkasan statistik |

## Database (41 Tables)

```
users, sessions, password_reset_tokens, cache, jobs, job_batches, failed_jobs
academic_years, competency_skills, classes, subjects, students, schedules
attendance_structural, attendance_teaching, student_attendances
teaching_journals, lesson_plans, student_scores
counseling_records, homeroom_notes
payment_types, payments, payroll_components, payroll_records
announcements, letters, student_violations, student_achievements
asset_categories, assets, asset_loans, asset_maintenances, procurements
events, alumni, partnerships
bk_sessions, bk_service_plans, bk_referrals, bk_appointments
document_folders, documents
permissions, roles, model_has_permissions, model_has_roles, role_has_permissions
```

## Struktur Folder

```
app/
├── Http/Controllers/ (48 controllers)
├── Models/ (37 models)
├── Imports/ (2: ScheduleImport, StudentsImport)
├── Exports/ (12: Students, Scores, Teachers, Violations, Achievements, Counseling, Journals, Payments, Payroll, StudentAttendance, BkSessions, BkReferrals)
database/
├── migrations/ (41 files)
├── seeders/ (13 seeders)
resources/views/
├── layouts/ (app.blade.php — sidebar accordion, global flash)
├── auth/ (login)
├── dashboard.blade.php (Chart.js + widgets)
├── master/ (students, teachers, classes, subjects, competency-skills, academic-years)
├── schedules/ (index, form, import)
├── attendance/ (index, report)
├── attendance-teaching/ (index)
├── student-attendance/ (index, report)
├── journals/ (index, form)
├── lesson-plans/ (index, form)
├── scores/ (index, form)
├── rapor/ (index)
├── counseling/ (index, form, recap, follow-up)
├── homeroom/ (index, form)
├── violations/ (index, form)
├── achievements/ (index, form)
├── payments/ (index, types)
├── payroll/ (index, components)
├── announcements/ (index, form)
├── letters/ (index, form)
├── monitoring/ (index, show)
├── promotion/ (index, show)
├── reports/ (index)
├── profile/ (show)
├── my-schedule/ (index)
├── sarpras/ (assets, categories, loans, maintenance, procurement)
├── humas/ (events, alumni, partnerships)
├── bk/ (dashboard, sessions, rpl, referrals, appointments, documents)
├── pdf/ (10 templates)
├── errors/ (403)
├── components/ (data-table, print-preview)
```

## License

Proprietary — SMK Darut Taqwa Purwosari © 2026
