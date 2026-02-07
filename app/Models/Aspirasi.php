<?php

namespace App\Models;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aspirasi extends Model
{
    protected $fillable = [
        'user_id',
        'kategori_id',
        'lokasi',
        'ket',
        'status',
        'feedback',
    ];

    // relasi ke user
    public function user()
        {
            return $this->belongsTo(User::class);
        }

    // relasi ke kategori
    public function kategori()
        {
            return $this->belongsTo(Kategori::class);
        }

}
