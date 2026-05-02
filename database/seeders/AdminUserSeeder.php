<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@smkdaruttaqwa.sch.id'],
            [
                'id_kepegawaian' => 'ADM-001',
                'nama_lengkap' => 'Fahminuddin',
                'password' => bcrypt('password'),
                'jabatan' => 'Super Admin',
                'status_kepegawaian' => 'Aktif',
                'sync_status' => 'synced',
            ]
        );

        $admin->assignRole('super_admin');

        // Kepala Sekolah
        $kepsek = User::firstOrCreate(
            ['email' => 'kepsek@smkdaruttaqwa.sch.id'],
            [
                'id_kepegawaian' => 'KS-001',
                'nama_lengkap' => 'KH. Ahmad Fauzi',
                'password' => bcrypt('password'),
                'jabatan' => 'Kepala Sekolah',
                'status_kepegawaian' => 'Aktif',
                'sync_status' => 'synced',
            ]
        );

        $kepsek->assignRole('kepala_sekolah');

        // Waka Kurikulum
        $waka = User::firstOrCreate(
            ['email' => 'kurikulum@smkdaruttaqwa.sch.id'],
            [
                'id_kepegawaian' => 'WK-001',
                'nama_lengkap' => 'Waka Kurikulum',
                'password' => bcrypt('password'),
                'jabatan' => 'Waka Kurikulum',
                'status_kepegawaian' => 'Aktif',
                'sync_status' => 'synced',
            ]
        );

        $waka->assignRole('waka_kurikulum');

        // Guru BK
        $bk = User::firstOrCreate(
            ['email' => 'bk@smkdaruttaqwa.sch.id'],
            [
                'id_kepegawaian' => 'BK-001',
                'nama_lengkap' => 'Guru BK',
                'password' => bcrypt('password'),
                'jabatan' => 'Guru BK',
                'status_kepegawaian' => 'Aktif',
                'sync_status' => 'synced',
            ]
        );

        $bk->assignRole('guru_bk');
    }
}
