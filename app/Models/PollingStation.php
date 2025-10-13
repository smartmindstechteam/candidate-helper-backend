<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollingStation extends Model
{
    use HasFactory;

    protected $fillable = [
        'district_id', 'name', 'latitude', 'longitude'
    ];

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
