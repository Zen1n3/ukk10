<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'nisn',
        'kategori_id',
        'lokasi',
        'keterangan',
        'bukti_foto',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class,'nisn','nisn');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class);
    }
}
