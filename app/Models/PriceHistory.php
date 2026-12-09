<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PriceHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'priceable_type',
        'priceable_id',
        'price',
        'valid_from',
        'valid_to',
        'is_manual',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'valid_from' => 'datetime',
            'valid_to' => 'datetime',
            'is_manual' => 'boolean',
        ];
    }

    public function priceable(): MorphTo
    {
        return $this->morphTo();
    }
}