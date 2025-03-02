<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperatorUsage extends Model
{
    use HasFactory;

    public function events()
    {
        return $this->hasMany(Event::class, 'operator_id', 'operator_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'operator_id');
    }
}
