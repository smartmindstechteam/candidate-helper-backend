<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OperatorSupporter extends Pivot
{
    use HasFactory;

    protected $table = 'operator_supporters';
    protected $fillable = ['operator_id', 'supporter_id'];
}
