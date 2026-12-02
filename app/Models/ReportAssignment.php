<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAssignment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'assigned_to_user_id',
        'assigned_by_user_id',
        'is_active',
        'assigned_at',
    ];

    protected function casts(): array
    {
        return [
            'report_id' => 'integer',
            'assigned_to_user_id' => 'integer',
            'assigned_by_user_id' => 'integer',
            'is_active' => 'boolean',
            'assigned_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_user_id');
    }
}
