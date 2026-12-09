<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OptionRule extends Model
{
    protected $fillable = [
        'machine_id',
        'trigger_option_id',
        'target_option_id',
        'rule_type',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function triggerOption(): BelongsTo
    {
        return $this->belongsTo(Option::class, 'trigger_option_id');
    }

    public function targetOption(): BelongsTo
    {
        return $this->belongsTo(Option::class, 'target_option_id');
    }
}