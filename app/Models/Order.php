<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $table = 'tr_Order';

    protected $fillable = [
        'client_id',
        'invoice_number',
        'total_harga',
        'order_status',
        'alamat_pengiriman',
        'no_hp_penerima',
        'catatan_pembeli',
        'tanggal_order',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'tanggal_order' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class, 'order_id');
    }
}
