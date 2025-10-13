<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OperatorEvent extends Pivot
{
    use HasFactory;

    protected $table = 'operator_events';
    protected $fillable = ['operator_id', 'event_id', 'role'];
}
