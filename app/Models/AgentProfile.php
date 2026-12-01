<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Relations\HasMany;

class AgentProfile extends Model
{
    protected $fillable = [
        'user_id', 'district', 'nid_masked', 'vehicle',
        'skills', 'rating', 'jobs_done', 'earnings',
        'kyc_nid', 'kyc_selfie', 'kyc_references', 'kyc_training',
        'status', 'rejection_reason', 'is_online',
    ];

    protected $casts = [
        'skills' => 'array',
        'rating' => 'decimal:2',
        'jobs_done' => 'integer',
        'earnings' => 'integer',
        'kyc_nid' => 'boolean',
        'kyc_selfie' => 'boolean',
        'kyc_references' => 'boolean',
        'kyc_training' => 'boolean',
        'is_online' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // সহায়ক মেথড: KYC সম্পূর্ণ কি না
    public function isKycComplete(): bool
    {
        return $this->kyc_nid && $this->kyc_selfie
            && $this->kyc_references && $this->kyc_training;
    }
    

public function works(): HasMany
{
    return $this->hasMany(Work::class, 'agent_id');
}
}