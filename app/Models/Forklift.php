<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;
class Forklift extends Model
{
    use HasFactory, SoftDeletes;

    public function parameter()
    {
        return $this->hasOne(MaintenanceParameter::class,'forklift_id','id');
    }
    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function operator()
    {
        $operatorIds = explode(',', $this->operator_id);

        // Remove any empty or null values from the array
        $operatorIds = array_filter($operatorIds);

        return User::whereIn('id', $operatorIds)->get();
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

    public function daily_observed()
    {
        return $this->hasMany(ForkliftInspection::class, 'forklift_id')
            ->where(function ($query) {
                $query->whereNull('custom')
                    ->whereDate('created_at', '>=', now()->format('Y-m-d'))
                    ->where(function ($innerQuery) {
                        $innerQuery->where('radiator_level', 'Bad')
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
                    });
            });
    }

    public function daily_no_comments()
    {
        return $this->hasMany(ForkliftInspection::class, 'forklift_id')
            ->where(function ($query) {
                $query->whereNull('custom')
                    ->whereDate('created_at', '>=', now()->format('Y-m-d'))
                    ->where(function ($innerQuery) {
                        $innerQuery->where('radiator_level', 'Good')
                            ->where('engine_oil', 'Good')
                            ->where('hydraulic_oil', 'Good')
                            ->where('brake_fluid', 'Good')
                            ->where('battery_electrolyte', 'Good')
                            ->where('fuel', 'Good')
                            ->where('Leaks', 'Good')
                            ->where('mast_chains', 'Good')
                            ->where('hydraulic_drive', 'Good')
                            ->where('hydraulic_hoses', 'Good')
                            ->where('mirrors', 'Good')
                            ->where('pedals', 'Good')
                            ->where('tires', 'Good')
                            ->where('forks', 'Good')
                            ->where('retro_horn', 'Good')
                            ->where('flasher_beacon', 'Good');
                    });
            });
    }

    public function last_no_comments()
    {
        return $this->hasMany(ForkliftInspection::class, 'forklift_id')
            ->whereNull('custom')
            ->where(function ($query) {
                $query->where('created_at', function ($subquery) {
                    $subquery->from('forklift_inspections')
                        ->selectRaw('MAX(created_at)')
                        ->whereColumn('forklift_id', 'forklift_inspections.forklift_id');
                })->where('radiator_level', 'Good')
                    ->where('engine_oil', 'Good')
                    ->where('hydraulic_oil', 'Good')
                    ->where('brake_fluid', 'Good')
                    ->where('battery_electrolyte', 'Good')
                    ->where('fuel', 'Good')
                    ->where('Leaks', 'Good')
                    ->where('mast_chains', 'Good')
                    ->where('hydraulic_drive', 'Good')
                    ->where('hydraulic_hoses', 'Good')
                    ->where('mirrors', 'Good')
                    ->where('pedals', 'Good')
                    ->where('tires', 'Good')
                    ->where('forks', 'Good')
                    ->where('retro_horn', 'Good')
                    ->where('flasher_beacon', 'Good');
            });
    }

    public function closest_maintenance()
    {
        return $this->hasOne(Maintenance::class, 'forklift_id')
            ->where('status', 0)
            ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, maintenance_at, NOW()))')
            ->orderBy('maintenance_at');
    }
    public function expired_corrective()
    {
        return $this->hasOne(Maintenance::class, 'forklift_id')
            ->where('preventive', 2)
            ->where('status', 0)
            ->whereDate('maintenance_at', '<', date('Y-m-d',strtotime('+ ' . $this->duration . ' days')));
            // ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, maintenance_at, NOW()))')
            // ->orderBy('maintenance_at');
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
            // ->where(function ($query) {
            //     $query->where('radiator_level', 'Bad')
            //         ->orWhere('engine_oil', 'Bad')
            //         ->orWhere('hydraulic_oil', 'Bad')
            //         ->orWhere('brake_fluid', 'Bad')
            //         ->orWhere('battery_electrolyte', 'Bad')
            //         ->orWhere('fuel', 'Bad')
            //         ->orWhere('Leaks', 'Bad')
            //         ->orWhere('mast_chains', 'Bad')
            //         ->orWhere('hydraulic_drive', 'Bad')
            //         ->orWhere('hydraulic_hoses', 'Bad')
            //         ->orWhere('mirrors', 'Bad')
            //         ->orWhere('pedals', 'Bad')
            //         ->orWhere('tires', 'Bad')
            //         ->orWhere('forks', 'Bad')
            //         ->orWhere('retro_horn', 'Bad')
            //         ->orWhere('flasher_beacon', 'Bad');
            // });
        ->where(function ($query) {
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
            // ->where(function ($query) {
            //     $query->where('radiator_level', 'Good')
            //         ->where('engine_oil', 'Good')
            //         ->where('hydraulic_oil', 'Good')
            //         ->where('brake_fluid', 'Good')
            //         ->where('battery_electrolyte', 'Good')
            //         ->where('fuel', 'Good')
            //         ->where('Leaks', 'Good')
            //         ->where('mast_chains', 'Good')
            //         ->where('hydraulic_drive', 'Good')
            //         ->where('hydraulic_hoses', 'Good')
            //         ->where('mirrors', 'Good')
            //         ->where('pedals', 'Good')
            //         ->where('tires', 'Good')
            //         ->where('forks', 'Good')
            //         ->where('retro_horn', 'Good')
            //         ->where('flasher_beacon', 'Good');
            // });
        ->where(function ($query) {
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
        return $this->hasMany(Maintenance::class)->where('preventive', 2);
    }

    public function general()
    {
        return $this->hasMany(Maintenance::class)->where('preventive', 0);
    }
    public function latest_preventive()
    {
        return $this->preventive()->latest();
    }

    public function latest_corrective()
    {
        return $this->corrective()->where('status',0);
    }

    public function expired_preventive()
    {
        return $this->preventive()->where('status',0)->where('maintenance_at','<',now()->format('Y-m-d H:i:s'));
    }

    public function expired_general()
    {
        return $this->general()->where('status',0)->where('maintenance_at','<',now()->format('Y-m-d H:i:s'));
    }

    public function pending_maintenance()
    {
        return $this->hasOne(Maintenance::class, 'forklift_id')
            ->where('preventive', 1)
            ->where('status', 0);
            // ->where('type', 'Time')
            // ->where('maintenance_at', '>=', now())
            // ->latest('created_at')
            // ->limit(1);
    }

    public function general_hours()
    {
        return $this->hasOne(Maintenance::class, 'forklift_id')
            ->where('preventive', 0)
            ->where('status', 0);
            // ->where('type', 'Time')
            // ->where('maintenance_at', '>=', now())
            // ->latest('created_at')
            // ->limit(1);
    }

    public function next_preventive()
    {
        return $this->hasOne(Maintenance::class, 'forklift_id')
        ->where('preventive', 1)
        ->where('status', 0)
        ->where('type', 'Time')
        ->where(function ($query) {
            $query->where('maintenance_at', '>=', now())
                ->orWhere(function ($query) {
                    $query->where('maintenance_at', '<', now())
                        ->whereNotExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from('maintenances')
                                ->whereColumn('forklift_id', '=', 'maintenances.forklift_id')
                                ->where('maintenance_at', '>', now())
                                ->where('preventive', 1);
                        });
                });
        })
        ->orderBy('maintenance_at', 'asc')
        ->orderBy('id', 'desc')
        ->limit(1);
    }
    public function next_general()
    {
        return $this->hasOne(Maintenance::class, 'forklift_id')
        ->where('preventive', 0)
        ->where('status', 0)
        ->where('type', 'Time')
        ->where(function ($query) {
            $query->where('maintenance_at', '>=', now())
                ->orWhere(function ($query) {
                    $query->where('maintenance_at', '<', now())
                        ->whereNotExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from('maintenances')
                                ->whereColumn('forklift_id', '=', 'maintenances.forklift_id')
                                ->where('maintenance_at', '>', now())
                                ->where('preventive', 0);
                        });
                });
        })
        ->orderBy('maintenance_at', 'asc')
        ->orderBy('id', 'desc')
        ->limit(1);
    }
}
