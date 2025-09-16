<?php

namespace App\Http\Controllers\User\RealTime;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\InspectionGroup;
use App\Models\InspectionQuestion;
use App\Models\Limit;
use App\Models\Parameter;
use App\Models\Shift;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Weight;
use App\Services\TcDeviceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use stdClass;
use Yajra\DataTables\DataTables;

class DashboardController extends Controller
{

    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }


    function convertStringToPattern($input)
    {
        return $input;

        if (strlen($input) % 2 !== 0) {
            return "Input string must have an even number of characters.";
        }
    }

    private function determineStatus($val)
    {
        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
            return "in_active";
        } elseif ($val->speed > 0 && isset($val->attributes->ignition) && $val->attributes->ignition == true) {
            return "moving";
        } elseif (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->speed == 0) {
            return "idle";
        } else {
            return "stopped";
        }
    }

    public function calculateScore($metric, $events, $limit, $weight, $total)
    {
        // dd($events);
        if ($metric > 0 && count($events) > 0 && $weight > 0) {
            $start = json_decode($events[0]->p_attributes)->io449 ?? 0;
            $end = json_decode($events[count($events) - 1]->p_attributes)->io449 ?? 0;
            $timeDifference = $end - $start;

            if ($timeDifference > 0) {
                $engineHours = $timeDifference / 3600;
                $engineHours = $engineHours < 1 ? 1 : $engineHours;
                $valuePerHour = $metric / $engineHours;
                $valueLimit = $valuePerHour - $limit;
                $valueLimit = $valueLimit < 0 ? 0 : $valueLimit;
                if ($total > 0) {
                    $deviation = $valueLimit / $total;
                } else {
                    $deviation = 0;
                }
                $score = $weight * $deviation;

                $score = $weight - $score;

                return round($score, 2);
            }
        }
        return 0;
    }

    public function operationalControl(Request $request)
    {
        $forkliftQuery = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'daily_checklist', 'company', 'warehouse', 'daily_observed.bad', 'last_time_checklist.operator');

        $warehouses = User::where('type', "Forklift Operator")->where('company_id', Auth::user()->company_id)->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = $request->warehouse_id ?? 0;
        if ($warehouse_id != 0) {
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }

        $perPage = $request->input('perPage', 10);
        // dd($perPage ?? 10);
        $perPage = $perPage ?? 10;
        $forklift = $forkliftQuery->paginate($perPage);

        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime('now')));

        $operators = User::where('type', 'Forklift Operator')->get()->keyBy('ibutton_key');

        $data = $this->TcDeviceService->positions();
        $response = [];
        $device_ids = [];

        foreach ($forklift as $value) {
            $object = new stdClass();
            $object->forklift = $value;
            $object->position = null;
            $object->working_hours = 0;
            $object->forklift->current_operator = '';

            if ($value->device) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $device_ids[] = $val->deviceId;
                        $object->position = $val;

                        if (isset($val->attributes->driverUniqueId)) {
                            $result = $this->convertStringToPattern($val->attributes->driverUniqueId);
                            if (isset($operators[$result])) {
                                $object->forklift->current_operator = $operators[$result]->name;
                            }
                        }
                        $object->position->status = $this->determineStatus($val);
                        break;
                    }
                }
            }

            $response[] = $object;
        }

        $device_ids_str = 'deviceId=' . implode('&deviceId=', $device_ids);
        $data = $this->TcDeviceService->alarms($device_ids_str, $from, $to);
        // dd($data,$from, $to,$device_ids);
        $events = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);
        $summary = $this->TcDeviceService->summary($device_ids_str, $from, $to);

        foreach ($response as &$object) {
            $object->totalExitGeofence = 0;
            foreach ($events as $event) {
                if ($object->position && $object->position->deviceId == $event->deviceid) {
                    $object->totalExitGeofence++;
                }
            }

            foreach ($data as $val) {
                if (isset($object->position->deviceId) && $object->position->deviceId == $val['deviceId']) {
                    // dd($val,$object);
                    $object->braking = $val['hardBreaking'];
                    $object->impacts = $val['impacts'];
                    $object->accelerations = $val['harshAcceleration'];
                    $object->overspeed = $val['OverSpeed'];
                    $object->idle = $val['idle'];
                    $object->cornering = $val['harshCornering'];
                }
            }

            $object->working_hours = 0;
            foreach ($summary as $val) {
                if ($object->position && $object->position->deviceId == $val->deviceId) {
                    $object->working_hours = $val->engineHours / (3600 * 1000);
                }
            }
            // dd($object);
        }
        if ($request->has('by_warehouse')) {
            $groupedResponse = [];
            foreach ($response as $item) {
                $warehouseName = $item->forklift->warehouse ? $item->forklift->warehouse->name : 'No Warehouse';

                if (!isset($groupedResponse[$warehouseName])) {
                    $groupedResponse[$warehouseName] = [
                        'warehouse' => $warehouseName,
                        'totalExitGeofence' => 0,
                        'working_hours' => 0,
                        'idle' => 0,
                        'braking' => 0,
                        'accelerations' => 0,
                        'overspeed' => 0,
                        'cornering' => 0,
                        'impacts' => 0,
                        'equipment_count' => 0,
                        'operator_ids' => [],
                        'nr_checklist' => 0,
                    ];
                }

                $groupedResponse[$warehouseName]['equipment_count'] += 1;

                $operatorIds = explode(',', $item->forklift->operator_id ?? '');
                $operatorIds = array_filter($operatorIds);
                foreach ($operatorIds as $opId) {
                    $groupedResponse[$warehouseName]['operator_ids'][] = $opId;
                }

                $groupedResponse[$warehouseName]['nr_checklist'] += $item->forklift->total_inspections_count ?? 0;

                $groupedResponse[$warehouseName]['totalExitGeofence'] += $item->totalExitGeofence ?? 0;
                $groupedResponse[$warehouseName]['working_hours'] += $item->working_hours ?? 0;
                $groupedResponse[$warehouseName]['idle'] += $item->idle ?? 0;
                $groupedResponse[$warehouseName]['braking'] += $item->braking ?? 0;
                $groupedResponse[$warehouseName]['accelerations'] += $item->accelerations ?? 0;
                $groupedResponse[$warehouseName]['overspeed'] += $item->overspeed ?? 0;
                $groupedResponse[$warehouseName]['cornering'] += $item->cornering ?? 0;
                $groupedResponse[$warehouseName]['impacts'] += $item->impacts ?? 0;
            }

            foreach ($groupedResponse as $key => $data) {
                $operatorIds = $data['operator_ids'];
                $groupedResponse[$key]['operator_count'] = count(array_unique($operatorIds));
                unset($groupedResponse[$key]['operator_ids']);
            }

            $groupedResponse = array_values($groupedResponse);

            $currentPage = $request->input('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $paginatedData = array_slice($groupedResponse, $offset, $perPage);

            $response = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginatedData,
                count($groupedResponse),
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
            // dd($paginatedData,$groupedResponse);

            return view('user.real_time.bywarehouse.operational.control', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
        }

        // dd($response);
        return view('user.real_time.dashboard.operational.control', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function operationalMaintenance(Request $request)
    {
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = date('Y-m-d H:i:s', strtotime($current_date . ' 00:00:00 +4 hours'));
        $to = date('Y-m-d H:i:s', strtotime($current_date . ' 23:59:59 +4 hours'));

        $forkliftids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $forkliftQuery = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'last_time_checklist', 'pending_maintenance', 'daily_observed', 'daily_observed.bad', 'general_hours', 'company', 'warehouse', 'latest_corrective')
            ->withCount([
                'total_inspections',
                'observed_inspections',
                'completed_corrective' => function ($query) use ($from, $to) {
                    $query->where('completed_at', '>=', $from)
                        ->where('completed_at', '<=', $to);
                }
            ]);

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }


        $perPage = $request->input('perPage', 10);
        // dd($perPage ?? 10);
        $perPage = $perPage ?? 10;
        $forklift = $forkliftQuery->paginate($perPage);

        $device_ids = '';
        $data = $this->TcDeviceService->positions();
        $tc_devices = $this->TcDeviceService->getAll();
        $response = [];
        $device_array = [];

        foreach ($forklift as $value) {
            $object = new stdClass();
            $object->forklift = $value;
            $object->position = null;

            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $object->position = $val;
                        $object->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;

                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "moving";
                        } elseif (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0) {
                            $object->position->status = "idle";
                        } else {
                            $object->position->status = "stopped";
                        }

                        foreach ($tc_devices as $tc_device) {
                            if ($tc_device->id == $value->device->tc_device_id) {
                                $object->engineKill = !isset($tc_device->attributes->engineKill) ? 0 : ($tc_device->attributes->engineKill == 0 ? 0 : 1);
                            }
                        }
                        $device_ids .= "deviceId=" . $val->deviceId . "&";
                        $device_array[] = $val->deviceId;
                        break;
                    }
                }
            }

            $response[] = $object;
        }

        $device_ids = rtrim($device_ids, "&");
        // dd($device_ids);

        $events = Event::whereIn('forklift_id', $forkliftids)
            ->where('event_type', 'ignitionOn')
            ->whereBetween('event_time', [$current_date . 'T04:00:00Z', date('Y-m-d\TH:i:s\Z', strtotime('+4 hours'))])
            ->groupBy('forklift_id')
            ->selectRaw('forklift_id, COUNT(*) as ignition_count')
            ->get()
            ->pluck('ignition_count', 'forklift_id')->toArray();
        // dd($events);
        $data = $this->TcDeviceService->maintenanceAlarmsCount($device_ids, $current_date . 'T04:00:00Z', date('Y-m-d\TH:i:s\Z', strtotime('+4 hours')));
        // $events = $this->TcDeviceService->getIgnitionOn($device_ids, $from, $to);
        foreach ($response as $value) {
            // dd($value);
            $value->temperature = 0;
            $value->oil = 0;
            $value->transmission = 0;
            $value->ignitionCount = isset($events[$value->forklift->id]) ? $events[$value->forklift->id] : 0;



            foreach ($data as $val) {
                if ($value->position != null && $value->position->deviceId == $val['deviceId']) {
                    $value->temperature = $val['temperature'];
                    $value->oil = $val['oil'];
                    $value->transmission = $val['transmission'];
                }
            }
        }
        if ($request->has('by_warehouse')) {
            $groupedResponse = [];
            foreach ($response as $item) {
                $warehouseName = $item->forklift->warehouse ? $item->forklift->warehouse->name : 'No Warehouse';
                if (!isset($groupedResponse[$warehouseName])) {
                    $groupedResponse[$warehouseName] = [
                        'warehouse' => $warehouseName,
                        'ignitionCount' => 0,
                        'temperature' => 0,
                        'oil' => 0,
                        'transmission' => 0,
                        'completed_corrective_count' => 0,
                        'daily_observed_bad_count' => 0,
                        'total_inspections_count' => 0,
                        'observed_inspections_count' => 0,
                        'equipment_count' => 0,
                    ];
                }
                $groupedResponse[$warehouseName]['equipment_count'] += 1;
                $groupedResponse[$warehouseName]['ignitionCount'] += $item->ignitionCount ?? 0;
                $groupedResponse[$warehouseName]['temperature'] += $item->temperature ?? 0;
                $groupedResponse[$warehouseName]['oil'] += $item->oil ?? 0;
                $groupedResponse[$warehouseName]['transmission'] += $item->transmission ?? 0;
                $groupedResponse[$warehouseName]['completed_corrective_count'] += $item->forklift->completed_corrective_count ?? 0;
                $groupedResponse[$warehouseName]['daily_observed_bad_count'] += isset($item->forklift->daily_observed) ? count($item->forklift->daily_observed->bad) : 0;
                $groupedResponse[$warehouseName]['total_inspections_count'] += $item->forklift->total_inspections_count ?? 0;
                $groupedResponse[$warehouseName]['observed_inspections_count'] += $item->forklift->observed_inspections_count ?? 0;
            }

            $groupedResponse = array_values($groupedResponse);

            // Paginate the grouped data
            $currentPage = $request->input('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $paginatedData = array_slice($groupedResponse, $offset, $perPage);

            $response = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginatedData,
                count($groupedResponse),
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );

            return view('user.real_time.bywarehouse.operational.maintenance', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
        }
        // dd($response[0]);
        return view('user.real_time.dashboard.operational.maintenance', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }


    private function parseShiftTime(string $time, Carbon $referenceDate): Carbon
    {
        [$hours, $minutes] = explode(':', $time);

        return Carbon::createFromTime(
            $hours,
            $minutes,
            0,
            'America/La_Paz'
        )->setDate(
            $referenceDate->year,
            $referenceDate->month,
            $referenceDate->day
        );
    }
    public function operationalProductivity(Request $request)
    {
        ini_set('memory_limit', '4096M');
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = date('Y-m-d\T04:00:00\Z', strtotime($current_date));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours'));

        // dd($from,$to);                  
        $forkliftQuery = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse');

        // dd($forkliftQuery->count());

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }


        $perPage = $request->input('perPage', 10);
        $perPage = $perPage ?? 10;

        if ($request->has('by_warehouse')) {
            $forklift = $forkliftQuery->get();
        } else {
            $forklift = $forkliftQuery->paginate($perPage);
        }
        // dd($forklift);

        $device_ids = '';
        $operators = User::where('type', 'Forklift Operator')->with('shift')->get();
        $data = $this->TcDeviceService->positions();
        $response = [];
        $device_array = [];
        $found_position = 0;

        // $closestPositions = DB::connection('server_db')->table('tc_positions')
        //     ->select('id', 'deviceid', 'attributes', 'serverTime')
        //     ->whereRaw("(ABS(TIMESTAMPDIFF(SECOND, serverTime, ?)))", [$from])
        //     ->orderByRaw("ABS(TIMESTAMPDIFF(SECOND, serverTime, ?))", [$from])
        //     ->groupBy('deviceid')
        //     ->get();

        // $closestPositions = Event::select('forklift_id', 'position', 'created_at')
        //     ->whereRaw("(ABS(TIMESTAMPDIFF(SECOND, created_at, ?)))", [$from])
        //     ->orderByRaw("ABS(TIMESTAMPDIFF(SECOND, created_at, ?))", [$from])
        //     // ->groupBy('forklift_id')
        //     // ->orderBy('created_at','desc')
        //     ->get()->groupBy('forklift_id');
        $closestPositions = Event::select('forklift_id', 'position', 'created_at')
            ->where('created_at', '>', $from)
            ->orderBy('created_at')
            ->get()
            ->groupBy('forklift_id');

        // dd($closestPositions[9][0],$closestPositions[9][1],$closestPositions[9][2]);

        $driverChanged = Event::select('forklift_id', DB::raw('COUNT(DISTINCT operator_id) as operator_count'))
            ->where('event_type', 'driverChanged')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('forklift_id')
            ->get()->pluck('operator_count', 'forklift_id');


        // dd($driverChanged);

        $now = Carbon::now('America/La_Paz');

        // 1. Get shift boundaries for the company
        $shifts = Shift::whereNull('company_id')->get();
        $earliestStart = $shifts->min('start') ?? '08:00';
        $latestEnd = $shifts->max('end') ?? '16:00';


        $shiftStart = $this->parseShiftTime($earliestStart, $now);
        $shiftEnd = $this->parseShiftTime($latestEnd, $now);

        // Handle overnight shifts
        if ($shiftEnd->lt($shiftStart)) {
            $shiftEnd->addDay();
        }

        // Calculate operating hours (from shift start to current time, but not beyond shift end)
        $currentEnd = $now->gte($shiftStart) ? min($now, $shiftEnd) : $shiftStart;
        $operatingHours = ($shiftStart->diffInMinutes($currentEnd) / 60) ?? 8;
        $operatingHours = $operatingHours == 0 ? 1 : $operatingHours;


        // dd(json_decode(json_decode($closestPositions[9][0]->position)->attributes));

        // dd($closestPositions);
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $found_position = 1;
                        $device_ids .= "deviceId=" . $val->deviceId . "&";
                        array_push($device_array, $val->deviceId);

                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->position = $val;
                        $object->forklift->current_operator = '';
                        $object->forklift->shift = null;
                        $shift_hours = 0;

                        // $object->position->serverTime = date('Y-m-d H:i:s',strtotime($object->position->serverTime . ' +4 hours'));

                        foreach ($operators as $operator) {
                            if (isset($val->attributes->driverUniqueId)) {
                                $result = $this->convertStringToPattern($val->attributes->driverUniqueId);
                                if ($operator->ibutton_key == $result) {
                                    $object->forklift->current_operator = $operator->name;
                                    $shift_hours += $operator->shift != null ? $operator->shift->hours : 0;
                                }
                            }
                        }

                        $object->forklift->shift = $shift_hours;
                        $object->working_hours = 0;
                        $object->drivingProductivity = 0;
                        $object->workingProductivity = 0;

                        if (isset($closestPositions[$value->id][0])) {
                            $start_position = json_decode($closestPositions[$value->id][0]->position);
                        } else {
                            $start_position = $this->TcDeviceService->getPositionAtTime($val->deviceId, $from);
                        }




                        if (isset($closestPositions[$value->id]) && isset($closestPositions[$value->id][count($closestPositions[$value->id]) - 1])) {
                            $end_position = json_decode($closestPositions[$value->id][count($closestPositions[$value->id]) - 1]->position);
                        } else {
                            $end_position = $this->TcDeviceService->getPositionAtTime($val->deviceId, $to);
                        }

                        $attributes = json_decode($start_position->attributes);
                        $endattributes = json_decode($end_position->attributes);
                        if (isset($val->attributes->io449) && isset($attributes->io449)) {
                            // dd($start_position);
                            $object->movement_hours = ($endattributes->io449 - $attributes->io449) / 3600;
                            $object->working_hours = ($endattributes->hours - $attributes->hours) / 3600000;
                            $object->workingProductivity = $object->working_hours * 100 / $operatingHours;
                            $object->workingProductivity = $object->workingProductivity > 100 ? 100 : $object->workingProductivity;
                            $object->drivingProductivity = $object->working_hours > 0 ? $object->movement_hours * 100 / $object->working_hours : 0;
                            $object->drivingProductivity = $object->drivingProductivity > 100 ? 100 : $object->drivingProductivity;
                            //    dd($object);
                        } else {
                            $object->movement_hours = 0;
                        }



                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "moving";
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0 && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "idle";
                        } else if (
                            (!isset($val->attributes->motion) || (isset($val->attributes->motion) && $val->attributes->motion == 0))
                            && (!isset($val->attributes->ignition) || (isset($val->attributes->ignition) && $val->attributes->ignition == 0))
                            && (strtotime($val->serverTime) >= strtotime('-1 hour'))
                        ) {
                            $object->position->status = "stopped";
                        }

                        array_push($response, $object);
                        break;
                    }
                }

                if ($found_position == 0) {
                    $object = new stdClass();
                    $object->forklift = $value;
                    $object->position = null;
                    $object->working_hours = 0;
                    $object->drivingProductivity = 0;
                    $object->workingProductivity = 0;
                    $object->movement_hours = 0;
                    array_push($response, $object);
                } else {
                    $found_position = 0;
                }
            } else {
                $object = new stdClass();
                $object->forklift = $value;
                $object->position = null;
                $object->movement_hours = 0;
                $object->working_hours = 0;
                $object->drivingProductivity = 0;
                $object->workingProductivity = 0;
                array_push($response, $object);
            }
        }

        $device_ids = substr($device_ids, 0, -1);

        $data = $this->TcDeviceService->alarms($device_ids, $from, $to);
        $trips = $this->TcDeviceService->trips($device_ids, $from, $to);
        // $summary = $this->TcDeviceService->summary($device_ids, $from, $to);

        foreach ($response as $key => $value) {
            // dd($value);  
            $shift_hours = (int) ($value->forklift->shift != 0 ? $value->forklift->shift : 8);

            $response[$key]->braking = 0;
            $response[$key]->impacts = 0;
            $response[$key]->idle = 0;
            $response[$key]->accelerations = 0;

            foreach ($data as $val) {
                if ($value->position != null && $value->position->deviceId == $val['deviceId']) {
                    $response[$key]->braking = $val['hardBreaking'];
                    $response[$key]->impacts = $val['impacts'];
                    $response[$key]->accelerations = $val['harshAcceleration'];
                    $response[$key]->idle = $val['idle'];
                }
            }


            // $response[$key]->workingProductivity = 0;
            $response[$key]->distanceTravelled = 0;
            // $response[$key]->drivingProductivity = 0;
            $response[$key]->movingTime = 0;
            $response[$key]->utilization = 0;
            $response[$key]->ignitionTime = 0;

            if ($value->position != null) {
                foreach ($trips as $t => $trip) {
                    if ($t == $value->position->deviceId) {
                        $response[$key]->ignitionTime = (float) $trip['totalDuration'];
                        $response[$key]->movingTime = $trip['totalDuration'];
                        $response[$key]->utilization = $trip['totalDuration'] * 100 / (8 * (isset($driverChanged[$value->forklift->id]) ? $driverChanged[$value->forklift->id] : 1));
                        $response[$key]->utilization = min($response[$key]->utilization, 100);
                        $response[$key]->operators_count = isset($driverChanged[$value->forklift->id]) ? $driverChanged[$value->forklift->id] : 0;
                        $response[$key]->distanceTravelled = $trip['totalDistance'];
                    }
                }
            }

            // $response[$key]->working_hours = 0;
            // // dd($response[$key]);
            // foreach ($summary as $val) {
            //     if ($value->position != null && $value->position->deviceId == $val->deviceId) {
            //         $response[$key]->working_hours = $val->engineHours / (3600 * 1000);
            //         $response[$key]->workingProductivity = $response[$key]->working_hours * 100 / $operatingHours ;
            //         $response[$key]->drivingProductivity =    $response[$key]->working_hours * 100 / $response[$key]->movement_hours;
            //     }
            // }
        }
        // dd($response);
        if ($request->has('by_warehouse')) {
            $groupedResponse = [];
            $totalForklifts = count($response);
            foreach ($response as $item) {
                $warehouseName = $item->forklift->warehouse ? $item->forklift->warehouse->name : 'No Warehouse';

                if (!isset($groupedResponse[$warehouseName])) {
                    $groupedResponse[$warehouseName] = [
                        'warehouse' => $warehouseName,
                        'total_equipments' => 0,
                        'total_equipments_used' => 0,
                        'total_utilization' => 0,
                        'total_idle' => 0,
                        'total_ignition' => 0,
                        'total_working_hours' => 0,
                        'total_movement_hours' => 0,
                        'total_load_weight' => 0,
                        'total_idle_alarms' => 0,
                    ];
                }

                $groupedResponse[$warehouseName]['total_equipments'] += 1;
                $groupedResponse[$warehouseName]['total_equipments_used'] += $item->working_hours > 0 ? 1 : 0;
                $groupedResponse[$warehouseName]['total_utilization'] += $item->forklift->status == 'Maintenance' ? 0 : 100;
                $groupedResponse[$warehouseName]['total_idle'] += (int) $item->idle;
                $groupedResponse[$warehouseName]['total_ignition'] += (int) $item->utilization;
                $groupedResponse[$warehouseName]['total_working_hours'] += $item->working_hours ?? 0;
                $groupedResponse[$warehouseName]['total_movement_hours'] += $item->movement_hours ?? 0;
                $groupedResponse[$warehouseName]['total_load_weight'] += $item->load_weight ?? 0;
                $groupedResponse[$warehouseName]['total_idle_alarms'] += $item->idle_alarms ?? 0;
            }

            // Calculate averages and totals
            foreach ($groupedResponse as &$warehouse) {
                $warehouse['average_working_productivity'] = $warehouse['total_working_hours'] * 100 / ($operatingHours * $totalForklifts);
                $warehouse['average_working_productivity'] = $warehouse['average_working_productivity'] > 100 ? 100 : $warehouse['average_working_productivity'];
                $warehouse['average_driving_productivity'] = $warehouse['total_working_hours'] > 0 ? $warehouse['total_movement_hours'] * 100 / $warehouse['total_working_hours'] : 0;
                $warehouse['average_driving_productivity'] = $warehouse['average_driving_productivity'] > 100 ? 100 : $warehouse['average_driving_productivity'];
                $warehouse['average_load_productivity'] = 0;
                $warehouse['average_potential_use'] = $warehouse['total_working_hours'] / 24;
                $warehouse['total_idle_alarms'] = $warehouse['total_idle_alarms']; // Already in minutes
            }

            $groupedResponse = array_values($groupedResponse);

            $currentPage = $request->input('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $paginatedData = array_slice($groupedResponse, $offset, $perPage);

            $response = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginatedData,
                count($groupedResponse),
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );

            return view('user.real_time.bywarehouse.operational.productivity', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
        }
        // dd($response[0]);
        return view('user.real_time.dashboard.operational.productivity', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function operationalSecurity(Request $request)
    {
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = new DateTime($current_date . 'T04:00:00Z');
        $to = new DateTime($current_date . 'T23:59:59Z');

        $from->modify('+4 hours');
        $to->modify('+4 hours');

        $from = $from->format('Y-m-d\TH:i:s\Z');
        $to = $to->format('Y-m-d\TH:i:s\Z');

        $forkliftQuery = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->withCount([
                'inspections as inspections_count' => function ($query) use ($from, $to) {
                    $query->whereBetween('created_at', [$from, $to]);
                }
            ])
            ->with('device', 'company', 'warehouse', 'daily_checklist', 'daily_observed', 'daily_observed.bad', 'daily_observed.good', 'pending_maintenance');

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }

        $perPage = $request->input('perPage', 10);
        $perPage = $perPage ?? 10;

        $forklift = $forkliftQuery->paginate($perPage);

        $device_ids = '';
        $data = $this->TcDeviceService->positions();
        $operators = User::where('type', 'Forklift Operator')->get();
        $response = [];
        $found_position = 0;
        $device_array = [];
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $found_position = 1;
                        $device_ids .= "deviceId=" . $val->deviceId . "&";
                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->position = $val;
                        $object->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                        $object->forklift->current_operator = '';
                        foreach ($operators as $operator) {
                            if (isset($val->attributes->driverUniqueId)) {
                                $result = $this->convertStringToPattern($val->attributes->driverUniqueId);
                                if ($operator->ibutton_key == $result) {
                                    $object->forklift->current_operator = $operator;
                                }
                            }
                        }
                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "moving";
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0 && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "idle";
                        } else if ((!isset($val->attributes->motion) || (isset($val->attributes->motion) && $val->attributes->motion == 0)) && (!isset($val->attributes->ignition) || (isset($val->attributes->ignition) && $val->attributes->ignition == 0)) && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "stopped";
                        }
                        array_push($device_array, $object->position->deviceId);
                        array_push($response, $object);
                        break;
                    }
                }
                if ($found_position == 0) {
                    $object = new stdClass();
                    $object->forklift = $value;
                    $object->position = null;
                    // dd($object);
                    array_push($response, $object);
                } else {
                    $found_position = 0;
                }
            } else {
                $object = new stdClass();
                $object->forklift = $value;
                $object->position = null;
                // dd($object);
                array_push($response, $object);
            }
        }
        $device_ids = substr($device_ids, 0, -1);

        $data = $this->TcDeviceService->alarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        $events = $this->TcDeviceService->getExitGeofence($device_ids, $from, $to);

        foreach ($response as $key => $value) {

            $value->totalExitGeofence = 0;
            foreach ($events as $event) {
                if ($value->position && $value->position->deviceId == $event->deviceid) {
                    $value->totalExitGeofence++;
                }
            }

            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking = $val['hardBreaking'];
                        $response[$key]->impacts = $val['impacts'];
                        $response[$key]->accelerations = $val['harshAcceleration'];
                    }
                } else {
                    $response[$key]->braking = 0;
                    $response[$key]->impacts = 0;
                    $response[$key]->accelerations = 0;
                }
            }
        }

        if ($request->has('by_warehouse')) {
            $groupedResponse = [];
            foreach ($response as $item) {
                $warehouseName = $item->forklift->warehouse ? $item->forklift->warehouse->name : 'No Warehouse';
                if (!isset($groupedResponse[$warehouseName])) {
                    $groupedResponse[$warehouseName] = [
                        'warehouse' => $warehouseName,
                        'totalExitGeofence' => 0,
                        'daily_checklist_count' => 0,
                        'daily_observed_good_count' => 0,
                        'daily_observed_bad_count' => 0,
                        'braking' => 0,
                        'impacts' => 0,
                        'accelerations' => 0,
                        'total_equipments' => 0,
                    ];
                }
                $groupedResponse[$warehouseName]['total_equipments'] += 1;
                $groupedResponse[$warehouseName]['totalExitGeofence'] += $item->totalExitGeofence ?? 0;
                $groupedResponse[$warehouseName]['daily_checklist_count'] += $item->forklift->daily_checklist != null ? 1 : 0;
                $groupedResponse[$warehouseName]['daily_observed_good_count'] += isset($item->forklift->daily_observed) ? count($item->forklift->daily_observed->good) : 0;
                $groupedResponse[$warehouseName]['daily_observed_bad_count'] += isset($item->forklift->daily_observed) ? count($item->forklift->daily_observed->bad) : 0;
                $groupedResponse[$warehouseName]['braking'] += $item->braking ?? 0;
                $groupedResponse[$warehouseName]['impacts'] += $item->impacts ?? 0;
                $groupedResponse[$warehouseName]['accelerations'] += $item->accelerations ?? 0;
            }

            // Convert grouped data to array for pagination
            $groupedResponse = array_values($groupedResponse);

            // Paginate the grouped data
            $currentPage = $request->input('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $paginatedData = array_slice($groupedResponse, $offset, $perPage);

            $response = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginatedData,
                count($groupedResponse),
                $perPage,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );

            return view('user.real_time.bywarehouse.operational.security', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
        }

        return view('user.real_time.dashboard.operational.security', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function documentForklift(Request $request)
    {
        $forkliftQuery = Forklift::select('forklifts.*', DB::raw('operator_names.operator_names'))
            ->where('company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse');

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }
        $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

        $device_ids = '';
        $data = $this->TcDeviceService->positions();
        $response = [];
        $found_position = 0;
        $device_array = [];
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $found_position = 1;
                        $device_ids .= "deviceId=" . $val->deviceId . "&";
                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->position = $val;
                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "moving";
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0 && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "idle";
                        } else if ((!isset($val->attributes->motion) || (isset($val->attributes->motion) && $val->attributes->motion == 0)) && (!isset($val->attributes->ignition) || (isset($val->attributes->ignition) && $val->attributes->ignition == 0)) && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "stopped";
                        }
                        array_push($device_array, $object->position->deviceId);
                        array_push($response, $object);
                        break;
                    }
                }
                if ($found_position == 0) {
                    $object = new stdClass();
                    $object->forklift = $value;
                    $object->position = null;
                    array_push($response, $object);
                } else {
                    $found_position = 0;
                }
            } else {
                $object = new stdClass();
                $object->forklift = $value;
                $object->position = null;
                array_push($response, $object);
            }
        }
        $device_ids = substr($device_ids, 0, -1);
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = new DateTime($current_date . 'T04:00:00Z');
        $to = new DateTime($current_date . 'T23:59:59Z');

        $from->modify('+4 hours');
        $to->modify('+4 hours');

        $from = $from->format('Y-m-d\TH:i:s\Z');
        $to = $to->format('Y-m-d\TH:i:s\Z');
        $data = $this->TcDeviceService->alarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        foreach ($response as $key => $value) {
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking = $val['hardBreaking'];
                        $response[$key]->impacts = $val['impacts'];
                        $response[$key]->accelerations = $val['harshAcceleration'];
                    }
                } else {
                    $response[$key]->braking = 0;
                    $response[$key]->impacts = 0;
                    $response[$key]->accelerations = 0;
                }
            }
        }

        return view('user.real_time.dashboard.documents.forklift', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function documentOperator(Request $request)
    {
        $operatorQuery = User::where('type', "Forklift Operator")->where('company_id', Auth::user()->company_id)->with('company', 'warehouse');

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $operatorQuery->where('warehouse_id', $warehouse_id);
        }
        $operator = $operatorQuery->paginate($request->input('perPage', 10));
        return view('user.real_time.dashboard.documents.operator', compact('operator', 'warehouses', 'warehouse_id'));
    }

    public function documentWarehouse(Request $request)
    {
        $warehouse = Warehouse::where('company_id', Auth::user()->company_id)->with('company')->paginate($request->input('perPage', 10));
        return view('user.real_time.dashboard.documents.warehouse', compact('warehouse'));
    }

    public function performanceForklift(Request $request)
    {
        ini_set('memory_limit', '4096M');

        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours'));

        // dd($from,$to);

        $forkliftQuery = Forklift::where('company_id', Auth::user()->company_id)
            ->with('pending_maintenance', 'general_hours')
            ->withCount('expired_general', 'expired_preventive', 'expired_corrective');

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }

         $perPage = $request->input('perPage', 10);
        $perPage = $perPage ?? 10;

        $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

        $device_ids = '';
        $data = $this->TcDeviceService->positions();
        $response = [];
        $found_position = 0;
        $device_array = [];

        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $found_position = 1;
                        $device_ids .= "deviceId=" . $val->deviceId . "&";
                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->position = $val;
                        $object->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "moving";
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0 && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "idle";
                        } else if ((!isset($val->attributes->motion) || (isset($val->attributes->motion) && $val->attributes->motion == 0)) && (!isset($val->attributes->ignition) || (isset($val->attributes->ignition) && $val->attributes->ignition == 0)) && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "stopped";
                        }
                        array_push($device_array, $object->position->deviceId);
                        array_push($response, $object);
                        break;
                    }
                }
                if ($found_position == 0) {
                    $object = new stdClass();
                    $object->forklift = $value;
                    $object->position = null;
                    array_push($response, $object);
                } else {
                    $found_position = 0;
                }
            } else {
                $object = new stdClass();
                $object->forklift = $value;
                $object->position = null;
                array_push($response, $object);
            }
        }

        $device_ids_str = 'deviceId=' . implode('&deviceId=', $device_array);
        $alarms = $this->TcDeviceService->alarms($device_ids_str, $from, $to);
        $exitGeofenceEvents = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);

        // dd($alarms);
        foreach ($response as &$res) {
            $res->totalExitGeofence = 0;
            foreach ($exitGeofenceEvents as $event) {
                if ($res->position && $res->position->deviceId == $event->deviceid) {
                    $res->totalExitGeofence++;
                }
            }

            foreach ($alarms as $val) {
                if ($res->position && $res->position->deviceId == $val['deviceId']) {
                    $res->braking = $val['hardBreaking'];
                    $res->impacts = $val['impacts'];
                    $res->accelerations = $val['harshAcceleration'];
                    $res->overspeed = $val['OverSpeed'];
                    $res->idle = $val['idle'];
                    $res->cornering = $val['harshCornering'];
                }
            }
        }
        // dd($response[0]);
        return view('user.real_time.dashboard.performance.equipment', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function performanceOperator(Request $request)
    {
        ini_set('memory_limit', '4096M');
        // if ($request->ajax()) {
        $operatorQuery = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator")->with('company', 'warehouse', 'daily_inspection');
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $operatorQuery->where('warehouse_id', $warehouse_id);
        }
         $perPage = $request->input('perPage', 10);
        $perPage = $perPage ?? 10;

        $operator = $operatorQuery->paginate($request->input('perPage', 10));

        $device_ids = [];
        $operators_ids = [];
        $response = [];
        foreach ($forklift as $value) {
            if (isset($value->device)) {
                // $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
                array_push($device_ids, $value->device->tc_device_id);
            }
        }

        foreach ($operator as $value) {
            array_push($operators_ids, $value->id);
        }

        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours'));

        $fromDate = new DateTime($from);
        $toDate = new DateTime($to);
        $difference = $fromDate->diff($toDate)->days + 1;

        $inspections = ForkliftInspection::whereIn('operator_id', $operators_ids)
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $device_ids_str = 'deviceId=' . implode('&deviceId=', $device_ids);
        $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, $to);
        $exitGeofenceEvents = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);

        $counter = 0;
        foreach ($operator as $key => $value) {
            $response[$key] = $value;
            $response[$key]->braking = 0;
            $response[$key]->impacts = 0;
            $response[$key]->accelerations = 0;
            $response[$key]->speed = 0;
            $response[$key]->idle = 0;
            $response[$key]->cornering = 0;
            $response[$key]->totalExitGeofence = 0;

            $response[$key]->daily_inspection = $difference;
            $response[$key]->total_inspection = 0;
            foreach ($inspections as $ins) {
                if ($ins->operator_id == $value->id) {
                    $response[$key]->daily_inspection = $difference - $ins->count;
                    $response[$key]->total_inspection++;
                }
            }

            foreach ($data as $d) {
                foreach ($d['hardBreaking'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->braking++;
                        $counter++;
                    }
                }
                foreach ($d['impacts'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->impacts++;
                        $counter++;
                    }
                }
                foreach ($d['harshAcceleration'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->accelerations++;
                        $counter++;
                    }
                }
                foreach ($d['OverSpeed'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->speed++;
                        $counter++;
                    }
                }
                foreach ($d['idle'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->idle++;
                        $counter++;
                    }
                }
                foreach ($d['hardCornering'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->cornering++;
                        $counter++;
                    }
                }
            }

            foreach ($exitGeofenceEvents as $event) {
                foreach ($forklift as $fl) {
                    if ($fl->device && $fl->device->tc_device_id == $event->deviceid) {
                        if ($fl->operator_id == $value->id) {
                            $response[$key]->totalExitGeofence++;
                        }
                    }
                }
            }
        }
        // dd($response);
        return view('user.real_time.dashboard.performance.operator', compact('response', 'operator', 'warehouses', 'warehouse_id'));
    }


    public function performanceWarehouse(Request $request)
    {
        // dd($request->all());
        ini_set('memory_limit', '4096M');
        $warehouseQuery = Warehouse::where('company_id', Auth::user()->company_id)->with('company');
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();

        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $warehouseQuery->where('warehouse_id', $warehouse_id);
        }
        $warehouse = $warehouseQuery->paginate($request->input('perPage', 10));

        $device_ids = [];
        $warehouse_ids = [];
        $response = [];
        foreach ($forklift as $value) {
            if (isset($value->device)) {
                array_push($device_ids, $value->device->tc_device_id);
            }
        }

        foreach ($warehouse as $value) {
            array_push($warehouse_ids, $value->id);
        }
        // dd($warehouse_ids);

        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours'));

        $fromDate = new DateTime($from);
        $toDate = new DateTime($to);
        $difference = $fromDate->diff($toDate)->days + 1;

        // dd($from,$to);
        $device_ids_str = 'deviceId=' . implode('&deviceId=', $device_ids);
        // $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, $to);
        // $exitGeofenceEvents = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);

        $events = Event::whereBetween('event_time', [$fromDate, $toDate])
            ->whereIn('warehouse_id', $warehouse_ids)
            ->whereIn('event_type', ['hardCornering', 'hardBraking', 'crash detection', 'OverSpeed', 'Idle', 'hardAcceleration', 'geofenceExit'])
            ->get();
        // dd($events->toArray(),$fromDate,$toDate,$warehouse_ids,now()->format('Y-m-d H:i:s'));

        $counter = 0;
        foreach ($warehouse as $key => $value) {
            $response[$key] = $value;
            $response[$key]->braking = 0;
            $response[$key]->impacts = 0;
            $response[$key]->accelerations = 0;
            $response[$key]->speed = 0;
            $response[$key]->idle = 0;
            $response[$key]->cornering = 0;
            $response[$key]->totalExitGeofence = 0;

            $response[$key]->daily_inspection = $difference;
            $response[$key]->total_inspection = 0;

            foreach ($events as $d) {
                // dd($d,$value);
                if ($d->warehouse_id != $value->id) {
                    continue;
                }
                if ($d->event_type == "hardCornering") {
                    $response[$key]->cornering++;
                }
                if ($d->event_type == "hardBraking") {
                    $response[$key]->braking++;
                }
                if ($d->event_type == "crash detection") {
                    $response[$key]->impacts++;
                }
                if ($d->event_type == "OverSpeed") {
                    $response[$key]->speed++;
                }
                if ($d->event_type == "Idle") {
                    $response[$key]->idle++;
                }
                if ($d->event_type == "hardAcceleration") {
                    $response[$key]->accelerations++;
                }
                if ($d->event_type == "geofenceExit") {
                    $response[$key]->totalExitGeofence++;
                }
            }
        }
        // dd($response[0]);
        return view('user.real_time.dashboard.performance.warehouse', compact('response', 'warehouse'));
    }

    // public function performanceWarehouse(Request $request)
    // {
    //     ini_set('memory_limit', '4096M');
    //     $warehouseQuery = Warehouse::where('company_id', Auth::user()->company_id)->with('company');
    //     $forklift = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();

    //     $warehouses = User::where('type', "Forklift Operator");
    //     $warehouses = $warehouses->pluck('warehouse_id')->toArray();
    //     $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
    //     $warehouse_id = 0;
    //     if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
    //         $warehouse_id = $request->warehouse_id;
    //         $warehouseQuery->where('warehouse_id', $warehouse_id);
    //     }
    //     $warehouse = $warehouseQuery->paginate($request->input('perPage', 10));

    //     $device_ids = [];
    //     $warehouse_ids = [];
    //     $response = [];
    //     foreach ($forklift as $value) {
    //         if (isset($value->device)) {
    //             // $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
    //             array_push($device_ids, $value->device->tc_device_id);
    //         }
    //     }

    //     foreach ($warehouse as $value) {
    //         array_push($warehouse_ids, $value->id);
    //     }

    //     $current_date = date('Y-m-d', strtotime('-4 hours'));
    //     $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
    //     $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours'));


    //     $inspectionsByWarehouse = DB::table('forklift_inspections')
    //         ->whereBetween('forklift_inspections.created_at', [Carbon::parse($from), Carbon::parse($to)])

    //         ->join('forklifts', 'forklift_inspections.forklift_id', '=', 'forklifts.id')
    //         ->select([
    //             'forklifts.warehouse_id',
    //             DB::raw('COUNT(forklift_inspections.id) as inspection_count')
    //         ])
    //         ->groupBy('forklifts.warehouse_id')
    //         ->get()
    //         ->pluck('inspection_count', 'warehouse_id');


    //     // dd($from,$to);
    //     $events = Event::all()
    //         ->whereBetween('created_at', [Carbon::parse($from), Carbon::parse($to)])
    //         ->groupBy(['warehouse_id', 'event_type'])
    //         ->map(function ($eventTypes, $warehouseId) {
    //             return $eventTypes->map->count();
    //         });

    //     $fromDate = new DateTime($from);
    //     $toDate = new DateTime($to);
    //     $difference = $fromDate->diff($toDate)->days + 1;

    //     $device_ids_str = 'deviceId=' . implode('&deviceId=', $device_ids);
    //     // $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, $to);
    //     // $exitGeofenceEvents = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);

    //     $counter = 0;
    //     foreach ($warehouse as $key => $value) {

    //         $response[$key] = $value;
    //         if (isset($events[$value->id])) {
    //             $response[$key]->braking = $events[$value->id]['hardBraking'] ?? 0;
    //             $response[$key]->impacts = $events[$value->id]['crash detection'] ?? 0;
    //             $response[$key]->accelerations = $events[$value->id]['hardAcceleration'] ?? 0;
    //             $response[$key]->speed = $events[$value->id]['OverSpeed'] ?? 0;
    //             $response[$key]->idle = $events[$value->id]['Idle'] ?? 0;
    //             $response[$key]->cornering = $events[$value->id]['hardCornering'] ?? 0;
    //             $response[$key]->totalExitGeofence = $events[$value->id]['geofenceExit'] ?? 0;

    //             $response[$key]->daily_inspection = $difference;
    //             $response[$key]->total_inspection = $inspectionsByWarehouse[$value->id] ?? 0;
    //         } else {
    //             $response[$key]->braking = 0;
    //             $response[$key]->impacts = 0;
    //             $response[$key]->accelerations = 0;
    //             $response[$key]->speed = 0;
    //             $response[$key]->idle = 0;
    //             $response[$key]->cornering = 0;
    //             $response[$key]->totalExitGeofence = 0;

    //             $response[$key]->daily_inspection = $difference;
    //             $response[$key]->total_inspection = 0;
    //         }

    //         // foreach ($data as $d) {
    //         //     foreach ($d['hardBreaking'] as $val) {
    //         //         $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
    //         //         if ($value->ibutton_key == $result) {
    //         //             $response[$key]->braking++;
    //         //             $counter++;
    //         //         }
    //         //     }
    //         //     foreach ($d['impacts'] as $val) {
    //         //         $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
    //         //         if ($value->ibutton_key == $result) {
    //         //             $response[$key]->impacts++;
    //         //             $counter++;
    //         //         }
    //         //     }
    //         //     foreach ($d['harshAcceleration'] as $val) {
    //         //         $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
    //         //         if ($value->ibutton_key == $result) {
    //         //             $response[$key]->accelerations++;
    //         //             $counter++;
    //         //         }
    //         //     }
    //         //     foreach ($d['OverSpeed'] as $val) {
    //         //         $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
    //         //         if ($value->ibutton_key == $result) {
    //         //             $response[$key]->speed++;
    //         //             $counter++;
    //         //         }
    //         //     }
    //         //     foreach ($d['idle'] as $val) {
    //         //         $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
    //         //         if ($value->ibutton_key == $result) {
    //         //             $response[$key]->idle++;
    //         //             $counter++;
    //         //         }
    //         //     }
    //         //     foreach ($d['hardCornering'] as $val) {
    //         //         $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
    //         //         if ($value->ibutton_key == $result) {
    //         //             $response[$key]->cornering++;
    //         //             $counter++;
    //         //         }
    //         //     }
    //         // }

    //         // foreach ($exitGeofenceEvents as $event) {
    //         //     foreach ($forklift as $fl) {
    //         //         if ($fl->device && $fl->device->tc_device_id == $event->deviceid) {
    //         //             if ($fl->operator_id == $value->id) {
    //         //                 $response[$key]->totalExitGeofence++;
    //         //             }
    //         //         }
    //         //     }
    //         // }
    //     }
    //     // dd($response);
    //     return view('user.real_time.dashboard.performance.warehouse', compact('response', 'warehouse'));
    // }
    // public function scoringForklift(Request $request)
    // {
    //     $current_date = date('Y-m-d', strtotime('-4 hours'));
    //     $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
    //     $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours'));

    //     $forkliftQuery = Forklift::where('company_id', Auth::user()->company_id)
    //         ->with('device', 'company', 'warehouse')
    //         ->with('pending_maintenance', 'general_hours')
    //         ->withCount('expired_general', 'expired_preventive', 'expired_corrective');

    //     // Filter by warehouse if provided
    //     $warehouses = User::where('type', "Forklift Operator");
    //     $warehouses = $warehouses->pluck('warehouse_id')->toArray();
    //     $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id', Auth::user()->company_id)->get();
    //     $warehouse_id = 0;
    //     if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
    //         $warehouse_id = $request->warehouse_id;
    //         $forkliftQuery->where('warehouse_id', $warehouse_id);
    //     }
    //     $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

    //     $data = $this->TcDeviceService->positions();
    //     $response = [];
    //     $found_position = 0;
    //     $device_array = [];

    //     $weights = Weight::whereNull('company_id')->pluck('value', 'name')->toArray();
    //     $limits = Limit::whereNull('company_id')->pluck('value', 'name')->toArray();
    //     $parameters = Parameter::whereNull('company_id')->pluck('value', 'name')->toArray();

    //     $defaultWeights = [
    //         'documentation' => 5,
    //         'excessiveAcceleration' => 5,
    //         'hardCornering' => 5,
    //         'idling' => 5,
    //         'hardBreaking' => 5,
    //         'speeding' => 5,
    //         'daily_checklist' => 5,
    //         'impacts' => 5,
    //     ];
    //     $defaultLimits = [
    //         'documentation' => 5,
    //         'excessiveAcceleration' => 5,
    //         'hardCornering' => 5,
    //         'idling' => 5,
    //         'hardBreaking' => 5,
    //         'speeding' => 5,
    //         'daily_checklist' => 5,
    //         'impacts' => 5,
    //     ];
    //     $weights = array_merge($defaultWeights, $weights);
    //     $limits = array_merge($defaultLimits, $limits);
    //     // dd($weights);
    //     $device_ids = $forklift->pluck('device.tc_device_id')->filter()->toArray();
    //     $device_ids_str = implode('&deviceId=', $device_ids);
    //     $alarms = $this->TcDeviceService->alarms($device_ids_str, $from, $to);

    //     foreach ($forklift as $key => $value) {
    //         if ($value->device != null) {
    //             foreach ($data as $val) {
    //                 if ($value->device->tc_device_id == $val->deviceId) {
    //                     $found_position = 1;
    //                     $object = new stdClass();
    //                     $object->forklift = $value;
    //                     $object->position = $val;
    //                     $object->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;

    //                     $events = $this->TcDeviceService->getSingleDayEvents($val->deviceId, $from, $to);

    //                     $metric = $value->expired_general_count + $value->expired_preventive_count + $value->expired_corrective_count;

    //                     $alarm_metric = 0;
    //                     $alarm_counts = [
    //                         'harshAcceleration' => 0,
    //                         'harshCornering' => 0,
    //                         'hardBreaking' => 0,
    //                         'overspeed' => 0,
    //                         'impacts' => 0,
    //                         'idling' => 0,
    //                     ];

    //                     foreach ($alarms as $alarm) {
    //                         if ($alarm['deviceId'] == $val->deviceId) {
    //                             $alarm_metric += $alarm['harshAcceleration'] * $weights['excessiveAcceleration'];
    //                             $alarm_metric += $alarm['harshCornering'] * $weights['hardCornering'];
    //                             $alarm_metric += $alarm['hardBreaking'] * $weights['hardBreaking'];
    //                             $alarm_metric += $alarm['OverSpeed'] * $weights['speeding'];
    //                             $alarm_metric += $alarm['impacts'] * $weights['impacts'];
    //                             $alarm_metric += $alarm['idle'] * $weights['idling'];

    //                             $alarm_counts['harshAcceleration'] = $alarm['harshAcceleration'];
    //                             $alarm_counts['harshCornering'] = $alarm['harshCornering'];
    //                             $alarm_counts['hardBreaking'] = $alarm['hardBreaking'];
    //                             $alarm_counts['overspeed'] = $alarm['OverSpeed'];
    //                             $alarm_counts['impacts'] = $alarm['impacts'];
    //                             $alarm_counts['idling'] = $alarm['idle'];
    //                             break;
    //                         }
    //                     }

    //                     $total_metric = $metric + $alarm_metric;

    //                     $weight = $weights['documentation'] + $weights['excessiveAcceleration'] + $weights['hardCornering'] + $weights['idling'] + $weights['hardBreaking'] +
    //                         $weights['speeding'] + $weights['impacts'] + $weights['daily_checklist'];

    //                     $limit = $limits['documentation'] + $limits['excessiveAcceleration'] + $limits['hardCornering'] + $limits['idling'] + $limits['hardBreaking'] +
    //                         $limits['speeding'] + $limits['impacts'] + $limits['daily_checklist'];

    //                     // dd($weight, $limit);
    //                     $object->score = $this->calculateScore($total_metric, $events, $limit, $weight, $total_metric);
    //                     $object->alarm_counts = $alarm_counts;

    //                     if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
    //                         $object->position->status = "in_active";
    //                     } elseif ($val->attributes->motion == 1) {
    //                         $object->position->status = "moving";
    //                     } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0 && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
    //                         $object->position->status = "idle";
    //                     } else if ((!isset($val->attributes->motion) || (isset($val->attributes->motion) && $val->attributes->motion == 0)) && (!isset($val->attributes->ignition) || (isset($val->attributes->ignition) && $val->attributes->ignition == 0)) && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
    //                         $object->position->status = "stopped";
    //                     }
    //                     array_push($device_array, $object->position->deviceId);
    //                     array_push($response, $object);
    //                     break;
    //                 }
    //             }
    //             if ($found_position == 0) {
    //                 $object = new stdClass();
    //                 $object->forklift = $value;
    //                 $object->position = null;
    //                 $object->score = 0;
    //                 $object->alarm_counts = [
    //                     'harshAcceleration' => 0,
    //                     'harshCornering' => 0,
    //                     'hardBreaking' => 0,
    //                     'overspeed' => 0,
    //                     'impacts' => 0,
    //                     'idling' => 0,
    //                 ];
    //                 array_push($response, $object);
    //             } else {
    //                 $found_position = 0;
    //             }
    //         } else {
    //             $object = new stdClass();
    //             $object->forklift = $value;
    //             $object->position = null;
    //             $object->score = 0;
    //             $object->alarm_counts = [
    //                 'harshAcceleration' => 0,
    //                 'harshCornering' => 0,
    //                 'hardBreaking' => 0,
    //                 'overspeed' => 0,
    //                 'impacts' => 0,
    //                 'idling' => 0,
    //             ];
    //             array_push($response, $object);
    //         }
    //     }
    //     // dd($response);
    //     return view('user.real_time.dashboard.scoring.equipment', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    // }


    function scoringForklift(Request $request)
    {
        $companyId = Auth::user()->company_id;

        // --- STEP 1: Fetch Forklifts and Weights ---
        $companyForklifts = Forklift::where('company_id', $companyId)->get();
        $forklifts = $companyForklifts->pluck('id')->toArray(); // Get forklift IDs

        // Fetch alarm weights and merge with defaults.
        $alarmWeights = Weight::where('company_id', $companyId)->pluck('value', 'name');
        $defaultWeights = [
            'impacts' => 10,
            'daily_checklist' => 20,
            'speeding' => 10,
            'idling' => 10,
            'hardBraking' => 10,
            'hardCornering' => 10,
            'excessiveAcceleration' => 10,
            'documentation' => 20,
        ];
        $weights = array_merge($defaultWeights, $alarmWeights->toArray());

        $alarmParameters = Parameter::whereNull('company_id')->pluck('value', 'name')->toArray();
        $defaultParameters = [
            'parameter_model_operator' => 80,
            'parameter_safe_operator' => 50,
            'parameter_risky_operator' => 49,
        ];
        $parameters = array_merge($defaultParameters, $alarmParameters);

        // --- STEP 2: Set Time Range and Fetch Events ---
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = Carbon::parse($current_date . ' 04:00:00');
        $to   = Carbon::parse($current_date . ' 23:59:59');

        $eventTypes = [
            "hardBraking",
            "Idle",
            "driverChanged",
            "OverSpeed",
            "hardCornering",
            "hardAcceleration",
            "crash detection"  // corresponds to impacts
        ];

        $events = Event::whereBetween('event_time', [$from, $to])
            // ->whereIn('event_type', $eventTypes)
            ->whereIn('forklift_id', $forklifts)
            ->orderBy('event_time')
            ->get();

        // dd($from, $to, $events[0],$events[count($events) -1]);

        // Organize events by forklift id.
        $forkliftEvents = [];
        foreach ($events as $event) {
            $forkliftEvents[$event->forklift_id][] = $event;
        }

        // --- STEP 3: Calculate Working Hours ---
        $forkliftWorkingHours = array_fill_keys($forklifts, 0.0);
        $lastIo449 = [];

        foreach ($events as $event) {
            $positionData = json_decode($event->position, true);
            if (!isset($positionData['attributes'])) {
                continue;
            }
            $attributes = json_decode($positionData['attributes']);
            if (!isset($attributes->io449)) {
                continue;
            }
            $currentIo449 = (int)$attributes->io449;
            $forkliftId = $event->forklift_id;

            if (isset($lastIo449[$forkliftId])) {
                $workedHours = abs($currentIo449 - $lastIo449[$forkliftId]) / 3600;
                $forkliftWorkingHours[$forkliftId] += $workedHours;
            }
            $lastIo449[$forkliftId] = $currentIo449;
        }

        foreach ($forkliftWorkingHours as $forkliftId => $hours) {
            if ($hours <= 0.1) {
                unset($forkliftWorkingHours[$forkliftId]);
            }
        }

        $eventCounts = [];
        foreach ($forkliftEvents as $forkliftId => $fkEvents) {
            foreach ($eventTypes as $type) {
                $eventCounts[$forkliftId][$type] = collect($fkEvents)->where('event_type', $type)->count();
            }
        }
        // dd($eventCounts);

        // --- STEP 5: Calculate Score per Event Type ---
        $finalScores = [];
        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            $finalScores[$forkliftId] = [
                'final'   => 0,
                'details' => []
            ];
        }

        // dd($forkliftWorkingHours);

        $I28 = 30; // Minimum base score constant

        foreach ($weights as $weightKey => $weightValue) {
            if ($weightKey == 'impacts') {
                $eventType = 'crash detection';
            } elseif ($weightKey == 'idling') {
                $eventType = 'Idle';
            } elseif ($weightKey == 'speeding') {
                $eventType = 'OverSpeed';
            } elseif ($weightKey == 'excessiveAcceleration') {
                $eventType = 'hardAcceleration';
            } elseif ($weightKey == 'daily_checklist') {
                continue;
            } else {
                $eventType = $weightKey;
            }
            $H11_all = [];
            $H11_per_forklift = [];

            foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                $count = isset($eventCounts[$forkliftId][$eventType]) ? $eventCounts[$forkliftId][$eventType] : 0;
                $H11 = ($wh > 0) ? ($count / $wh) : 0;
                $H11_per_forklift[$forkliftId] = $H11;
                $H11_all[] = $H11;
            }


            $allZero = empty(array_filter($H11_all, function ($value) {
                return $value != 0; // Loose comparison (0.0 == 0 is true)
            }));

            // dd($operatorWorkingHours);
            if ($allZero == true) {
                foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                    // $baseScore = ($wh > 0) ? $I28 : 0;
                    // $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    // $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$forkliftId]['details'][$weightKey] = $weightValue;
                    $finalScores[$forkliftId]['final'] += $weightValue;
                    $finalScores[$forkliftId]['working_hours'] = $wh;
                }
                continue;
            }

            if (count($H11_all) < 2) {
                foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                    $baseScore = ($wh > 0) ? $I28 : 0;
                    $finalScores[$forkliftId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    $finalScores[$forkliftId]['final'] += ($weightValue / 100) * $baseScore;
                }
                continue;
            }

            $H24 = array_sum($H11_all) / count($H11_all);
            $H25 = $this->standard_deviation($H11_all);

            $I11_all = [];
            foreach ($H11_per_forklift as $forkliftId => $H11) {
                $I11_all[$forkliftId] = ($H25 == 0) ? 0 : (($H11 - $H24) / $H25);
            }

            $I26 = max($I11_all);
            $I27 = min($I11_all);

            foreach ($I11_all as $forkliftId => $I11) {
                $J11 = ($I27 != $I26) ? (($I11 - $I26) / ($I27 - $I26)) * 100 : 0;
                $K11 = ((($J11) * (100 - $I28)) / 100) + $I28;
                $eventScore = ($weightValue / 100) * $K11;
                $finalScores[$forkliftId]['details'][$weightKey] = $eventScore;
                $finalScores[$forkliftId]['final'] += $eventScore;
            }
        }

        foreach ($finalScores as $forkliftId => &$scoreData) {
            $user = (clone $companyForklifts)->where('id', $forkliftId)->first();
            // dd($companyOperators->get());
            $now = Carbon::now();
            $docScore = $weights['documentation'];
            $expired = 0;
            $totalDocs = 2;

            if ($user && ($user->gas_certificate == null || $user->gas_certificate_expiry == null || strtotime($user->gas_certificate_expiry) < time())) {
                $expired++;
            }
            if ($user && ($user->ability_certificate == null || $user->ability_certificate_expiry == null || strtotime($user->ability_certificate_expiry) < time())) {
                $expired++;
            }
           

            $docScore = $docScore * (($totalDocs - $expired) / $totalDocs);

            $scoreData['details']['documentation'] = number_format($docScore, 2);
            $scoreData['final'] = array_sum($scoreData['details']);
            // dd($docScore, $totalDocs, $expired, $user, $scoreData);
        }

        // dd($finalScores);

        $checklists = ForkliftInspection::selectRaw('forklift_id, COUNT(*) as checklist_count')
            ->whereBetween('created_at', [$from, $to])
            ->whereIn('forklift_id', $forklifts)
            ->groupBy('forklift_id')
            ->pluck('checklist_count', 'forklift_id');


        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            // Get counts
            $driverChangedCount = $eventCounts[$forkliftId]['driverChanged'] ?? 0;
            $checklistCount = $checklists[$forkliftId] ?? 0;

            if ($driverChangedCount > 0) {
                if ($driverChangedCount < $checklistCount) {
                    $driverChangedCount = $checklistCount;
                }
                $checklistScore = ($checklistCount / $driverChangedCount) * 100;
                $checklistScore = (($weights['daily_checklist'] ?? 20) / 100) * $checklistScore;
            } else {
                $checklistScore = 0;
            }


            // Store checklist score
            $finalScores[$forkliftId]['details']['daily_checklist'] = $checklistScore;
            $finalScores[$forkliftId]['final'] += $checklistScore;
        }

        $warehouse_id = 0;
        // --- STEP 6: Sort Scores in Descending Order ---
        uasort($finalScores, function ($a, $b) {
            return $b['final'] <=> $a['final'];
        });

        $sortedIds = array_keys($finalScores);

        // --- STEP 7: Fetch Forklifts in Sorted Order ---
        $forkliftQuery = Forklift::whereIn('id', $sortedIds)
            ->orderByRaw("FIELD(id, " . implode(',', $sortedIds) . ")");

        // --- STEP 8: Apply Warehouse Filter if Provided ---
        if (!empty($request->warehouse_id) && $request->warehouse_id != 0) {
            $forkliftQuery->where('warehouse_id', $request->warehouse_id);
        }

        // --- STEP 9: Paginate Data ---
        $perPage = request()->input('perPage', 10);
        $response = $forkliftQuery->paginate($perPage);

        // Attach score details to each forklift
        foreach ($response as $forklift) {
            $forklift->score_details = $finalScores[$forklift->id] ?? null;
        }
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();


        // dd($response);
        if ($request->ajax()) {
            return [$response, $parameters];
        }

        return view('user.real_time.dashboard.scoring.equipment', compact('response', 'warehouses', 'parameters', 'warehouse_id'));
    }


    public function calculateOperatorWorkingHours($fromDate, $toDate, $operators_keys)
    {
        // Get all events in order
        $events = Event::whereBetween('event_time', [$fromDate, $toDate])
            ->whereIn('operator_key', $operators_keys)
            ->orderBy('event_time')
            ->get();

        $operatorWorkingHours = [];
        $lastIo449 = [];              // last io449 per forklift
        $currentOperator = [];        // current active operator per forklift

        foreach ($events as $event) {
            $position = json_decode($event->position, true);
            if (!isset($position['attributes'])) {
                continue;
            }

            $attributes = json_decode($position['attributes'], true);
            if (!isset($attributes['io449'])) {
                continue;
            }

            $currentIo449 = (int) $attributes['io449'];
            $forkliftId   = $event->forklift_id;
            $operatorId   = $event->operator_id;

            // --- Driver change handling ---
            if (!isset($currentOperator[$forkliftId]) || $currentOperator[$forkliftId] !== $operatorId) {
                // Switch driver for this forklift
                $currentOperator[$forkliftId] = $operatorId;
                $lastIo449[$forkliftId] = $currentIo449;
                continue; // skip until we have next difference
            }

            // --- If same driver continues, calculate difference ---
            if (isset($lastIo449[$forkliftId])) {
                $diff = $currentIo449 - $lastIo449[$forkliftId];
                if ($diff > 0) {
                    if (!isset($operatorWorkingHours[$operatorId])) {
                        $operatorWorkingHours[$operatorId] = 0;
                    }
                    $operatorWorkingHours[$operatorId] += $diff;
                }
            }

            $lastIo449[$forkliftId] = $currentIo449;
        }

        // Convert seconds → hours
        foreach ($operatorWorkingHours as $operatorId => $seconds) {
            $operatorWorkingHours[$operatorId] = $seconds / 3600;
        }

        return $operatorWorkingHours;
    }


    // public function calculateOperatorWorkingHours($fromDate, $toDate, $operators_keys)
    // {
    //     // dd($fromDate,$toDate,$operators_keys);  
    //     // Get all events in chronological order between dates
    //     $events = Event::whereBetween('event_time', [$fromDate, $toDate])
    //         ->whereIn('operator_key', $operators_keys)
    //         ->orderBy('event_time')
    //         ->get();

    //     // dd($fromDate, $toDate, $events[0],$events[count($events) -1]);

    //     $operatorWorkingHours = [];
    //     $lastOperatorForklift = []; // Tracks last seen operator/forklift combination

    //     foreach ($events as $event) {
    //         $position = json_decode($event->position, true);
    //         $attributes = json_decode($position['attributes'] ?? '{}', true);

    //         $currentIo449 = $attributes['io449'] ?? 0;
    //         $operatorId = $event->operator_id;
    //         $forkliftId = $event->forklift_id;

    //         // Initialize if not exists
    //         if (!isset($operatorWorkingHours[$operatorId])) {
    //             $operatorWorkingHours[$operatorId] = [
    //                 'total_hours' => 0,
    //                 'forklifts' => []
    //             ];
    //         }

    //         if (!isset($operatorWorkingHours[$operatorId]['forklifts'][$forkliftId])) {
    //             $operatorWorkingHours[$operatorId]['forklifts'][$forkliftId] = [
    //                 'hours' => 0,
    //                 'last_io449' => null
    //             ];
    //         }

    //         $currentForkliftData = &$operatorWorkingHours[$operatorId]['forklifts'][$forkliftId];

    //         // If we have a previous reading for this operator/forklift combo
    //         if ($currentForkliftData['last_io449'] !== null) {
    //             $hoursDifference = ($currentIo449 - $currentForkliftData['last_io449']) / 3600;

    //             // Only add positive differences (ignore counter resets or invalid data)
    //             if ($hoursDifference > 0) {
    //                 $currentForkliftData['hours'] += $hoursDifference;
    //                 $operatorWorkingHours[$operatorId]['total_hours'] += $hoursDifference;
    //             }
    //         }

    //         // Update last io449 value for this operator/forklift combo
    //         $currentForkliftData['last_io449'] = $currentIo449;
    //     }

    //     // Simplify the output if needed (just total hours per operator)
    //     $result = [];
    //     foreach ($operatorWorkingHours as $operatorId => $data) {
    //         $result[$operatorId] = $data['total_hours'];
    //     }

    //     return $result;
    // }

    function scoringOperator(Request $request)
    {
        // dd($request->all());
        $companyId = Auth::user()->company_id;

        // --- STEP 1: Fetch Operators and Weights ---
        $companyOperators = User::where('company_id', $companyId)
            ->where('type', "Forklift Operator");

        if ($request->has('warehouse') && request()->warehouse != null) {
            $companyOperators = $companyOperators->where('warehouse_id', request()->warehouse);
        }


        $operators = $companyOperators->pluck('ibutton_key', 'id'); // key: operator id, value: ibutton_key
        // dd($operators);

        $alarmWeights = Weight::where('company_id', $companyId)->pluck('value', 'name');
        $defaultWeights = [
            'impacts' => 10,
            'daily_checklist' => 20,
            'speeding' => 10,
            'idling' => 10,
            'hardBraking' => 10,
            'hardCornering' => 10,
            'excessiveAcceleration' => 10,
            'documentation' => 20,
        ];
        $weights = array_merge($defaultWeights, $alarmWeights->toArray());

        // dd($alarmWeights, $weights);
        $alarmParameters = Parameter::where('company_id', $companyId)->pluck('value', 'name')->toArray();
        $defaultParameters = [
            'parameter_model_operator' => 80,
            'parameter_safe_operator' => 50,
            'parameter_risky_operator' => 49,
        ];
        $parameters = array_merge($defaultParameters, $alarmParameters);
        // --- STEP 2: Set Time Range and Fetch Events ---
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = Carbon::parse($current_date . ' 04:00:00');
        $to = Carbon::parse($current_date . ' 23:59:59');

        $eventTypes = [
            "hardBraking",
            "Idle",
            "driverChanged",
            "OverSpeed",
            "hardCornering",
            "hardAcceleration",
            "crash detection"
        ];

        $events = Event::whereBetween('event_time', [$from, $to])
            ->whereIn('event_type', $eventTypes)
            ->whereIn('operator_key', $operators->values())
            ->orderBy('event_time')
            ->get();

        $operatorEvents = [];
        foreach ($events as $event) {
            $operatorId = $operators->search($event->operator_key);
            if ($operatorId !== false) {
                $operatorEvents[$operatorId][] = $event->toArray();
            }
        }

        // --- STEP 3: Calculate Working Hours ---
        // $operatorWorkingHours = array_fill_keys($operators->keys()->all(), 0.0);
        // $lastIo449 = [];

        // foreach ($events as $event) {
        //     $positionData = json_decode($event->position, true);
        //     if (!isset($positionData['attributes'])) {
        //         continue;
        //     }
        //     $attributes = json_decode($positionData['attributes']);  
        //     if (!isset($attributes->io449)) {
        //         continue;
        //     }
        //     $currentIo449 = (int)$attributes->io449;
        //     $operatorKey = $event->position_key;
        //     $operatorId = $operators->search($operatorKey);
        //     if ($operatorId === false) {
        //         continue;
        //     }
        //     if (isset($lastIo449[$operatorId])) {
        //         $workedHours = abs($currentIo449 - $lastIo449[$operatorId]) / 3600;
        //         $operatorWorkingHours[$operatorId] += $workedHours;
        //     }
        //     $lastIo449[$operatorId] = $currentIo449;
        // }
        // foreach ($operatorWorkingHours as $operatorId => $hours) {
        //     if ($hours <= 0.1) {
        //         unset($operatorWorkingHours[$operatorId]);
        //     }
        // }
        $operatorWorkingHours = $this->calculateOperatorWorkingHours($from, $to, $operators->values());

        // --- STEP 4: Compute Event Counts per Operator ---
        $eventCounts = [];
        foreach ($operatorEvents as $operatorId => $opEvents) {
            foreach ($eventTypes as $type) {
                $eventCounts[$operatorId][$type] = collect($opEvents)->where('event_type', $type)->count();
            }
        }
        // dd($operatorWorkingHours,$eventCounts);

        // --- STEP 5: Calculate Score per Event Type using your methodology ---
        $finalScores = [];
        foreach ($operatorWorkingHours as $operatorId => $wh) {
            $finalScores[$operatorId] = [
                'working_hours' => 0,
                'final' => 0,
                'details' => []
            ];
        }
        $I28 = 30;

        foreach ($weights as $weightKey => $weightValue) {
            if ($weightKey == 'impacts') {
                $eventType = 'crash detection';
            } elseif ($weightKey == 'idling') {
                $eventType = 'Idle';
            } elseif ($weightKey == 'speeding') {
                $eventType = 'OverSpeed';
            } elseif ($weightKey == 'excessiveAcceleration') {
                $eventType = 'hardAcceleration';
            } elseif ($weightKey == 'daily_checklist') {
                continue;
            } else {
                $eventType = $weightKey;
            }
            $H11_all = [];
            $H11_per_operator = [];


            foreach ($operatorWorkingHours as $operatorId => $wh) {
                if ($wh < 0.1) {
                    unset($operatorWorkingHours[$operatorId]);
                    continue;
                }

                $count = isset($eventCounts[$operatorId][$eventType]) ? $eventCounts[$operatorId][$eventType] : 0;
                // dd($eventCounts[$operatorId][$eventType] );
                $H11 = ($wh > 0) ? ($count / $wh) : 0;
                $H11_per_operator[$operatorId] = $H11;
                $H11_all[] = $H11;
            }
            // dd($H11_all);

            $allZero = empty(array_filter($H11_all, function ($value) {
                return $value != 0; // Loose comparison (0.0 == 0 is true)
            }));

            // dd($operatorWorkingHours);
            if ($allZero == true) {
                foreach ($operatorWorkingHours as $operatorId => $wh) {
                    // $baseScore = ($wh > 0) ? $I28 : 0;
                    // $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    // $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['details'][$weightKey] = $weightValue;
                    $finalScores[$operatorId]['final'] += $weightValue;
                    $finalScores[$operatorId]['working_hours'] = $wh;
                }
                continue;
            }

            // If we have fewer than 2 valid values, we cannot compute std dev: use base score.
            if (count($H11_all) < 2) {
                foreach ($operatorWorkingHours as $operatorId => $wh) {
                    $baseScore = ($wh > 0) ? $I28 : 0;
                    $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['working_hours'] = $wh;
                }
                continue;
            }
            $H24 = array_sum($H11_all) / count($H11_all);
            $H25 = $this->standard_deviation($H11_all); // helper function below

            // dd($H25,$operatorWorkingHours, $eventCounts, $H11_per_operator, $H11_all);
            $I11_all = [];
            foreach ($H11_per_operator as $operatorId => $H11) {
                $I11_all[$operatorId] = ($H25 == 0) ? 0 : (($H11 - $H24) / $H25);
            }
            $I26 = max($I11_all);
            $I27 = min($I11_all);

            // if ($eventType == "OverSpeed")
            //     dd($I11_all,$I26,$I27);

            foreach ($I11_all as $operatorId => $I11) {
                $J11 = ($I27 != $I26) ? (($I11 - $I26) / ($I27 - $I26)) * 100 : 0;
                $K11 = ((($J11) * (100 - $I28)) / 100) + $I28;
                $eventScore = ($weightValue / 100) * $K11;
                $finalScores[$operatorId]['details'][$weightKey] = $eventScore;
                $finalScores[$operatorId]['final'] += $eventScore;
            }
        }
        // foreach ($operatorWorkingHours as $operatorId => $wh) {
        //     $finalScores[$operatorId]['working_hours'] = $wh;
        // }
        // dd($finalScores);

        // --- STEP 6: Documentation and Daily Checklist Overrides ---
        foreach ($finalScores as $operatorId => &$scoreData) {
            $user = (clone $companyOperators)->where('id', $operatorId)->first();
            // dd($companyOperators->get());
            $now = Carbon::now();
            $docScore = $weights['documentation'];
            $expired = 0;
            $totalDocs = 3;

            if ($user && ($user->training_image == null || $user->training_expiry == null || strtotime($user->training_expiry) < time())) {
                $expired++;
            }
            if ($user && ($user->id_card == null || $user->id_expiry == null || strtotime($user->training_expiry) < time())) {
                $expired++;
            }
            if ($user && ($user->license_image == null || $user->license_expiry == null || strtotime($user->training_expiry) < time())) {
                $expired++;
            }

            $docScore = $docScore * (($totalDocs - $expired) / $totalDocs);

            $scoreData['details']['documentation'] = number_format($docScore, 2);
            $scoreData['final'] = array_sum($scoreData['details']);
            // dd($docScore, $totalDocs, $expired, $user, $scoreData);
        }
        unset($scoreData);
        // dd($finalScores);

        $inspections = ForkliftInspection::whereIn('operator_id', array_keys($operatorWorkingHours))
            ->where('rotuine', 1)
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $inspectionCounts = $inspections->groupBy('operator_id')->map(fn($group) => $group->count())->toArray();

        $driverChanged = [];
        foreach ($finalScores as $operatorId => &$scoreData) {

            if (isset($operatorEvents[$operatorId])) {
                $driverChanged = array_filter($operatorEvents[$operatorId], function ($row) {
                    return $row['event_type'] === 'driverChanged';
                });
            }

            $insCount = $inspectionCounts[$operatorId] ?? 0;

            if (count($driverChanged) != 0) {
                $checklistScore =   ($insCount / count($driverChanged)) * 100;
                $scoreData['details']['daily_checklist'] = ($weights['daily_checklist'] / 100) * $checklistScore;
                $scoreData['details']['daily_checklist'] = $scoreData['details']['daily_checklist'] > $weights['daily_checklist'] ? $weights['daily_checklist'] : $scoreData['details']['daily_checklist'];

                $scoreData['final'] = array_sum($scoreData['details']);
                // dd($insCount, $finalScores, $driverChanged, $checklistScore, $weights);
            } else {
                $scoreData['details']['daily_checklist'] = 0;
                $scoreData['final'] = array_sum($scoreData['details']);
            }
        }



        unset($scoreData);

        uasort($finalScores, function ($a, $b) {
            return $b['final'] <=> $a['final'];
        });
        $sortedIds = array_keys($finalScores);

        $operatorQuery = User::whereIn('id', $sortedIds)
            ->orderByRaw("FIELD(id, " . implode(',', $sortedIds) . ")");

        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $operatorQuery->where('warehouse_id', $warehouse_id);
        }

        $perPage = request()->input('perPage', 10);
        $response = $operatorQuery->paginate($perPage);

        // dd($finalScores);
        foreach ($response as $operator) {
            // if(isset($finalScores[$operator->id]))
            $operator->score_details = $finalScores[$operator->id] ?? null;
        }
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        if ($request->ajax()) {
            return [$response, $parameters];
        }
        // dd($response->toArray());
        return view('user.real_time.dashboard.scoring.operator', compact('response', 'warehouses', 'parameters', 'warehouse_id'));
    }

    function standard_deviation(array $values)
    {
        $mean = array_sum($values) / count($values);
        $variance = array_reduce($values, function ($carry, $item) use ($mean) {
            return $carry + pow($item - $mean, 2);
        }, 0) / count($values);
        return sqrt($variance);
    }

    function scoringWarehouse(Request $request)
    {
        $companyId = Auth::user()->company_id;

        // Fetch forklifts and their respective warehouses
        $companyForklifts = Forklift::where('company_id', $companyId)->get();
        $forklifts = $companyForklifts->pluck('id')->toArray();

        $warehouse_forklift = [];
        foreach ($companyForklifts as $forklift) {
            $warehouse_forklift[$forklift->warehouse_id][] = $forklift->id;
        }
        // dd($warehouse_forklift);
        // Fetch alarm weights and merge with defaults.
        $alarmWeights = Weight::where('company_id', $companyId)->pluck('value', 'name');
        $defaultWeights = [
            'impacts' => 10,
            'daily_checklist' => 20,
            'speed' => 10,
            'idle' => 10,
            'hardBraking' => 10,
            'cornering' => 10,
            'accelerations' => 10,
            'documentation' => 20,
        ];
        $weights = array_merge($defaultWeights, $alarmWeights->toArray());
        $alarmParameters = Parameter::where('company_id', $companyId)->pluck('value', 'name')->toArray();
        $defaultParameters = [
            'parameter_model_operator' => 80,
            'parameter_safe_operator' => 50,
            'parameter_risky_operator' => 49,
        ];
        $parameters = array_merge($defaultParameters, $alarmParameters);

        // --- STEP 2: Set Time Range and Fetch Events ---
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime('now')));


        $eventTypes = [
            "hardBraking",
            "Idle",
            "driverChanged",
            "OverSpeed",
            "hardCornering",
            "hardAcceleration",
            "crash detection"  // corresponds to impacts
        ];

        $events = Event::whereBetween('event_time', [$from, $to])
            ->whereIn('event_type', $eventTypes)
            ->whereIn('forklift_id', $forklifts)
            ->orderBy('event_time')
            ->get();
        // dd($events);

        // Organize events by forklift id.
        $forkliftEvents = [];
        foreach ($events as $event) {
            $forkliftEvents[$event->forklift_id][] = $event;
        }

        // --- STEP 3: Calculate Working Hours ---
        $forkliftWorkingHours = array_fill_keys($forklifts, 0.0);
        $lastIo449 = [];

        foreach ($events as $event) {
            $positionData = json_decode($event->position, true);
            if (!isset($positionData['attributes'])) {
                continue;
            }
            $attributes = json_decode($positionData['attributes']);
            if (!isset($attributes->io449)) {
                continue;
            }
            $currentIo449 = (int) $attributes->io449;
            $forkliftId = $event->forklift_id;

            if (isset($lastIo449[$forkliftId])) {
                $workedHours = abs($currentIo449 - $lastIo449[$forkliftId]) / 3600;
                $forkliftWorkingHours[$forkliftId] += $workedHours;
            }
            $lastIo449[$forkliftId] = $currentIo449;
        }

        foreach ($forkliftWorkingHours as $forkliftId => $hours) {
            if ($hours <= 0.1) {
                unset($forkliftWorkingHours[$forkliftId]);
            }
        }

        // --- STEP 4: Compute Event Counts per Forklift ---
        $eventCounts = [];
        foreach ($forkliftEvents as $forkliftId => $fkEvents) {
            foreach ($eventTypes as $type) {
                $eventCounts[$forkliftId][$type] = collect($fkEvents)->where('event_type', $type)->count();
            }
        }

        // --- STEP 5: Calculate Score per Event Type ---
        $finalScores = [];
        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            $finalScores[$forkliftId] = [
                'final' => 0,
                'details' => []
            ];
        }

        $I28 = 30; // Minimum base score constant

        foreach ($weights as $weightKey => $weightValue) {
            if ($weightKey == 'impacts') {
                $eventType = 'crash detection';
            } elseif ($weightKey == 'idling') {
                $eventType = 'Idle';
            } elseif ($weightKey == 'speeding') {
                $eventType = 'OverSpeed';
            } elseif ($weightKey == 'excessiveAcceleration') {
                $eventType = 'hardAcceleration';
            } elseif ($weightKey == 'daily_checklist') {
                continue;
            } else {
                $eventType = $weightKey;
            }
            $H11_all = [];
            $H11_per_forklift = [];

            foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                $count = isset($eventCounts[$forkliftId][$eventType]) ? $eventCounts[$forkliftId][$eventType] : 0;
                $H11 = ($wh > 0) ? ($count / $wh) : 0;
                $H11_per_forklift[$forkliftId] = $H11;
                $H11_all[] = $H11;
            }

            $allZero = empty(array_filter($H11_all, function ($value) {
                return $value != 0;
            }));

            // dd($allZero);
            if ($allZero == true) {
                foreach ($forkliftWorkingHours as $operatorId => $wh) {
                    // $baseScore = ($wh > 0) ? $I28 : 0;
                    // $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    // $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['details'][$weightKey] = $weightValue;
                    $finalScores[$operatorId]['final'] += $weightValue;
                    $finalScores[$operatorId]['working_hours'] = $wh;
                }
                continue;
            }

            if (count($H11_all) < 2) {
                foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                    $baseScore = ($wh > 0) ? $I28 : 0;
                    $finalScores[$forkliftId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    $finalScores[$forkliftId]['final'] += ($weightValue / 100) * $baseScore;
                }
                continue;
            }

            $H24 = array_sum($H11_all) / count($H11_all);
            $H25 = $this->standard_deviation($H11_all);

            $I11_all = [];
            foreach ($H11_per_forklift as $forkliftId => $H11) {
                $I11_all[$forkliftId] = ($H25 == 0) ? 0 : (($H11 - $H24) / $H25);
            }

            $I26 = max($I11_all);
            $I27 = min($I11_all);

            // dd($I11_all);
            foreach ($I11_all as $forkliftId => $I11) {
                $J11 = ($I27 != $I26) ? (($I11 - $I26) / ($I27 - $I26)) * 100 : 0;
                $K11 = ((($J11) * (100 - $I28)) / 100) + $I28;
                $eventScore = ($weightValue / 100) * $K11;
                $finalScores[$forkliftId]['details'][$weightKey] = $eventScore;
                $finalScores[$forkliftId]['final'] += $eventScore;
            }
        }

        $checklists = ForkliftInspection::selectRaw('forklift_id, COUNT(*) as checklist_count')
            ->whereBetween('created_at', [$from, $to])
            ->whereIn('forklift_id', $forklifts)
            ->groupBy('forklift_id')
            ->pluck('checklist_count', 'forklift_id');


        // dd($finalScores);
        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            // Get counts
            $driverChangedCount = $eventCounts[$forkliftId]['driverChanged'] ?? 0;
            $checklistCount = $checklists[$forkliftId] ?? 0;

            if ($driverChangedCount > 0) {
                if ($driverChangedCount < $checklistCount) {
                    $driverChangedCount = $checklistCount;
                }
                $checklistScore = ($checklistCount / $driverChangedCount) * 100;
                $checklistScore = (($weights['daily_checklist'] ?? 20) / 100) * $checklistScore;
            } else {
                $checklistScore = 0;
            }
            // dd($driverChangedCount, $checklistScore, $checklistCount);


            // Store checklist score
            $finalScores[$forkliftId]['details']['daily_checklist'] = $checklistScore;
            $finalScores[$forkliftId]['final'] += $checklistScore;
        }



        $warehouse_id = 0;
        // --- STEP 6: Sort Scores in Descending Order ---
        uasort($finalScores, function ($a, $b) {
            return $b['final'] <=> $a['final'];
        });

        $sortedIds = array_keys($finalScores);

        // --- STEP 7: Fetch Forklifts in Sorted Order ---
        $forkliftQuery = Forklift::whereIn('id', $sortedIds)
            ->orderByRaw("FIELD(id, " . implode(',', $sortedIds) . ")");

        // --- STEP 9: Paginate Data ---
        $forkliftScores = $forkliftQuery->get();
        // dd($forkliftScores);

        // Attach score details to each forklift
        foreach ($forkliftScores as $forklift) {
            $forklift->score_details = $finalScores[$forklift->id] ?? null;
        }

        // --- STEP 5: Paginate Data ---
        $perPage = $request->input('perPage', 10);
        $response = Warehouse::where('company_id', Auth::user()->company_id)->paginate($perPage);


        $warehouse_hours = [];
        foreach ($warehouse_forklift as $warehouse_id => $value) {
            foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                if (in_array($forkliftId, $value)) {
                    if (!isset($warehouse_hours[$warehouse_id])) {
                        $warehouse_hours[$warehouse_id] = 0;
                    }
                    $warehouse_hours[$warehouse_id] += $wh;
                }
            }
        }
        // dd($finalScores);

        $warehouse_scores = [];
        foreach ($warehouse_forklift as $warehouse_id => $forks) {
            $details = [
                "impacts" => 0,
                "daily_checklist" => 0,
                "hardBraking" => 0,
                "documentation" => 0,
                "speeding" => 0,
                "idling" => 0,
                "hardCornering" => 0,
                "excessiveAcceleration" => 0,
            ];
            foreach ($forks as $counter => $forkId) {

                if (isset($finalScores[$forkId])) {
                    $details['impacts'] += $finalScores[$forkId]['details']['impacts'];
                    $details['daily_checklist'] += $finalScores[$forkId]['details']['daily_checklist'];
                    $details['hardBraking'] += $finalScores[$forkId]['details']['hardBraking'];
                    $details['documentation'] += $finalScores[$forkId]['details']['documentation'];
                    $details['speeding'] += $finalScores[$forkId]['details']['speeding'];
                    $details['idling'] += $finalScores[$forkId]['details']['idling'];
                    $details['hardCornering'] += $finalScores[$forkId]['details']['hardCornering'];
                    $details['excessiveAcceleration'] += $finalScores[$forkId]['details']['excessiveAcceleration'];
                } else {
                    // dd($forkId);
                }
            }
            $details['impacts'] = $details['impacts'] / count($forks);
            $details['daily_checklist'] = $details['daily_checklist'] / count($forks);
            $details['hardBraking'] = $details['hardBraking'] / count($forks);
            $details['documentation'] = $details['documentation'] / count($forks);
            $details['speeding'] = $details['speeding'] / count($forks);
            $details['idling'] = $details['idling'] / count($forks);
            $details['hardCornering'] = $details['hardCornering'] / count($forks);
            $details['excessiveAcceleration'] = $details['excessiveAcceleration'] / count($forks);
            $warehouse_scores[$warehouse_id]['final'] = $total = array_sum($details);
            $warehouse_scores[$warehouse_id]['details'] = $details;
        }
        // dd($warehouse_scores);

        foreach ($response as $key => $warehouse) {
            // dd($warehouse_scores, $warehouse);
            if (!isset($warehouse_scores[$warehouse->id])) {
                unset($response[$key]); // remove this warehouse
                continue;
            }
            $warehouse->score_details = $warehouse_scores[$warehouse->id];
            $warehouse->hours = isset($warehouse_hours[$warehouse->id]) ? $warehouse_hours[$warehouse->id] : 0;
        }
        // dd($warehouse_hours,$response,$warehouse_forklift);

        // dd($response->toArray());

        return view('user.real_time.dashboard.scoring.warehouse', compact('response', 'parameters'));
    }
}
