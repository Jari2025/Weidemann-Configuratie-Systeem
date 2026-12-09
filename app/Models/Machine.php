<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Symfony\Component\Console\Attribute\Option;

class Machine extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'article_number',
        'model_name',
        'base_price',
        'image_path',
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
            ->withPivot('is_standard');
    }

    public function quoteMachines(): HasMany
    {
        return $this->hasMany(QuoteMachine::class);
    }

    public function priceHistories(): MorphMany
    {
        return $this->morphMany(PriceHistory::class, 'priceable');
    }
}