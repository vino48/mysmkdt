<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use App\Models\Schedule;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\PayrollComponent;
use App\Models\PayrollRecord;
use App\Models\StudentViolation;
use App\Models\StudentAchievement;
use App\Models\StudentAttendance;
use App\Models\AttendanceStructural;
use App\Models\TeachingJournal;
use App\Models\CounselingRecord;
use App\Models\LessonPlan;
use App\Models\Announcement;
use App\Models\Letter;
use App\Models\HomeroomNote;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPayrollComponents();
        $this->seedAttendance();
        $this->seedStudentAttendance();
        $this->seedViolations();
        $this->seedAchievements();
        $this->seedCounseling();
        $this->seedTeachingJournals();
        $this->seedLessonPlans();
        $this->seedPayments();
        $this->seedPayroll();
        $this->seedAnnouncements();
        $this->seedLetters();
        $this->seedHomeroomNotes();

        $this->command->info('✅ Sample data seeded successfully!');
    }

    private function seedPayrollComponents()
    {
        $components = [
            ['kode_komponen' => 'GP', 'nama_komponen' => 'Gaji Pokok', 'jenis' => 'tunjangan', 'nominal_default' => 3500000],
            ['kode_komponen' => 'TT', 'nama_komponen' => 'Tunjangan Transport', 'jenis' => 'tunjangan', 'nominal_default' => 500000],
            ['kode_komponen' => 'TM', 'nama_komponen' => 'Tunjangan Makan', 'jenis' => 'tunjangan', 'nominal_default' => 400000],
            ['kode_komponen' => 'TJ', 'nama_komponen' => 'Tunjangan Jabatan', 'jenis' => 'tunjangan', 'nominal_default' => 750000],
            ['kode_komponen' => 'TK', 'nama_komponen' => 'Tunjangan Keluarga', 'jenis' => 'tunjangan', 'nominal_default' => 300000],
            ['kode_komponen' => 'BPJS', 'nama_komponen' => 'BPJS Kesehatan', 'jenis' => 'potongan', 'nominal_default' => 150000],
            ['kode_komponen' => 'PPH', 'nama_komponen' => 'PPh 21', 'jenis' => 'potongan', 'nominal_default' => 100000],
            ['kode_komponen' => 'KOP', 'nama_komponen' => 'Iuran Koperasi', 'jenis' => 'potongan', 'nominal_default' => 50000],
        ];

        foreach ($components as $comp) {
            PayrollComponent::firstOrCreate(['kode_komponen' => $comp['kode_komponen']], $comp);
        }
    }

    private function seedAttendance()
    {
        $users = User::take(10)->get();
        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'terlambat', 'izin', 'alpha'];

        for ($day = 1; $day <= min(Carbon::now()->day, 25); $day++) {
            $date = Carbon::now()->startOfMonth()->addDays($day - 1);
            if ($date->isWeekend()) continue;

            foreach ($users as $user) {
                $exists = AttendanceStructural::where('user_id', $user->id)
                    ->whereDate('tanggal', $date->format('Y-m-d'))->exists();
                if ($exists) continue;

                AttendanceStructural::create([
                    'user_id' => $user->id,
                    'tanggal' => $date->format('Y-m-d'),
                    'status' => $statuses[array_rand($statuses)],
                    'jam_masuk' => sprintf('%02d:%02d:00', rand(6, 7), rand(0, 59)),
                    'jam_keluar' => sprintf('%02d:%02d:00', rand(15, 16), rand(0, 59)),
                ]);
            }
        }
    }

    private function seedStudentAttendance()
    {
        $students = Student::where('status', 'aktif')->whereNotNull('class_id')->take(30)->get();
        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'izin', 'sakit', 'alpha'];

        for ($day = 1; $day <= min(Carbon::now()->day, 20); $day++) {
            $date = Carbon::now()->startOfMonth()->addDays($day - 1);
            if ($date->isWeekend()) continue;

            foreach ($students as $student) {
                $exists = StudentAttendance::where('student_id', $student->id)
                    ->whereDate('tanggal', $date->format('Y-m-d'))->exists();
                if ($exists) continue;

                StudentAttendance::create([
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'tanggal' => $date->format('Y-m-d'),
                    'status' => $statuses[array_rand($statuses)],
                    'keterangan' => null,
                ]);
            }
        }
    }

    private function seedViolations()
    {
        $students = Student::where('status', 'aktif')->inRandomOrder()->take(15)->get();
        $reporter = User::first();

        $violations = [
            ['kategori' => 'ringan', 'pelanggaran' => 'Terlambat masuk kelas', 'poin' => 5, 'sanksi' => 'Teguran lisan'],
            ['kategori' => 'ringan', 'pelanggaran' => 'Tidak memakai atribut lengkap', 'poin' => 5, 'sanksi' => 'Peringatan tertulis'],
            ['kategori' => 'ringan', 'pelanggaran' => 'Rambut panjang melebihi batas', 'poin' => 3, 'sanksi' => 'Potong rambut'],
            ['kategori' => 'sedang', 'pelanggaran' => 'Membolos pelajaran', 'poin' => 15, 'sanksi' => 'Panggilan orang tua'],
            ['kategori' => 'sedang', 'pelanggaran' => 'Membawa HP tanpa izin', 'poin' => 20, 'sanksi' => 'HP disita 1 minggu'],
            ['kategori' => 'sedang', 'pelanggaran' => 'Merokok di lingkungan sekolah', 'poin' => 25, 'sanksi' => 'Skorsing 3 hari'],
            ['kategori' => 'berat', 'pelanggaran' => 'Berkelahi dengan teman', 'poin' => 40, 'sanksi' => 'Skorsing 1 minggu'],
            ['kategori' => 'berat', 'pelanggaran' => 'Merusak fasilitas sekolah', 'poin' => 35, 'sanksi' => 'Ganti rugi + skorsing'],
        ];

        foreach ($students as $i => $student) {
            $v = $violations[$i % count($violations)];
            StudentViolation::firstOrCreate(
                ['student_id' => $student->id, 'pelanggaran' => $v['pelanggaran']],
                array_merge($v, [
                    'student_id' => $student->id,
                    'tanggal' => Carbon::now()->subDays(rand(1, 30)),
                    'reported_by' => $reporter->id,
                    'status' => rand(0, 1) ? 'open' : 'resolved',
                ])
            );
        }
    }

    private function seedAchievements()
    {
        $students = Student::where('status', 'aktif')->inRandomOrder()->take(10)->get();
        $reporter = User::first();

        $achievements = [
            ['jenis' => 'akademik', 'nama_prestasi' => 'Juara 1 Olimpiade Matematika', 'tingkat' => 'kabupaten', 'peringkat' => 'Juara 1'],
            ['jenis' => 'akademik', 'nama_prestasi' => 'Juara 2 Lomba Karya Tulis Ilmiah', 'tingkat' => 'provinsi', 'peringkat' => 'Juara 2'],
            ['jenis' => 'non_akademik', 'nama_prestasi' => 'Juara 1 Lomba Futsal', 'tingkat' => 'kecamatan', 'peringkat' => 'Juara 1'],
            ['jenis' => 'non_akademik', 'nama_prestasi' => 'Juara 3 Lomba Desain Grafis', 'tingkat' => 'nasional', 'peringkat' => 'Juara 3'],
            ['jenis' => 'keagamaan', 'nama_prestasi' => 'Juara 1 MTQ Tingkat Kabupaten', 'tingkat' => 'kabupaten', 'peringkat' => 'Juara 1'],
            ['jenis' => 'keagamaan', 'nama_prestasi' => 'Hafidz 5 Juz', 'tingkat' => 'sekolah', 'peringkat' => 'Terbaik'],
            ['jenis' => 'akademik', 'nama_prestasi' => 'Juara 1 LKS Web Development', 'tingkat' => 'provinsi', 'peringkat' => 'Juara 1'],
            ['jenis' => 'non_akademik', 'nama_prestasi' => 'Best Speaker Debat Bahasa Inggris', 'tingkat' => 'kabupaten', 'peringkat' => 'Best Speaker'],
            ['jenis' => 'akademik', 'nama_prestasi' => 'Finalis Olimpiade Fisika', 'tingkat' => 'nasional', 'peringkat' => 'Finalis'],
            ['jenis' => 'non_akademik', 'nama_prestasi' => 'Juara 2 Lomba Robotik', 'tingkat' => 'provinsi', 'peringkat' => 'Juara 2'],
        ];

        foreach ($students as $i => $student) {
            $a = $achievements[$i % count($achievements)];
            StudentAchievement::firstOrCreate(
                ['student_id' => $student->id, 'nama_prestasi' => $a['nama_prestasi']],
                array_merge($a, [
                    'student_id' => $student->id,
                    'tanggal' => Carbon::now()->subDays(rand(1, 60)),
                    'verified_by' => $reporter->id,
                ])
            );
        }
    }

    private function seedCounseling()
    {
        $students = Student::where('status', 'aktif')->inRandomOrder()->take(8)->get();
        $counselor = User::first();

        $cases = [
            ['jenis_bimbingan' => 'pribadi', 'permasalahan' => 'Motivasi belajar menurun drastis', 'solusi' => 'Konseling individu 3x pertemuan', 'status' => 'in_progress'],
            ['jenis_bimbingan' => 'sosial', 'permasalahan' => 'Konflik dengan teman sekelas', 'solusi' => 'Mediasi dan konseling kelompok', 'status' => 'closed'],
            ['jenis_bimbingan' => 'belajar', 'permasalahan' => 'Kesulitan memahami pelajaran matematika', 'solusi' => 'Bimbingan belajar tambahan', 'status' => 'in_progress'],
            ['jenis_bimbingan' => 'karir', 'permasalahan' => 'Bingung memilih jurusan kuliah', 'solusi' => 'Tes minat bakat dan konseling karir', 'status' => 'open'],
            ['jenis_bimbingan' => 'pribadi', 'permasalahan' => 'Masalah keluarga mempengaruhi belajar', 'solusi' => 'Home visit dan konseling keluarga', 'status' => 'in_progress'],
            ['jenis_bimbingan' => 'sosial', 'permasalahan' => 'Bullying oleh senior', 'solusi' => 'Investigasi dan mediasi', 'status' => 'closed'],
            ['jenis_bimbingan' => 'belajar', 'permasalahan' => 'Sering tidak mengerjakan tugas', 'solusi' => 'Monitoring harian dan reward system', 'status' => 'open'],
            ['jenis_bimbingan' => 'karir', 'permasalahan' => 'Ingin magang tapi belum siap', 'solusi' => 'Persiapan soft skill dan CV', 'status' => 'in_progress'],
        ];

        foreach ($students as $i => $student) {
            $c = $cases[$i % count($cases)];
            CounselingRecord::firstOrCreate(
                ['student_id' => $student->id, 'permasalahan' => $c['permasalahan']],
                array_merge($c, [
                    'student_id' => $student->id,
                    'tanggal' => Carbon::now()->subDays(rand(1, 30)),
                    'counselor_id' => $counselor->id,
                    'tindak_lanjut' => 'Lanjutkan monitoring dan evaluasi berkala',
                ])
            );
        }
    }

    private function seedTeachingJournals()
    {
        $schedules = Schedule::with(['teacher', 'subject', 'classRoom'])->take(10)->get();

        $materials = [
            'Pengenalan konsep dasar dan teori',
            'Latihan soal dan pembahasan',
            'Praktikum di laboratorium',
            'Presentasi kelompok',
            'Ulangan harian BAB 3',
            'Review materi semester',
            'Diskusi studi kasus',
            'Project based learning',
        ];

        foreach ($schedules as $schedule) {
            for ($day = 1; $day <= min(Carbon::now()->day, 15); $day++) {
                $date = Carbon::now()->startOfMonth()->addDays($day - 1);
                if ($date->isWeekend()) continue;
                if (rand(0, 3) == 0) continue;

                $exists = TeachingJournal::where('schedule_id', $schedule->id)
                    ->whereDate('tanggal', $date->format('Y-m-d'))->exists();
                if ($exists) continue;

                TeachingJournal::create([
                    'schedule_id' => $schedule->id,
                    'teacher_id' => $schedule->teacher_id,
                    'tanggal' => $date->format('Y-m-d'),
                    'materi_ajar' => $materials[array_rand($materials)],
                    'kegiatan_pembelajaran' => 'Pembelajaran tatap muka di kelas',
                    'catatan' => rand(0, 2) == 0 ? 'Beberapa siswa kurang fokus' : null,
                    'siswa_tidak_hadir' => rand(0, 5),
                ]);
            }
        }
    }

    private function seedLessonPlans()
    {
        $teachers = User::take(5)->get();
        $subjects = Subject::where('is_active', true)->take(5)->get();
        $classes = ClassRoom::where('is_active', true)->take(3)->get();
        $academicYear = \App\Models\AcademicYear::where('is_active', true)->first();

        $titles = [
            'Modul Ajar - Pengenalan Algoritma',
            'Modul Ajar - Struktur Data Array',
            'Modul Ajar - Pemrograman OOP',
            'Modul Ajar - Database MySQL',
            'Modul Ajar - Framework Laravel',
            'Modul Ajar - Desain UI/UX',
            'Modul Ajar - Jaringan Komputer',
            'Modul Ajar - Sistem Operasi',
        ];

        foreach ($teachers as $i => $teacher) {
            foreach ($subjects->take(2) as $j => $subject) {
                $class = $classes[$j % $classes->count()];
                LessonPlan::firstOrCreate(
                    ['teacher_id' => $teacher->id, 'subject_id' => $subject->id, 'class_id' => $class->id],
                    [
                        'academic_year_id' => $academicYear?->id,
                        'judul_modul' => $titles[($i + $j) % count($titles)],
                        'capaian_pembelajaran' => 'Siswa mampu memahami, menganalisis, dan menerapkan konsep yang diajarkan dalam kehidupan sehari-hari',
                        'tujuan_pembelajaran' => 'Siswa mampu memahami dan menerapkan konsep yang diajarkan',
                        'alur_tujuan_pembelajaran' => 'Memahami konsep → Menganalisis → Menerapkan → Mengevaluasi',
                        'materi_pembelajaran' => 'Materi pokok sesuai kurikulum merdeka',
                        'metode_pembelajaran' => 'Ceramah, Diskusi, Praktik',
                        'langkah_pembelajaran' => "1. Pendahuluan (15 menit)\n2. Inti (60 menit)\n3. Penutup (15 menit)",
                        'asesmen_formatif' => 'Tes tertulis, Praktik',
                        'asesmen_sumatif' => 'Portofolio, Proyek',
                        'alokasi_waktu' => '2 x 45 menit',
                        'fase' => 'F',
                        'status' => rand(0, 1) ? 'final' : 'draft',
                    ]
                );
            }
        }
    }

    private function seedPayments()
    {
        $students = Student::where('status', 'aktif')->take(30)->get();
        $sppType = PaymentType::where('kode', 'SPP')->first();

        if (!$sppType) return;

        $bulan = Carbon::now()->format('Y-m');

        foreach ($students as $student) {
            $status = ['lunas', 'lunas', 'lunas', 'belum_bayar', 'sebagian'][array_rand(['lunas', 'lunas', 'lunas', 'belum_bayar', 'sebagian'])];
            $nominal = $sppType->nominal;
            $bayar = $status === 'lunas' ? $nominal : ($status === 'sebagian' ? rand(100000, $nominal - 50000) : 0);

            Payment::firstOrCreate(
                ['student_id' => $student->id, 'payment_type_id' => $sppType->id, 'bulan' => $bulan],
                [
                    'nominal' => $nominal,
                    'jumlah_bayar' => $bayar,
                    'status' => $status,
                    'tanggal_bayar' => $status !== 'belum_bayar' ? Carbon::now()->subDays(rand(1, 15)) : null,
                    'metode_bayar' => $status !== 'belum_bayar' ? ['tunai', 'transfer'][rand(0, 1)] : null,
                    'verified_by' => $status !== 'belum_bayar' ? User::first()->id : null,
                ]
            );
        }
    }

    private function seedPayroll()
    {
        $users = User::take(10)->get();
        $periode = Carbon::now()->format('Y-m');
        $components = PayrollComponent::all();

        foreach ($users as $user) {
            $tunjangan = $components->where('jenis', 'tunjangan')->sum('nominal_default');
            $potongan = $components->where('jenis', 'potongan')->sum('nominal_default');

            PayrollRecord::firstOrCreate(
                ['user_id' => $user->id, 'periode' => $periode],
                [
                    'gaji_pokok' => 3500000,
                    'total_tunjangan' => $tunjangan - 3500000,
                    'total_potongan' => $potongan,
                    'gaji_bersih' => $tunjangan - $potongan,
                    'status' => ['draft', 'draft', 'approved'][rand(0, 2)],
                    'tanggal_bayar' => rand(0, 1) ? Carbon::now()->subDays(rand(1, 5)) : null,
                ]
            );
        }
    }

    private function seedAnnouncements()
    {
        $announcements = [
            ['judul' => 'Libur Hari Raya Idul Fitri 1447 H', 'kategori' => 'umum', 'prioritas' => 'tinggi', 'konten' => 'Diberitahukan kepada seluruh warga sekolah bahwa libur Hari Raya Idul Fitri dimulai tanggal 28 Maret - 7 April 2026.'],
            ['judul' => 'Jadwal UTS Semester Genap', 'kategori' => 'akademik', 'prioritas' => 'tinggi', 'konten' => 'UTS Semester Genap akan dilaksanakan pada tanggal 12-17 Mei 2026. Harap mempersiapkan diri dengan baik.'],
            ['judul' => 'Pendaftaran Magang Industri', 'kategori' => 'akademik', 'prioritas' => 'sedang', 'konten' => 'Pendaftaran magang industri untuk kelas XI dibuka mulai 1 Juni 2026. Silakan hubungi BKK.'],
            ['judul' => 'Lomba HUT RI ke-81', 'kategori' => 'kegiatan', 'prioritas' => 'sedang', 'konten' => 'Dalam rangka HUT RI ke-81, sekolah mengadakan berbagai lomba. Pendaftaran dibuka untuk seluruh siswa.'],
            ['judul' => 'Pembayaran SPP Bulan Mei', 'kategori' => 'keuangan', 'prioritas' => 'tinggi', 'konten' => 'Batas akhir pembayaran SPP bulan Mei adalah tanggal 10 Mei 2026. Harap segera melunasi.'],
        ];

        foreach ($announcements as $ann) {
            Announcement::firstOrCreate(
                ['judul' => $ann['judul']],
                array_merge($ann, [
                    'author_id' => User::first()->id,
                    'tanggal_publish' => Carbon::now()->subDays(rand(1, 30)),
                    'is_active' => true,
                ])
            );
        }
    }

    private function seedLetters()
    {
        $students = Student::where('status', 'aktif')->inRandomOrder()->take(5)->get();

        $types = [
            ['jenis' => 'keterangan_aktif', 'keperluan' => 'Pendaftaran beasiswa'],
            ['jenis' => 'keterangan_aktif', 'keperluan' => 'Pembuatan rekening bank'],
            ['jenis' => 'keterangan_berkelakuan_baik', 'keperluan' => 'Pendaftaran magang'],
            ['jenis' => 'keterangan_pindah', 'keperluan' => 'Pindah domisili orang tua'],
            ['jenis' => 'rekomendasi', 'keperluan' => 'Pendaftaran kuliah'],
        ];

        foreach ($students as $i => $student) {
            $t = $types[$i % count($types)];
            Letter::firstOrCreate(
                ['student_id' => $student->id, 'jenis' => $t['jenis']],
                array_merge($t, [
                    'student_id' => $student->id,
                    'nomor_surat' => 'SK/' . str_pad($i + 1, 3, '0', STR_PAD_LEFT) . '/SMK-DT/' . Carbon::now()->format('m/Y'),
                    'tanggal_terbit' => Carbon::now()->subDays(rand(1, 20)),
                    'issued_by' => User::first()->id,
                ])
            );
        }
    }

    private function seedHomeroomNotes()
    {
        $students = Student::where('status', 'aktif')->inRandomOrder()->take(10)->get();
        $teacher = User::first();
        $academicYear = \App\Models\AcademicYear::where('is_active', true)->first();

        $akademikNotes = [
            'Siswa menunjukkan peningkatan dalam kedisiplinan dan kehadiran.',
            'Perlu perhatian khusus dalam hal motivasi belajar.',
            'Aktif dalam kegiatan ekstrakurikuler dan organisasi.',
            'Memiliki potensi akademik yang baik, perlu didorong lebih.',
        ];
        $sikapNotes = [
            'Hubungan sosial dengan teman sekelas sangat baik.',
            'Perlu bimbingan dalam manajemen waktu belajar.',
            'Menunjukkan sikap leadership yang baik di kelas.',
            'Perlu komunikasi lebih intensif dengan orang tua.',
        ];

        foreach ($students as $i => $student) {
            HomeroomNote::firstOrCreate(
                ['student_id' => $student->id, 'academic_year_id' => $academicYear?->id],
                [
                    'teacher_id' => $teacher->id,
                    'tipe' => 'semester',
                    'catatan_akademik' => $akademikNotes[$i % count($akademikNotes)],
                    'catatan_sikap' => $sikapNotes[$i % count($sikapNotes)],
                    'catatan_kehadiran' => 'Kehadiran cukup baik, perlu ditingkatkan.',
                    'rekomendasi' => 'Lanjutkan monitoring dan bimbingan.',
                ]
            );
        }
    }
}
