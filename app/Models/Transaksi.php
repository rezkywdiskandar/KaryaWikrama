<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'tr_Transaksi';

    protected $fillable = [
        'kode_transaksi',
        'tipe_order',
        'order_id',
        'custom_order_id',
        'tipe_pembayaran',
        'payment_type',
        'status_pembayaran',
        'total_bayar',
        'snap_token',
        'bukti_pembayaran',
        'midtrans_response',
        'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'total_bayar' => 'decimal:2',
            'midtrans_response' => 'array',
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function customOrder(): BelongsTo
    {
        return $this->belongsTo(CustomOrder::class, 'custom_order_id');
    }
}
