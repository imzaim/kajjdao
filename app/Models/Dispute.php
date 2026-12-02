<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispute extends Model
{
    protected $fillable = [
        'work_id', 'reported_by', 'category', 'priority', 'status',
        'description', 'agent_response', 'resolution_note',
        'resolution_type', 'refund_amount', 'sla_deadline', 'resolved_at',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'sla_deadline'  => 'datetime',
        'resolved_at'   => 'datetime',
    ];

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    // SLA পার হয়েছে কি না
    public function isOverdue(): bool
    {
        return $this->status !== 'resolved'
            && $this->status !== 'rejected'
            && $this->sla_deadline
            && now()->gt($this->sla_deadline);
    }

    // SLA বাকি সময়
    public function slaRemaining(): string
    {
        if (!$this->sla_deadline) return '—';
        if ($this->isOverdue()) return '⚠ পার হয়েছে';
        return now()->diffForHumans($this->sla_deadline, ['syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]);
    }
}