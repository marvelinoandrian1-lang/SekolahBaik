<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    public $timestamps = false;

    protected $fillable = ['pembimbing_user_id', 'name'];

    protected function casts(): array
    {
        return [
            'pembimbing_user_id' => 'integer',
        ];
    }

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembimbing_user_id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
