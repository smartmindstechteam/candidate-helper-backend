<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperatorEmergencyContact extends Model
{
    use HasFactory;

    protected $fillable = ['operator_id', 'name', 'relationship', 'phone'];

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}
