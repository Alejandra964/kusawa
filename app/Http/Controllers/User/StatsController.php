<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Forklift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\TcDeviceService;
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

    public function countChecklists()
    {
        $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->withCount('daily_observed', 'daily_no_comments')->get();
        // dd($forklift);
        $data['observed'] = 0;
        $data['no_comments'] = 0;
        foreach ($forklift as $value) {
            if ($value->daily_observed_count > 0) {
                $data['observed']++;
            }
            if ($value->daily_no_comments_count > 0) {
                $data['no_comments']++;
            }
        }
        return $data;
    }

    public function distribution()
    {
        $columns = ['radiator_level', 'engine_oil', 'hydraulic_oil', 'brake_fluid', 'battery_electrolyte', 'fuel', 'Leaks', 'mast_chains', 'hydraulic_drive', 'hydraulic_hoses', 'mirrors', 'pedals', 'tires', 'forks', 'retro_horn', 'flasher_beacon'];

        $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('daily_observed')->get();
        // dd($forklift);
        $data= [];
        $i =0;
        foreach ($forklift as $value) {
            foreach ($value->daily_observed as  $val) {
                $data[$i]['observations'] = $val;
                $data[$i]['total_cases'] = 0;
                $data[$i]['cases'] = 0;
                foreach ($columns as $column) {
                    $data[$i]['total_cases']++;
                    if ($val[$column] == "Bad") {
                        $data[$i]['cases']++;
                    }
                }
                $i++;
            }
        }
        return $data;
    }

    public function remark()
    {
        $columns = ['radiator_level', 'engine_oil', 'hydraulic_oil', 'brake_fluid', 'battery_electrolyte', 'fuel', 'leaks', 'mast_chains', 'hydraulic_drive', 'hydraulic_hoses', 'mirrors', 'pedals', 'tires', 'forks', 'retro_horn', 'flasher_beacon'];

        $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('daily_observed')->get();
        // dd($forklift);
        $data = [];
        // $data['cases'] = 0;
        // $data['total_cases'] = 0;
        foreach ($forklift as $value) {
            foreach ($value->daily_observed as  $val) {
                // $data['observations']++;
                foreach ($columns as $column) {
                    // $data['total_cases']++;
                    if (!isset($data[$column])) {
                        $data[$column] = 0;
                    }
                    if ($val[$column] == "Bad") {
                        $data[$column]++;
                    }
                }
            }
        }
        return $data;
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

    
    public function status(Request $request){
        $forklifts = Forklift::where('company_id',Auth::user()->company_id)->with('device')->get();
        $status['no_data'] = 0;
        $status['maintenance'] = 0;
        $status['transit'] = 0;
        $device_ids = [];
        foreach($forklifts as $value){
            if($value->status == 'Transit'){
                $status['transit']++;
            }elseif($value->status == 'Maintenance'){
                $status['maintenance']++;
            }elseif($value->device == null){
                $status['no_data']++;
            }else{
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
    public function nextCorrectiveHours()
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
        $currentDateTime = date('Y-m-d H:i:s');

        $maintenances = DB::table('maintenances AS m1')
            ->select('m1.odometer')
            ->where('m1.type', "Distance")
            // ->where('m1.maintenance_at', '>', $currentDateTime)
            ->where('m1.preventive', 0)
            ->get();



        return $maintenances;
    }
    public function alarms()
    {

        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('device')->get();
        $device_ids = '';
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                // array_push($device_ids,$value->device->tc_device_id);  
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }

        $data = $this->TcDeviceService->maintenanceAlarmsCount(substr($device_ids, 0, -1));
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
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->with('last_no_comments')->get();
        return $forklift;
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

    public function geofence()
    {
        $now = date('Y-m-d', strtotime('now'));

        $results =  DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.*')
            ->where('tc_events.eventtime', '>', $now)
            ->where('tc_events.type', 'driverChanged')
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        return $results;
    }

    public function impacts()
    {
        $now = date('Y-m-d', strtotime('now'));

        $results =  DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.*')
            ->where('tc_events.eventtime', '>', $now)
            ->where('tc_events.type', 'ignitionOn')
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        return $results;
    }
}
