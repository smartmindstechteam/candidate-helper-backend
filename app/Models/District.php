<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id', 'name', 'latitude', 'longitude', 'boundary'
    ];

    protected $casts = [
        'boundary' => 'array', // GeoJSON boundary as array
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function pollingStations()
    {
        return $this->hasMany(PollingStation::class);
    }
}
