<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\DashboardService;
use App;
use App\Models\Event;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\Maintenance;
use App\Models\Shift;
use App\Services\TcDeviceService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $DashboardService;
    protected $TcDeviceService;

    const BOLIVIA_TIMEZONE = 'America/La_Paz';


    public function __construct(DashboardService $DashboardService, TcDeviceService $TcDeviceService)
    {
        $this->DashboardService = $DashboardService;
        $this->TcDeviceService = $TcDeviceService;
    }

    // private function calculateWorkingHours($events)
    // {
    //     if ($events->isEmpty()) {
    //         return 0;
    //     }

    //     $sortedEvents = $events->sortBy('event_time');

    //     $firstEvent = $sortedEvents->first();
    //     $lastEvent = $sortedEvents->last();

    //     $firstPosition = json_decode($firstEvent->position);
    //     $lastPosition = json_decode($lastEvent->position);

    //     $firstAttributes = json_decode($firstPosition->attributes ?? '{}');
    //     $lastAttributes = json_decode($lastPosition->attributes ?? '{}');

    //     $startHours = $firstAttributes->hours ?? 0;
    //     $endHours = $lastAttributes->hours ?? 0;

    //     $workingHours = ($endHours - $startHours) / 3600000;

    //     return max($workingHours, 0);
    // }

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

    // public function working_hours(Request $request)
    // {
    //     $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
    //     $device_ids = '';
    //     foreach ($forklifts as $key => $value) {
    //         if ($value->device != null) {
    //             $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
    //         }
    //     }
    //     $from = date('Y-m-d', strtotime('now'));
    //     $from = $from . 'T04:00:00Z';
    //     $to = date('Y-m-d', strtotime('+1 day'));
    //     $to = $to . 'T04:00:00Z';
    //     // $summary =  $this->TcDeviceService->summary($device_ids, $from, $to);
    //     $trips = $this->TcDeviceService->trips($device_ids, $from, $to);

    //     $hours = 0;
    //     foreach ($trips as $value) {
    //         $hours += $value['totalDuration'];
    //     }
    //     // dd($hours);
    //     $hours = $hours;
    //     return response()->json(['time' => $hours]);
    // }

    public function working_hours(Request $request)
    {
        // Adjust the from and to times by adding 4 hours
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        // $from = Carbon::now()->addHours(4)->startOfDay();
        // $to = Carbon::now()->addHours(4)->endOfDay();

        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = Carbon::parse($current_date . ' 04:00:00');
        $to   = Carbon::parse($current_date . ' 23:59:59');

        // dd($from,$to,date('Y-m-d H:', strtotime('now')));
        // // Query the events for all forklifts within the adjusted time range
        // $events = Event::whereBetween('event_time', [$from, $to])
        //     ->orderBy('event_time')
        //     ->whereIn('forklift_id', $forklifts)
        //     ->get()
        //     ->groupBy('forklift_id');

        // $total_hours = 0;

        // // Calculate the working hours for each forklift
        // foreach ($events as $forkliftEvents) {
        //     if ($forkliftEvents->isEmpty()) {
        //         continue;
        //     }

        //     $firstEvent = $forkliftEvents->first();
        //     $lastEvent = $forkliftEvents->last();

        //     $firstPosition = json_decode($firstEvent->position);
        //     $lastPosition = json_decode($lastEvent->position);

        //     $firstAttributes = json_decode($firstPosition->attributes ?? '{}');
        //     $lastAttributes = json_decode($lastPosition->attributes ?? '{}');

        //     $startDisplacement = $firstAttributes->io449 ?? 0;
        //     $endDisplacement = $lastAttributes->io449 ?? 0;

        //     $displacementHours = ($endDisplacement - $startDisplacement) / 3600;

        //     $total_hours += max($displacementHours, 0);
        // }

        return response()->json(['time' => $this->calculateForkliftWorkingHours($from,$to,$forklifts)]);
    }


    public function calculateForkliftWorkingHours($fromDate, $toDate, $forklifts)
    {
        // Get all events in chronological order between dates
        $events = Event::whereBetween('event_time', [$fromDate, $toDate])
            ->orderBy('event_time')
            ->whereIn('forklift_id',$forklifts)
            ->get();

        $forkliftWorkingHours = [];
        $lastForkliftIo449 = [];

        foreach ($events as $event) {
            $position = json_decode($event->position, true);
            $attributes = json_decode($position['attributes'] ?? '{}', true);

            $currentIo449 = $attributes['io449'] ?? 0;
            if($currentIo449 == 0 ){
                continue;
            }
            $forkliftId = $event->forklift_id;

            // Initialize if not exists
            if (!isset($forkliftWorkingHours[$forkliftId])) {
                $forkliftWorkingHours[$forkliftId] = 0;
                $lastForkliftIo449[$forkliftId] = null;
            }

            // If we have a previous reading for this forklift
            if ($lastForkliftIo449[$forkliftId] !== null) {
                $hoursDifference = ($currentIo449 - $lastForkliftIo449[$forkliftId]) / 3600;

                // Only add positive differences (ignore counter resets or invalid data)
                if ($hoursDifference > 0) {
                    $forkliftWorkingHours[$forkliftId] += $hoursDifference;
                }
            }

            // Update last io449 value for this forklift
            $lastForkliftIo449[$forkliftId] = $currentIo449;
        }

        // Calculate total working hours across all forklifts
        $totalWorkingHours = array_sum($forkliftWorkingHours);

        return [
            'forklift_hours' => $forkliftWorkingHours,
            'total_hours' => $totalWorkingHours
        ];
    }


    public function calculateDailyFleetUtilization()
    {
        $today = Carbon::now(self::BOLIVIA_TIMEZONE)->startOfDay();

        $events = Event::whereDate('event_time', $today->timezone('UTC')->toDateString())
            ->get();

        if ($events->isEmpty()) {
            return response()->json([
                'message' => 'No events found for today',
                'utilization' => 0
            ]);
        }

        $operatorIds = $events->pluck('operator_id')->unique();

        $totalOperatingHours = User::whereIn('id', $operatorIds)
            ->with('shift')
            ->get()
            ->sum(function ($user) {
                return $user->shift ? $user->shift->hours : 0;
            });

        $forkliftGroups = $events->groupBy('forklift_id');
        $totalWorkingHours = 0;
        $forkliftUtilizations = [];

        foreach ($forkliftGroups as $forkliftId => $forkliftEvents) {
            $workingHours = $this->calculateWorkingHours($forkliftEvents);
            $totalWorkingHours += $workingHours;

            $forkliftUtilizations[$forkliftId] = [
                'working_hours' => $workingHours,
                'forklift_id' => $forkliftId
            ];
        }

        $fleetUtilization = 0;
        if ($totalOperatingHours > 0) {
            $fleetUtilization = ($totalWorkingHours / $totalOperatingHours) * 100;
        }

        return response()->json([
            'date' => $today->toDateString(),
            'timezone' => self::BOLIVIA_TIMEZONE,
            'total_operating_hours' => $totalOperatingHours,
            'total_working_hours' => $totalWorkingHours,
            'fleet_utilization' => round($fleetUtilization, 2),
            'forklift_utilizations' => $forkliftUtilizations,
            'operator_count' => count($operatorIds)
        ]);
    }

    public function calculateCurrentFleetUtilization()
    {
        $now = Carbon::now(self::BOLIVIA_TIMEZONE);
        $companyId = auth()->user()->company_id;

        // Get all operators from the current user's company who have shifts
        $operatorIds = User::where('company_id', $companyId)
            ->has('shift')
            ->pluck('id');

        // Get all shifts for these operators in one query
        $shifts = Shift::whereHas('users', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })
            ->with(['users' => function ($q) {
                $q->select('id', 'shift_id');
            }])
            ->get()
            ->keyBy('id');

        // Get all events for these operators from today in one query
        $events = Event::whereIn('operator_id', $operatorIds)
            ->whereDate('event_time', $now->toDateString())
            ->get();

        $totalOperatingHours = 0;
        $totalWorkingHours = 0;
        $forkliftUtilizations = [];
        $operatorShiftHours = [];
        $operatorForklifts = [];

        // Pre-calculate shift times and active periods for all operators
        foreach ($operatorIds as $operatorId) {
            $user = User::with('shift')->find($operatorId);
            if (!$user->shift) continue;

            $shiftStart = $this->parseShiftTime($user->shift->start, $now);
            $shiftEnd = $this->parseShiftTime($user->shift->end, $now);

            // Handle overnight shifts
            if ($shiftEnd->lt($shiftStart)) {
                if ($now->gte($shiftStart)) {
                    $shiftEnd->addDay();
                } else {
                    $shiftStart->subDay();
                }
            }

            // Only consider if current time is within or after shift
            if ($now->gte($shiftStart)) {
                $currentShiftEnd = min($now, $shiftEnd);
                $operatorShiftHours[$operatorId] = $shiftStart->diffInHours($currentShiftEnd, true);
            }
        }

        // Group events by forklift first
        $eventsByForklift = $events->groupBy('forklift_id');

        foreach ($eventsByForklift as $forkliftId => $forkliftEvents) {
            // Group by operator within this forklift
            $eventsByOperator = $forkliftEvents->groupBy('operator_id');

            $forkliftWorkingHours = 0;
            $uniqueOperators = [];

            foreach ($eventsByOperator as $operatorId => $operatorEvents) {
                if (!isset($operatorShiftHours[$operatorId])) continue;

                $workingHours = $this->calculateWorkingHours($operatorEvents);
                $forkliftWorkingHours += $workingHours;
                $uniqueOperators[$operatorId] = true;
            }

            // Count each operator only once per forklift
            $operatingHoursForForklift = 0;
            foreach (array_keys($uniqueOperators) as $operatorId) {
                $operatingHoursForForklift += $operatorShiftHours[$operatorId];
            }

            $forkliftUtilizations[$forkliftId] = [
                'working_hours' => $forkliftWorkingHours,
                'operating_hours' => $operatingHoursForForklift,
                'operator_count' => count($uniqueOperators)
            ];

            $totalWorkingHours += $forkliftWorkingHours;
            $totalOperatingHours += $operatingHoursForForklift;
        }

        $fleetUtilization = 0;
        if ($totalOperatingHours > 0) {
            $fleetUtilization = ($totalWorkingHours / $totalOperatingHours) * 100;
        }

        return round($fleetUtilization, 2);
    }
    private function parseShiftTime(string $time, Carbon $referenceDate): Carbon
    {
        [$hours, $minutes] = explode(':', $time);

        return Carbon::createFromTime(
            $hours,
            $minutes,
            0,
            self::BOLIVIA_TIMEZONE
        )->setDate(
            $referenceDate->year,
            $referenceDate->month,
            $referenceDate->day
        );
    }

    private function calculateWorkingHours($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }

        $sortedEvents = $events->sortBy('event_time');

        $firstEvent = $sortedEvents->first();
        $lastEvent = $sortedEvents->last();

        $firstPosition = json_decode($firstEvent->position);
        $lastPosition = json_decode($lastEvent->position);

        $firstAttributes = json_decode($firstPosition->attributes ?? '{}');
        $lastAttributes = json_decode($lastPosition->attributes ?? '{}');

        $startHours = $firstAttributes->hours ?? 0;
        $endHours = $lastAttributes->hours ?? 0;

        $workingHours = ($endHours - $startHours) / 3600000;

        return max($workingHours, 0);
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
        $data = $this->DashboardService->alarms($devices);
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
        $originalArray = $this->DashboardService->shifts(substr($device_ids, 0, -1));
        $newArray = [];
        $total_summary = 0.0;

        foreach ($originalArray as $item) {
            $fromHour = $item->to;
            $newArray[$fromHour] = [];
            if ($item->summary === null) {
                foreach ($newArray[$fromHour] as $deviceId => $duration) {
                    $newArray[$fromHour][$deviceId] = 0;
                }
            } else {
                foreach ($item->summary as $deviceData) {
                    $differenceInSeconds = number_format(($deviceData->engineHours) / 3600000, 1);
                    $total_summary += (float) $differenceInSeconds;
                    $newArray[$fromHour][$deviceData->deviceId] = $differenceInSeconds;
                }
            }
        }
        foreach ($newArray as &$hourArray) {
            $this->customSortByKeys($hourArray);
        }

        $allIds = [];
        foreach ($newArray as $hourArray) {
            $allIds = array_merge($allIds, array_keys($hourArray));
        }
        $allIds = array_unique($allIds);
        $newArray2 = [];
        foreach ($newArray as $hour => $hourArray) {
            $newArray2[$hour] = isset($newArray2[$hour]) ? $newArray2[$hour] : array_fill_keys($allIds, 0);
            foreach ($hourArray as $id => $value) {
                $newArray2[$hour][$id] = $value;
            }
        }

        foreach ($newArray2 as &$hourArray) {
            $this->customSortByKeys($hourArray);
        }

        foreach ($forklift as $fork) {
            if ($fork->device != null) {
                foreach ($newArray2 as $a => &$array) {
                    if (array_key_exists($fork->device->tc_device_id, $array)) {
                        $array[$fork->reg_no] = $array[$fork->device->tc_device_id];
                        unset($array[$fork->device->tc_device_id]);
                    }
                }
            }
        }
        $newIndex = "00";
        $newArray2 = [
            $newIndex => array_fill_keys(array_keys($newArray2['03 am']), "0.0")
        ] + $newArray2;

        $response['report'] = $newArray2;
        $response['hours'] = $total_summary;
        return $response;
    }



    function customSortByKeys(&$array)
    {
        $keys = array_keys($array);
        $values = array_values($array);

        // Bubble sort
        for ($i = 0; $i < count($keys) - 1; $i++) {
            for ($j = 0; $j < count($keys) - $i - 1; $j++) {
                if ($keys[$j] > $keys[$j + 1]) {
                    // Swap keys
                    $tempKey = $keys[$j];
                    $keys[$j] = $keys[$j + 1];
                    $keys[$j + 1] = $tempKey;

                    // Swap values
                    $tempValue = $values[$j];
                    $values[$j] = $values[$j + 1];
                    $values[$j + 1] = $tempValue;
                }
            }
        }

        // Rebuild the array with sorted keys and values
        $array = array_combine($keys, $values);
    }


    public function checklists(Request $request)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
        $inspections = ForkliftInspection::whereIn('forklift_id', $forklifts)->with('bad')->whereDate('created_at', now()->format('Y_m-d'))->get();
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

    public function maintenance()
    {
        // $forklifts_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();
        // // dd($forklifts_ids);
        // $expired = Maintenance::whereIn('forklift_id', $forklifts_ids)->where('completed_at', '==', null)->where('maintenance_at', '<', date('Y-m-d H:i:s', strtotime('now')))->groupBy('forklift_id')->count();
        // $upToDate = Maintenance::whereIn('forklift_id', $forklifts_ids)->where('completed_at', '!=', null)->groupBy('forklift_id')->count();

        // $data = [];
        // $data['expired'] = $expired;
        // $data['upToDate'] = $upToDate;

        // return $data;
        $forklift = Forklift::leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'pending_maintenance', 'daily_observed', 'daily_observed.bad', 'general_hours', 'company', 'warehouse', 'latest_corrective')
            ->withCount(['total_inspections', 'observed_inspections'])
            ->where('forklifts.company_id', Auth::user()->company_id)
            ->get();

        // dd($forklift);
        $device_ids = '';
        $data = $this->TcDeviceService->positions();
        $response['expired'] = 0;
        $response['up_to_date'] = 0;
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        // $device_ids .= "deviceId=" . $val->deviceId . "&";
                        // $object = new stdClass();
                        // $object->forklift = $value;
                        // $object->position = $val;
                        $current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                        if ($value->pending_maintenance != null) {
                            $hours = $value->pending_maintenance->engine_hours + $value->pending_maintenance->hours;
                            if ($current_engine_hours > $hours) {
                                $response['expired']++;
                            } else {
                                $response['up_to_date']++;
                            }
                        }
                        // dd($value);
                        // array_push($response,$object);
                        // break;
                    }
                }
            }
        }
        return $response;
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
    // public function utilization()
    // {
    //     $all = Forklift::where('company_id', Auth::user()->company_id)->count();
    //     $fit = Forklift::where('company_id', Auth::user()->company_id)->where('status', '!=', 'Maintenance')->count();
    //     if ($all > 0) {
    //         $utilization = $fit * 100 / $all;
    //     } else {
    //         $utilization = 0;
    //     }

    //     return number_format($utilization, 0);


    //     // $data = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
    //     // $device_ids  = '';
    //     // foreach ($data as $value) {
    //     //     if ($value->device != null) {
    //     //         $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
    //     //     }
    //     // }
    //     // $device_ids = substr($device_ids, 0, -1);
    //     // $from = date('Y-m-d', strtotime('now'));
    //     // $from = $from . 'T04:00:00Z';
    //     // $to = date('Y-m-d', strtotime('+1 day'));
    //     // $to = $to . 'T04:00:00Z';

    //     // $utilization =0;

    //     // $summary = $this->TcDeviceService->summary($device_ids, $from, $to);
    //     // foreach ($summary as $key => $util) {

    //     //     $utilizationSeconds = ($util->engineHours / 1000);
    //     //     $current_utilization = $utilizationSeconds / 3600;

    //     //     if ($current_utilization > 8) {
    //     //         $utilization += $current_utilization * 100 / 16;
    //     //     } else {
    //     //         $utilization += $current_utilization * 100 / 8;
    //     //     }
    //     // }
    //     // return number_format($utilization / $key + 1, 0);
    // }


    public function utilization()
    {


        $from = Carbon::yesterday()->setHour(4)->setMinute(0)->setSecond(0);
        $to = Carbon::now()->setHour(4)->setMinute(0)->setSecond(0);

        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->get();

        $totalWorkingHours = 0;
        $totalOperatingHours = 0;
        $operatorIds = [];

        foreach ($forklifts as $forklift) {
            $events = DB::table('events')
                ->where('forklift_id', $forklift->id)
                ->get();

            $workingHours = $this->calculateWorkingHours($events);
            $totalWorkingHours += $workingHours;

            foreach ($events as $event) {
                if (!in_array($event->operator_id, $operatorIds)) {
                    $operatorIds[] = $event->operator_id;
                }
            }
        }

        $operatorIds = array_unique($operatorIds);
        foreach ($operatorIds as $operatorId) {
            $operator = DB::table('users')
                ->where('id', $operatorId)
                ->where('type', 'Forklift Operator')
                // ->whereBetween('event_time', [$from, $to])
                ->first();

            if ($operator) {
                $shift = DB::table('shifts')
                    ->where('id', $operator->shift_id)
                    ->first();

                $totalOperatingHours += !empty($shift) && !empty($shift->hours) ? $shift->hours : 8;
            }
        }
        $totalOperatingHours = min($totalOperatingHours, 24);

        $fleetUtilization = 0;
        if ($totalOperatingHours > 0) {
            $fleetUtilization = $totalWorkingHours / $totalOperatingHours;
        }
        return number_format($fleetUtilization, 2);
    }

    public function inactivityShift()
    {
        $from = Carbon::yesterday()->setHour(4)->setMinute(0)->setSecond(0);
        $to = Carbon::now()->setHour(4)->setMinute(0)->setSecond(0);

        $forkliftIds = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $totalEquipment = $forkliftIds->count();

        if ($totalEquipment === 0) {
            return number_format(0, 2);
        }

        $usedForklifts = DB::table('events')
            ->where('event_type', 'ignitionOn')
            ->whereBetween('event_time', [$from, $to])
            ->whereIn('forklift_id', $forkliftIds)
            ->distinct('forklift_id')
            ->pluck('forklift_id')
            ->count();

        $inactivityPercentage = ($totalEquipment - $usedForklifts) / $totalEquipment;

        return number_format($inactivityPercentage * 100, 2);
    }
}
