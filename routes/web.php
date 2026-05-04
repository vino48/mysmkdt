<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CompetencySkillController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeachingJournalController;
use App\Http\Controllers\StudentScoreController;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\ScheduleImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentAttendanceController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MyScheduleController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\LessonPlanController;
use App\Http\Controllers\CounselingReportController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\StudentAttendanceReportController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\HomeroomNoteController;
use App\Http\Controllers\AttendanceTeachingController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetLoanController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\PartnershipController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\TeacherSignatureController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\KepsekDashboardController;
use App\Http\Controllers\AccreditationExportController;
use App\Http\Controllers\MonthlyReportController;

// ── Auth Routes ──
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Protected Routes ──
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Master Data (Admin, Waka, TU) ──
    Route::middleware('role:super_admin|waka_kurikulum|tata_usaha')->group(function () {
        Route::resource('competency-skills', CompetencySkillController::class)->except('show');
        Route::resource('classes', ClassRoomController::class)->except('show');
        Route::resource('teachers', TeacherController::class);
        Route::resource('subjects', SubjectController::class)->except('show');
    });

    // ── Siswa (semua role bisa lihat, admin bisa CRUD) ──
    Route::resource('students', StudentController::class);
    Route::get('/students-import', [StudentImportController::class, 'showForm'])->name('students.import.form');
    Route::post('/students-import', [StudentImportController::class, 'import'])->name('students.import');
    Route::post('/students-sync', [App\Http\Controllers\StudentSyncController::class, 'sync'])->name('students.sync');

    // ── Jadwal (Admin, Waka) ──
    Route::resource('schedules', ScheduleController::class)->except('show');
    Route::middleware('role:super_admin|waka_kurikulum')->group(function () {
        Route::get('/schedules-import', [ScheduleImportController::class, 'showForm'])->name('schedules.import.form');
        Route::post('/schedules-import', [ScheduleImportController::class, 'import'])->name('schedules.import');
    });

    // ── Absensi (semua role) ──
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/checkin', [AttendanceController::class, 'checkin'])->name('attendance.checkin');
    Route::post('/attendance/checkout', [AttendanceController::class, 'checkout'])->name('attendance.checkout');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

    // ── Absensi Mengajar ──
    Route::get('/attendance-teaching', [AttendanceTeachingController::class, 'index'])->name('attendance-teaching.index');
    Route::post('/attendance-teaching/checkin', [AttendanceTeachingController::class, 'checkin'])->name('attendance-teaching.checkin');
    Route::post('/attendance-teaching/update-status', [AttendanceTeachingController::class, 'updateStatus'])->name('attendance-teaching.update-status');

    // ── Jurnal Mengajar (Guru, Waka, Admin) ──
    Route::resource('journals', TeachingJournalController::class)->except('show');

    // ── RPP / Lesson Plans ──
    Route::resource('lesson-plans', LessonPlanController::class)->except('show');
    Route::post('/lesson-plans/{lessonPlan}/approve', [LessonPlanController::class, 'approve'])
        ->middleware('role:super_admin|waka_kurikulum')
        ->name('lesson-plans.approve');
    Route::post('/lesson-plans/{lessonPlan}/reject', [LessonPlanController::class, 'reject'])
        ->middleware('role:super_admin|waka_kurikulum')
        ->name('lesson-plans.reject');
    Route::get('/lesson-plans/{lessonPlan}/pdf', [LessonPlanController::class, 'pdf'])->name('lesson-plans.pdf');

    // ── Nilai Siswa (Guru, Waka, Admin) ──
    Route::get('/scores', [StudentScoreController::class, 'index'])->name('scores.index');
    Route::get('/scores/create', [StudentScoreController::class, 'create'])->name('scores.create');
    Route::post('/scores', [StudentScoreController::class, 'store'])->name('scores.store');
    Route::delete('/scores/{score}', [StudentScoreController::class, 'destroy'])->name('scores.destroy');

    // ── Bimbingan Konseling (BK, Admin) ──
    Route::middleware('role:super_admin|guru_bk|kepala_sekolah')->group(function () {
        Route::resource('counseling', CounselingController::class)->except('show');
        Route::get('/counseling-recap', [CounselingReportController::class, 'recap'])->name('counseling.recap');
        Route::get('/counseling-follow-up', [CounselingReportController::class, 'followUp'])->name('counseling.follow-up');
    });

    // ── Monitoring Guru (Waka, Admin, Kepsek) ──
    Route::middleware('role:super_admin|waka_kurikulum|kepala_sekolah')->group(function () {
        Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring/{teacher}', [MonitoringController::class, 'show'])->name('monitoring.show');
    });

    // ── Pelanggaran & Prestasi (Admin, BK, Waka, Kepsek) ──
    Route::middleware('role:super_admin|guru_bk|waka_kurikulum|kepala_sekolah')->group(function () {
        Route::get('/violations', [ViolationController::class, 'index'])->name('violations.index');
        Route::get('/violations/create', [ViolationController::class, 'create'])->name('violations.create');
        Route::post('/violations', [ViolationController::class, 'store'])->name('violations.store');
        Route::get('/violations/{violation}/edit', [ViolationController::class, 'edit'])->name('violations.edit');
        Route::put('/violations/{violation}', [ViolationController::class, 'update'])->name('violations.update');
        Route::delete('/violations/{violation}', [ViolationController::class, 'destroy'])->name('violations.destroy');
        Route::post('/violations/{violation}/resolve', [ViolationController::class, 'resolve'])->name('violations.resolve');
        Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::get('/achievements/create', [AchievementController::class, 'create'])->name('achievements.create');
        Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');
        Route::get('/achievements/{achievement}/edit', [AchievementController::class, 'edit'])->name('achievements.edit');
        Route::put('/achievements/{achievement}', [AchievementController::class, 'update'])->name('achievements.update');
        Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy'])->name('achievements.destroy');
    });

    // ── Absensi Siswa ──
    Route::get('/student-attendance', [StudentAttendanceController::class, 'index'])->name('student-attendance.index');
    Route::post('/student-attendance', [StudentAttendanceController::class, 'store'])->name('student-attendance.store');
    Route::get('/student-attendance/report', [StudentAttendanceReportController::class, 'index'])->name('student-attendance.report');
    Route::get('/student-attendance/report/pdf', [StudentAttendanceReportController::class, 'pdf'])->name('student-attendance.report.pdf');

    // ── Tahun Ajaran (Admin only) ──
    Route::middleware('role:super_admin|waka_kurikulum')->group(function () {
        Route::resource('academic-years', AcademicYearController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::post('/academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])->name('academic-years.activate');
    });

    // ── Jadwal Saya ──
    Route::get('/my-schedule', [MyScheduleController::class, 'index'])->name('my-schedule.index');

    // ── Catatan Wali Kelas ──
    Route::get('/homeroom', [HomeroomNoteController::class, 'index'])->name('homeroom.index');
    Route::get('/homeroom/{student}/edit', [HomeroomNoteController::class, 'edit'])->name('homeroom.edit');
    Route::post('/homeroom', [HomeroomNoteController::class, 'store'])->name('homeroom.store');
    Route::delete('/homeroom/{note}', [HomeroomNoteController::class, 'destroy'])->name('homeroom.destroy');

    // ── Laporan Ringkasan ──
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // ── Kenaikan Kelas (Admin/Waka) ──
    Route::middleware('role:super_admin|waka_kurikulum')->group(function () {
        Route::get('/promotion', [PromotionController::class, 'index'])->name('promotion.index');
        Route::get('/promotion/show', [PromotionController::class, 'show'])->name('promotion.show');
        Route::post('/promotion/promote', [PromotionController::class, 'promote'])->name('promotion.promote');
    });

    // ── Profil ──
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // ── Pembayaran SPP ──
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/generate', [PaymentController::class, 'generate'])->name('payments.generate');
    Route::post('/payments/{payment}/pay', [PaymentController::class, 'pay'])->name('payments.pay');
    Route::get('/payments/types', [PaymentController::class, 'types'])->name('payments.types');
    Route::post('/payments/types', [PaymentController::class, 'storeType'])->name('payments.store-type');
    Route::get('/payments/types/{paymentType}/edit', [PaymentController::class, 'editType'])->name('payments.edit-type');
    Route::put('/payments/types/{paymentType}', [PaymentController::class, 'updateType'])->name('payments.update-type');
    Route::delete('/payments/types/{paymentType}', [PaymentController::class, 'destroyType'])->name('payments.destroy-type');

    // ── Pengumuman ──
    Route::resource('announcements', AnnouncementController::class)->except('show');

    // ── Surat Keterangan (Admin, TU, Kepsek) ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->group(function () {
        Route::get('/letters', [LetterController::class, 'index'])->name('letters.index');
        Route::get('/letters/create', [LetterController::class, 'create'])->name('letters.create');
        Route::post('/letters', [LetterController::class, 'store'])->name('letters.store');
        Route::get('/letters/{letter}/print', [LetterController::class, 'print'])->name('letters.print');
        Route::delete('/letters/{letter}', [LetterController::class, 'destroy'])->name('letters.destroy');
    });

    // ── E-Rapor ──
    Route::get('/rapor', [RaporController::class, 'index'])->name('rapor.index');
    Route::get('/rapor/print', [RaporController::class, 'print'])->name('rapor.print');
    Route::get('/rapor/print-bulk', [RaporController::class, 'printBulk'])->name('rapor.print-bulk');

    // ── Penggajian (Admin only) ──
    Route::middleware('role:super_admin|tata_usaha')->group(function () {
        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
        Route::post('/payroll/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
        Route::get('/payroll/components', [PayrollController::class, 'components'])->name('payroll.components');
        Route::post('/payroll/components', [PayrollController::class, 'storeComponent'])->name('payroll.store-component');
        Route::get('/payroll/components/{component}/edit', [PayrollController::class, 'editComponent'])->name('payroll.edit-component');
        Route::put('/payroll/components/{component}', [PayrollController::class, 'updateComponent'])->name('payroll.update-component');
        Route::delete('/payroll/components/{component}', [PayrollController::class, 'destroyComponent'])->name('payroll.destroy-component');
        Route::get('/payroll/{record}/slip', [PayrollController::class, 'slip'])->name('payroll.slip');
    });

    // ── Geofence Zones (Admin only) ──
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/geofence', [App\Http\Controllers\GeofenceController::class, 'index'])->name('geofence.index');
        Route::post('/geofence', [App\Http\Controllers\GeofenceController::class, 'store'])->name('geofence.store');
        Route::put('/geofence/{zone}', [App\Http\Controllers\GeofenceController::class, 'update'])->name('geofence.update');
        Route::delete('/geofence/{zone}', [App\Http\Controllers\GeofenceController::class, 'destroy'])->name('geofence.destroy');
        Route::post('/geofence/{zone}/toggle', [App\Http\Controllers\GeofenceController::class, 'toggleActive'])->name('geofence.toggle');
    });
    Route::post('/geofence/check-point', [App\Http\Controllers\GeofenceController::class, 'checkPoint'])->name('geofence.check-point');

    // ── Sarpras (Inventaris, Peminjaman, Maintenance, Pengadaan) ──
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    Route::get('/assets/categories', [AssetController::class, 'categories'])->name('assets.categories');
    Route::post('/assets/categories', [AssetController::class, 'storeCategory'])->name('assets.store-category');
    Route::delete('/assets/categories/{category}', [AssetController::class, 'destroyCategory'])->name('assets.destroy-category');

    Route::get('/asset-loans', [AssetLoanController::class, 'index'])->name('asset-loans.index');
    Route::get('/asset-loans/create', [AssetLoanController::class, 'create'])->name('asset-loans.create');
    Route::post('/asset-loans', [AssetLoanController::class, 'store'])->name('asset-loans.store');
    Route::post('/asset-loans/{loan}/return', [AssetLoanController::class, 'returnAsset'])->name('asset-loans.return');
    Route::delete('/asset-loans/{loan}', [AssetLoanController::class, 'destroy'])->name('asset-loans.destroy');

    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::get('/maintenance/create', [MaintenanceController::class, 'create'])->name('maintenance.create');
    Route::post('/maintenance', [MaintenanceController::class, 'store'])->name('maintenance.store');
    Route::post('/maintenance/{maintenance}/update-status', [MaintenanceController::class, 'updateStatus'])->name('maintenance.update-status');
    Route::delete('/maintenance/{maintenance}', [MaintenanceController::class, 'destroy'])->name('maintenance.destroy');

    Route::get('/procurement', [ProcurementController::class, 'index'])->name('procurement.index');
    Route::get('/procurement/create', [ProcurementController::class, 'create'])->name('procurement.create');
    Route::post('/procurement', [ProcurementController::class, 'store'])->name('procurement.store');
    Route::post('/procurement/{procurement}/approve', [ProcurementController::class, 'approve'])->name('procurement.approve');
    Route::post('/procurement/{procurement}/update-status', [ProcurementController::class, 'updateStatus'])->name('procurement.update-status');
    Route::delete('/procurement/{procurement}', [ProcurementController::class, 'destroy'])->name('procurement.destroy');

    // ── Humas (Event, Alumni, Kerjasama) ──
    Route::resource('events', EventController::class)->except('show');
    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/create', [AlumniController::class, 'create'])->name('alumni.create');
    Route::post('/alumni', [AlumniController::class, 'store'])->name('alumni.store');
    Route::get('/alumni/{alumnus}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');
    Route::put('/alumni/{alumnus}', [AlumniController::class, 'update'])->name('alumni.update');
    Route::delete('/alumni/{alumnus}', [AlumniController::class, 'destroy'])->name('alumni.destroy');
    Route::resource('partnerships', PartnershipController::class)->except('show');

    // ── BK + DMS (Guru BK, Kepsek, Admin) ──
    Route::middleware('role:super_admin|guru_bk|kepala_sekolah')->prefix('bk')->name('bk.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\BkDashboardController::class, 'index'])->name('dashboard');
        
        // Konseling Sessions
        Route::get('/sessions', [App\Http\Controllers\BkSessionController::class, 'index'])->name('sessions.index');
        Route::get('/sessions/create', [App\Http\Controllers\BkSessionController::class, 'create'])->name('sessions.create');
        Route::post('/sessions', [App\Http\Controllers\BkSessionController::class, 'store'])->name('sessions.store');
        Route::get('/sessions/{session}/edit', [App\Http\Controllers\BkSessionController::class, 'edit'])->name('sessions.edit');
        Route::put('/sessions/{session}', [App\Http\Controllers\BkSessionController::class, 'update'])->name('sessions.update');
        Route::delete('/sessions/{session}', [App\Http\Controllers\BkSessionController::class, 'destroy'])->name('sessions.destroy');
        
        // RPL (Rencana Pelayanan)
        Route::get('/rpl', [App\Http\Controllers\BkServicePlanController::class, 'index'])->name('rpl.index');
        Route::get('/rpl/create', [App\Http\Controllers\BkServicePlanController::class, 'create'])->name('rpl.create');
        Route::post('/rpl', [App\Http\Controllers\BkServicePlanController::class, 'store'])->name('rpl.store');
        Route::get('/rpl/{plan}/edit', [App\Http\Controllers\BkServicePlanController::class, 'edit'])->name('rpl.edit');
        Route::put('/rpl/{plan}', [App\Http\Controllers\BkServicePlanController::class, 'update'])->name('rpl.update');
        Route::delete('/rpl/{plan}', [App\Http\Controllers\BkServicePlanController::class, 'destroy'])->name('rpl.destroy');
        
        // Rujukan (Referrals)
        Route::get('/referrals', [App\Http\Controllers\BkReferralController::class, 'index'])->name('referrals.index');
        Route::get('/referrals/create', [App\Http\Controllers\BkReferralController::class, 'create'])->name('referrals.create');
        Route::post('/referrals', [App\Http\Controllers\BkReferralController::class, 'store'])->name('referrals.store');
        Route::post('/referrals/{referral}/update-status', [App\Http\Controllers\BkReferralController::class, 'updateStatus'])->name('referrals.update-status');
        Route::delete('/referrals/{referral}', [App\Http\Controllers\BkReferralController::class, 'destroy'])->name('referrals.destroy');
        
        // Janji Temu (Appointments)
        Route::get('/appointments', [App\Http\Controllers\BkAppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/create', [App\Http\Controllers\BkAppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments', [App\Http\Controllers\BkAppointmentController::class, 'store'])->name('appointments.store');
        Route::post('/appointments/{appointment}/update-status', [App\Http\Controllers\BkAppointmentController::class, 'updateStatus'])->name('appointments.update-status');
        Route::delete('/appointments/{appointment}', [App\Http\Controllers\BkAppointmentController::class, 'destroy'])->name('appointments.destroy');
        
        // DMS (Document Management)
        Route::get('/documents', [App\Http\Controllers\DocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/upload', [App\Http\Controllers\DocumentController::class, 'create'])->name('documents.create');
        Route::post('/documents', [App\Http\Controllers\DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}/download', [App\Http\Controllers\DocumentController::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [App\Http\Controllers\DocumentController::class, 'destroy'])->name('documents.destroy');
        Route::get('/documents/folders', [App\Http\Controllers\DocumentController::class, 'folders'])->name('documents.folders');
        Route::post('/documents/folders', [App\Http\Controllers\DocumentController::class, 'storeFolder'])->name('documents.store-folder');
        Route::delete('/documents/folders/{folder}', [App\Http\Controllers\DocumentController::class, 'destroyFolder'])->name('documents.destroy-folder');
    });

    // ── TATA USAHA & ADMINISTRASI ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->prefix('tu')->name('tu.')->group(function () {
        // Template Surat
        Route::get('/template', [App\Http\Controllers\TU\LetterTemplateController::class, 'index'])->name('template.index');
        Route::get('/template/create', [App\Http\Controllers\TU\LetterTemplateController::class, 'create'])->name('template.create');
        Route::post('/template', [App\Http\Controllers\TU\LetterTemplateController::class, 'store'])->name('template.store');
        Route::get('/template/{template}/edit', [App\Http\Controllers\TU\LetterTemplateController::class, 'edit'])->name('template.edit');
        Route::put('/template/{template}', [App\Http\Controllers\TU\LetterTemplateController::class, 'update'])->name('template.update');
        Route::delete('/template/{template}', [App\Http\Controllers\TU\LetterTemplateController::class, 'destroy'])->name('template.destroy');

        // Surat Keluar
        Route::get('/surat-keluar', [App\Http\Controllers\TU\OutgoingLetterController::class, 'index'])->name('surat-keluar.index');
        Route::get('/surat-keluar/create', [App\Http\Controllers\TU\OutgoingLetterController::class, 'create'])->name('surat-keluar.create');
        Route::post('/surat-keluar', [App\Http\Controllers\TU\OutgoingLetterController::class, 'store'])->name('surat-keluar.store');
        Route::get('/surat-keluar/{suratKeluar}', [App\Http\Controllers\TU\OutgoingLetterController::class, 'show'])->name('surat-keluar.show');
        Route::get('/surat-keluar/{suratKeluar}/print', [App\Http\Controllers\TU\OutgoingLetterController::class, 'print'])->name('surat-keluar.print');
        Route::delete('/surat-keluar/{suratKeluar}', [App\Http\Controllers\TU\OutgoingLetterController::class, 'destroy'])->name('surat-keluar.destroy');

        // Surat Masuk
        Route::get('/surat-masuk', [App\Http\Controllers\TU\IncomingLetterController::class, 'index'])->name('surat-masuk.index');
        Route::get('/surat-masuk/create', [App\Http\Controllers\TU\IncomingLetterController::class, 'create'])->name('surat-masuk.create');
        Route::post('/surat-masuk', [App\Http\Controllers\TU\IncomingLetterController::class, 'store'])->name('surat-masuk.store');
        Route::get('/surat-masuk/{suratMasuk}', [App\Http\Controllers\TU\IncomingLetterController::class, 'show'])->name('surat-masuk.show');
        Route::post('/surat-masuk/{suratMasuk}/disposisi', [App\Http\Controllers\TU\IncomingLetterController::class, 'disposisi'])->name('surat-masuk.disposisi');
        Route::delete('/surat-masuk/{suratMasuk}', [App\Http\Controllers\TU\IncomingLetterController::class, 'destroy'])->name('surat-masuk.destroy');

        // Buku Agenda
        Route::get('/agenda', [App\Http\Controllers\TU\AgendaController::class, 'agenda'])->name('agenda.index');

        // Buku Tamu
        Route::get('/buku-tamu', [App\Http\Controllers\TU\AgendaController::class, 'bukuTamu'])->name('buku-tamu.index');
        Route::post('/buku-tamu', [App\Http\Controllers\TU\AgendaController::class, 'storeTamu'])->name('buku-tamu.store');
        Route::post('/buku-tamu/{tamu}/keluar', [App\Http\Controllers\TU\AgendaController::class, 'tamuKeluar'])->name('buku-tamu.keluar');

        // Notulen Rapat
        Route::get('/notulen', [App\Http\Controllers\TU\AgendaController::class, 'notulen'])->name('notulen.index');
        Route::get('/notulen/create', [App\Http\Controllers\TU\AgendaController::class, 'createNotulen'])->name('notulen.create');
        Route::post('/notulen', [App\Http\Controllers\TU\AgendaController::class, 'storeNotulen'])->name('notulen.store');
        Route::delete('/notulen/{notulen}', [App\Http\Controllers\TU\AgendaController::class, 'destroyNotulen'])->name('notulen.destroy');

        // Dashboard & Rekap TU
        Route::get('/dashboard', [App\Http\Controllers\TU\TuSettingController::class, 'dashboard'])->name('dashboard');
        Route::get('/rekap', [App\Http\Controllers\TU\TuSettingController::class, 'rekap'])->name('rekap.index');
        Route::get('/rekap/pdf', [App\Http\Controllers\TU\TuSettingController::class, 'rekapPdf'])->name('rekap.pdf');

        // Setting KOP & Penomoran
        Route::get('/settings', [App\Http\Controllers\TU\TuSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/kop', [App\Http\Controllers\TU\TuSettingController::class, 'updateKop'])->name('settings.update-kop');
        Route::put('/settings/format/{format}', [App\Http\Controllers\TU\TuSettingController::class, 'updateFormat'])->name('settings.update-format');
        Route::post('/settings/format/{format}/reset', [App\Http\Controllers\TU\TuSettingController::class, 'resetCounter'])->name('settings.reset-counter');
    });

    // ── Excel Export ──
    Route::get('/export/students', [ExportController::class, 'students'])->name('export.students');
    Route::get('/export/scores', [ExportController::class, 'scores'])->name('export.scores');
    Route::get('/export/teachers', [ExportController::class, 'teachers'])->name('export.teachers');
    Route::get('/export/violations', [ExportController::class, 'violations'])->name('export.violations');
    Route::get('/export/achievements', [ExportController::class, 'achievements'])->name('export.achievements');
    Route::get('/export/counseling', [ExportController::class, 'counseling'])->name('export.counseling');
    Route::get('/export/journals', [ExportController::class, 'journals'])->name('export.journals');
    Route::get('/export/payments', [ExportController::class, 'payments'])->name('export.payments');
    Route::get('/export/payroll', [ExportController::class, 'payroll'])->name('export.payroll');
    Route::get('/export/student-attendance', [ExportController::class, 'studentAttendance'])->name('export.student-attendance');
    Route::get('/export/bk-sessions', [ExportController::class, 'bkSessions'])->name('export.bk-sessions');
    Route::get('/export/bk-referrals', [ExportController::class, 'bkReferrals'])->name('export.bk-referrals');

    // ── PDF Export ──
    Route::get('/pdf/attendance', [App\Http\Controllers\PdfExportController::class, 'attendanceReport'])->name('pdf.attendance');
    Route::get('/pdf/schedule', [App\Http\Controllers\PdfExportController::class, 'scheduleReport'])->name('pdf.schedule');
    Route::get('/pdf/student-report', [App\Http\Controllers\PdfExportController::class, 'studentReport'])->name('pdf.student-report');
    Route::get('/pdf/teacher-schedule', [App\Http\Controllers\PdfExportController::class, 'teacherScheduleReport'])->name('pdf.teacher-schedule');
    Route::get('/pdf/bk-sessions', [App\Http\Controllers\PdfExportController::class, 'bkSessionsReport'])->name('pdf.bk-sessions');

    // ── ANJUNGAN CETAK MANDIRI ──
    Route::prefix('anjungan')->name('anjungan.')->group(function () {
        Route::get('/', [App\Http\Controllers\AnjunganCetakController::class, 'index'])->name('index');
        Route::post('/cari', [App\Http\Controllers\AnjunganCetakController::class, 'cariSiswa'])->name('cari');
        Route::post('/preview', [App\Http\Controllers\AnjunganCetakController::class, 'preview'])->name('preview');
        Route::post('/cetak', [App\Http\Controllers\AnjunganCetakController::class, 'cetak'])->name('cetak');
    });

    // ── BUKU INDUK SISWA ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah|waka_kurikulum')->prefix('buku-induk')->name('buku-induk.')->group(function () {
        Route::get('/', [App\Http\Controllers\BukuIndukController::class, 'index'])->name('index');
        Route::get('/cetak/kelas', [App\Http\Controllers\BukuIndukController::class, 'cetakKelas'])->name('cetak-kelas');
        Route::get('/{student}', [App\Http\Controllers\BukuIndukController::class, 'show'])->name('show');
        Route::get('/{student}/cetak', [App\Http\Controllers\BukuIndukController::class, 'cetakSiswa'])->name('cetak-siswa');
    });

    // ── KARTU PELAJAR DIGITAL ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->prefix('kartu-pelajar')->name('kartu-pelajar.')->group(function () {
        Route::get('/', [App\Http\Controllers\KartuPelajarController::class, 'index'])->name('index');
        Route::get('/{student}/cetak', [App\Http\Controllers\KartuPelajarController::class, 'cetakSiswa'])->name('cetak-siswa');
        Route::get('/cetak/kelas', [App\Http\Controllers\KartuPelajarController::class, 'cetakKelas'])->name('cetak-kelas');
    });

    // ── KEUANGAN (RKAS / BOS / BKU) ──
    Route::middleware('role:super_admin|tata_usaha|kepala_sekolah')->prefix('keuangan')->name('keuangan.')->group(function () {
        Route::get('/', [App\Http\Controllers\KeuanganController::class, 'dashboard'])->name('dashboard');
        // RKAS
        Route::get('/rkas', [App\Http\Controllers\KeuanganController::class, 'rkasIndex'])->name('rkas.index');
        Route::get('/rkas/create', [App\Http\Controllers\KeuanganController::class, 'rkasCreate'])->name('rkas.create');
        Route::post('/rkas', [App\Http\Controllers\KeuanganController::class, 'rkasStore'])->name('rkas.store');
        Route::post('/rkas/{rkas}/approve', [App\Http\Controllers\KeuanganController::class, 'rkasApprove'])->name('rkas.approve');
        Route::delete('/rkas/{rkas}', [App\Http\Controllers\KeuanganController::class, 'rkasDestroy'])->name('rkas.destroy');
        // Kas Umum / BKU
        Route::get('/kas', [App\Http\Controllers\KeuanganController::class, 'kasIndex'])->name('kas.index');
        Route::post('/kas', [App\Http\Controllers\KeuanganController::class, 'kasStore'])->name('kas.store');
        Route::delete('/kas/{kas}', [App\Http\Controllers\KeuanganController::class, 'kasDestroy'])->name('kas.destroy');
        // Laporan PDF
        Route::get('/laporan/bku', [App\Http\Controllers\KeuanganController::class, 'laporanBku'])->name('laporan.bku');
        Route::get('/laporan/rkas', [App\Http\Controllers\KeuanganController::class, 'laporanRkas'])->name('laporan.rkas');
    });

    // ── KARTU UJIAN SISWA ──
    Route::middleware('role:super_admin|tata_usaha|waka_kurikulum|kepala_sekolah')->prefix('kartu-ujian')->name('kartu-ujian.')->group(function () {
        Route::get('/', [App\Http\Controllers\KartuUjianController::class, 'index'])->name('index');
        Route::get('/cetak', [App\Http\Controllers\KartuUjianController::class, 'cetakKelas'])->name('cetak');
    });

    // ── STUDENT PROFILE (Siswa Edit Profil) ──
    Route::middleware('role:siswa')->prefix('profil-saya')->name('student-profile.')->group(function () {
        Route::get('/', [App\Http\Controllers\StudentProfileController::class, 'edit'])->name('edit');
        Route::put('/password', [App\Http\Controllers\StudentProfileController::class, 'updatePassword'])->name('update-password');
        Route::post('/foto', [App\Http\Controllers\StudentProfileController::class, 'updateFoto'])->name('update-foto');
        Route::delete('/foto', [App\Http\Controllers\StudentProfileController::class, 'deleteFoto'])->name('delete-foto');
    });

    // ── TEACHER SIGNATURE (Guru TTD Digital) ──
    Route::middleware('role:super_admin|guru_mapel|guru_bk|waka_kurikulum|kepala_sekolah')->prefix('signature')->name('signature.')->group(function () {
        Route::get('/', [App\Http\Controllers\TeacherSignatureController::class, 'index'])->name('index');
        Route::post('/upload', [App\Http\Controllers\TeacherSignatureController::class, 'upload'])->name('upload');
        Route::delete('/delete', [App\Http\Controllers\TeacherSignatureController::class, 'delete'])->name('delete');
    });
    Route::get('/signature/verify/{hash}', [App\Http\Controllers\TeacherSignatureController::class, 'verify'])->name('signature.verify');

    // ── WALI KELAS DASHBOARD ──
    Route::middleware('role:super_admin|guru_mapel')->prefix('wali-kelas')->name('wali-kelas.')->group(function () {
        Route::get('/', [App\Http\Controllers\WaliKelasController::class, 'dashboard'])->name('dashboard');
        
        // Catatan Siswa
        Route::get('/catatan', [App\Http\Controllers\WaliKelasController::class, 'catatanIndex'])->name('catatan.index');
        Route::post('/catatan', [App\Http\Controllers\WaliKelasController::class, 'catatanStore'])->name('catatan.store');
        
        // Tagihan SPP
        Route::get('/tagihan', [App\Http\Controllers\WaliKelasController::class, 'tagihanIndex'])->name('tagihan.index');
        
        // Komunikasi Orang Tua
        Route::get('/komunikasi', [App\Http\Controllers\WaliKelasController::class, 'komunikasiIndex'])->name('komunikasi.index');
        Route::post('/komunikasi', [App\Http\Controllers\WaliKelasController::class, 'komunikasiStore'])->name('komunikasi.store');
    });

    // ── KEPALA SEKOLAH DASHBOARD ──
    Route::middleware('role:super_admin|kepala_sekolah')->prefix('kepsek')->name('kepsek.')->group(function () {
        Route::get('/', [App\Http\Controllers\KepsekDashboardController::class, 'index'])->name('dashboard');
        
        // Reports
        Route::get('/reports/attendance', [App\Http\Controllers\KepsekDashboardController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('/reports/financial', [App\Http\Controllers\KepsekDashboardController::class, 'financialReport'])->name('reports.financial');
        Route::get('/reports/achievement', [App\Http\Controllers\KepsekDashboardController::class, 'achievementReport'])->name('reports.achievement');
    });

    // ── ACCREDITATION EXPORT ──
    Route::middleware('role:super_admin|kepala_sekolah|waka_kurikulum')->prefix('accreditation')->name('accreditation.')->group(function () {
        Route::get('/', [App\Http\Controllers\AccreditationExportController::class, 'index'])->name('index');
        Route::get('/export/skl', [App\Http\Controllers\AccreditationExportController::class, 'exportSKL'])->name('export.skl');
        Route::get('/export/isi', [App\Http\Controllers\AccreditationExportController::class, 'exportIsi'])->name('export.isi');
        Route::get('/export/proses', [App\Http\Controllers\AccreditationExportController::class, 'exportProses'])->name('export.proses');
        Route::get('/export/ptk', [App\Http\Controllers\AccreditationExportController::class, 'exportPTK'])->name('export.ptk');
        Route::get('/export/sarpras', [App\Http\Controllers\AccreditationExportController::class, 'exportSarpras'])->name('export.sarpras');
        Route::get('/export/pengelolaan', [App\Http\Controllers\AccreditationExportController::class, 'exportPengelolaan'])->name('export.pengelolaan');
        Route::get('/export/pembiayaan', [App\Http\Controllers\AccreditationExportController::class, 'exportPembiayaan'])->name('export.pembiayaan');
        Route::get('/export/penilaian', [App\Http\Controllers\AccreditationExportController::class, 'exportPenilaian'])->name('export.penilaian');
        Route::get('/export/all', [App\Http\Controllers\AccreditationExportController::class, 'exportAll'])->name('export.all');
    });

    // ── MONTHLY REPORTS ──
    Route::middleware('role:super_admin|kepala_sekolah|waka_kurikulum')->prefix('monthly-reports')->name('monthly-reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\MonthlyReportController::class, 'index'])->name('index');
        Route::get('/akademik', [App\Http\Controllers\MonthlyReportController::class, 'generateAkademik'])->name('akademik');
        Route::get('/keuangan', [App\Http\Controllers\MonthlyReportController::class, 'generateKeuangan'])->name('keuangan');
        Route::get('/kepegawaian', [App\Http\Controllers\MonthlyReportController::class, 'generateKepegawaian'])->name('kepegawaian');
    });
});
