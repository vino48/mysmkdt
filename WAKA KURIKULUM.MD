MODUL AKADEMIK

MILESTONE 1: PERANGKAT AJAR
- CP (readonly, dibuat Waka)
- Guru input TP & ATP
- Guru upload Modul Ajar
- Waka approve/reject

MILESTONE 2: JADWAL
- Jadwal tetap mengunakan import dari excel atau csv
- Data Guru mapel dipanggil sehingga ketemu Nama Guru Mengajar Mapel apa
- Conflict detection (guru, kelas, ruang)
- Dashboard jadwal per guru

MILESTONE 3: PENILAIAN
- Guru input NH & NUH
- UTS/UAS dari API CBT (readonly)
- Auto calculate NA

MILESTONE 4: RAPOR
- Generate E-Rapor (PDF)
- Termasuk: akademik, kompetensi, P5, PKL

MILESTONE 5: KPI
- Monitoring kelengkapan perangkat
- Monitoring pelaksanaan
- Scoring otomatis

OUTPUT:
- Semua endpoint API
- Struktur database
- Controller + service


Fungsi Waka Kurikulum	Modul	Status	TAMBAHAN	PERBAIKAN	HASIL
Approval RPP semua guru	Modul 10	⚠️ Perlu Workflow	FORMAT Tujuan Pembelajaran	Baca format dari internet, samakan dengan kertas A4 margin 1cm semua	E-RAPOR LOKAL TAPO formatnya sesuai E-Rapor SMK Dikdasmen 
Monitoring kelengkapan RPP	Modul 10	✅ Ada	Guru WAJIB membuat CP, TP, dan ATP + Modul Ajar	Harus ada form setiap guru berdasarkan mapel yang diampu	SISPENA, Arsip Kurikulum, KPI Performance Kepegawaian
Buat jadwal pelajaran	Modul 5	✅ Ada	Harus COMPACT dan MUDAH	Perbaiki format impor	Setiap guru otomatis dapat jadwal sesuai mapel yang diampu (guru tahu: hari apa, kelas mana, jam berapa)
Conflict detection jadwal	Modul 5	✅ Ada	Ini HARUS VALID	Validasi silang antar data	Sistem cek bentrok: guru, ruang, kelas, jam
Monitoring input nilai guru	Modul 11	✅ Ada	Integrasi API CBT	Nilai UTS/UAS fixed dari CBT	Guru mapel hanya input NH dan NUH, nilai ujian otomatis dari CBT
Export ke E-Rapor	Modul 12	✅ Ada	Sesuai format Dikdasmen 2025	-	PDF Rapor sesuai standar nasional + Rapor Kompetensi 
Monitoring jam mengajar guru	Modul 22	✅ Ada	Rekap per bulan	-	Dashboard jam mengajar vs target
Lihat statistik nilai sekolah	Modul 22	✅ Ada	Filter per jurusan & angkatan	-	Analisis capaian kompetensi keahlian

1. FORMAT TUJUAN PEMBELAJARAN (TP) - E-RAPOR SMK DIKDASMEN
Berdasarkan standar E-Rapor Kurikulum Merdeka dari Direktorat SMK Kemendikdasmen 

╔═══════════════════════════════════════════════════════════════════════════════╗
║                    FORMAT TUJUAN PEMBELAJARAN (TP)                            ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║  Mata Pelajaran    : [Nama Mapel]                                             ║
║  Fase              : [E / F]                                                  ║
║  Kelas             : [X / XI / XII]                                           ║
║  Semester          : [Ganjil / Genap]                                         ║
║  Tahun Ajaran      : [2025/2026]                                              ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║  CAPAIAN PEMBELAJARAN (CP):                                                   ║
║  [Diambil dari CP per fase yang sudah ditetapkan]                             ║
║                                                                               ║
║  TUJUAN PEMBELAJARAN (TP):                                                    ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ No │  Tujuan Pembelajaran  │  Kriteria Ketercapaian  │  Alokasi Waktu  │ ║
║  ├────┼───────────────────────┼─────────────────────────┼─────────────────┤ ║
║  │ 1  │ [TP 1]                │ [KKTP 1]                │ [JP]            │ ║
║  │ 2  │ [TP 2]                │ [KKTP 2]                │ [JP]            │ ║
║  │ 3  │ [TP 3]                │ [KKTP 3]                │ [JP]            │ ║
║  │ .  │ ...                   │ ...                     │ ...             │ ║
║  │ n  │ [TP n]                │ [KKTP n]                │ [JP]            │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  ALUR TUJUAN PEMBELAJARAN (ATP): [Urutan TP dari awal hingga akhir semester]  ║
╚═══════════════════════════════════════════════════════════════════════════════╝

Ketentuan Margin Kertas A4 (untuk cetak):

Margin Kiri: 1 cm

Margin Kanan: 1 cm

Margin Atas: 1 cm

Margin Bawah: 1 cm

