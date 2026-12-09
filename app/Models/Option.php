<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Option extends Model
{
    protected $fillable = [
        'article_number',
        'is_attachment',
        'category',
        'name',
        'price',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'is_attachment' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function machines(): BelongsToMany
    {
        return $this->belongsToMany(Machine::class, 'machine_option')
            ->withPivot(['is_standard', 'price']);
    }

    public function triggerRules(): HasMany
    {
        return $this->hasMany(OptionRule::class, 'trigger_option_id');
    }

    public function targetRules(): HasMany
    {
        return $this->hasMany(OptionRule::class, 'target_option_id');
    }

    public function priceHistories(): MorphMany
    {
        return $this->morphMany(PriceHistory::class, 'priceable');
    }

    public function quotes(): BelongsToMany
    {
        return $this->belongsToMany(Quote::class, 'quote_option')
            ->withPivot(['unit_price', 'quantity']);
    }
}