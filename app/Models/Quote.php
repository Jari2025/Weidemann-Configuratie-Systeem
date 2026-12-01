<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'customer_id',
        'machine_id',
        'machine_price',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'machine_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function options()
    {
        return $this->belongsToMany(Option::class, 'quote_option')
            ->withPivot('unit_price');
    }
}