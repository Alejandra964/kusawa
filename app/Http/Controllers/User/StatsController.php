<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\TcDeviceService;
use DateTime;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }


    public function checklists()
    {
        return view('user.stats.checklists');
    }

    public function countChecklists($from, $to)
    {
        // $forklift  = Forklift::where('device_id', '!=', null)->withCount('daily_observed', 'daily_no_comments')->get();
        // dd($from);

        $forklift  = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $data['observed']   = ForkliftInspection::whereIn('forklift_id', $forklift)->where(function ($query) use ($from, $to) {
            $query->whereNull('custom')
                ->whereDate('forklift_inspections.created_at', '>=', $from)
                ->whereDate('forklift_inspections.created_at', '<=', $to)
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
        })->count();

        $data['no_comments']   = ForkliftInspection::whereIn('forklift_id', $forklift)->where(function ($query) use ($from, $to) {
            $query->whereNull('custom')
                ->whereDate('forklift_inspections.created_at', '>=', $from)
                ->whereDate('forklift_inspections.created_at', '<=', $to)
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
        })->count();
        // dd($data['observed']);
        // $data['observed'] = 0;
        // $data['no_comments'] = 0;
        // foreach ($forklift as $value) {
        //     if ($value->daily_observed_count > 0) {
        //         $data['observed']++;
        //     }
        //     if ($value->daily_no_comments_count > 0) {
        //         $data['no_comments']++;
        //     }
        // }
        return $data;
    }


    public function distribution($from, $to)
    {
        $columns = ['radiator_level', 'engine_oil', 'hydraulic_oil', 'brake_fluid', 'battery_electrolyte', 'fuel', 'Leaks', 'mast_chains', 'hydraulic_drive', 'hydraulic_hoses', 'mirrors', 'pedals', 'tires', 'forks', 'retro_horn', 'flasher_beacon'];

        $forklift  = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
        // dd($forklift);

        $data = [];
        $data['observations']   = ForkliftInspection::whereIn('forklift_id', $forklift)->where(function ($query) use ($from, $to) {
            $query->whereNull('custom')
                ->whereDate('forklift_inspections.created_at', '>=', $from)
                ->whereDate('forklift_inspections.created_at', '<=', $to)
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
        })->get();
        $i = 0;
        $data['details'] = [];
        // foreach ($forklift as $value) {
        foreach ($data['observations'] as  $val) {
            $data['details'][$i]['total_cases'] = 0;
            $data['details'][$i]['cases'] = 0;
            foreach ($columns as $column) {
                $data['details'][$i]['total_cases']++;
                if ($val[$column] == "Bad") {
                    $data['details'][$i]['cases']++;
                }
            }
            $i++;
        }
        // }
        return $data;
    }

    public function remark($from, $to)
    {
        $columns = ['radiator_level', 'engine_oil', 'hydraulic_oil', 'brake_fluid', 'battery_electrolyte', 'fuel', 'leaks', 'mast_chains', 'hydraulic_drive', 'hydraulic_hoses', 'mirrors', 'pedals', 'tires', 'forks', 'retro_horn', 'flasher_beacon'];

        $data = [];

        $forklift  = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');


        $data['observations']   = ForkliftInspection::whereIn('forklift_id', $forklift)->where(function ($query) use ($from, $to) {
            $query->whereNull('custom')
                ->whereDate('forklift_inspections.created_at', '>=', $from)
                ->whereDate('forklift_inspections.created_at', '<=', $to)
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
        })->get();
        // dd($forklift);
        // $data['cases'] = 0;
        // $data['total_cases'] = 0;
        // foreach ($forklift as $value) {
        // dd($data);
        $response = [];
        // foreach ($columns as $column) {
        //     $response[$column] = 0;
        // }
        foreach ($data['observations'] as  &$val) {

            foreach ($columns as $column) {
                if (!isset($response[$column])) {
                    $response[$column] = 0;
                }
                if ($val[$column] == "Bad") {
                    $response[$column]++;
                }
            }
        }
        // }
        return $response;
    }
    public function control()
    {
        return view('user.stats.control');
    }
    // public function status(Request $request)
    // {
    //     $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', "Not Assigned")->where('device_id', '!=', null)->where('status', '!=', "Maintenance")->with('device')->get();
    //     // $transit = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Transit")->count();
    //     $maintenance = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Maintenance")->count();
    //     // $no_data = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', "Not Assigned")->orWhere('device_id',null)->where('status', '!=', "Maintenance")->count();
    //     $no_data = Forklift::where('company_id', Auth::user()->company_id)
    //         ->where('status', '!=', "Maintenance")
    //         ->where(function ($query) {
    //             $query->where('device_id', "Not assigned")
    //                 ->orWhere('device_id', null);
    //         })
    //         ->count();

    //     $device_ids = [];
    //     foreach ($forklift as $key => $value) {
    //         if ($value->device != null) {
    //             array_push($device_ids, $value->device->tc_device_id);
    //         }
    //     }
    //     $data = $this->TcDeviceService->deviceStatus($device_ids);
    //     $data['moving'] = $data['moving'];
    //     // unset($data['moving_off']);
    //     // $data['transit'] = $data['in_transit'];
    //     $data['maintenance'] = $maintenance;
    //     $data['no_data'] = $data['no_data'] + $no_data;
    //     // dd($data);
    //     return $data;
    // }


    public function status(Request $request)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
        $status['no_data'] = 0;
        $status['maintenance'] = 0;
        $status['transit'] = 0;
        $device_ids = [];
        foreach ($forklifts as $value) {
            if ($value->status == 'Transit') {
                $status['transit']++;
            } elseif ($value->status == 'Maintenance') {
                $status['maintenance']++;
            } elseif ($value->device == null) {
                $status['no_data']++;
            } else {
                array_push($device_ids, $value->device->tc_device_id);
            }
        }
        $data = $this->TcDeviceService->deviceStatus($device_ids);
        $status['no_data'] += $data['no_data'];
        $status['idle'] = $data['idle'];
        $status['moving'] = $data['moving'];
        $status['shutdown'] = $data['shutdown'] + $data['moving_engine_off'];

        // dd($status);
        return $status;
    }
    public function ignition(Request $request)
    {
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('status', '!=', "Maintenance")->with('device')->get();
        // $transit = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Transit")->count();
        $maintenance = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Maintenance")->with('device')->get();
        // $transit = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Transit")->with('device')->count();
        $device_ids = [];
        $maintenance_device_ids = [];
        foreach ($maintenance as $key => $value) {
            if ($value->device != null) {
                array_push($maintenance_device_ids, $value->device->tc_device_id);
            }
        }
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                array_push($device_ids, $value->device->tc_device_id);
            }
        }
        $data = $this->TcDeviceService->deviceStatus($device_ids);
        $data2 = $this->TcDeviceService->deviceStatus($maintenance_device_ids);

        // dd(($data));
        $response[0]['moving'] =  $data['moving'];
        $response[0]['idle'] = $data['idle'];
        $response[0]['maintenance_on'] = $data2['idle'] + $data2['moving'];
        $response[1]['stopped'] = $data['shutdown'];
        $response[1]['maintenance_off'] = $data2['shutdown'];
        $response[1]['moving_off'] = $data['moving_engine_off'] + $data2['moving_engine_off'];
        // dd($response);
        return $response;
    }


    public function eventsLocations($from, $to)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();
        $devices = [];
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                // $devices .= 'deviceId=' . $value->device->tc_device_id . "&";
                array_push($devices,$value->device->tc_device_id);
            }
        }

        $from = $from . 'T00:00:00Z';
        $to = $to . 'T23:59:59Z';
        return $this->TcDeviceService->eventsLocations($devices, $from, $to);
    }


    public function maintenance()
    {
        return view('user.stats.maintenance');
    }
    public function maintenanceCount()
    {
        $forklifts['all'] = Forklift::where('company_id', Auth::user()->company_id)->count();
        $forklifts['maintenance'] = Forklift::where('company_id', Auth::user()->company_id)->where('status', 'Maintenance')->with('closest_maintenance')->get();
        return $forklifts;
    }

    public function nextPreventiveHours()
    {
        $currentDateTime = date('Y-m-d H:i:s');

        $maintenances = DB::table('maintenances AS m1')
            ->select('m1.forklift_id', DB::raw('TIMESTAMPDIFF(HOUR, NOW(), m1.maintenance_at) AS remaining_hours'))
            ->where('m1.type', "Time")
            ->where('m1.maintenance_at', '>', $currentDateTime)
            ->where('m1.preventive', 1)
            ->get();



        return $maintenances;
    }
    public function nextGeneralHours()
    {
        $currentDateTime = date('Y-m-d H:i:s');

        $maintenances = DB::table('maintenances AS m1')
            ->select('m1.forklift_id', DB::raw('TIMESTAMPDIFF(HOUR, NOW(), m1.maintenance_at) AS remaining_hours'))
            ->where('m1.type', "Time")
            ->where('m1.maintenance_at', '>', $currentDateTime)
            ->where('m1.preventive', 0)
            ->get();



        return $maintenances;
    }
    public function odometerMaintenance()
    {
        $forklift = Forklift::where('company_id', Auth::user()->company_id)
            ->join('maintenances', 'forklifts.id', '=', 'maintenances.forklift_id')
            ->select('maintenances.*', 'forklifts.device_id')
            ->where('maintenances.status', 0)
            ->where('preventive', 0)
            ->get();


        $devices = [];
        foreach ($forklift as $value) {
            if (isset($value->device_id)) {
                array_push($devices, $value->device_id);
            }
        }

        $devices = Device::whereIn('id', $devices)->select('tc_device_id', 'id')->get();

        foreach ($forklift as &$value) {
            foreach ($devices as $val) {
                if ($val->id == $value->device_id) {
                    $value->tc_device_id = $val->tc_device_id;
                }
            }
        }
        $positions = $this->TcDeviceService->positions();
        $maintenance = [];
        foreach ($forklift as &$value) {
            foreach ($positions as $val) {
                if ($val->deviceId == $value->tc_device_id) {
                    $position_hours = isset($val->attributes->hours) ? round($val->attributes->hours / 3600000) : 0;
                    $value->position_engine_hours = $position_hours;

                    $odometer  = $value->hours - ($position_hours - ($value->engine_hours == null ? 0 :  $value->engine_hours));
                    array_push($maintenance, ["odometer" => $odometer]);
                }
            }
        }

        return $maintenance;
    }
    public function alarms($from, $to)
    {
        $from = $from . 'T00:00:00Z';
        $to = $to . 'T23:59:59Z';
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('device')->get();
        $device_ids = '';
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                // array_push($device_ids,$value->device->tc_device_id);  
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }

        $data = $this->TcDeviceService->maintenanceAlarmsCount(substr($device_ids, 0, -1), $from, $to);
        $response['temperature'] = 0;
        $response['oil'] = 0;
        $response['transmission'] = 0;
        foreach ($data as $item) {
            if ($item['temperature'] > 0) {
                $response['temperature']++;
            }
            if ($item['oil'] > 0) {
                $response['oil']++;
            }
            if ($item['transmission'] > 0) {
                $response['transmission']++;
            }
        }

        // dd($data);

        return $response;
    }
    public function accumulatedHours()
    {
        $brands = Forklift::where('company_id', Auth::user()->company_id)->pluck('make');
        return $brands;
    }
    public function productivity()
    {
        return view('user.stats.productivity');
    }
    public function utilization()
    {
        $data['maintenance'] = Forklift::where('company_id',Auth::user()->company_id)->where('status', 'Maintenance')->count();
        $data['fit'] = Forklift::where('company_id',Auth::user()->company_id)->where('status', '!=', 'Maintenance')->count();
        return $data;
    }
    public function inactivity($from, $to)
    {
        $startDate = new DateTime($from);
        $endDate = new DateTime($to);
        $interval = $startDate->diff($endDate);
        $interval = $interval->format('%a');

        // dd($interval);
        $forklift = Forklift::where('company_id',Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();
        // $data['maintenance'] = Forklift::where('status','Maintenance')->count();
        // $data['fit'] = Forklift::where('status','!=','Maintenance')->count();
        $device_ids = '';
        foreach ($forklift as $value) {
            if ($value->device != null) {
                // array_push($device_ids,$value->device->tc_device_id);
                $device_ids .= 'deviceId=' . $value->device->tc_device_id . "&";
            }
        }
        $from = $from . 'T00:00:00Z';
        $to = $to . 'T23:59:59Z';

        // dd($device_ids);
        $summary  = $this->TcDeviceService->summary(substr($device_ids, 0, -1), $from, $to);
        // dd($summary);
        $time = 0;

        if($summary != null){
            foreach ($summary as $value) {
                $time += ($value->engineHours / 3600000);
            }
            // dd($time);
            $data['total'] = ($interval * 8);
            $data['inactive'] = $data['total'] - $time;
        }else{
            $data['total'] = ($interval * 8);
            $data['inactive'] = $data['total'] ;
        }
        // dd($data);
        return $data;
    }
    public function grossUtilization($from, $to)
    {
        $startDate = new DateTime($from);
        $endDate = new DateTime($to);
        $interval = $startDate->diff($endDate);
        $interval = $interval->format('%a');

        // dd($interval);
        $forklift = Forklift::where('company_id',Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();
        // $data['maintenance'] = Forklift::where('status','Maintenance')->count();
        // $data['fit'] = Forklift::where('status','!=','Maintenance')->count();
        $device_ids = '';
        foreach ($forklift as $value) {
            if ($value->device != null) {
                // array_push($device_ids,$value->device->tc_device_id);
                $device_ids .= 'deviceId=' . $value->device->tc_device_id . "&";
            }
        }
        $from = $from . 'T00:00:00Z';
        $to = $to . 'T23:59:59Z';

        // dd($device_ids);
        $summary  = $this->TcDeviceService->summary(substr($device_ids, 0, -1), $from, $to);
        // dd($summary);
        $time = 0;

        if($summary != null){
            foreach ($summary as $value) {
                $time += ($value->engineHours / 3600000);
            }
            // dd($time);
            $data['engineHours'] = $time;
            $data['total'] = ($interval * 8);
        }else{
            $data['engineHours'] = 0;
            $data['total'] = ($interval * 8);

        }
        // dd($data);
        return $data;
    }
    public function security()
    {
        return view('user.stats.security');
    }
    public function operator()
    {
        $users['training'] = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
            ->where(function ($query) {
                $query->whereNull('training_expiry')
                    ->orWhere('training_expiry', '<=', now());
            })
            ->count();
        $users['id'] = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
            ->where(function ($query) {
                $query->whereNull('id_expiry')
                    ->orWhere('id_expiry', '<=', now());
            })
            ->count();
        $users['license'] = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
            ->where(function ($query) {
                $query->whereNull('license_expiry')
                    ->orWhere('license_expiry', '<=', now());
            })
            ->count();
        $users['total'] = User::where('type', 'Forklift Operator')->count();

        return $users;
    }

    public function geofence($from, $to)
    {

        $from = $from . 'T00:00:00Z';
        $to = $to . 'T23:59:59Z';
        $devices = [];
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                $devices[] = $value->device->tc_device_id;
            }
        }
        // dd($devices);
        $results =  DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.*')
            ->whereDate('tc_events.eventtime', '>=', $from)
            ->whereDate('tc_events.eventtime', '<=', $to)
            ->whereIn('tc_events.deviceid', $devices)
            ->whereIn('tc_events.type', ['geofenceEnter', 'geofenceExit'])
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        return $results;
    }

    public function impacts($from, $to)
    {

        $from = $from . 'T00:00:00Z';
        $to = $to . 'T23:59:59Z';
        $devices = [];
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                $devices[] = $value->device->tc_device_id;
            }
        }
        $results =  DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.*')
            ->whereDate('tc_events.eventtime', '>=', $from)
            ->whereDate('tc_events.eventtime', '<=', $to)
            ->whereIn('tc_events.deviceid', $devices)
            ->where('tc_events.type', 'impacts')
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        return $results;
    }

    
    public function scoring()
    {
        return view('user.stats.scoring');
    }

    public function forklift_scoring(Request $request)
    {

        if (isset($request->from)) {
            $from = $request->from . 'T00:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T00:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $forklift  = Forklift::where('company_id', Auth::user()->company_id)
            // ->where('device_id', '!=', null)
            // ->where('device_id', '!=', 'Not assigned')
            ->withCount(['corrective' => function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [$from, $to]);
            }])
            ->with('device', 'company', 'warehouse')->withCount('expired_general', 'expired_preventive')->get();
        // dd($forklift);


        $data['optimum'] = 0;
        $data['medium'] = 0;
        $data['defficient'] = 0;
        $data['list'] = [];

        $total = 0;

        foreach ($forklift as $value) {
            $gas = 0;
            $ability = 0;
            if ($value->gas_certificate_expiry != null && $value->gas_certificate_expiry < date('Y-m-d', strtotime('now'))) {
                $gas = 1;
            }
            if ($value->ability_certificate_expiry != null && $value->ability_certificate_expiry < date('Y-m-d', strtotime('now'))) {
                $ability = 1;
            }
            $score = $value->expired_general_count + $value->expired_preventive_count + $value->corrective_count + $gas + $ability;

            if ($score == 0) {
                $data['optimum']++;
            } elseif ($score < 3) {
                $data['medium']++;
            } else {
                $data['defficient']++;
            }
            $data['list'][] = ['id' => $value->reg_no, "score" => $score];

            $total += $score;
        }
        $data['avg'] = number_format(($total / count($forklift)), 1);
        return $data;
    }
    public function operator_scoring(Request $request)
    {

        $operator  = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator")->with('company', 'forklift.device')->get();
        // dd($operator);
        $device_ids = '';
        $response = [];
        foreach ($operator as $value) {
            if (isset($value->forklift->device)) {
                $device_ids .= "deviceId=" . $value->forklift->device->tc_device_id . "&";
            }
            array_push($response, $value);
        }
        $device_ids = substr($device_ids, 0, -1);
        if (isset($request->from)) {
            $from = $request->from . 'T00:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T00:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $data =  $this->TcDeviceService->alarms($device_ids, $from, $to);

        foreach ($response as $key => $value) {
            $response[$key]->braking  = 0;
            $response[$key]->impacts  = 0;
            $response[$key]->accelerations  = 0;
            foreach ($data as $val) {
                if (isset($value->forklift->device) && $value->forklift->device->tc_device_id == $val['deviceId']) {
                    $response[$key]->braking  = $val['hardBreaking'];
                    $response[$key]->impacts  = $val['impacts'];
                    $response[$key]->accelerations  = $val['harshAcceleration'];
                    // dd($response);
                } else {
                }
            }
        }


        $data = [];
        $data['response'] = $response;
        $data['optimum'] = 0;
        $data['medium'] = 0;
        $data['defficient'] = 0;
        $data['total'] = 0;

        $total = 0;

        // dd($response);
        foreach ($response as $value) {
            $score = $value->accelerations + $value->braking + $value->impacts;
            if ($score == 0) {
                $data['optimum']++;
            } elseif ($score < 3) {
                $data['medium']++;
            } else {
                $data['defficient']++;
            }
            $total += $score;
        }
        // dd($response);  
        // $from = explode("T", $from)[0];
        // $to = explode("T", $to)[0];


        // $data['response'] = $response;
        // $data['operator'] = $operator;
        // dd($data);
        return $data;
    }

    public function documents()
    {
        return view('user.stats.documents');
    }

    public function forklift_documents()
    {
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('forklifts.id', '>', 0)->get();

        // dd($forklift[1]->ability_certificate_expiry);
        // dd(explode(' ',$forklift[1]->ability_certificate_expiry));

        $data = [];
        $data['response'] = [];
        $data['expired'] = 0;
        $data['valid'] = 0;

        // dd($response);
        foreach ($forklift as &$value) {

            if ($value->ability_certificate_expiry == null || $value->gas_certificate_expiry == null || now()->format('Y-m-d') > explode(' ', $value->ability_certificate_expiry)[0] || now()->format('Y-m-d') > explode(' ', $value->gas_certificate_expiry)[0]) {
                $data['expired']++;
            }else{
                $data['valid']++;
            }



            if ($value->ability_certificate_expiry == null || now()->format('Y-m-d') > explode(' ', $value->ability_certificate_expiry)[0]) {
                $value->ability_certificate_expiry = __("messages.expired");
            }else{
                $value->ability_certificate_expiry = __("messages.valid");
            }
            
            if($value->gas_certificate_expiry == null || now()->format('Y-m-d') > explode(' ', $value->gas_certificate_expiry)[0]){
                $value->gas_certificate_expiry = __("messages.expired");
            }else{
                $value->gas_certificate_expiry = __("messages.valid");
            }

         
            $data['response'][] = $value;
        }

        return $data;
    }

    public function operator_documents()
    {
        $operators = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->get();

        // dd($forklift[1]->ability_certificate_expiry);
        // dd(explode(' ',$forklift[1]->ability_certificate_expiry));

        // dd($operators);
        $data = [];
        $data['response'] = [];
        $data['expired'] = 0;
        $data['valid'] = 0;

        // dd($response);
        foreach ($operators as &$value) {

            
            if ($value->id_expiry == null || $value->license_expiry == null || now()->format('Y-m-d') > explode(' ', $value->id_expiry)[0] || now()->format('Y-m-d') > explode(' ', $value->license_expiry)[0] || $value->training_expiry == null || now()->format('Y-m-d') > explode(' ', $value->training_expiry)[0]) {
                $data['expired']++;
            }else{
                $data['valid']++;
            }

            if ($value->id_expiry == null || now()->format('Y-m-d') > explode(' ', $value->id_expiry)[0]) {
                $value->id_expiry = __("messages.expired");
            }else{
                $value->id_expiry = __("messages.valid");
            }
            
            if($value->license_expiry == null || now()->format('Y-m-d') > explode(' ', $value->license_expiry)[0]){
                $value->license_expiry = __("messages.expired");
            }else{
                $value->license_expiry = __("messages.valid");
            }

            if($value->training_expiry == null || now()->format('Y-m-d') > explode(' ', $value->training_expiry)[0]){
                $value->training_expiry = __("messages.expired");
            }else{
                $value->training_expiry = __("messages.valid");
            }


            $data['response'][] = $value;
        }

        return $data;
    }

}
