<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'external_id', 'nis', 'nisn', 'nik', 'no_kk', 'no_akta_lahir',
        'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'agama', 'golongan_darah', 'tinggi_badan', 'berat_badan', 'anak_ke', 'jumlah_saudara',
        'alamat', 'rt', 'rw', 'dusun', 'kelurahan', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
        'no_hp', 'email', 'moda_transportasi', 'berkebutuhan_khusus', 'jenis_kebutuhan_khusus',
        // Pendidikan
        'class_id', 'status', 'tahun_masuk', 'jenis_pendaftaran', 'tanggal_masuk_sekolah',
        'sekolah_asal', 'no_skhun', 'no_ijazah', 'no_peserta_ujian',
        'penerima_kip', 'no_kip', 'penerima_kps', 'no_kps',
        // Orang Tua
        'nama_ayah', 'nik_ayah', 'tempat_lahir_ayah', 'tanggal_lahir_ayah',
        'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'no_hp_ayah',
        'nama_ibu', 'nik_ibu', 'tempat_lahir_ibu', 'tanggal_lahir_ibu',
        'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'no_hp_ibu',
        'nama_wali', 'nik_wali', 'pekerjaan_wali', 'penghasilan_wali', 'no_hp_wali',
        'alamat_ortu', 'no_hp_ortu',
        // Pesantren & Diniyah
        'is_santri', 'nama_asrama', 'nomor_kamar',
        'id_kelas_formal', 'id_kelas_pondok',
        'tingkat_diniyah', 'id_kelas_diniyah', 'kelas_diniyah',
        'foto', 'last_synced_at', 'sync_status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_lahir_ayah' => 'date',
            'tanggal_lahir_ibu' => 'date',
            'tanggal_masuk_sekolah' => 'date',
            'last_synced_at' => 'datetime',
            'berkebutuhan_khusus' => 'boolean',
            'penerima_kip' => 'boolean',
            'penerima_kps' => 'boolean',
            'is_santri' => 'boolean',
        ];
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function scores()
    {
        return $this->hasMany(StudentScore::class);
    }

    public function counselingRecords()
    {
        return $this->hasMany(CounselingRecord::class);
    }

    public function violations()
    {
        return $this->hasMany(StudentViolation::class);
    }

    public function achievements()
    {
        return $this->hasMany(StudentAchievement::class);
    }

    public function attendances()
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function homeroomNotes()
    {
        return $this->hasMany(HomeroomNote::class);
    }

    public function letters()
    {
        return $this->hasMany(Letter::class);
    }
}