Font: Calibri / Arial ukuran 11-12 pt


2. FORMAT MODUL AJAR (RPP KURIKULUM MERDEKA)
Standar format dari Direktorat SMK 

╔═══════════════════════════════════════════════════════════════════════════════╗
║                           MODUL AJAR KURIKULUM MERDEKA                        ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║  A. IDENTITAS MODUL                                                          ║
║     ● Nama Penyusun    : [Nama Guru]                                          ║
║     ● Institusi        : SMK Darut Taqwa Purwosari                           ║
║     ● Mapel            : [Nama Mapel]                                         ║
║     ● Fase/Kelas       : [Fase E atau F] / [X/XI/XII]                         ║
║     ● Semester         : [Ganjil/Genap]                                       ║
║     ● Tahun Ajaran     : [2025/2026]                                          ║
║     ● Alokasi Waktu    : [JP] x Pertemuan                                     ║
║     ● Elemen CP        : [Elemen Capaian Pembelajaran]                        ║
║                                                                               ║
║  B. KOMPETENSI AWAL                                                            ║
║     [Pengetahuan/prasyarat yang harus dikuasai siswa sebelum modul ini]       ║
║                                                                               ║
║  C. SARANA DAN PRASARANA                                                      ║
║     ● Alat dan Bahan   : [...]                                                ║
║     ● Sumber Belajar   : [Buku, modul, video, link, dll]                      ║
║                                                                               ║
║  D. TARGET PESERTA DIDIK                                                      ║
║     ● Jumlah siswa     : [n orang]                                            ║
║     ● Karakteristik    : [Regular / Kesulitan belajar / Cerdas istimewa]      ║
║                                                                               ║
║  E. MODEL PEMBELAJARAN                                                        ║
║     [Project Based Learning / Problem Based Learning / Discovery Learning]    ║
║                                                                               ║
║  F. KOMPONEN INTI                                                             ║
║     ┌──────────────────────────────────────────────────────────────────────┐ ║
║     │ 1. TUJUAN PEMBELAJARAN (TP)                                          │ ║
║     │    ● TP 1: [...]                                                     │ ║
║     │    ● TP 2: [...]                                                     │ ║
║     ├──────────────────────────────────────────────────────────────────────┤ ║
║     │ 2. PEMAHAMAN BERMAKNA                                               │ ║
║     │    [Manfaat materi dalam kehidupan sehari-hari]                      │ ║
║     ├──────────────────────────────────────────────────────────────────────┤ ║
║     │ 3. PERTANYAAN PEMANTIK                                              │ ║
║     │    [Pertanyaan untuk memicu rasa ingin tahu siswa]                   │ ║
║     ├──────────────────────────────────────────────────────────────────────┤ ║
║     │ 4. KEGIATAN PEMBELAJARAN                                            │ ║
║     │    ┌─────────┬─────────────────────────┬──────────────────────────┐ │ ║
║     │    │ Tahap   │ Kegiatan Guru/Siswa      │ Waktu                    │ │ ║
║     │    ├─────────┼─────────────────────────┼──────────────────────────┤ │ ║
║     │    │ Pendahul│ • Apersepsi              │ 10 menit                 │ │ ║
║     │    │ uan     │ • Motivasi               │                          │ │ ║
║     │    ├─────────┼─────────────────────────┼──────────────────────────┤ │ ║
║     │    │ Inti    │ • Stimulation            │ [sesuai JP]              │ │ ║
║     │    │         │ • Problem statement      │                          │ │ ║
║     │    │         │ • Data collection        │                          │ │ ║
║     │    │         │ • Data processing        │                          │ │ ║
║     │    │         │ • Verification           │                          │ │ ║
║     │    │         │ • Generalization         │                          │ │ ║
║     │    ├─────────┼─────────────────────────┼──────────────────────────┤ │ ║
║     │    │ Penutup │ • Kesimpulan             │ 10 menit                 │ │ ║
║     │    │         │ • Refleksi               │                          │ │ ║
║     │    │         │ • Tindak lanjut          │                          │ │ ║
║     │    └─────────┴─────────────────────────┴──────────────────────────┘ │ ║
║     ├──────────────────────────────────────────────────────────────────────┤ ║
║     │ 5. ASESMEN                                                          │ ║
║     │    ● Diagnostik  : [Tes awal untuk mapping kemampuan siswa]         │ ║
║     │    ● Formatif    : [Observasi, kuis, lembar kerja]                   │ ║
║     │    ● Sumatif     : [Tes akhir modul / proyek]                        │ ║
║     │    ● Instrumen   : [Rubrik / soal / checklist]                       │ ║
║     ├──────────────────────────────────────────────────────────────────────┤ ║
║     │ 6. PENGAYAAN DAN REMEDIAL                                           │ ║
║     │    ● Remedial    : [Untuk siswa yang belum mencapai KKTP]           │ ║
║     │    ● Pengayaan   : [Untuk siswa yang sudah melampaui KKTP]          │ ║
║     └──────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  G. REFLEKSI GURU                                                             ║
║     [Evaluasi pembelajaran: apa yang berhasil, apa yang perlu diperbaiki]     ║
║                                                                               ║
║  H. LAMPIRAN                                                                  ║
║     ● Lembar Kerja Peserta Didik (LKPD)                                      ║
║     ● Bahan Bacaan Guru & Siswa                                               ║
║     ● Glosarium                                                               ║
║     ● Daftar Pustaka                                                          ║
╚═══════════════════════════════════════════════════════════════════════════════╝

