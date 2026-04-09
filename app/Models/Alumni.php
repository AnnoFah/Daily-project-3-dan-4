<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'nama_lulusan',
        'nim',
        'tahun_masuk',
        'tanggal_lulus',
        'fakultas',
        'program_studi'
    ];

    /**
     * Relasi ke data pelacakan alumni (Tracer Study)
     * Menghubungkan 8 data tambahan (Sosmed, Karir, dll) berdasarkan NIM.
     */
    public function detail()
    {
        return $this->hasOne(AlumniDetail::class, 'nim', 'nim');
    }
}
