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

    public function alarms(Request $request)
    {
        return $this->DashboardService->alarms();
    }

    public function status(Request $request)
    {
        // return $this->DashboardService->status();

        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', "Not Assigned")->where('device_id', '!=', null)->where('status', '!=', "Maintenance")->with('device')->get();
        // $transit = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Transit")->count();
        $maintenance = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Maintenance")->count();
        // $no_data = Forklift::where('company_id', Auth::user()->company_id)->where('status', '!=', "Maintenance")->where('device_id', "Not Assigned")->orWhere('device_id',null)->get();
        $no_data = Forklift::where('company_id', Auth::user()->company_id)
            ->where('status', '!=', "Maintenance")
            ->where(function ($query) {
                $query->where('device_id', "Not Assigned")
                    ->orWhere('device_id', null);
            })
            ->count();

        // dd(Auth::user()->company_id);
        // dd($no_data);
        $device_ids = [];
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                array_push($device_ids, $value->device->tc_device_id);
            }
        }
        $data = $this->TcDeviceService->deviceStatus($device_ids);
        // dd($data);
        $data['moving'] = $data['moving'];
        // unset($data['in_transit']);
        $data['maintenance'] = $maintenance;
        $data['no_data'] = $data['no_data'] + $no_data;
        return $data;
    }
    public function shifts(Request $request)
    {
        return $this->DashboardService->shifts();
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
                ->orWhere('flasher_beacon', 'Bad');
        })
            ->orWhere(function ($query) {
                $query->where('custom', 1)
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
                ->where('flasher_beacon', 'Good');
        })
            ->orWhere(function ($query) {
                $query->where('custom', 1)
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
        $upToDate = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
            ->where(function ($query) {
                $now = now();
                $query->where('training_expiry', '<', $now)
                    ->orWhere('id_expiry', '<', $now)
                    ->orWhere('license_expiry', '<', $now);
            })
            ->count();
        $expired = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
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
