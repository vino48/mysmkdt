<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permissions ──
        $permissions = [
            // Master Data
            'master.view', 'master.create', 'master.edit', 'master.delete',
            // Siswa
            'student.view', 'student.create', 'student.edit', 'student.delete',
            // Jadwal
            'schedule.view', 'schedule.create', 'schedule.edit', 'schedule.delete',
            // Absensi
            'attendance.view', 'attendance.create', 'attendance.report',
            // Jurnal Mengajar
            'journal.view', 'journal.create', 'journal.edit',
            // RPP
            'lesson_plan.view', 'lesson_plan.create', 'lesson_plan.edit',
            // Nilai
            'score.view', 'score.create', 'score.edit', 'score.report',
            // BK
            'counseling.view', 'counseling.create', 'counseling.edit',
            // Payroll
            'payroll.view', 'payroll.create', 'payroll.approve',
            // User Management
            'user.view', 'user.create', 'user.edit', 'user.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── Roles ──
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $kepalaSekolah = Role::firstOrCreate(['name' => 'kepala_sekolah']);
        $kepalaSekolah->givePermissionTo([
            'master.view', 'student.view', 'schedule.view',
            'attendance.view', 'attendance.report',
            'journal.view', 'lesson_plan.view',
            'score.view', 'score.report',
            'counseling.view', 'payroll.view', 'user.view',
        ]);

        $wakakurikulum = Role::firstOrCreate(['name' => 'waka_kurikulum']);
        $wakakurikulum->givePermissionTo([
            'master.view', 'master.create', 'master.edit',
            'student.view', 'schedule.view', 'schedule.create', 'schedule.edit',
            'attendance.view', 'attendance.report',
            'journal.view', 'lesson_plan.view',
            'score.view', 'score.report',
        ]);

        $guruMapel = Role::firstOrCreate(['name' => 'guru_mapel']);
        $guruMapel->givePermissionTo([
            'schedule.view', 'attendance.view', 'attendance.create',
            'journal.view', 'journal.create', 'journal.edit',
            'lesson_plan.view', 'lesson_plan.create', 'lesson_plan.edit',
            'score.view', 'score.create', 'score.edit',
            'student.view',
        ]);

        $guruBk = Role::firstOrCreate(['name' => 'guru_bk']);
        $guruBk->givePermissionTo([
            'student.view', 'counseling.view', 'counseling.create', 'counseling.edit',
            'attendance.view', 'score.view',
        ]);

        $tataUsaha = Role::firstOrCreate(['name' => 'tata_usaha']);
        $tataUsaha->givePermissionTo([
            'master.view', 'master.create', 'master.edit',
            'student.view', 'student.create', 'student.edit',
            'attendance.view', 'attendance.report',
            'payroll.view', 'payroll.create',
        ]);
    }
}
