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


    public function idle_time(Request $request)
    {
        return $this->DashboardService->idle_time();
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
        return $this->DashboardService->alarms($devices);
    }

    public function checklists(Request $request)
    {
        $observed = ForkliftInspection::where(function ($query) {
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
        })
            ->orWhere(function ($query) {
                $query->where('custom', 1)
                    ->whereDate('created_at', '>=', now()->format('Y-m-d'))
                    ->whereIn('id', function ($subquery) {
                        $subquery->select('inspection_id')
                            ->from('custom_inspection_questions')
                            ->where('condition', 'Bad');
                    });
            })->count();
        $notObserved = ForkliftInspection::where(function ($query) {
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
        })
            ->orWhere(function ($query) {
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
        $upToDate = User::where('type', 'Forklift Operator')
            ->where(function ($query) {
                $now = now();
                $query->where('training_expiry', '<', $now)
                    ->orWhere('id_expiry', '<', $now)
                    ->orWhere('license_expiry', '<', $now);
            })
            ->count();
        $expired = User::where('type', 'Forklift Operator')
            ->where(function ($query) {
                $now = now();
                $query->where('training_expiry', '>', $now)
                    ->orWhere('id_expiry', '>', $now)
                    ->orWhere('license_expiry', '>', $now);
            })
            ->count();
        $data = [];
        $data['expired'] = $expired;
        $data['upToDate'] = $upToDate;
        return $data;
    }
}
