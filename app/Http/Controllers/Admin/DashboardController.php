<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\DashboardService;
use App;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Services\TcDeviceService;
use App\Models\Maintenance;
use App\Models\User;
use Dflydev\DotAccessData\Data;

class DashboardController extends Controller
{

    protected $DashboardService;
    protected $TcDeviceService;

    public function __construct(DashboardService $DashboardService, TcDeviceService $TcDeviceService)
    {
        $this->DashboardService = $DashboardService;
        $this->TcDeviceService = $TcDeviceService;
    }

    public function index()
    {
        if (Auth::check()) {
            if (!(session()->get('locale'))) {
                App::setLocale('sp');
                session()->put('locale', 'sp');
            }
            return view('admin/dashboard');
        }
    }
    public function lang_change(Request $request)
    {

        App::setLocale($request->lang);
        session()->put('locale', $request->lang);
        return redirect()->back();
    }



    public function status(Request $request)
    {
        $forklifts = Forklift::with('device')->get();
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

    public function shifts(Request $request)
    {
        $forklift = Forklift::where('device_id', '!=', null)->with('device')->get();
        $device_ids = '';
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }
        return $this->DashboardService->shifts(substr($device_ids, 0, -1));
    }


    public function working_hours(Request $request)
    {
        $forklifts = Forklift::where('id', '>', 0)->with('device')->get();
        $device_ids = '';
        foreach ($forklifts as $key => $value) {
            if ($value->device != null) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }
        $device_ids = substr($device_ids, 0, -1);
        $from = date('Y-m-d', strtotime('now'));
        $from = $from . 'T04:00:00Z';
        $to = date('Y-m-d', strtotime('+1 day'));
        $to = $to . 'T04:00:00Z';
        $summary =  $this->TcDeviceService->summary($device_ids, $from, $to);
        $hours = 0;
        // dd($summary);
        foreach ($summary as $value) {
            $hours += $value->engineHours / 1000;
        }
        // dd($hours);
        $hours = $hours / 3600;
        return response()->json(['time' => $hours]);
    }

    public function alarms(Request $request)
    {
        $forklifts = Forklift::where('id', '>', 0)->with('device')->get();
        $devices = '';
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                $devices .= 'deviceId=' . $value->device->tc_device_id . "&";
            }
        }
        $data =  $this->DashboardService->alarms($devices);
        $data['total'] = Forklift::count();
        return $data;
    }

    public function checklists(Request $request)
    {
        $inspections = ForkliftInspection::where('id', '>', 0)->with('bad')->whereDate('created_at', now()->format('Y_m-d'))->get();
        // dd($inspections);
        $data = [];
        $data['observed'] = 0;
        $data['notObserved'] = 0;
        foreach ($inspections as $value) {
            if (count($value->bad) > 0) {
                $data['observed']++;
            } else {
                $data['notObserved']++;
            }
        }
        // dd($notObserved);


        return $data;
    }

    public function maintenance(Request $request)
    {
        $expired = Maintenance::where('completed_at', '!=', null)->where('maintenance_at', '<', date('Y-m-d H:i:s', strtotime('now')))->groupBy('forklift_id')->count();
        $upToDate = Maintenance::where('completed_at', '!=', null)->groupBy('forklift_id')->count();

        $data = [];
        $data['expired'] = $expired;
        $data['upToDate'] = $upToDate;

        return $data;
    }
    public function operator(Request $request)
    {
        $operators = User::where('type', 'Forklift Operator')->get();

        $data = [];
        $data['expired'] = 0;
        $data['upToDate'] = 0;

        foreach ($operators as $value) {

            if ($value->id_expiry == null || $value->license_expiry == null || now()->format('Y-m-d') > explode(' ', $value->id_expiry)[0] || now()->format('Y-m-d') > explode(' ', $value->license_expiry)[0] || $value->training_expiry == null || now()->format('Y-m-d') > explode(' ', $value->training_expiry)[0]) {
                $data['expired']++;
            } else {
                $data['upToDate']++;
            }
        }
        return $data;
    }

    public function utilization()
    {
        $all = Forklift::count();
        $fit = Forklift::where('status', '!=', 'Maintenance')->count();
        if ($all > 0) {
            $utilization = $fit * 100 / $all;
        } else {
            $utilization = 0;
        }

        return number_format($utilization, 0);

        // $data = Forklift::where('id', '>', 0)->with('device')->get();
        // $device_ids  = '';
        // foreach ($data as $value) {
        //     if ($value->device != null) {
        //         $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
        //     }
        // }
        // $device_ids = substr($device_ids, 0, -1);
        // $from = date('Y-m-d', strtotime('now'));
        // $from = $from . 'T04:00:00Z';
        // $to = date('Y-m-d', strtotime('+1 day'));
        // $to = $to . 'T04:00:00Z';

        // $utilization =0;

        // $summary = $this->TcDeviceService->summary($device_ids, $from, $to);
        // foreach ($summary as $key => $util) {

        //     $utilizationSeconds = ($util->engineHours / 1000);
        //     $current_utilization = $utilizationSeconds / 3600;

        //     if ($current_utilization > 8) {
        //         $utilization += $current_utilization * 100 / 16;
        //     } else {
        //         $utilization += $current_utilization * 100 / 8;
        //     }
        // }
        // return number_format($utilization / $key + 1, 0);
    }
}
