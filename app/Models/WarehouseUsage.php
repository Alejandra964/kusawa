<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseUsage extends Model
{
    use HasFactory;

    // make a relation with warehouse
    public function warehouse()
    {

        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function events()
    {
        return $this->hasMany(Event::class, 'warehouse_id', 'warehouse_id');
    }
}
