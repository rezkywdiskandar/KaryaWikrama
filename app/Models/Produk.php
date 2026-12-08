<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'ms_Produk';

    protected $fillable = [
        'user_id',
        'jurusan_id',
        'nama_produk',
        'deskripsi',
        'tipe_produk',
        'harga',
        'stok',
        'gambar',
        'file_produk',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(DataJurusan::class, 'jurusan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'produk_id');
    }
}
