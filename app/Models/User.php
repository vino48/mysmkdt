<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'id_kepegawaian',
        'kode_guru_legacy',
        'nama_lengkap',
        'email',
        'password',
        'nip',
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'no_hp',
        'status_kepegawaian',
        'jabatan',
        'competency_skill_id',
        'role_labels',
        'tanggal_masuk',
        'last_synced_at',
        'sync_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
            'tanggal_masuk' => 'date',
            'last_synced_at' => 'datetime',
            'role_labels' => 'array',
        ];
    }

    // ── Relationships ──

    public function competencySkill()
    {
        return $this->belongsTo(CompetencySkill::class);
    }

    public function waliKelas()
    {
        return $this->hasOne(ClassRoom::class, 'wali_kelas_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'teacher_id');
    }

    public function attendanceStructural()
    {
        return $this->hasMany(AttendanceStructural::class);
    }

    public function payrollRecords()
    {
        return $this->hasMany(PayrollRecord::class);
    }

    public function teachingJournals()
    {
        return $this->hasMany(TeachingJournal::class, 'teacher_id');
    }

    public function lessonPlans()
    {
        return $this->hasMany(LessonPlan::class, 'teacher_id');
    }
}
