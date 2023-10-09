<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DashboardService;
use App;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\Maintenance;
use App\Services\TcDeviceService;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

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
        //dd('ddd');
        if (Auth::check()) {
            if (!(session()->get('locale'))) {
                App::setLocale('sp');
                session()->put('locale', 'sp');
            }
            return view('user.dashboard');
        }
    }

    public function lang_change(Request $request)
    {

        App::setLocale($request->lang);
        session()->put('locale', $request->lang);
        return redirect()->back();
    }

    public function idle_time(Request $request)
    {
        return $this->DashboardService->idle_time();
    }

    public function working_hours(Request $request)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
        $device_ids = '';
        foreach ($forklifts as $key => $value) {
            if ($value->device != null) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }
        $from = date('Y-m-d', strtotime('now'));
        $to = $from . 'T23:59:59Z';
        $from = $from . 'T00:00:00Z';
        $summary =  $this->TcDeviceService->summary($device_ids, $from, $to);
        $hours = 0;
        foreach ($summary as $value) {
            $hours += $value->engineHours / 3600000;
        }
        return response()->json(['time' => $hours]);
    }


    public function alarms(Request $request)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
        $devices = '';
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                $devices .= 'deviceId=' . $value->device->tc_device_id . "&";
            }
        }
        // dd($devices);
        $devices = substr($devices, 0, -1);
        $data =  $this->DashboardService->alarms($devices);
        $data['total'] = Forklift::where('company_id', Auth::user()->company_id)->count();
        return $data;
    }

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
    public function shifts(Request $request)
    {
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('device')->get();
        $device_ids = '';
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }
        return $this->DashboardService->shifts(substr($device_ids, 0, -1));
    }

    public function checklists(Request $request)
    {
        $observed = ForkliftInspection::whereIn('forklift_id', function ($query) {
            $query->select('id')
                ->from('forklifts')
                ->where('company_id', Auth::user()->company_id)->pluck('id');
        })->where(function ($query) {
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
                ->orWhere('flasher_beacon', 'Bad')
                ->whereDate('created_at', '>=', now()->format('Y-m-d'));
        })->orWhere(function ($query) {
            $query->where('custom', 1)
                ->whereDate('created_at', '>=', now()->format('Y-m-d'))
                ->whereIn('id', function ($subquery) {
                    $subquery->select('inspection_id')
                        ->from('custom_inspection_questions')
                        ->where('condition', 'Bad');
                });
        })->count();
        $notObserved = ForkliftInspection::whereIn('forklift_id', function ($query) {
            $query->select('id')
                ->from('forklifts')
                ->where('company_id', Auth::user()->company_id)->pluck('id');
        })->where(function ($query) {
            $query->where('radiator_level', 'Good')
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
                ->where('flasher_beacon', 'Good')
                ->whereDate('created_at', '>=', now()->format('Y-m-d'));
        })->orWhere(function ($query) {
            $query->where('custom', 1)
                ->whereDate('created_at', '>=', now()->format('Y-m-d'))
                ->whereIn('id', function ($subquery) {
                    $subquery->select('inspection_id')
                        ->from('custom_inspection_questions')
                        ->where('condition', 'Good');
                });
        })->count();
        // dd($notObserved);

        $data = [];
        $data['observed'] = $observed;
        $data['notObserved'] = $notObserved;

        return $data;
    }

    public function maintenance()
    {
        $forklifts_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();
        // dd($forklifts_ids);
        $expired = Maintenance::whereIn('forklift_id', $forklifts_ids)->where('completed_at', '==', null)->where('maintenance_at', '<', date('Y-m-d H:i:s', strtotime('now')))->groupBy('forklift_id')->count();
        $upToDate = Maintenance::whereIn('forklift_id', $forklifts_ids)->where('completed_at', '!=', null)->groupBy('forklift_id')->count();

        $data = [];
        $data['expired'] = $expired;
        $data['upToDate'] = $upToDate;

        return $data;
    }
    public function operator(Request $request)
    {

        $operators = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->get();


        $data = [];
        // $data['response'] = [];
        $data['expired'] = 0;
        $data['upToDate'] = 0;

        foreach ($operators as &$value) {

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
        $all = Forklift::where('company_id', Auth::user()->company_id)->count();
        $fit = Forklift::where('company_id', Auth::user()->company_id)
            ->where(function ($query) {
                $query->where('status', '!=', 'Maintenance')
                    ->orWhereNull('status');
            })->count();
        if ($all > 0) {
            $utilization = $fit * 100 / $all;
        } else {
            $utilization = 0;
        }

        return number_format($utilization, 0);
    }
}
