<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class QuoteMachine extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'quote_id',
        'machine_id',
        'machine_price',
    ];

    protected function casts(): array
    {
        return [
            'machine_price' => 'decimal:2',
        ];
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'quote_option')
            ->withPivot('unit_price');
    }
}