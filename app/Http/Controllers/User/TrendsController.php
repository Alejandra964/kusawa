<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\InspectionQuestion;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\Request;
use DateTime;
use App\Services\TcDeviceService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TrendsController extends Controller
{
    protected $TcDeviceService;


    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }

    public function checklists()
    {
        return view('user.trends.checklists');
    }

    public function observations()
    {

        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('not_observed_inspections', 'observed_inspections')->get();
        $sixMonthsAgo = now()->subMonths(6);
        $inspectionsByMonth = [];

        // Loop through the forklifts and their inspections
        foreach ($forklifts as $forklift) {
            $inspections = $forklift->not_observed_inspections;
            foreach ($inspections as $inspection) {
                // Get the month and year of the inspection
                $inspectionMonth = $inspection->created_at->format('F');
                $inspectionYear = $inspection->created_at->format('Y');
                $inspectionMonthYear = $inspectionMonth;

                // Only process inspections that were done in the last six months
                if ($inspection->created_at >= $sixMonthsAgo) {
                    if (!isset($inspectionsByMonth[$inspectionMonthYear])) {
                        $inspectionsByMonth[$inspectionMonthYear] = [];
                    }
                    $inspectionsByMonth[$inspectionMonthYear][$forklift->id]["notObserved"][] = $inspection;
                    $inspectionsByMonth[$inspectionMonthYear] = array_values($inspectionsByMonth[$inspectionMonthYear]);
                }
            }



            $inspections = $forklift->observed_inspections;
            foreach ($inspections as $inspection) {
                // Get the month and year of the inspection
                $inspectionMonth = $inspection->created_at->format('F');
                $inspectionYear = $inspection->created_at->format('Y');
                $inspectionMonthYear = $inspectionMonth;

                // Only process inspections that were done in the last six months
                if ($inspection->created_at >= $sixMonthsAgo) {
                    if (!isset($inspectionsByMonth[$inspectionMonthYear])) {
                        $inspectionsByMonth[$inspectionMonthYear] = [];
                    }
                    $inspectionsByMonth[$inspectionMonthYear][$forklift->id]["observed"][] = $inspection;
                    $inspectionsByMonth[$inspectionMonthYear] = array_values($inspectionsByMonth[$inspectionMonthYear]);
                }
            }
        }


        $months = [];
        $today = new DateTime('now');
        $today->modify('first day of this month');
        for ($i = 5; $i >= 0; $i--) {
            $month = clone $today;
            $month->modify("-$i months");
            $monthName = $month->format('F');
            if (!array_key_exists($monthName, $months)) {
                $months[$monthName] = $monthName;
            }
        }

        foreach ($months as $month) {
            if (!isset($inspectionsByMonth[$month])) {
                $inspectionsByMonth[$month] = [];
            }
        }



        // $months = [];
        // $today = new DateTime('now');
        // $today->modify('first day of this month');

        // // List of month names in chronological order
        // $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        // for ($i = 5; $i >= 0; $i--) {
        //     $month = clone $today;
        //     $month->modify("-$i months");
        //     $monthName = $month->format('F');
        //     if (!array_key_exists($monthName, $months)) {
        //         $months[$monthName] = $monthName;
        //     }
        // }

        // // Sort the $months array using the $monthNames list
        // $sortedMonths = [];
        // $key =0 ;
        // foreach ($monthNames as $monthName) {
        //     if (isset($months[$monthName])) {
        //         $sortedMonths[$key] = $months[$monthName];
        //         $key++;
        //     }
        // }




        // for($i=6 ; $i > 0 ; $i--){
        //     $index = date('F',strtot)
        // }

        $inspectionsByMonth['forklifts'] = count($forklifts);
        return $inspectionsByMonth;
    }



    public function evolution()
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
        $inspections = ForkliftInspection::whereIn('forklift_id', $forklifts)->whereMonth('created_at', '>', now()->subMonths(7)->month)->pluck('id');

        $questions = [];
        $counts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('F');
            $data = DB::table('custom_inspection_questions')
                ->select('question', DB::raw('COUNT(*) as count'))
                ->whereIn('inspection_id', $inspections)
                ->where('condition', 'Bad')
                ->whereMonth('created_at', '=', now()->subMonths($i)->month)
                ->groupBy('question')
                ->get();
            $counts[$month] = $data->pluck('count', 'question')->toArray();
            $questions = array_merge($questions, array_keys($counts[$month]));
        }
        $questions = array_values(array_unique($questions));
        foreach ($counts as &$monthCounts) {
            $monthCounts = array_merge(array_fill_keys($questions, 0), $monthCounts);
        }
        foreach ($counts as &$value) {
            $value =  array_values($value);
        }
        $chartData = $this->prepareChartData($counts, $questions);
        $result['questions'] = $questions;
        $result['data'] = $chartData;

        return $chartData;
    }


    function prepareChartData($months, $questions)
    {
        $chartData = [];

        foreach ($questions as $index => $question) {
            $dataset = [
                'label' => $question,
                'data' => array_column($months, $index),
                'fill' => false,
                'borderColor' => '#' . dechex(rand(0x000000, 0xFFFFFF)),
                'tension' => 0.2
            ];

            $chartData['datasets'][] = $dataset;
        }

        $chartData['labels'] = array_keys($months);

        return json_encode($chartData);
    }



    public function control()
    {
        return view('user.trends.control');
    }

    public function accelerations()
    {

        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June',    'July', 'August', 'September', 'October', 'November', 'December'];

        $devices = DB::table('devices')
            ->select('tc_device_id')
            ->join('forklifts', 'forklifts.device_id', '=', 'devices.id')
            ->where('forklifts.company_id', '=', Auth::user()->company_id)
            ->get()
            ->pluck('tc_device_id')
            ->toArray();

        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();
            $to = $month->endOfMonth()->toDateTimeString();
            $query = DB::connection('server_db')->table('tc_events')
                ->whereIn('deviceid', $devices)
                ->where('eventtime', '>', $from)
                ->where('eventtime', '<', $to)
                ->whereJsonContains('attributes->alarm', 'hardAcceleration')
                ->count();
            $countArray[$monthNames[$month->month - 1]] = $query;
        }
        return $countArray;
    }


    public function geofences()
    {

        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June',    'July', 'August', 'September', 'October', 'November', 'December'];

        $devices = DB::table('devices')
            ->select('tc_device_id')
            ->join('forklifts', 'forklifts.device_id', '=', 'devices.id')
            ->where('forklifts.company_id', '=', Auth::user()->company_id)
            ->get()
            ->pluck('tc_device_id')
            ->toArray();


        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();

            $to = $month->endOfMonth()->toDateTimeString();
            $query = DB::connection('server_db')->table('tc_events')
                ->whereIn('deviceid', $devices)
                ->where('eventtime', '>', $from)
                ->where('eventtime', '<', $to)
                ->where('type', 'geofenceExit')
                ->count();

            $countArray[$monthNames[$month->month - 1]] = $query;
        }
        // dd($countArray);
        return $countArray;
    }
    public function braking()
    {

        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June',    'July', 'August', 'September', 'October', 'November', 'December'];

        $devices = DB::table('devices')
            ->select('tc_device_id')
            ->join('forklifts', 'forklifts.device_id', '=', 'devices.id')
            ->where('forklifts.company_id', '=', Auth::user()->company_id)
            ->get()
            ->pluck('tc_device_id')
            ->toArray();


        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();

            $to = $month->endOfMonth()->toDateTimeString();
            $query = DB::connection('server_db')->table('tc_events')
                ->whereIn('deviceid', $devices)
                ->where('eventtime', '>', $from)
                ->where('eventtime', '<', $to)
                ->whereJsonContains('attributes->alarm', 'hardBraking')
                ->count();

            $countArray[$monthNames[$month->month - 1]] = $query;
        }
        return $countArray;
    }

    public function overspeedCount()
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();

        $device_ids = [];
        $response = [];
        foreach ($forklifts as $value) {
            if (isset($value->device)) {
                // $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
                array_push($device_ids, $value->device->tc_device_id);
            }
        }
        $data = $this->TcDeviceService->overspeedCount($device_ids);
        return $data;
    }



    public function impacts()
    {

        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June',    'July', 'August', 'September', 'October', 'November', 'December'];

        $devices = DB::table('devices')
            ->select('tc_device_id')
            ->join('forklifts', 'forklifts.device_id', '=', 'devices.id')
            ->where('forklifts.company_id', '=', Auth::user()->company_id)
            ->get()
            ->pluck('tc_device_id')
            ->toArray();

        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();

            $to = $month->endOfMonth()->toDateTimeString();
            $query = DB::connection('server_db')->table('tc_events')
                ->whereIn('deviceid', $devices)
                ->where('eventtime', '>', $from)
                ->where('eventtime', '<', $to)
                ->whereJsonContains('attributes->alarm', 'crash detection')
                ->count();

            $countArray[$monthNames[$month->month - 1]] = $query;
        }
        return $countArray;
    }

    public function ignition()
    {

        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June',    'July', 'August', 'September', 'October', 'November', 'December'];

        $devices = DB::table('devices')
            ->select('tc_device_id')
            ->join('forklifts', 'forklifts.device_id', '=', 'devices.id')
            ->where('forklifts.company_id', '=', Auth::user()->company_id)
            ->get()
            ->pluck('tc_device_id')
            ->toArray();

        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();

            $to = $month->endOfMonth()->toDateTimeString();
            $query = DB::connection('server_db')->table('tc_events')
                ->whereIn('deviceid', $devices)
                ->where('eventtime', '>', $from)
                ->where('eventtime', '<', $to)
                ->where('type', 'ignitionOff')
                ->count();

            $countArray[$monthNames[$month->month - 1]][0] = $query;
            $query = DB::connection('server_db')->table('tc_events')
                ->whereIn('deviceid', $devices)
                ->where('eventtime', '>', $from)
                ->where('eventtime', '<', $to)
                ->where('type', 'ignitionOn')
                ->count();

            $countArray[$monthNames[$month->month - 1]][1] = $query;
        }
        return $countArray;
    }



    public function maintenance()
    {
        return view('user.trends.maintenance');
    }


    public function totalMaintenance()
    {
        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        $forklifts = DB::table('forklifts')
            ->where('forklifts.company_id', '=', Auth::user()->company_id)
            ->get()
            ->pluck('id')
            ->toArray();


        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();
            $to = $month->endOfMonth()->toDateTimeString();

            $preventive_0_count = Maintenance::where('created_at', '>', $from)
                ->whereIn('forklift_id', $forklifts)
                ->where('created_at', '<', $to)
                ->where('preventive', 0)
                // ->groupBy('forklift_id')
                ->count();

            $preventive_1_count = Maintenance::where('created_at', '>', $from)
                ->whereIn('forklift_id', $forklifts)
                ->where('created_at', '<', $to)
                ->where('preventive', 1)
                // ->groupBy('forklift_id')
                ->count();

            $preventive_2_count = Maintenance::where('created_at', '>', $from)
                ->whereIn('forklift_id', $forklifts)
                ->where('created_at', '<', $to)
                ->where('preventive', 2)
                // ->groupBy('forklift_id')
                ->count();

            $countArray[$monthNames[$month->month - 1]] = [$preventive_0_count, $preventive_1_count, $preventive_2_count];
        }


        return $countArray;
    }
    public function nextMaintenance()
    {
        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        $forklifts = DB::table('forklifts')
            ->where('forklifts.company_id', '=', Auth::user()->company_id)
            ->get()
            ->pluck('id')
            ->toArray();

        // dd($forklifts);
        $countArray = [];

        for ($i = 0; $i <= 5; $i++) {
            $month = Carbon::now()->startOfMonth()->addMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();
            $to = $month->endOfMonth()->toDateTimeString();

            $maintenances = Maintenance::whereIn('forklift_id', $forklifts)
                ->whereBetween('maintenance_at', [$from, $to])
                ->get();

            $preventive_0_count = $maintenances->where('preventive', 0)->count();
            $preventive_1_count = $maintenances->where('preventive', 1)->count();

            $countArray[$monthNames[$month->month - 1]] = [$preventive_0_count, $preventive_1_count];
        }


        return $countArray;
    }
    public function security()
    {
        return view('user.trends.security');
    }
    public function operator()
    {
        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();
            $to = $month->endOfMonth()->toDateTimeString();

            $training_operators = User::where('type', 'Forklift Operator')
                ->where('company_id', Auth::user()->company_id)
                ->whereBetween('created_at', [$from, $to])
                ->where(function ($query) use ($to) {
                    $query->whereNull('training_uploaded_at')
                        ->orWhereRaw('DAY(training_uploaded_at) > DAY(created_at)');
                })
                ->count();

            $license_operators = User::where('type', 'Forklift Operator')
                ->where('company_id', Auth::user()->company_id)
                ->whereBetween('created_at', [$from, $to])
                ->where(function ($query) use ($to) {
                    $query->whereNull('license_uploaded_at')
                        ->orWhereRaw('DAY(license_uploaded_at) > DAY(created_at)');
                })
                ->count();

            $id_operators = User::where('type', 'Forklift Operator')
                ->where('company_id', Auth::user()->company_id)
                ->whereBetween('created_at', [$from, $to])
                ->where(function ($query) use ($to) {
                    $query->whereNull('id_uploaded_at')
                        ->orWhereRaw('DAY(id_uploaded_at) > DAY(created_at)');
                })
                ->count();

            $countArray[$monthNames[$month->month - 1]] = [$training_operators, $license_operators, $id_operators];
        }


        return $countArray;
    }
    public function productivity()
    {
        return view('user.trends.productivity');
    }

    public function ignitionProductivity()
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->whereNotNull('device_id')->pluck('device_id');
        $devices = Device::whereIn('id', $forklifts)->pluck('tc_device_id')->toArray();
        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        $countArray = [];
        for ($i = 5; $i >= 0; $i--) {

            $monthStart = now()->startOfMonth()->subMonths($i);
            $results = DB::connection('server_db')->table('traccar.tc_positions')
                ->select('deviceid', DB::raw('MIN(attributes) as first_attributes'), DB::raw('MAX(attributes) as last_attributes'), DB::raw('MIN(servertime) as first_entry'), DB::raw('MAX(servertime) as last_entry'))
                ->whereIn('deviceid', $devices)
                ->whereRaw("DATE_FORMAT(servertime, '%Y-%m') = DATE_FORMAT('$monthStart', '%Y-%m')")
                ->groupBy('deviceid')
                ->get();
            $countArray[$monthNames[$monthStart->month - 1]] = $results;
        }
        $response = [];
        foreach ($countArray as $key => &$value) {
            $utilization = 0;
            foreach ($value as $val) {
                $first_attributes  = json_decode($val->first_attributes);
                $last_attributes  = json_decode($val->last_attributes);

                $first_io449 = isset($first_attributes->io449) ? ($first_attributes->io449 / 3600) : 0;
                $last_io449 = isset($last_attributes->io449) ? ($last_attributes->io449 / 3600) : 0;
                $utilization += number_format($last_io449 - $first_io449, 0);
            }
            $response[$key] = $utilization;
        }
        return $response;
    }
    public function drivingShift()
    {
        $monthNames = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $usageData = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->startOfMonth()->subMonths($i);
            $monthEnd = now()->startOfMonth()->subMonths($i)->endOfMonth();

            $sum = DB::table('forklift_usages')
                ->whereIn('forklift_id', $forklift_ids)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('displacement_hours');

            $monthLabel = $monthNames[$monthStart->month - 1];
            $usageData[$monthLabel] = (int) $sum;
        }

        return $usageData;
    }

    public function drivingIgnition()
    {
        $monthNames = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];
        $usageData = [];
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->startOfMonth()->subMonths($i);
            $monthEnd = now()->startOfMonth()->subMonths($i)->endOfMonth();

            $sum = DB::table('events')
                ->whereIn('forklift_id', $forklift_ids)
                ->whereBetween('event_time', [$monthStart, $monthEnd])
                ->where('event_type','ignitionOn')
                ->count();

            $monthLabel = $monthNames[$monthStart->month - 1];
            $usageData[$monthLabel] = (int) $sum;
        }

        return $usageData;
    }

    public function idleProductivity()
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->whereNotNull('device_id')->pluck('device_id');
        $devices = Device::whereIn('id', $forklifts)->pluck('tc_device_id');
        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        $countArray = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();
            $to = $month->endOfMonth()->toDateTimeString();

            $position = DB::connection('server_db')->table('traccar.tc_events')
                ->whereBetween('eventtime', [$from, $to])
                ->whereIn('deviceid', $devices)
                ->where('attributes', 'like', '%Idle%')
                ->count();

            $countArray[$monthNames[$month->month - 1]] = $position;
        }
        return $countArray;
    }
    public function activity()
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->whereNotNull('device_id')->pluck('device_id');
        $devices = Device::whereIn('id', $forklifts)->pluck('tc_device_id');
        $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $countArray = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $from = $month->startOfMonth()->toDateTimeString();
            $to = $month->endOfMonth()->toDateTimeString();

            $position = DB::connection('server_db')->table('traccar.tc_events')
                ->whereBetween('eventtime', [$from, $to])
                ->where('type', 'alarm')
                ->whereIn('deviceid', $devices)
                ->where('attributes', 'not like', '%Idle%')
                ->count();
            $countArray[$monthNames[$month->month - 1]] = $position;
        }
        return $countArray;
    }
}
