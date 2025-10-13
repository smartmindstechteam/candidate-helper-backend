<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OperatorTask extends Pivot
{
    use HasFactory;

    protected $table = 'operator_tasks';
    protected $fillable = ['operator_id', 'task_id', 'status'];
}
