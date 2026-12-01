<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function machines()
    {
        return $this->belongsToMany(Machine::class, 'machine_option')
            ->withPivot('is_standard');
    }

    public function quotes()
    {
        return $this->belongsToMany(Quote::class, 'quote_option')
            ->withPivot('unit_price');
    }

    public function priceHistories()
    {
        return $this->morphMany(PriceHistory::class, 'priceable')
            ->orderByDesc('valid_from')
            ->orderByDesc('id');
    }

    public function scopeAttachments($query)
    {
        return $query->where('is_attachment', true);
    }
}
