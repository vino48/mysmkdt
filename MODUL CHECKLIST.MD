# MODUL CHECKLIST — SIAKAD SMK DARUT TAQWA PURWOSARI
**Last Updated:** 3 Mei 2026  
**Total:** 37 commits | 238 files | 169 routes | 34 controllers | 23 models

---

## 📊 RINGKASAN STATUS

| Kategori | Total | Selesai | Catatan |
|----------|-------|---------|---------|
| Modul Utama | 18 | 18 | ✅ Semua selesai |
| Sub-modul | 65+ | 60+ | Beberapa fitur lanjutan belum |
| Excel Export | 10 | 10 | ✅ Semua selesai |
| PDF Export | 7 | 7 | ✅ Semua selesai |
| Seeders | 10 | 10 | ✅ Semua selesai |
| CRUD Lengkap | 18 | 18 | ✅ Semua selesai |

---

## ✅ MODUL 1: DASHBOARD
- [x] Dashboard overview dengan statistik
- [x] Widget: Total Siswa, Guru, Kelas, Mapel, Jadwal
- [x] Widget: Hadir Hari Ini (pegawai)
- [x] Widget: Absensi Siswa Hari Ini
- [x] Widget: Pembayaran Pending
- [x] Widget: Kasus BK Pending
- [x] Quick Actions (Check-in, Tulis Jurnal, Input Nilai)
- [x] Pengumuman terbaru (3 latest)
- [x] Jadwal hari ini (untuk guru)
- [x] Pelanggaran & Prestasi terbaru (admin/kepsek)
- [ ] Grafik tren absensi (chart.js) — *belum ada chart interaktif*
- [ ] Notifikasi real-time — *belum ada push notification*

## ✅ MODUL 2: MASTER DATA
### 2.1 Kompetensi Keahlian
- [x] CRUD lengkap (index/create/store/edit/update/destroy)
- [x] Search & filter

### 2.2 Kelas & Jurusan
- [x] CRUD lengkap
- [x] Search & filter
- [x] Relasi ke wali kelas & kompetensi

### 2.3 Mata Pelajaran
- [x] CRUD lengkap
- [x] Search & filter by kategori
- [x] KKM per mapel

### 2.4 Tahun Ajaran
- [x] CRUD lengkap (create/edit/update/destroy)
- [x] Aktivasi tahun ajaran
- [x] Status aktif/selesai

## ✅ MODUL 3: DATA SISWA
- [x] CRUD lengkap (index/create/store/show/edit/update/destroy)
- [x] Import Excel (bulk)
- [x] Export Excel
- [x] Detail siswa (profil lengkap)
- [x] Relasi: kelas, nilai, pelanggaran, prestasi, absensi, pembayaran
- [x] Search by nama/NIS/NISN
- [x] Filter by kelas/status
- [x] Soft delete

## ✅ MODUL 4: DATA GURU/PEGAWAI
- [x] CRUD lengkap (index/create/store/show/edit/update/destroy)
- [x] Export Excel
- [x] Search by nama/NIP/email
- [x] Filter by status kepegawaian
- [x] Relasi: jadwal, absensi, payroll, kompetensi

## ✅ MODUL 5: JADWAL PELAJARAN
- [x] CRUD lengkap (index/create/store/edit/update/destroy)
- [x] Import Excel (bulk)
- [x] PDF Export (jadwal per kelas)
- [x] Print preview modal
- [x] Filter by hari/kelas/guru
- [x] Conflict detection

### 5.1 Jadwal Saya (Guru)
- [x] View jadwal mengajar pribadi
- [x] PDF Export jadwal guru
- [x] Print preview modal

## ✅ MODUL 6: ABSENSI PEGAWAI
- [x] Check-in / Check-out harian
- [x] Rekap bulanan
- [x] PDF Export rekap absensi
- [x] Print preview modal
- [x] Status: hadir/terlambat/izin/alpha
- [x] Filter by bulan

## ✅ MODUL 7: ABSENSI MENGAJAR
- [x] Check-in per jadwal mengajar
- [x] Update status (hadir/izin/sakit)
- [x] Integrasi dengan jadwal

