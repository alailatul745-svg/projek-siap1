<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Aspirasi;

class Siswa extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'kelas'
    ];

    //relasi ke user
    public function user()
        {
            return $this->belongsTo(User::class);
        }

    //relasi ke aspirasi
    public function aspirasi()
        {
           
        }
}
