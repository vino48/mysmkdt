<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LetterNumberingFormat extends Model
{
    protected $fillable = [
        'kategori_surat', 'kode_klasifikasi', 'kode_surat',
        'format_nomor', 'contoh_nomor', 'counter_terakhir', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /**
     * Generate next nomor surat for this category
     */
    public function generateNomor(): string
    {
        $this->increment('counter_terakhir');

        $bulanRomawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $instansi = TuSetting::get('kode_instansi', 'SMK-DT');

        $nomor = str_replace(
            ['{no}', '{instansi}', '{kode}', '{kode_surat}', '{bulan}', '{tahun}'],
            [
                str_pad($this->counter_terakhir, 3, '0', STR_PAD_LEFT),
                $instansi,
                $this->kode_klasifikasi,
                $this->kode_surat,
                $bulanRomawi[now()->month],
                now()->year,
            ],
            $this->format_nomor
        );

        return $nomor;
    }
}
