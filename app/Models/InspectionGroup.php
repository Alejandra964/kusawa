<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionGroup extends Model
{
    use HasFactory;

    protected $fillable = ['name','company_id','type'];

    public function subGroups()
    {
        return $this->hasMany(InspectionSubGroup::class);
    }
}
