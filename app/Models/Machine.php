<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Machine extends Model
{
    protected $fillable = [
        'article_number',
        'model_name',
        'base_price',
        'image_path',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
        ];
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'machine_option')
            ->withPivot(['is_standard', 'price']);
    }

    public function optionRules(): HasMany
    {
        return $this->hasMany(OptionRule::class);
    }

    public function priceHistories(): MorphMany
    {
        return $this->morphMany(PriceHistory::class, 'priceable');
    }

    public function quotes(): BelongsToMany
    {
        return $this->belongsToMany(Quote::class, 'quote_machine')
            ->withPivot(['unit_price', 'quantity']);
    }
}