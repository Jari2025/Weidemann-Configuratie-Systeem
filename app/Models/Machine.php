<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Machine extends Model
{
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
            ->withPivot('is_standard')
            ->orderByPivot('is_standard', 'asc')
            ->orderBy('name');
    }

    public function extraOptions()
    {
        return $this->belongsToMany(Option::class, 'machine_option')
            ->withPivot('is_standard')
            ->where('options.is_attachment', false);
    }

    public function attachments()
    {
        return $this->belongsToMany(Option::class, 'machine_option')
            ->withPivot('is_standard')
            ->where('options.is_attachment', true);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function priceHistories()
    {
        return $this->morphMany(PriceHistory::class, 'priceable')
            ->orderByDesc('valid_from')
            ->orderByDesc('id');
    }

    public function currentPriceHistory()
    {
        return $this->morphOne(PriceHistory::class, 'priceable')
            ->whereNull('valid_to')
            ->latestOfMany('valid_from');
    }

    protected static function booted(): void
    {
        static::created(function (Machine $machine) {
            $machine->priceHistories()->create([
                'price' => $machine->base_price,
                'valid_from' => now(),
                'valid_to' => null,
                'is_manual' => true,
            ]);
        });

        static::updated(function (Machine $machine) {
            if ($machine->wasChanged('base_price')) {
                $now = now();

                $machine->priceHistories()
                    ->whereNull('valid_to')
                    ->update(['valid_to' => $now]);

                $machine->priceHistories()->create([
                    'price' => $machine->base_price,
                    'valid_from' => $now,
                    'valid_to' => null,
                    'is_manual' => true,
                ]);
            }
        });
    }
}
