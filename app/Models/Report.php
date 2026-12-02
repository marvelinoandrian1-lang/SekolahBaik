<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    protected function code(): Attribute
    {
        return Attribute::get(
            fn (): string => sprintf('PG-%s-%03d', $this->created_at->format('Y'), $this->id),
        );
    }

    protected $fillable = [
        'reporter_user_id',
        'category_id',
        'room_id',
        'item_id',
        'title',
        'description',
        'status',
    ];

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return $query;
        }

        if ($user->isSiswa()) {
            return $query->where('reporter_user_id', $user->getKey());
        }

        if ($user->isGuru()) {
            return $query->where(function (Builder $query) use ($user): void {
                $query->where('reporter_user_id', $user->getKey())
                    ->orWhereHas('room', function (Builder $roomQuery) use ($user): void {
                        $roomQuery->where('pj_user_id', $user->getKey())
                            ->orWhereHas('rayon', function (Builder $rayonQuery) use ($user): void {
                                $rayonQuery->where('pembimbing_user_id', $user->getKey());
                            });
                    });
            });
        }

        return $query->whereKey([]);
    }

    protected function casts(): array
    {
        return [
            'reporter_user_id' => 'integer',
            'category_id' => 'integer',
            'room_id' => 'integer',
            'item_id' => 'integer',
            'status' => ReportStatus::class,
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ReportAssignment::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(ReportAssignment::class)->where('is_active', true);
    }
}
