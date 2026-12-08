<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataJurusan extends Model
{
    use HasFactory;

    protected $table = 'ms_DataJurusan';

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi',
        'logo',
    ];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'jurusan_id');
    }
}
