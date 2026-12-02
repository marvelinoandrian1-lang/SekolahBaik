<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    public $timestamps = false;

    protected $fillable = ['building_id', 'rayon_id', 'pj_user_id', 'name', 'description'];

    protected function casts(): array
    {
        return [
            'building_id' => 'integer',
            'rayon_id' => 'integer',
            'pj_user_id' => 'integer',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function pj(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pj_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function penanggungJawab(): ?User
    {
        if ($this->rayon_id !== null) {
            return $this->rayon?->pembimbing;
        }

        return $this->pj;
    }
}
