<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Quote extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function machines(): BelongsToMany
    {
        return $this->belongsToMany(Machine::class, 'quote_machine')
            ->withPivot(['unit_price', 'quantity']);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'quote_option')
            ->withPivot(['unit_price', 'quantity']);
    }
}