## ✅ MODUL 8: ABSENSI SISWA
- [x] Input kehadiran per kelas per hari
- [x] Rekap bulanan
- [x] PDF Export rekap
- [x] Excel Export
- [x] Print preview modal
- [x] Status: hadir/izin/sakit/alpha

## ✅ MODUL 9: JURNAL MENGAJAR
- [x] CRUD lengkap (index/create/store/edit/update/destroy)
- [x] Excel Export
- [x] Filter by tanggal
- [x] Relasi ke jadwal/guru/mapel/kelas
- [x] Materi ajar, kegiatan, catatan

## ✅ MODUL 10: MODUL AJAR / RPP (Lesson Plans)
- [x] CRUD lengkap (index/create/store/edit/update/destroy)
- [x] Status: draft/final
- [x] Filter by status/mapel/kelas
- [x] Kurikulum Merdeka format (CP, ATP, Asesmen, dll)
- [ ] Approval oleh Waka Kurikulum — *belum ada workflow approval*
- [ ] PDF Export individual RPP — *belum ada*

## ✅ MODUL 11: NILAI SISWA
- [x] Input nilai per kelas per mapel (bulk)
- [x] Jenis: tugas/uts/uas/praktik
- [x] Predikat otomatis (A/B/C/D)
- [x] Export Excel
- [x] Delete nilai
- [x] Filter by kelas & mapel
- [ ] Edit nilai individual — *saat ini hanya bisa re-input (updateOrCreate)*

## ✅ MODUL 12: E-RAPOR
- [x] View rapor per siswa
- [x] PDF Export rapor individual
- [x] PDF Export rapor bulk (per kelas)
- [x] Print preview modal
- [x] Filter by kelas
- [x] Tabel nilai lengkap (tugas/UTS/UAS/praktik/rata-rata/predikat)

## ✅ MODUL 13: PELANGGARAN & PRESTASI
### 13.1 Pelanggaran
- [x] CRUD lengkap (create/edit/update/delete)
- [x] Resolve pelanggaran
- [x] Kategori: ringan/sedang/berat
- [x] Sistem poin
- [x] Excel Export
- [x] Search & filter
- [x] Top siswa bermasalah (ranking)
- [x] Role-based access (Admin/BK/Waka/Kepsek)

### 13.2 Prestasi
- [x] CRUD lengkap (create/edit/update/delete)
- [x] Jenis: akademik/non-akademik/keagamaan
- [x] Tingkat: sekolah s/d internasional
- [x] Excel Export
- [x] Filter by jenis
- [x] Role-based access

## ✅ MODUL 14: BIMBINGAN KONSELING (BK)
- [x] CRUD lengkap (index/create/store/edit/update/destroy)
- [x] Jenis: pribadi/sosial/belajar/karir
- [x] Status: open/in_progress/closed
- [x] Excel Export
- [x] Search & filter
- [x] Rekap & follow-up
- [x] Role-based access (Admin/BK/Kepsek)
- [ ] Confidential flag — *ada di DB tapi belum di UI*
- [ ] Home visit tracking — *belum ada*

## ✅ MODUL 15: SURAT KETERANGAN
- [x] CRUD (create/store/print/delete)
- [x] PDF Export (cetak surat)
- [x] Print preview modal
- [x] Jenis: keterangan_aktif/berkelakuan_baik/pindah/rekomendasi
- [x] Nomor surat otomatis
- [x] Role-based access (Admin/TU/Kepsek)
- [x] Search & filter

## ✅ MODUL 16: PEMBAYARAN SPP
### 16.1 Pembayaran
- [x] Generate tagihan bulk (per kelas/semua)
- [x] Input pembayaran (tunai/transfer)
- [x] Status: belum_bayar/sebagian/lunas
- [x] Excel Export
- [x] Search & filter (kelas/status/bulan)
- [x] Summary (total tagihan/terbayar)

### 16.2 Jenis Pembayaran
- [x] CRUD lengkap (create/edit/update/delete)
- [x] Periode: bulanan/tahunan/sekali
- [x] Status aktif/nonaktif

