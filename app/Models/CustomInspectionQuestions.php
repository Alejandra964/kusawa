<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomInspectionQuestions extends Model
{
    use HasFactory;

    public function group()
    {
        return $this->hasOne(InspectionGroup::class,'id','group_id');
    }
    public function subgroup()
    {
        return $this->hasOne(InspectionSubGroup::class,'id','sub_group_id');
    }
}
