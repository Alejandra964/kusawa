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


}
