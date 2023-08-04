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
        $operatorIds = explode(',', $this->operator_id);

        // Remove any empty or null values from the array
        $operatorIds = array_filter($operatorIds);

        return User::whereIn('id', $operatorIds)->get();
    }


}
