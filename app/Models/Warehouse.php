<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'geofence_id',
        "geofence",
        'company_id'
    ];

    public function company()
    {
        return $this->hasOne("App\Models\Company", "id", "company_id");
    }
}
