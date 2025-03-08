<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Event;
use Carbon\Carbon;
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
use Illuminate\Support\Facades\DB;
use stdClass;

class DashboardController extends Controller
{

    protected $DashboardService;
    protected $TcDeviceService;

    public function __construct(DashboardService $DashboardService, TcDeviceService $TcDeviceService)
    {
        $this->DashboardService = $DashboardService;
        $this->TcDeviceService = $TcDeviceService;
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
                    $differenceInSeconds = number_format($deviceData->engineHours / 3600000, 1);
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

        $array = array_combine($keys, $values);
    }


    // public function working_hours(Request $request)
    // {
    //     $forklifts = Forklift::where('id', '>', 0)->with('device')->get();
    //     $device_ids = '';
    //     foreach ($forklifts as $key => $value) {
    //         if ($value->device != null) {
    //             $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
    //         }
    //     }
    //     $device_ids = substr($device_ids, 0, -1);
    //     $from = date('Y-m-d', strtotime('now'));
    //     $from = $from . 'T04:00:00Z';
    //     $to = date('Y-m-d', strtotime('+1 day'));
    //     $to = $to . 'T04:00:00Z';
    //     // $summary =  $this->TcDeviceService->summary($device_ids, $from, $to);
    //     $trips = $this->TcDeviceService->trips($device_ids, $from, $to);

    // $hours = 0;
    //     // dd($summary);
    //     foreach ($trips as $value) {
    //         $hours += (float) $value['totalDuration'];
    //     }
    //     // foreach ($summary as $value) {
    //     //     $hours += (float) $value->engineHours / 3600000;
    //     // }
    //     // "time": 5.368055555555555
    //     // dd($hours);
    //     $hours = $hours;
    //     return response()->json(['time' => $hours]);
    // }

    // public function working_hours(Request $request)
    // {
    //     $forklifts = Forklift::where('id', '>', 0)->with('device')->get();
    //     $total_hours = 0;

    //     $from = date('Y-m-d H-m-i', strtotime('now'));
    //     $to = date('Y-m-d H-m-i', strtotime('+1 day'));

    //     foreach ($forklifts as $forklift) {
    //         $events = Event::where('forklift_id', $forklift->id)
    //             ->whereBetween('event_time', [$from, $to])
    //             ->orderBy('event_time')
    //             ->get();

    //         if ($events->isEmpty()) {
    //             continue;
    //         }

    //         $firstEvent = $events->first();
    //         $lastEvent = $events->last();

    //         $firstPosition = json_decode($firstEvent->position);
    //         $lastPosition = json_decode($lastEvent->position);

    //         $firstAttributes = json_decode($firstPosition->attributes ?? '{}');
    //         $lastAttributes = json_decode($lastPosition->attributes ?? '{}');

    //         $startDisplacement = $firstAttributes->io449 ?? 0;
    //         $endDisplacement = $lastAttributes->io449 ?? 0;

    //         $displacementHours = ($endDisplacement - $startDisplacement) / 3600;

