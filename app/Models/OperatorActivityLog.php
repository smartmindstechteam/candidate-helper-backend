<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperatorActivityLog extends Model
{
    use HasFactory;

    protected $fillable = ['operator_id', 'entity_type', 'entity_id', 'action', 'description'];

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}
