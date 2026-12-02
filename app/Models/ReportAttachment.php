<?php

namespace App\Models;

use App\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAttachment extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'report_id',
        'uploaded_by_user_id',
        'file_path',
        'mime_type',
        'file_size',
        'type',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'report_id' => 'integer',
            'uploaded_by_user_id' => 'integer',
            'file_size' => 'integer',
            'type' => AttachmentType::class,
            'created_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }
}
