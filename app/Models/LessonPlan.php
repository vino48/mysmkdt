<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
    protected $fillable = [
        'teacher_id', 'subject_id', 'class_id', 'academic_year_id',
        'judul_rpp', 'kompetensi_dasar', 'indikator_pencapaian',
        'tujuan_pembelajaran', 'materi_pembelajaran', 'metode_pembelajaran',
        'media_pembelajaran', 'langkah_pembelajaran', 'penilaian',
        'alokasi_waktu', 'file_rpp', 'status',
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
