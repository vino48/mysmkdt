<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
    protected $fillable = [
        'teacher_id', 'subject_id', 'class_id', 'academic_year_id',
        'judul_modul', 'capaian_pembelajaran', 'tujuan_pembelajaran',
        'alur_tujuan_pembelajaran', 'materi_pembelajaran', 'metode_pembelajaran',
        'media_sumber_belajar', 'langkah_pembelajaran',
        'asesmen_formatif', 'asesmen_sumatif',
        'profil_pelajar_pancasila', 'diferensiasi',
        'alokasi_waktu', 'fase', 'status',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
