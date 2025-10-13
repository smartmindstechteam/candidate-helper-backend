<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperatorFund extends Model
{
    use HasFactory;

    protected $fillable = ['operator_id', 'amount', 'category', 'source', 'description'];

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}
