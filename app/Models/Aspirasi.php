<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasi';

    protected $fillable = [
        'npsn',
        'input_aspirasi_id',
        'status',
        'kategori_id',
        'feedback'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class,'npsn','npsn');
    }

    public function inputAspirasi()
    {
        return $this->belongsTo(InputAspirasi::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
