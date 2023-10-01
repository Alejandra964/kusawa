<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceParameter extends Model
{
    use HasFactory;

    public function forklift(){
        return $this->hasOne(Forklift::class,'id','forklift_id');
    }
}
