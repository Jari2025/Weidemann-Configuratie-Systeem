<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Option extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'article_number',
        'category',
        'is_attachment',
        'name',
        'price',
        'group',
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
            ->withPivot('is_standard');
    }

    public function rules(): HasMany
    {
        return $this->hasMany(OptionRule::class, 'option_id');
    }

    public function targetedByRules(): HasMany
    {
        return $this->hasMany(OptionRule::class, 'target_option_id');
    }

    public function priceHistories(): MorphMany
    {
        return $this->morphMany(PriceHistory::class, 'priceable');
    }
}
```[cite: 1]

3. adima (`QuoteMachine` ve `OptionRule`) gecelim mi?