## ✅ MODUL 17: PENGGAJIAN (PAYROLL)
### 17.1 Slip Gaji
- [x] Generate payroll bulanan
- [x] Approve payroll
- [x] Excel Export
- [x] Search & filter (nama/status)
- [x] Summary (total gaji/draft/approved)
- [x] Role-based access (Admin/TU)

### 17.2 Komponen Gaji
- [x] CRUD lengkap (create/edit/update/delete)
- [x] Jenis: tunjangan/potongan
- [x] Nominal default
- [ ] PDF slip gaji individual — *belum ada*

## ✅ MODUL 18: PENGUMUMAN
- [x] CRUD lengkap (index/create/store/edit/update/destroy)
- [x] Kategori & prioritas
- [x] Tanggal publish & expired
- [x] Search & filter
- [x] Tampil di dashboard

## ✅ MODUL 19: CATATAN WALI KELAS
- [x] Input catatan per siswa
- [x] Catatan akademik, sikap, kehadiran
- [x] Rekomendasi
- [x] Per tahun ajaran
- [ ] Delete catatan — *belum ada route destroy*

## ✅ MODUL 20: MONITORING GURU
- [x] View ringkasan per guru (jurnal/RPP count)
- [x] Filter by bulan
- [ ] Detail per guru (drill-down) — *belum ada show method*
- [ ] Search by nama guru — *belum ada*

## ✅ MODUL 21: KENAIKAN KELAS
- [x] View siswa per kelas
- [x] Aksi: naik/tinggal/lulus/pindah
- [x] Bulk promote
- [x] Role-based access (Admin/Waka)

## ✅ MODUL 22: LAPORAN
- [x] Statistik umum (siswa/guru/kelas/mapel)
- [x] Absensi pegawai bulan ini
- [x] Absensi siswa bulan ini
- [x] Jurnal mengajar bulan ini
- [x] Kasus BK bulan ini
- [x] Siswa per jurusan
- [x] Pelanggaran & prestasi bulan ini
- [x] Pembayaran SPP (tagihan vs terbayar)
- [x] Modul Ajar status (draft/final)
- [x] Rata-rata nilai per kelas
- [x] Pembayaran per kelas
- [x] Top 10 siswa bermasalah
- [x] Top 10 siswa berprestasi
- [x] Efektivitas mengajar (jurnal per guru)

## ✅ MODUL 23: PROFIL USER
- [x] View profil lengkap
- [x] Edit profil (nama, email, HP, alamat, TTL)
- [x] Ganti password

## ✅ MODUL 24: AUTENTIKASI
- [x] Login
- [x] Logout
- [x] Role-based middleware (Spatie)
- [x] 7 roles: super_admin, waka_kurikulum, guru_mapel, guru_bk, tata_usaha, kepala_sekolah, wali_kelas

---

## 🔧 FITUR TEKNIS / CROSS-CUTTING

### UI/UX
- [x] Sidebar accordion dengan toggle (Alpine.js)
- [x] Gradient hover effects per section
- [x] Print preview modal (7 lokasi)
- [x] Global flash messages (success + error) dengan auto-dismiss
- [x] Responsive layout (desktop + mobile bottom nav)
- [x] Custom scrollbar
- [x] Tailwind CSS CDN v3
- [x] Material Symbols icons

### Export
- [x] 10 Excel exports (students, scores, teachers, violations, achievements, counseling, journals, payments, payroll, student-attendance)
- [x] 7 PDF exports (attendance, schedule, student-report, student-attendance, teacher-schedule, letter, rapor-bulk)

### Data & Seeding
- [x] 10 seeders (roles, master data, subjects, admin, teachers, students, schedules, payment types, sample data)
- [x] SampleDataSeeder: 13 modul (payroll components, attendance, student attendance, violations, achievements, counseling, journals, lesson plans, payments, payroll, announcements, letters, homeroom notes)

### Import
- [x] Student import (Excel)
- [x] Schedule import (Excel)

---

## ⚠️ CATATAN & FITUR YANG BELUM DIIMPLEMENTASI

