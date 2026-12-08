<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'package_id',
        'travel_date',
        'quantity',
        'total_price',
        'status',
        'payment_status',
        'payment_proof',
        'payment_method',
        'paid_at',
        'confirmed_by',
        'confirmed_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'travel_date' => 'date',
    ];

    public const PAYMENT_STATUSES = ['pending', 'awaiting_confirmation', 'paid', 'rejected'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
