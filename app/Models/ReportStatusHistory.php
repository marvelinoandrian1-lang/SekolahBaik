<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'changed_by_user_id',
        'old_status',
        'new_status',
        'note',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'report_id' => 'integer',
            'changed_by_user_id' => 'integer',
            'old_status' => ReportStatus::class,
            'new_status' => ReportStatus::class,
            'changed_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
