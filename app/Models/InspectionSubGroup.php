<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionSubGroup extends Model
{
    use HasFactory;
     
    protected $fillable = ['name', 'inspection_group_id'];

    public function group()
    {
        return $this->belongsTo(InspectionGroup::class);
    }
}
