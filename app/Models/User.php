<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Passport\HasApiTokens;  


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function userTypes(){
        return [
            "Admin",
            "Manager",
        ];
    }

    // public function forklift()
    // {
    //     return $this->hasOne(Forklift::class)->where(function ($query)  {
    //         $query->whereRaw('FIND_IN_SET(?, operator_id) > 0', [$this->id]);});
    //     return Forklift::whereRaw('FIND_IN_SET(?, operator_id) > 0', [$this->id])
    //         ->first();
    //     // return $this->hasOne(Forklift::class, 'operator_id')->whereRaw('FIND_IN_SET(?, forklifts.operator_id)', [$this->id]);
    //     return $this->hasOne(Forklift::class, 'operator_id');
    // }

    public function company()
    {
        return $this->hasOne("App\Models\Company", "id", "company_id");
    }
    public function shift()
    {
        return $this->hasOne("App\Models\Shift", "id", "shift_id");
    }

    public function warehouse()
    {
        return $this->hasOne("App\Models\Warehouse", "id", "warehouse_id");
    }    

    public function daily_inspection(){
        return $this->hasOne(ForkliftInspection::class,'operator_id','id')->where('created_at', '>=', now()->subDay()) ;
    }
}
