<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentFolder extends Model
{
    protected $fillable = ['nama_folder', 'parent_id', 'deskripsi', 'visibility', 'created_by'];

    public function parent() { return $this->belongsTo(DocumentFolder::class, 'parent_id'); }
    public function children() { return $this->hasMany(DocumentFolder::class, 'parent_id'); }
    public function documents() { return $this->hasMany(Document::class, 'folder_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
