<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;


class Forklift extends Model
{
    use HasFactory, SoftDeletes;

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function operator()
    {

        
        // print_r($operatorIds);
        // dd(User::whereIn('id', $operatorIds)->get());
        // $operatorIds = array_filter(explode(',', $this->operator_id));
        // return User::whereIn('id', $operatorIds)->get();
        $operatorIds = array_filter(explode(',', $this->operator_id));
        return $operatorIds;
        return $this->hasMany(User::class, 'id', 'operator_id')->whereIn('id', $operatorIds);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function daily_checklist()
    {
        return $this->hasOne(ForkliftInspection::class)->where('custom', null)->where('created_at', '>=', date('Y-m-d', strtotime('now')));
    }

    public function inspections()
    {
        return $this->hasOne(ForkliftInspection::class);
    }

    public function total_inspections()
    {
        return $this->hasMany(ForkliftInspection::class);
    }

    public function observed_inspections()
    {
        return $this->hasMany(ForkliftInspection::class, 'forklift_id')
            ->where(function ($query) {
                $query->where('radiator_level', 'Bad')
                    ->orWhere('engine_oil', 'Bad')
                    ->orWhere('hydraulic_oil', 'Bad')
                    ->orWhere('brake_fluid', 'Bad')
                    ->orWhere('battery_electrolyte', 'Bad')
                    ->orWhere('fuel', 'Bad')
                    ->orWhere('Leaks', 'Bad')
                    ->orWhere('mast_chains', 'Bad')
                    ->orWhere('hydraulic_drive', 'Bad')
                    ->orWhere('hydraulic_hoses', 'Bad')
                    ->orWhere('mirrors', 'Bad')
                    ->orWhere('pedals', 'Bad')
                    ->orWhere('tires', 'Bad')
                    ->orWhere('forks', 'Bad')
                    ->orWhere('retro_horn', 'Bad')
                    ->orWhere('flasher_beacon', 'Bad');
            })
            ->orWhere(function ($query) {
                $query->where('custom', 1)
                    ->whereIn('id', function ($subquery) {
                        $subquery->select('inspection_id')
                            ->from('custom_inspection_questions')
                            ->where('condition', 'Bad');
                    });
            });
    }

    public function not_observed_inspections()
    {
        return $this->hasMany(ForkliftInspection::class, 'forklift_id')
            ->where(function ($query) {
                $query->where('radiator_level', 'Good')
                    ->orWhere('engine_oil', 'Good')
                    ->orWhere('hydraulic_oil', 'Good')
                    ->orWhere('brake_fluid', 'Good')
                    ->orWhere('battery_electrolyte', 'Good')
                    ->orWhere('fuel', 'Good')
                    ->orWhere('Leaks', 'Good')
                    ->orWhere('mast_chains', 'Good')
                    ->orWhere('hydraulic_drive', 'Good')
                    ->orWhere('hydraulic_hoses', 'Good')
                    ->orWhere('mirrors', 'Good')
                    ->orWhere('pedals', 'Good')
                    ->orWhere('tires', 'Good')
                    ->orWhere('forks', 'Good')
                    ->orWhere('retro_horn', 'Good')
                    ->orWhere('flasher_beacon', 'Good');
            })
            ->orWhere(function ($query) {
                $query->where('custom', 1)
                    ->whereIn('id', function ($subquery) {
                        $subquery->select('inspection_id')
                            ->from('custom_inspection_questions')
                            ->where('condition', 'Good');
                    });
            });
    }

    public function preventive()
    {
        return $this->hasMany(Maintenance::class)->where('preventive', 1);
    }

    public function corrective()
    {
        return $this->hasMany(Maintenance::class)->where('preventive', 0);
    }
    public function latest_preventive()
    {
        return $this->preventive()->latest();
    }

    public function latest_corrective()
    {
        return $this->corrective()->latest();
    }

    public function pending_maintenance()
    {
        return $this->hasOne(Maintenance::class, 'forklift_id')
            ->where('preventive', 1)
            ->where('status', 0)
            ->where('type', 'Time')
            ->where('maintenance_at', '>=', now())
            ->latest('maintenance_at')
            ->limit(1);
    }
}
