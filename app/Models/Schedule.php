<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'academic_year_id', 'class_id', 'subject_id', 'teacher_id',
        'workload_allocation_id', 'time_slot_id',
        'hari', 'jam_ke', 'jam_mulai', 'jam_selesai', 'ruang_kelas',
        'schedule_type', 'status', 'effective_date', 'end_date',
        'published_by', 'published_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'effective_date' => 'date',
            'end_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function attendanceTeaching()
    {
        return $this->hasMany(AttendanceTeaching::class);
    }

    public function workloadAllocation()
    {
        return $this->belongsTo(TeacherWorkloadAllocation::class);
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function publisher()
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    // ── Scopes ──

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('status', 'published');
    }

    public function scopeForDay($query, $day)
    {
        return $query->where('hari', $day);
    }

    // ── Helpers ──

    public function getScheduleTypeLabel(): string
    {
        $labels = [
            'regular' => 'Reguler',
            'p5' => 'P5',
            'pkl_supervision' => 'Pembimbingan PKL',
            'block' => 'Block Schedule',
            'extracurricular' => 'Ekstrakurikuler',
        ];

        return $labels[$this->schedule_type] ?? $this->schedule_type;
    }

    public function getStatusLabel(): string
    {
        $labels = [
            'draft' => 'Draft',
            'published' => 'Dipublikasi',
            'archived' => 'Diarsipkan',
        ];

        return $labels[$this->status] ?? $this->status;
    }
}
