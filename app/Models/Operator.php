<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Operator extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'firstname', 'middlename', 'lastname', 'fourthname',
        'birthdate', 'gender', 'language', 'special_needs',
        'email', 'address', 'latitude', 'longitude',
        'role', 'status', 'created_by', 'updated_by'
    ];

    public function phones()
    {
        return $this->hasMany(OperatorPhone::class);
    }

    public function emergencyContacts()
    {
        return $this->hasMany(OperatorEmergencyContact::class);
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'operator_tasks')->withPivot('status');
    }

    public function supporters()
    {
        return $this->belongsToMany(Supporter::class, 'operator_supporters');
    }

    public function events()
    {
        return $this->belongsToMany(Event::class, 'operator_events')->withPivot('role');
    }

    public function activityLogs()
    {
        return $this->hasMany(OperatorActivityLog::class);
    }

    public function funds()
    {
        return $this->hasMany(OperatorFund::class);
    }
}
