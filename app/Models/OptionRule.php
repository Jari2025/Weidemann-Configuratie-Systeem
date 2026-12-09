<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OptionRule extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'option_id',
        'target_option_id',
        'rule_type',
    ];

    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class, 'option_id');
    }

    public function targetOption(): BelongsTo
    {
        return $this->belongsTo(Option::class, 'target_option_id');
    }
}