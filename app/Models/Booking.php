<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'transaction_id',
        'bundle_id',
        'name',
        'date',
        'slots_count',
        'discount_amount',
        'custom_price',
        'outcome',
        'phone',
        'notes',
        'status',
    ];

    protected $casts = [
        'slots_count' => 'integer',
        'discount_amount' => 'double',
        'custom_price' => 'double',
        'outcome' => 'double',
        'date' => 'date',
    ];

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(TourBundle::class, 'bundle_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function getEffectivePriceAttribute(): float
    {
        if (!is_null($this->custom_price)) {
            return (float) $this->custom_price;
        }

        if ($this->transaction && $this->transaction->nominal) {
            return (float) $this->transaction->nominal;
        }

        if ($this->bundle) {
            $slots = $this->slots_count ?: 1;
            return (float) ($this->bundle->price * $slots) - ($this->discount_amount ?: 0);
        }

        return 0.0;
    }

    public function getProfitAttribute(): float
    {
        return (float) $this->effective_price - (float) ($this->outcome ?: 0);
    }
}
