<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniDetail extends Model
{
    use HasFactory;

    protected $table = 'alumni_details';

    // Mendefinisikan 8 poin data agar bisa disimpan (Mass Assignment)
    protected $fillable = [
        'nim',
        'email',
        'no_hp',
        'linkedin',
        'instagram',
        'facebook',
        'tiktok',
        'tempat_kerja',
        'alamat_kerja',
        'posisi',
        'jenis_instansi', // PNS, Swasta, Wirausaha
        'sosmed_kerja'
    ];

    /**
     * Relasi balik ke data utama Alumni
     */
    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'nim', 'nim');
    }
}
