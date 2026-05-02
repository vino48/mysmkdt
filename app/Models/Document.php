<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'judul', 'file_path', 'file_name', 'mime_type', 'file_size',
        'folder_id', 'kategori', 'tags', 'deskripsi', 'visibility',
        'uploaded_by', 'student_id',
    ];

    public function folder() { return $this->belongsTo(DocumentFolder::class, 'folder_id'); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function student() { return $this->belongsTo(Student::class); }
}