    //         $total_hours += max($displacementHours, 0);
    //     }
    //     return response()->json(['time' => $total_hours]);
    // }
    public function working_hours(Request $request)
    {
        // Adjust the from and to times by adding 4 hours
        $from = Carbon::now()->addHours(4)->startOfDay();
        $to = Carbon::now()->addHours(4)->endOfDay();

        // Query the events for all forklifts within the adjusted time range
        $events = Event::whereBetween('event_time', [$from, $to])
            ->orderBy('event_time')
            ->get()
            ->groupBy('forklift_id');

        $total_hours = 0;

        // Calculate the working hours for each forklift
        foreach ($events as $forkliftEvents) {
            if ($forkliftEvents->isEmpty()) {
                continue;
            }

            $firstEvent = $forkliftEvents->first();
            $lastEvent = $forkliftEvents->last();

            $firstPosition = json_decode($firstEvent->position);
            $lastPosition = json_decode($lastEvent->position);

            $firstAttributes = json_decode($firstPosition->attributes ?? '{}');
            $lastAttributes = json_decode($lastPosition->attributes ?? '{}');

            $startDisplacement = $firstAttributes->io449 ?? 0;
            $endDisplacement = $lastAttributes->io449 ?? 0;

            $displacementHours = ($endDisplacement - $startDisplacement) / 3600;

            $total_hours += max($displacementHours, 0);
        }

        return response()->json(['time' => $total_hours]);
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
        $data = $this->DashboardService->alarms($devices);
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
        // $expired = Maintenance::whereNull('completed_at')->where('maintenance_at', '<', date('Y-m-d H:i:s', strtotime('now')))->groupBy('forklift_id')->count();
        // $upToDate = Maintenance::where('completed_at', null)->where('maintenance_at', '>', date('Y-m-d H:i:s', strtotime('now')))->groupBy('forklift_id')->count();

        // $data = [];
        // $data['expired'] = $expired;
        // $data['upToDate'] = $upToDate;

        // return $data;

        $forklift = Forklift::leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'pending_maintenance', 'daily_observed', 'daily_observed.bad', 'general_hours', 'company', 'warehouse', 'latest_corrective')
            ->withCount(['total_inspections', 'observed_inspections'])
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
        // dd($response[0]->forklift);
        return $response;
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


    // public function utilization()
    // {
    //     $data = Forklift::where('id', '>', 0)->with('device')->get();

    //     $device_ids = '';
    //     foreach ($data as $value) {
    //         if ($value->device != null) {
    //             $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
    //         }
    //     }
    //     $device_ids = substr($device_ids, 0, -1);

    //     $from = date('Y-m-d', strtotime('now')) . 'T04:00:00Z';
    //     $to = date('Y-m-d', strtotime('+1 day')) . 'T04:00:00Z';

    //     $summary = $this->TcDeviceService->summary($device_ids, $from, $to);
    //     // dd($summary);
    //     $totalWorkingHours = 0;
    //     $totalOperatingHours = 0;
    //     $tc_device_ids = [];
    //     foreach ($summary as $deviceData) {
    //         $workingHours = number_format(($deviceData->engineHours) / 3600000, 1);
    //         $totalWorkingHours += (float) $workingHours;
    //         $tc_device_ids[] = $deviceData->deviceId;
    //     }

    //     $device_id = Device::where('tc_device_id', $tc_device_ids)->pluck('id');

    //     $forklift = Forklift::whereIn('device_id', $device_id)->pluck('id');

    //     $operators = DB::table('users')
    //         ->where('type', 'Forklift Operator')
    //         ->get();

    //     foreach ($operators as $operator) {
    //         $shift = DB::table('shifts')
    //             ->where('id', $operator->shift_id)
    //             ->first();

    //         $totalOperatingHours += !empty($shift) && !empty($shift->hours) ? $shift->hours : 8;
    //     }

    //     $fleetUtilization = 0;
    //     if ($totalOperatingHours > 0) {
    //         $fleetUtilization = $totalWorkingHours / $totalOperatingHours;
    //     }

    //     return number_format($fleetUtilization, 2);
    // }



    public function utilization()
    {


        $from = Carbon::now()->setHour(4)->setMinute(0)->setSecond(0);
        $to = Carbon::now();

        $forklifts = Forklift::all();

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
        $from = Carbon::now()->setHour(4)->setMinute(0)->setSecond(0);
        $to = Carbon::now();

        $totalEquipment = Forklift::count();

        if ($totalEquipment === 0) {
            return number_format(0, 2);
        }

        $usedForklifts = DB::table('events')
            ->where('event_type', 'ignitionOn')
            ->whereBetween('event_time', [$from, $to])
            ->distinct('forklift_id')
            ->pluck('forklift_id')
            ->count();

        $inactivityPercentage = ($totalEquipment - $usedForklifts) / $totalEquipment;

        return number_format($inactivityPercentage * 100, 2);
    }
}