3. FORMAT PENILAIAN (TERINTEGRASI API CBT)

╔═══════════════════════════════════════════════════════════════════════════════╗
║                         FORMAT PENILAIAN SISWA                                ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║                                                                               ║
║  KOMPONEN NILAI (Per Semester)                                               ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ NO │ JENIS NILAI      │ JUMLAH KOLOM │ SUMBER DATA      │ STATUS EDIT  │ ║
║  ├────┼──────────────────┼──────────────┼──────────────────┼──────────────┤ ║
║  │ 1  │ Nilai Harian     │ 10 - 20      │ Input Guru Mapel │ Bisa diedit  │ ║
║  │ 2  │ Nilai Ulangan    │ 5 - 10       │ Input Guru Mapel │ Bisa diedit  │ ║
║  │ 3  │ Nilai UTS Ganjil │ 1            │ API CBT          │ FIX (Readonly)│ ║
║  │ 4  │ Nilai UAS Ganjil │ 1            │ API CBT          │ FIX (Readonly)│ ║
║  │ 5  │ Nilai UTS Genap  │ 1            │ API CBT          │ FIX (Readonly)│ ║
║  │ 6  │ Nilai UAS Genap  │ 1            │ API CBT          │ FIX (Readonly)│ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  BOBOT PENILAIAN KURIKULUM MERDEKA [citation:2][citation:7]                   ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ Komponen        │ Bobot    │ Keterangan                                 │ ║
║  ├─────────────────┼──────────┼────────────────────────────────────────────┤ ║
║  │ Rata-rata NH    │ 20% - 30%│ Tergantung kebijakan sekolah               │ ║
║  │ Rata-rata NUH   │ 20% - 30%│ Tergantung kebijakan sekolah               │ ║
║  │ UTS             │ 20%      │ Dari API CBT (tidak bisa diubah)           │ ║
║  │ UAS             │ 20% - 30%│ Dari API CBT (tidak bisa diubah)           │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  RUMUS NILAI AKHIR (NA):                                                     ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │                                                                         │ ║
║  │  NA = (Rata2 NH × Bobot_NH) + (Rata2 NUH × Bobot_NUH) +                 │ ║
║  │        (UTS × Bobot_UTS) + (UAS × Bobot_UAS)                            │ ║
║  │                                                                         │ ║
║  │  Contoh:                                                                │ ║
║  │  Jika bobot NH=25%, NUH=25%, UTS=20%, UAS=30%                           │ ║
║  │  Nilai: NH=80, NUH=85, UTS=75, UAS=80                                   │ ║
║  │  NA = (80×0.25)+(85×0.25)+(75×0.20)+(80×0.30)                          │ ║
║  │     = 20 + 21.25 + 15 + 24 = 80.25                                     │ ║
║  │                                                                         │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  KONVERSI NILAI KE PREDIKAT [citation:8]                                      ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ Rentang Nilai │ Predikat │ Keterangan                                   │ ║
║  ├───────────────┼──────────┼──────────────────────────────────────────────┤ ║
║  │ 86 - 100      │ A        │ Sangat Baik                                  │ ║
║  │ 76 - 85       │ B        │ Baik                                         │ ║
║  │ 60 - 75       │ C        │ Cukup                                        │ ║
║  │ ≤ 59          │ D        │ Kurang                                       │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
╚═══════════════════════════════════════════════════════════════════════════════╝

4. FORMAT E-RAPOR SMK SESUAI DIKDASMEN 2025
Komponen baru dalam E-Rapor SMK versi 2025: BACA LAGI JIKA RAGU DARI KEMENDIKDASMEN

