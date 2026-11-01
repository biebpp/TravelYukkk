<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TourBundle extends Model
{
    use HasFactory;

    protected $table = 'tour_bundles';
    protected $fillable = [
        'admin_id',
        'transportation_id',
        'name',
        'description',
        'price',
        'cost_per_slot',
        'slot',
        'discount_min_slots',
        'discount_rate',
        'rating',
    ];

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'bundle_pivots', 'bundle_id', 'destination_id')
            ->withTimestamps();
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function hasSpecialOffer(): bool
    {
        return !empty($this->discount_min_slots) && !empty($this->discount_rate) && $this->discount_rate > 0;
    }

    public function calculateDiscount(int $slots): float
    {
        if ($this->hasSpecialOffer() && $slots >= $this->discount_min_slots) {
            return ($this->price * $slots) * ($this->discount_rate / 100);
        }
        return 0.0;
    }

    public function calculateOutcome(int $slots): float
    {
        $minCost = $this->price * 0.5;
        $unitCost = $this->cost_per_slot ? max((float) $this->cost_per_slot, $minCost) : ($this->price * 0.6);
        return round($unitCost * $slots, 2);
    }

    public function calculateTotal(int $slots): float
    {
        return ($this->price * $slots) - $this->calculateDiscount($slots);
    }
}
