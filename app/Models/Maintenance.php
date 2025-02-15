<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    public function forklift()
    {
        return $this->belongsTo(Forklift::class);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'technician');
    }
}