╔═══════════════════════════════════════════════════════════════════════════════╗
║                    FORMAT E-RAPOR SMK KEMENDIKDASMEN 2025                     ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║                                                                               ║
║  A. RAPOR AKADEMIK (Nilai Pengetahuan)                                        ║
║     ┌─────────────────────────────────────────────────────────────────────┐  ║
║     │ No │ Mapel │ NH │ NUH │ UTS │ UAS │ NA │ Predikat │ Deskripsi      │  ║
║     ├────┼───────┼────┼─────┼─────┼─────┼────┼──────────┼────────────────┤  ║
║     │ 1  │ PAI   │ 85 │ 82  │ 78  │ 85  │ 83 │ B        │ Baik           │  ║
║     │ 2  │ ...   │ .. │ ..  │ ..  │ ..  │ .. │ ..       │ ...            │  ║
║     └─────────────────────────────────────────────────────────────────────┘  ║
║                                                                               ║
║  B. RAPOR KOMPETENSI (Baru di 2025) [citation:8]                              ║
║     ┌─────────────────────────────────────────────────────────────────────┐  ║
║     │ Daftar Elemen & Unit Kompetensi yang Dicapai Siswa                  │  ║
║     ├───────────────┬──────────────────────────┬─────────────────────────┤  ║
║     │ Kompetensi    │ Elemen                   │ Capaian (Belum/Selesai) │  ║
║     ├───────────────┼──────────────────────────┼─────────────────────────┤  ║
║     │ Keahlian 1    │ [Elemen kompetensi]      │ ✓ Selesai               │  ║
║     │ Keahlian 2    │ [Elemen kompetensi]      │ ○ Belum                 │  ║
║     └───────────────┴──────────────────────────┴─────────────────────────┘  ║
║     *Digunakan untuk portofolio PKL dan melamar kerja*                        ║
║                                                                               ║
║  C. PROFIL PELAJAR PANCASILA (P5) [citation:2][citation:7]                   ║
║     ┌─────────────────────────────────────────────────────────────────────┐  ║
║     │ Dimensi                 │ Capaian (MB/BSH/SB) │ Deskripsi Narasi    │  ║
║     ├─────────────────────────┼─────────────────────┼─────────────────────┤  ║
║     │ Beriman, Bertaqwa       │ SB                  │ ...                 │  ║
║     │ Berkebinekaan Global    │ BSH                 │ ...                 │  ║
║     │ Gotong Royong           │ MB                  │ ...                 │  ║
║     │ Mandiri                 │ BSH                 │ ...                 │  ║
║     │ Bernalar Kritis         │ SB                  │ ...                 │  ║
║     │ Kreatif                 │ BSH                 │ ...                 │  ║
║     └─────────────────────────────────────────────────────────────────────┘  ║
║                                                                               ║
║     Keterangan:                                                               ║
║     MB  = Mulai Berkembang                                                    ║
║     BSH = Berkembang Sesuai Harapan                                           ║
║     SB  = Sangat Berkembang                                                   ║
║                                                                               ║
║  D. INTEGRASI TEACHING FACTORY & PKL [citation:8]                             ║
║     ┌─────────────────────────────────────────────────────────────────────┐  ║
║     │ Kegiatan         │ Nilai │ Predikat │ Catatan                       │  ║
║     ├──────────────────┼───────┼──────────┼───────────────────────────────┤  ║
║     │ Teaching Factory │ 88    │ A        │ Produk layak jual             │  ║
║     │ Praktik Kerja    │ 85    │ B        │ 3 bulan di PT. X              │  ║
║     │ Lapangan (PKL)   │       │          │                               │  ║
║     └─────────────────────────────────────────────────────────────────────┘  ║
║                                                                               ║
║  E. EKSTRAKURIKULER & PRESTASI                                                ║
║     ┌─────────────────────────────────────────────────────────────────────┐  ║
║     │ Kegiatan           │ Nilai │ Keterangan                             │  ║
║     ├────────────────────┼───────┼────────────────────────────────────────┤  ║
║     │ Pramuka            │ A     │ Aktif                                  │  ║
║     │ Juara LKS tingkat  │ -     │ Juara 1 Web Technology tingkat Provinsi│  ║
║     └─────────────────────────────────────────────────────────────────────┘  ║
║                                                                               ║
║  F. KETIDAKHADIRAN                                                            ║
║     ● Sakit     : [n] hari                                                    ║
║     ● Izin      : [n] hari                                                    ║
║     ● Tanpa Keterangan : [n] hari                                             ║
║                                                                               ║
║  G. CATATAN WALI KELAS                                                        ║
║     [Catatan perkembangan akademik dan karakter siswa]                        ║
║                                                                               ║
╚═══════════════════════════════════════════════════════════════════════════════╝