| # | Fitur | Prioritas | Catatan |
|---|-------|-----------|---------|
| 1 | Grafik/Chart interaktif (Chart.js) | Medium | Dashboard & reports hanya angka, belum ada chart |
| 2 | Notifikasi real-time | Low | Belum ada push notification / websocket |
| 3 | Approval workflow RPP | Medium | Waka belum bisa approve/reject RPP guru |
| 4 | PDF slip gaji individual | Low | Payroll hanya Excel, belum ada PDF per pegawai |
| 5 | Monitoring guru drill-down | Low | Hanya summary, belum bisa klik detail per guru |
| 6 | Homeroom note delete | Low | Belum ada route destroy |
| 7 | Confidential flag BK di UI | Low | Ada di DB tapi belum toggle di form |
| 8 | Bulk operations (delete/export) | Low | Belum ada checkbox multi-select |
| 9 | Activity log / audit trail | Medium | Belum ada logging siapa ubah apa |
| 10 | Mobile bottom nav functional | Low | Saat ini hanya placeholder |
| 11 | Modul Sarpras (Inventaris) | Future | Belum dibuat — ada di planning |
| 12 | Modul Humas (Event/Alumni) | Future | Belum dibuat — ada di planning |
| 13 | Modul Ekskul | Future | Belum dibuat — ada di planning |
| 14 | Modul PKL/Magang | Future | Belum dibuat — ada di planning |
| 15 | Modul Ujian Online | Future | Belum dibuat — ada di planning |

---

## 📋 REFERENSI ROLE & FUNGSI (PLANNING)

STRUKTUR ORGANISASI & ROLE (REVISI)
A. STRUKTUR JABATAN SEKOLAH
B. DATA MASTER (UPDATE)
Tabel Users/Employees
Contoh Data:

C. ROLE & FUNGSI (REVISI LENGKAP)
1. KEPALA SEKOLAH
Jabatan: Kepala Sekolah
Role: kepala_sekolah

Akses & Fungsi:

✅ Dashboard overview semua modul
✅ Approval akhir (RPP, Payroll, Pengadaan, dll)
✅ Monitoring semua aktivitas
✅ Laporan lengkap semua bidang
✅ Setting kebijakan sekolah
✅ Evaluasi kinerja Waka & guru
✅ Full access semua modul
2. WAKIL KEPALA KURIKULUM
Jabatan: waka_kurikulum
Role: waka_kurikulum (bisa juga punya role guru_mapel)

Akses & Fungsi:

A. Manajemen Pembelajaran

✅ Set kriteria tujuan pembelajaran
✅ Buat template RPP
✅ Approval RPP semua guru
✅ Monitoring kelengkapan RPP
✅ Supervisi pembelajaran
✅ Evaluasi pembelajaran
B. Manajemen Jadwal

✅ Buat jadwal pelajaran
✅ Atur pembagian jam mengajar
✅ Conflict detection jadwal
✅ Jadwal ujian (UH, PTS, PAS)
✅ Kalender akademik
C. Manajemen Penilaian

✅ Set standar penilaian
✅ Monitoring input nilai guru
✅ Validasi nilai sebelum export
✅ Export ke E-Rapor
✅ Analisis hasil belajar
D. Manajemen Kompetensi Guru

✅ Pemetaan kompetensi guru
✅ Evaluasi kinerja guru (PKG)
✅ Monitoring jam mengajar guru
✅ Sertifikasi & pelatihan guru
✅ Penilaian kinerja pembelajaran
✅ Supervisi kelas
✅ Pembinaan guru
E. Koordinasi

✅ Koordinasi dengan Koord. Guru Mapel
✅ Rapat kurikulum
✅ MGMP (Musyawarah Guru Mata Pelajaran)
F. Laporan

✅ Laporan pembelajaran
✅ Laporan capaian kurikulum
✅ Laporan kinerja guru
✅ Laporan ke Kepala Sekolah
Dashboard:

RPP pending approval
Kelengkapan pembelajaran
Statistik nilai sekolah
Kinerja guru
Jadwal supervisi
Capaian kurikulum
3. WAKIL KEPALA KESISWAAN
Jabatan: waka_kesiswaan
Role: waka_kesiswaan

Akses & Fungsi:

A. Absensi & Kehadiran Siswa

✅ Rekap absensi siswa real-time
✅ Monitoring kehadiran per kelas
✅ Identifikasi siswa sering alpha
✅ Notifikasi ke orang tua
✅ Laporan kehadiran
B. Tata Tertib & Pelanggaran

