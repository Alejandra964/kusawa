<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostQuery extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'operator_id');
    }

    public function forklift()
    {
        return $this->hasOne(Forklift::class, 'company_id', 'company_id');
    }
}