5. FORMAT JADWAL PELAJARAN (COMPACT)
╔═══════════════════════════════════════════════════════════════════════════════╗
║                    JADWAL PELAJARAN - GURU [NAMA GURU]                        ║
║                    Semester Ganjil 2025/2026 - SMK Darut Taqwa Purwosari     ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║                                                                               ║
║  ┌─────────┬──────────────┬──────────────────┬──────────┬─────────────────┐  ║
║  │  HARI   │    JAM       │     MAPEL        │  KELAS   │     RUANG       │  ║
║  ├─────────┼──────────────┼──────────────────┼──────────┼─────────────────┤  ║
║  │ SENIN   │ 07:00-08:30  │ Matematika       │ X-TKJ 1  │ Ruang 3         │  ║
║  │         │ 08:30-10:00  │ Matematika       │ X-TKJ 2  │ Ruang 4         │  ║
║  │         │ 10:30-12:00  │ [Istirahat]      │          │                 │  ║
║  │         │ 12:00-13:30  │ Matematika       │ XI-TKJ 1 │ Lab. Komputer 1 │  ║
║  ├─────────┼──────────────┼──────────────────┼──────────┼─────────────────┤  ║
║  │ SELASA  │ 07:00-08:30  │ [Kosong]         │          │                 │  ║
║  │         │ 08:30-10:00  │ Matematika       │ X-TKJ 1  │ Ruang 3         │  ║
║  │         │ 10:30-12:00  │ Matematika       │ XI-TKJ 2 │ Lab. Komputer 2 │  ║
║  │         │ 12:00-13:30  │ [Kosong]         │          │                 │  ║
║  ├─────────┼──────────────┼──────────────────┼──────────┼─────────────────┤  ║
║  │ RABU    │ 07:00-08:30  │ Matematika       │ X-TKJ 2  │ Ruang 4         │  ║
║  │         │ 08:30-10:00  │ [Kosong]         │          │                 │  ║
║  │         │ 10:30-12:00  │ Matematika       │ XI-TKJ 1 │ Lab. Komputer 1 │  ║
║  │         │ 12:00-13:30  │ MGMP Matematika  │ -        │ Ruang Guru      │  ║
║  ├─────────┼──────────────┼──────────────────┼──────────┼─────────────────┤  ║
║  │ KAMIS   │ 07:00-08:30  │ [Kosong]         │          │                 │  ║
║  │         │ 08:30-10:00  │ Matematika       │ XI-TKJ 2 │ Lab. Komputer 2 │  ║
║  │         │ 10:30-12:00  │ [Kosong]         │          │                 │  ║
║  │         │ 12:00-13:30  │ [Kosong]         │          │                 │  ║
║  ├─────────┼──────────────┼──────────────────┼──────────┼─────────────────┤  ║
║  │ JUM'AT  │ 07:00-08:30  │ [Kosong]         │          │                 │  ║
║  │         │ 08:30-10:00  │ [Kosong]         │          │                 │  ║
║  │         │ 10:30-12:00  │ [Kosong]         │          │                 │  ║
║  └─────────┴──────────────┴──────────────────┴──────────┴─────────────────┘  ║
║                                                                               ║
║  TOTAL JAM MENGAJAR PER MINGGU: [n] JP                                        ║
║  STATUS SESUAI TARGET: [✓ Memenuhi / ✗ Kurang dari target]                   ║
║                                                                               ║
╚═══════════════════════════════════════════════════════════════════════════════╝

6. FORMAT MONITORING KELENGKAPAN GURU (KPI)
╔═══════════════════════════════════════════════════════════════════════════════╗
║                    MONITORING KELENGKAPAN GURU (SISPENA)                      ║
║                    Bulan: [September] 2025                                    ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║                                                                               ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ NAMA GURU: [Nama Guru]                     MAPEL: [Mata Pelajaran]      │ ║
║  │ NIP: [NIP]                                KELAS DIAMPU: [X TKJ 1, dll]  │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  A. PERANGKAT PEMBELAJARAN                                                    ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ No │ Komponen               │ Status      │ Tgl Upload │ Validasi Waka  │ ║
║  ├────┼────────────────────────┼─────────────┼────────────┼────────────────┤ ║
║  │ 1  │ Capaian Pembelajaran   │ ✓ Lengkap   │ 01/07/2025 │ ✓ Disetujui    │ ║
║  │ 2  │ Tujuan Pembelajaran    │ ✓ Lengkap   │ 01/07/2025 │ ✓ Disetujui    │ ║
║  │ 3  │ Alur TP (ATP)          │ ✓ Lengkap   │ 01/07/2025 │ ✓ Disetujui    │ ║
║  │ 4  │ Modul Ajar (RPP)       │ ⚠ 7/12     │ -          │ ⏳ Pending     │ ║
║  │ 5  │ Bahan Ajar             │ ✓ Lengkap   │ 10/07/2025 │ ✓ Disetujui    │ ║
║  │ 6  │ Media Pembelajaran     │ ⚠ 3/6      │ -          │ ⏳ Pending     │ ║
║  │ 7  │ Instrumen Penilaian    │ ✓ Lengkap   │ 15/07/2025 │ ✓ Disetujui    │ ║
║  │ 8  │ LKPD                   │ ✓ Lengkap   │ 15/07/2025 │ ✓ Disetujui    │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  B. PELAKSANAAN PEMBELAJARAN                                                  ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ No │ Indikator              │ Target │ Realisasi │ %     │ Keterangan   │ ║
║  ├────┼────────────────────────┼────────┼───────────┼───────┼──────────────┤ ║
║  │ 1  │ Jurnal Mengajar        │ 20     │ 18        │ 90%   │ Baik         │ ║
║  │ 2  │ Absensi Mengajar       │ 20     │ 19        │ 95%   │ Baik         │ ║
║  │ 3  │ Input Nilai Harian     │ 4x     │ 4         │ 100%  │ Sangat Baik  │ ║
║  │ 4  │ Pelaksanaan P5         │ 2x     │ 2         │ 100%  │ Sangat Baik  │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  C. SKOR AKHIR KPI                                                            ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ Komponen               │ Bobot │ Skor Guru │ Skor Maks │ Skor Akhir     │ ║
║  ├────────────────────────┼───────┼───────────┼───────────┼────────────────┤ ║
║  │ Perangkat Pembelajaran │ 40%   │ 75        │ 100       │ 30             │ ║
║  │ Pelaksanaan            │ 40%   │ 93        │ 100       │ 37.2           │ ║
║  │ Penilaian              │ 20%   │ 85        │ 100       │ 17             │ ║
║  ├────────────────────────┼───────┼───────────┼───────────┼────────────────┤ ║
║  │ TOTAL KPI              │ 100%  │           │           │ 84.2 (B)       │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  KRITERIA PENILAIAN KINERJA:                                                  ║
║  A = 91-100 (Sangat Baik)    → Reward / Insentif                              ║
║  B = 76-90  (Baik)           → Sesuai harapan                                 ║
║  C = 61-75  (Cukup)          → Perlu pembinaan                                ║
║  D = ≤ 60   (Kurang)         → Surat peringatan + pembinaan intensif          ║
║                                                                               ║
╚═══════════════════════════════════════════════════════════════════════════════╝

