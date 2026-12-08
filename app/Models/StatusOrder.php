<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusOrder extends Model
{
    use HasFactory;

    protected $table = 'ms_StatusOrder';

    protected $fillable = [
        'custom_order_id',
        'updated_by',
        'title',
        'hasil',
        'status',
        'catatan',
        'tanggal_update',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_update' => 'datetime',
        ];
    }

    public function customOrder(): BelongsTo
    {
        return $this->belongsTo(CustomOrder::class, 'custom_order_id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
