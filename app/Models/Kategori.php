<?php

namespace App\Models;

use app\Models\Aspirasi;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $fillable = ['ket_kategori', 'nama'];

    public function aspirasis()
    {
        return $this->hasMany(Aspirasi::class);
    }
}
