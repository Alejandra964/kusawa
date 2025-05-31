<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForkliftInspection extends Model
{
    use HasFactory;

    public function forklift()
    {
        return $this->belongsTo(Forklift::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function operatorUsage()
    {
        return $this->belongsTo(OperatorUsage::class, 'operator_id');
    }
    public function inspection()
    {
        return $this->hasMany(CustomInspectionQuestions::class, 'inspection_id');
    }
    public function bad()
    {
        return $this->inspection()->where('condition', 'Bad');
    }
    public function good()
    {
        return $this->inspection()->where('condition', 'Good');
    }
    public function group()
    {
        return $this->hasOne(InspectionGroup::class, 'id', 'group_id');
    }
    public function subgroup()
    {
        return $this->hasOne(InspectionSubGroup::class, 'id', 'sub_group_id');
    }
}