🔴 HIGH	Workflow Approval RPP	Modul Ajar bisa approve/reject oleh Waka Kurikulum
🔴 HIGH	Form CP,TP,ATP per Guru	Setiap guru bisa menginput perangkat ajar sesuai mapel
🔴 HIGH	API CBT Integration	Nilai UTS/UAS otomatis, fix tidak bisa diedit
🟡 MEDIUM	Format E-Rapor 2025	Sesuai standar Dikdasmen + Rapor

ALUR KERJA WAKA KURIKULUM

┌─────────────────────────────────────────────────────────────────────────────┐
│                        TUGAS WAKA KURIKULUM - TIMELINE                       │
└─────────────────────────────────────────────────────────────────────────────┘

AWAL TAHUN AJARAN (Juli)
│
├──► 1. MENENTUKAN CP (Capaian Pembelajaran)
│      ├── Menetapkan CP per mata pelajaran
│      ├── Menetapkan CP per fase (E/F)
│      └── Dokumen CP di-upload ke sistem (readonly untuk guru)
│
├──► 2. RAPAT BERSAMA GURU MENENTUKAN KKTP
│      ├── Waka pimpin rapat koordinasi
│      ├── Guru memberikan masukan
│      ├── Waka yang menetapkan KKTP final
│      └── KKTP di-input ke sistem (acuan penilaian)
│
├──► 3. MENYUSUN JADWAL GURU MENGAJAR
│      ├── Waka menentukan pembagian jam mengajar
│      ├── Waka menyusun jadwal per kelas
│      ├── Conflict detection otomatis
│      └── Jadwal publish → guru otomatis mendapat jadwal pribadi
│
│
SEPANJANG SEMESTER
│
├──► 4. MONITORING INPUT NILAI GURU
│      ├── Waka memantau siapa yang sudah/belum input nilai
│      └── Tidak ikut input, hanya monitor
│
├──► 5. MONITORING KELENGKAPAN RPP
│      ├── Waka cek status Modul Ajar guru
│      ├── Approval RPP (setujui/tolak)
│      └── KPI performance guru
│
│
AKHIR SEMESTER
│
├──► 6. VALIDASI & LOCK NILAI
│      ├── Waka lock nilai setelah periode ujian
│      └── Export ke E-Rapor
│
└──► 7. EVALUASI & LAPORAN KE KEPSEK


FORMAT CP (CAPAIAN PEMBELAJARAN) - Ditetapkan Waka

