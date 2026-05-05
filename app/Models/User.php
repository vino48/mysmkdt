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
        'id_kepegawaian', 'kode_guru_legacy',
        'nama_lengkap', 'email', 'password',
        'nip', 'nik', 'nuptk', 'nrg', 'no_karpeg',
        'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama',
        'pendidikan_terakhir', 'jurusan_pendidikan', 'universitas', 'tahun_lulus',
        'alamat', 'no_hp',
        'status_kepegawaian', 'jabatan', 'jenis_ptk', 'status_pegawai',
        'pangkat_golongan', 'tmt_pangkat', 'sumber_gaji',
        'sk_pengangkatan', 'tmt_pengangkatan', 'lembaga_pengangkat',
        'is_sertifikasi', 'no_sertifikasi', 'tahun_sertifikasi', 'bidang_studi_sertifikasi',
        'golongan_darah', 'status_perkawinan', 'nama_pasangan', 'pekerjaan_pasangan',
        'jumlah_tanggungan', 'no_rekening', 'nama_bank', 'npwp',
        'no_bpjs_kesehatan', 'no_bpjs_ketenagakerjaan',
        'foto', 'beban_jam_mengajar', 'tarif_per_jam',
        'competency_skill_id', 'role_labels', 'tanggal_masuk',
        'last_synced_at', 'sync_status',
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
            'tmt_pengangkatan' => 'date',
            'last_synced_at' => 'datetime',
            'role_labels' => 'array',
            'is_sertifikasi' => 'boolean',
            'beban_jam_mengajar' => 'integer',
            'tarif_per_jam' => 'decimal:2',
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

    public function workloadAllocations()
    {
        return $this->hasMany(TeacherWorkloadAllocation::class, 'teacher_id');
    }

    public function workloadSummary()
    {
        return $this->hasOne(TeacherWorkloadSummary::class, 'teacher_id');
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

    // ── Accessors ──

    public function getNameAttribute()
    {
        return $this->nama_lengkap;
    }

    public function getNipDisplayAttribute()
    {
        return $this->nip ?? $this->nuptk ?? $this->nrg ?? '-';
    }
}
