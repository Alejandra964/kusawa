<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForkliftUsage extends Model
{
    use HasFactory;

    protected $casts = [
        'operator_ids' => 'array',
        'warehouse_ids' => 'array',
    ];

    public function forklift()
    {
        return $this->belongsTo(Forklift::class, 'forklift_id');
    }

    public function operators()
    {
        return $this->belongsToMany(User::class, 'users', 'id', 'id')
            ->whereIn('id', $this->operator_ids);
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'warehouses', 'id', 'id')
            ->whereIn('id', $this->warehouse_ids);
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'forklift_id', 'forklift_id');
    }
}
