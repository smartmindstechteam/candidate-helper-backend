<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperatorPhone extends Model
{
    use HasFactory;

    protected $fillable = ['operator_id', 'phone'];

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}
