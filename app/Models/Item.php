<?php

namespace App\Models;

use App\Enums\ItemCondition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'room_id',
        'category_id',
        'inventory_code',
        'name',
        'brand',
        'model',
        'specification',
        'serial_number',
        'received_date',
        'purchase_price',
        'condition',
        'photo_url',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'room_id' => 'integer',
            'category_id' => 'integer',
            'received_date' => 'date',
            'purchase_price' => 'decimal:2',
            'condition' => ItemCondition::class,
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