✅ Set aturan tata tertib
✅ Set poin pelanggaran
✅ Monitoring pelanggaran siswa
✅ Sanksi & konsekuensi
✅ Surat peringatan (SP)
✅ Panggilan orang tua
C. Prestasi & Penghargaan

✅ Input prestasi siswa
✅ Set poin prestasi
✅ Penghargaan siswa berprestasi
✅ Laporan prestasi
D. Koordinasi BK

✅ Monitoring layanan BK
✅ Koordinasi dengan Guru BK
✅ Laporan konseling
✅ Intervensi siswa bermasalah
E. Ekstrakurikuler

✅ Manajemen ekskul
✅ Koordinasi pembina ekskul
✅ Monitoring kegiatan ekskul
✅ Penilaian ekskul
F. OSIS & Organisasi Siswa

✅ Pembinaan OSIS
✅ Kegiatan kesiswaan
✅ Event siswa
G. Laporan

✅ Laporan kesiswaan bulanan
✅ Laporan ke Kepala Sekolah
Dashboard:

Absensi siswa hari ini
Siswa alpha
Pelanggaran hari ini
Prestasi bulan ini
Konseling pending
Kegiatan ekskul
4. WAKIL KEPALA SARPRAS
Jabatan: waka_sarpras
Role: waka_sarpras

Akses & Fungsi:

A. Inventaris Aset

✅ Data semua aset sekolah
✅ Kategori aset
✅ Kondisi & nilai aset
✅ QR Code aset
✅ Laporan inventaris
B. Peminjaman

✅ Approval peminjaman ruang/alat
✅ Jadwal peminjaman
✅ Monitoring pengembalian
✅ Denda keterlambatan
C. Maintenance & Perbaikan

✅ Jadwal maintenance
✅ Laporan kerusakan
✅ Koordinasi perbaikan
✅ History maintenance
✅ Biaya maintenance
D. Pengadaan

✅ Usulan pengadaan
✅ Approval pengadaan
✅ Tracking pengadaan
✅ Laporan pengadaan
E. Koordinasi

✅ Koordinasi dengan staff sarpras
✅ Koordinasi dengan vendor
F. Laporan

✅ Laporan aset
✅ Laporan maintenance
✅ Laporan pengadaan
✅ Laporan ke Kepala Sekolah
Dashboard:

Total aset
Barang rusak
Peminjaman aktif
Maintenance pending
Usulan pengadaan
5. WAKIL KEPALA HUMAS
Jabatan: waka_humas
Role: waka_humas

Akses & Fungsi:

A. Komunikasi Stakeholder

✅ Broadcast notifikasi
✅ Pengumuman sekolah
✅ Komunikasi orang tua
✅ Undangan rapat
B. Event & Kegiatan

✅ Manajemen event
✅ Dokumentasi event
✅ Publikasi event
C. Alumni

✅ Database alumni
✅ Tracer study
✅ Kegiatan alumni
D. Kerjasama & Partnership

✅ Data mitra (DU/DI)
✅ MoU kerjasama
✅ Monitoring kerjasama
E. Publikasi & Media

✅ Berita sekolah
✅ Galeri
✅ Website & sosmed
F. Laporan

✅ Laporan kegiatan
✅ Laporan kerjasama
✅ Laporan ke Kepala Sekolah
6. GURU MAPEL (Mata Pelajaran)
Role: guru_mapel

Akses & Fungsi:

✅ Buat RPP
✅ Absensi mengajar
✅ Absensi siswa di kelas
✅ Isi jurnal mengajar
✅ Input nilai
✅ Lihat jadwal mengajar
✅ Export nilai
✅ Lihat slip gaji
✅ Pengajuan cuti/izin
7. GURU PRODUKTIF/KEJURUAN
Role: guru_produktif

Akses & Fungsi:

✅ Semua fungsi Guru Mapel
✅ Input nilai praktik/proyek
✅ Penilaian kompetensi keahlian
✅ Monitoring PKL
✅ Penilaian PKL
✅ Sertifikasi kompetensi
✅ Request alat praktik ke Sarpras
8. GURU PENGUJI
Role: guru_penguji

