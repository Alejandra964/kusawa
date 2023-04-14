<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Forklift extends Model
{
    use HasFactory, SoftDeletes;

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function inspections()
    {
        return $this->hasOne(ForkliftInspection::class);
    }

    public function total_inspections()
    {
        return $this->hasMany(ForkliftInspection::class);
    }

    public function observed_inspections()
    {
        return $this->hasMany(ForkliftInspection::class)->where('forks', '!=', null);
    }
    
}
