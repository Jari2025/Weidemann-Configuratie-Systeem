<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function options()
    {
        return $this->belongsToMany(Option::class, 'machine_option')
            ->withPivot('is_standard');
    }

    public function attachments()
    {
        return $this->belongsToMany(Option::class, 'machine_option')
            ->where('options.is_attachment', true)
            ->withPivot('is_standard');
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
}