<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkEvent extends Model
{
    protected $table = 'work_events';

    protected $fillable = [
        'work_id', 'event_type', 'description', 'photo_path',
    ];

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }
}