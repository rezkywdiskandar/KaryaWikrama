<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomOrder extends Model
{
    use HasFactory;

    protected $table = 'ms_CustomOrder';

    protected $fillable = [
        'client_id',
        'jurusan_id',
        'title',
        'tipe_layanan',
        'deskripsi_kebutuhan',
        'file_referensi',
        'harga',
        'tanggal_pesanan',
        'deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'tanggal_pesanan' => 'datetime',
            'deadline' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(DataJurusan::class, 'jurusan_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(StatusOrder::class, 'custom_order_id');
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class, 'custom_order_id');
    }
}