Akses & Fungsi:

✅ Jadwal ujian
✅ Input soal ujian
✅ Input nilai ujian
✅ Monitoring ujian
✅ Analisis hasil ujian
✅ Berita acara ujian
9. GURU PENGAWAS (Ujian)
Role: guru_pengawas

Akses & Fungsi:

✅ Jadwal pengawasan
✅ Absensi pengawas
✅ Absensi peserta ujian
✅ Berita acara pengawasan
✅ Laporan kejadian
10. KOORDINATOR GURU MAPEL
Role: koord_guru_mapel

Akses & Fungsi:

✅ Semua fungsi Guru Mapel
✅ Monitoring guru mapel se-mata pelajaran
✅ Koordinasi MGMP
✅ Review RPP guru mapel
✅ Analisis nilai per mapel
✅ Standarisasi penilaian
✅ Bank soal
✅ Laporan ke Waka Kurikulum
Dashboard:

Kelengkapan RPP guru mapel
Statistik nilai per guru
Jadwal MGMP
Monitoring input nilai
11. GURU BK (Bimbingan Konseling) ⭐ BARU
Role: guru_bk

Akses & Fungsi:

A. Administrasi Konseling

✅ Input data konseling siswa
✅ Catatan konseling (confidential)
✅ History konseling per siswa
✅ Jadwal konseling
✅ Daftar siswa yang perlu konseling
B. Layanan BK

✅ Konseling Individual
Pribadi
Sosial
Belajar
Karir
✅ Konseling Kelompok
✅ Bimbingan Klasikal
✅ Home Visit
C. Asesmen & Diagnosis

✅ Asesmen psikologis
✅ Identifikasi masalah siswa
✅ Tes minat & bakat
✅ Sosiometri
D. Monitoring Siswa

✅ Monitoring siswa bermasalah
✅ Monitoring siswa alpha
✅ Monitoring siswa prestasi rendah
✅ Monitoring siswa pelanggaran
✅ Integrasi data dari Kesiswaan
E. Rujukan & Kolaborasi

✅ Rujukan ke psikolog
✅ Rujukan ke pihak eksternal
✅ Kolaborasi dengan orang tua
✅ Kolaborasi dengan wali kelas
✅ Kolaborasi dengan Waka Kesiswaan
F. Bimbingan Karir & Studi Lanjut

✅ Informasi perguruan tinggi
✅ Informasi dunia kerja
✅ Bimbingan pemilihan jurusan
✅ Persiapan ujian masuk PT
G. Dokumentasi & Laporan

✅ Catatan kasus (case notes)
✅ Laporan konseling
✅ Statistik layanan BK
✅ Evaluasi program BK
✅ Laporan ke Waka Kesiswaan
H. Program BK

✅ Program tahunan BK
✅ Program semester BK
✅ Rencana kegiatan BK
✅ Evaluasi program
Dashboard Guru BK:

📊 Siswa yang perlu konseling hari ini
📊 Jadwal konseling
📊 Siswa dalam monitoring
📊 Kasus yang belum resolved
📊 Rujukan pending
📊 Statistik layanan BK bulan ini
📊 Siswa alpha yang perlu intervensi
📊 Siswa pelanggaran yang perlu konseling
12. WALI KELAS
Role: wali_kelas

Akses & Fungsi:

✅ Monitoring siswa di kelas
✅ Rekap absensi kelas
✅ Rekap nilai kelas
✅ Komunikasi dengan orang tua
✅ Koordinasi dengan guru mapel
✅ Koordinasi dengan Guru BK
✅ Laporan perkembangan siswa
✅ Rapat orang tua
13. PEMBINA EKSKUL
Role: pembina_ekskul

Akses & Fungsi:

✅ Manajemen anggota ekskul
✅ Absensi ekskul
✅ Jadwal kegiatan
✅ Input nilai ekskul
✅ Dokumentasi kegiatan
✅ Laporan ke Waka Kesiswaan
14. STAFF TU/ADMIN
Role: staff_tu, admin

Akses & Fungsi:

✅ Input data master
✅ Manajemen user
✅ Generate payroll
✅ Cetak dokumen
✅ Backup data
✅ Setting sistem