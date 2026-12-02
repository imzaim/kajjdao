<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Work extends Model
{
    protected $table = 'works'; // টেবিলের নাম স্পষ্ট করে দেওয়া হলো

    protected $fillable = [
        'customer_id', 'service_id', 'agent_id',
        'title', 'description', 'district', 'from_address', 'to_address',
        'is_inter_district', 'urgency',
        'service_charge', 'travel_charge', 'product_cost', 
        'payment_method', 'escrow_status',
        'status', 'stage_at', 'manual', 'rating', 'archived',
    ];

    protected $casts = [
        'is_inter_district' => 'boolean',
        'manual' => 'boolean',
        'archived' => 'boolean',
        'rating' => 'integer',
        'service_charge' => 'integer',
        'travel_charge' => 'integer',
        'product_cost' => 'integer',
        'stage_at' => 'datetime',
    ];

    // --- সম্পর্ক (Relationships) ---

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AgentProfile::class, 'agent_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(WorkEvent::class)->orderBy('created_at', 'desc');
    }

    // --- সহায়ক মেথড (প্রপোজালের স্বচ্ছ হিসাবের জন্য) ---

    public function getServiceTotal(): int
    {
        return $this->service_charge + $this->travel_charge;
    }

    public function getGrandTotal(): int
    {
        return $this->getServiceTotal() + $this->product_cost;
    }

public function disputes(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Dispute::class);
}
}