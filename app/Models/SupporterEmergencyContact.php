<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupporterEmergencyContact extends Model
{
    use HasFactory;

    protected $fillable = ['supporter_id', 'name', 'relationship', 'phone'];

    public function supporter()
    {
        return $this->belongsTo(Supporter::class);
    }
}