╔═══════════════════════════════════════════════════════════════════════════════╗
║                    CAPAIAN PEMBELAJARAN (CP) - SMK DARUT TAQWA               ║
║                    Tahun Ajaran 2025/2026 - Ditetapkan oleh Waka Kurikulum   ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║                                                                               ║
║  IDENTITAS                                                                    ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ Mata Pelajaran  : [Nama Mata Pelajaran]                                 │ ║
║  │ Fase            : E  (Kelas X - XI) / F (Kelas XII)                     │ ║
║  │ Kelas           : [X / XI / XII]                                        │ ║
║  │ Kompetensi      : [Program Keahlian]                                    │ ║
║  │ Keahlian        :                                                       │ ║
║  │ Ditetapkan oleh : Waka Kurikulum                                        │ ║
║  │ Tanggal Tetap   : [1 Juli 2025]                                         │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  CAPAIAN PEMBELAJARAN (CP) DI AKHIR FASE                                     ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │                                                                         │ ║
║  │  1. PENGETAHUAN                                                         │ ║
║  │     ● [Deskripsi capaian pengetahuan siswa di akhir fase]               │ ║
║  │     ● [Contoh: Siswa mampu menjelaskan konsep ...]                      │ ║
║  │                                                                         │ ║
║  │  2. KETERAMPILAN                                                        │ ║
║  │     ● [Deskripsi capaian keterampilan siswa di akhir fase]              │ ║
║  │     ● [Contoh: Siswa mampu menggunakan tools ...]                       │ ║
║  │                                                                         │ ║
║  │  3. SIKAP                                                               │ ║
║  │     ● [Deskripsi capaian sikap siswa di akhir fase]                     │ ║
║  │     ● [Contoh: Siswa menunjukkan sikap disiplin, tanggung jawab ...]    │ ║
║  │                                                                         │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  TINDAK LANJUT                                                               ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │  CP ini menjadi acuan bagi guru untuk:                                  │ ║
║  │  ● Menyusun Tujuan Pembelajaran (TP) yang diturunkan dari CP            │ ║
║  │  ● Menyusun Alur Tujuan Pembelajaran (ATP)                              │ ║
║  │  ● Menyusun Modul Ajar                                                  │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  ─────────────────────────────────────────────────────────────────────────  ║
║  Dokumen ini bersifat MENGIKAT untuk semua guru mapel                       ║
║  Tanda tangan: ________________ (Waka Kurikulum)                            ║
║  Tanggal: ________________                                                  ║
╚═══════════════════════════════════════════════════════════════════════════════╝

FORMAT KKTP (Hasil Rapat + Penetapan Waka)

╔═══════════════════════════════════════════════════════════════════════════════╗
║           KRITERIA KETERCAPAIAN TUJUAN PEMBELAJARAN (KKTP)                   ║
║                   HASIL RAPAT & PENETAPAN WAKA KURIKULUM                      ║
║                       Tahun Ajaran 2025/2026                                  ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║                                                                               ║
║  IDENTITAS                                                                    ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ Mata Pelajaran  : [Nama Mata Pelajaran]                                 │ ║
║  │ Kelas           : [X / XI / XII]                                        │ ║
║  │ Semester        : [Ganjil / Genap]                                      │ ║
║  │ Tahun Ajaran    : 2025/2026                                             │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  RAPAT KOORDINASI PENETAPAN KKTP                                              ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ Tanggal Rapat   : [25 Juni 2025]                                        │ ║
║  │ Peserta Rapat   : Waka Kurikulum + Guru Mapel [Nama Mapel]              │ ║
║  │ Hasil Musyawarah: *terlampir dalam notulensi rapat*                     │ ║
║  │ Ditetapkan oleh : Waka Kurikulum                                        │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  KKRITERIA KETERCAPAIAN (KKTP)                                ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │                                                                         │ ║
║  │  Interval Nilai  │  Predikat │            Deskripsi                     │ ║
║  │  ───────────────┼───────────┼────────────────────────────────────────  │ ║
║  │  86 - 100       │    A      │  Sangat Baik                              │ ║
║  │                 │           │  Siswa mampu menguasai semua              │ ║
║  │                 │           │  kompetensi dengan sangat baik            │ ║
║  │  ───────────────┼───────────┼────────────────────────────────────────  │ ║
║  │  76 - 85        │    B      │  Baik                                    │ ║
║  │                 │           │  Siswa mampu menguasai kompetensi         │ ║
║  │                 │           │  dengan baik, tanpa bantuan               │ ║
║  │  ───────────────┼───────────┼────────────────────────────────────────  │ ║
║  │  60 - 75        │    C      │  Cukup                                   │ ║
║  │                 │           │  Siswa mampu menguasai kompetensi         │ ║
║  │                 │           │  namun masih perlu bimbingan              │ ║
║  │  ───────────────┼───────────┼────────────────────────────────────────  │ ║
║  │  ≤ 59           │    D      │  Kurang                                  │ ║
║  │                 │           │  Siswa belum mencapai kompetensi          │ ║
║  │                 │           │  diperlukan remedial                     │ ║
║  │  ───────────────┴───────────┴────────────────────────────────────────  │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  KETENTUAN BOBOT PENILAIAN (disepakati dalam rapat)                           ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ Komponen          │ Bobot      │ Keterangan                             │ ║
║  ├───────────────────┼────────────┼────────────────────────────────────────┤ ║
║  │ Nilai Harian      │ 25%        │ Rata-rata minimal 8 nilai              │ ║
║  │ Nilai Ulangan     │ 25%        │ Rata-rata minimal 4 nilai              │ ║
║  │ Nilai UTS         │ 20%        │ Dari API CBT (fix)                     │ ║
║  │ Nilai UAS         │ 30%        │ Dari API CBT (fix)                     │ ║
║  │ TOTAL             │ 100%       │                                        │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  KETENTUAN REMEDIAL & PENGAYAAN                                               ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │ ● Remedial diberikan untuk siswa dengan nilai < 75                      │ ║
║  │ ● Pengayaan diberikan untuk siswa dengan nilai ≥ 86                     │ ║
║  │ ● Remedial dilaksanakan maksimal 1 minggu setelah nilai keluar          │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  ─────────────────────────────────────────────────────────────────────────  ║
║  Ditetapkan oleh Waka Kurikulum                                              ║
║  Tanda tangan: ________________ (Waka Kurikulum)                            ║
║  Mengetahui:                                                                ║
║  Para Guru Mapel: [daftar nama dan tanda tangan]                            ║
╚═══════════════════════════════════════════════════════════════════════════════╝

FORMAT JADWAL GURU MENGAJAR (Dibuat Waka)

╔═══════════════════════════════════════════════════════════════════════════════╗
║                                                                               ║
║                  JADWAL PELAJARAN SMK DARUT TAQWA PURWOSARI                   ║
║                    SEMESTER GANJIL 2025/2026                                  ║
║                  DISUSUN OLEH: WAKA KURIKULUM                                 ║
║                                                                               ║
╠═══════════════════════════════════════════════════════════════════════════════╣
║                                                                               ║
║  A. JADWAL PER GURU (Otomatis tampil di dashboard guru)                      ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │                                                                         │ ║
║  │  Guru     : [Nama Guru]                                                 │ ║
║  │  Mapel    : [Mata Pelajaran]                                            │ ║
║  │                                                                         │ ║
║  │  ┌──────────┬─────────────┬─────────────────────┬──────────────┐       │ ║
║  │  │ Hari     │ Jam         │ Kelas               │ Ruang        │       │ ║
║  │  ├──────────┼─────────────┼─────────────────────┼──────────────┤       │ ║
║  │  │ Senin    │ 07:00-08:30 │ X TKJ 1             │ Ruang 3      │       │ ║
║  │  │ Senin    │ 10:30-12:00 │ XI TKJ 2            │ Lab 2        │       │ ║
║  │  │ Selasa   │ 08:30-10:00 │ X TKJ 2             │ Ruang 4      │       │ ║
║  │  │ ...      │ ...         │ ...                 │ ...          │       │ ║
║  │  └──────────┴─────────────┴─────────────────────┴──────────────┘       │ ║
║  │                                                                         │ ║
║  │  Total JP per Minggu: 24 JP  │  Target: 24 JP  │ Status: ✓ Terpenuhi   │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  B. VALIDASI JADWAL (Conflict Detection)                                      ║
║  ┌─────────────────────────────────────────────────────────────────────────┐ ║
║  │  ✅ Tidak ada bentrok guru                                              │ ║
║  │  ✅ Tidak ada bentrok kelas                                             │ ║
║  │  ✅ Tidak ada bentrok ruang                                             │ ║
║  │  ✅ Total jam guru sesuai target                                        │ ║
║  └─────────────────────────────────────────────────────────────────────────┘ ║
║                                                                               ║
║  ─────────────────────────────────────────────────────────────────────────  ║
║  Ditetapkan oleh Waka Kurikulum                                              ║
║  Tanggal: ________________                                                   ║
║                                                                               ║
╚═══════════════════════════════════════════════════════════════════════════════╝

ALUR INPUT NILAI (Guru Mapel)

┌─────────────────────────────────────────────────────────────────────────────┐
│                          ALUR INPUT NILAI (GURU MAPEL)                       │
└─────────────────────────────────────────────────────────────────────────────┘

    GURU MAPEL
         │
         │  HANYA BISA INPUT:
         │  ┌─────────────────────────────────────────┐
         │  │ 1. Nilai Harian (NH)     [10-20 nilai]  │
         │  │ 2. Nilai Ulangan (NUH)   [4-10 nilai]   │
         │  └─────────────────────────────────────────┘
         │
         │  TIDAK BISA INPUT / EDIT:
         │  ┌─────────────────────────────────────────┐
         │  │ ✗ Nilai UTS (otomatis dari API CBT)     │
         │  │ ✗ Nilai UAS (otomatis dari API CBT)     │
         │  └─────────────────────────────────────────┘
         │
         ▼
    ┌─────────────────────────────────────────────────────────────────────────┐
    │  SISTEM MENGHITUNG NILAI AKHIR                                           │
    │  NA = (Rata2 NH × Bobot_NH) + (Rata2 NUH × Bobot_NUH) +                 │
    │        (UTS × Bobot_UTS_Fixed) + (UAS × Bobot_UAS_Fixed)                │
    └─────────────────────────────────────────────────────────────────────────┘
         │
         ▼
    ┌─────────────────────────────────────────────────────────────────────────┐
    │  WAKA KURIKULUM                                                          │
    │  ● Memantau siapa yang sudah input nilai                                 │
    │  ● Tidak bisa mengedit nilai siswa                                       │
    │  ● Validasi & Lock nilai di akhir semester                               │
    └─────────────────────────────────────────────────────────────────────────┘

