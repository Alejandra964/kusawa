<?php

namespace App\Http\Controllers\User\RealTime;

use App\Http\Controllers\Controller;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\InspectionGroup;
use App\Models\InspectionQuestion;
use App\Models\Limit;
use App\Models\Parameter;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Weight;
use App\Services\TcDeviceService;
use DB;
use DateTime;
use Illuminate\Http\Request;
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
            ->with('device','daily_checklist', 'company', 'warehouse', 'daily_observed.bad', 'last_time_checklist.operator');

        $warehouses = User::where('type', "Forklift Operator")->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = $request->warehouse_id ?? 0;
        if ($warehouse_id != 0) {
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }

        $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

        $current_date = date('Y-m-d');
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T23:59:59Z')));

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

        $device_ids_str = implode('&deviceId=', $device_ids);
        $data = $this->TcDeviceService->alarms($device_ids_str, $from, $to);
        $events = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);
        $summary = $this->TcDeviceService->summary($device_ids_str, $from, $to);

        foreach ($response as $object) {
            $object->totalExitGeofence = 0;
            foreach ($events as $event) {
                if ($object->position && $object->position->deviceId == $event->deviceid) {
                    $object->totalExitGeofence++;
                }
            }

            foreach ($data as $val) {
                if ($object->position && $object->position->deviceId == $val['deviceId']) {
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

            $perPage = $request->input('perPage', 10);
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

            return view('user.real_time.bywarehouse.operational.control', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
        }

        return view('user.real_time.dashboard.operational.control', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function operationalMaintenance(Request $request)
    {
        $current_date = date('Y-m-d', strtotime('now'));
        $from = date('Y-m-d H:i:s', strtotime($current_date . ' 00:00:00 -4 hours'));
        $to = date('Y-m-d H:i:s', strtotime($current_date . ' 23:59:59 -4 hours'));

        $forkliftQuery = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device','last_time_checklist', 'pending_maintenance', 'daily_observed', 'daily_observed.bad', 'general_hours', 'company', 'warehouse', 'latest_corrective')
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
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }

        $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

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

        $data = $this->TcDeviceService->maintenanceAlarmsCount($device_ids, $current_date . 'T04:00:00Z', date('Y-m-d', strtotime($current_date . " +1 day")) . "T04:00:00Z");
        $events = $this->TcDeviceService->getIgnitionOn($device_ids, $from, $to);
        // dd($events);
        foreach ($response as $value) {
            $value->temperature = 0;
            $value->oil = 0;
            $value->transmission = 0;
            $object->ignitionCount = 0;

            foreach ($events as $event) {
                if ($object->position && $object->position->deviceId == $event->deviceid) {
                    $object->ignitionCount++;
                }
            }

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
            $perPage = $request->input('perPage', 10);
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
        // dd($response);
        return view('user.real_time.dashboard.operational.maintenance', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function operationalProductivity(Request $request)
    {
        $current_date = date('Y-m-d');
        $from = new DateTime($current_date . 'T04:00:00Z');
        $to = new DateTime($current_date . 'T23:59:59Z');

        $from->modify('-4 hours');
        $to->modify('-4 hours');

        $from = $from->format('Y-m-d\TH:i:s\Z');
        $to = $to->format('Y-m-d\TH:i:s\Z');


        $forkliftQuery = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse');

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }

        $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

        $device_ids = '';
        $operators = User::where('type', 'Forklift Operator')->with('shift')->get();
        $data = $this->TcDeviceService->positions();
        $response = [];
        $device_array = [];
        $found_position = 0;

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

                        $start_position = $this->TcDeviceService->getPositionAtTime($val->deviceId, $from);
                        $attributes = json_decode($start_position->attributes);
                        if (isset($val->attributes->io449) && isset($attributes->io449)) {
                            $object->movement_hours = ($val->attributes->io449 - $attributes->io449) / 3600;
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
                array_push($response, $object);
            }
        }

        $device_ids = substr($device_ids, 0, -1);

        $data = $this->TcDeviceService->alarms($device_ids, $from, $to);
        $trips = $this->TcDeviceService->trips($device_ids, $from, $to);
        $summary = $this->TcDeviceService->summary($device_ids, $from, $to);

        foreach ($response as $key => $value) {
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

            $response[$key]->drivingProductivity = 0;
            $response[$key]->movingTime = 0;
            $response[$key]->utilization = 0;
            $response[$key]->ignitionTime = 0;

            if ($value->position != null) {
                foreach ($trips as $t => $trip) {
                    if ($t == $value->position->deviceId) {
                        $response[$key]->ignitionTime = (float) $trip['totalDuration'];
                        $response[$key]->movingTime = $trip['totalDuration'];
                        $response[$key]->utilization = $trip['totalDuration'] * 100 / (8);
                        $response[$key]->utilization = min($response[$key]->utilization, 100);
                        $response[$key]->drivingProductivity = $trip['totalDistance'];
                    }
                }
            }

            $response[$key]->working_hours = 0;
            foreach ($summary as $val) {
                if ($value->position != null && $value->position->deviceId == $val->deviceId) {
                    $response[$key]->working_hours = $val->engineHours / (3600 * 1000);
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
                        'total_equipments' => 0,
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
                $warehouse['average_working_productivity'] = $warehouse['total_working_hours'] / ($warehouse['total_movement_hours'] ?: 1);
                $warehouse['average_driving_productivity'] = $warehouse['total_movement_hours'] / ($warehouse['total_working_hours'] ?: 1);
                $warehouse['average_load_productivity'] = $warehouse['total_load_weight'] / ($warehouse['total_working_hours'] ?: 1);
                $warehouse['average_potential_use'] = $warehouse['total_working_hours'] / 24;
                $warehouse['total_idle_alarms'] = $warehouse['total_idle_alarms']; // Already in minutes
            }

            $groupedResponse = array_values($groupedResponse);

            $perPage = $request->input('perPage', 10);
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
        return view('user.real_time.dashboard.operational.productivity', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function operationalSecurity(Request $request)
    {
        $current_date = date('Y-m-d');
        $from = new DateTime($current_date . 'T04:00:00Z');
        $to = new DateTime($current_date . 'T23:59:59Z');

        $from->modify('-4 hours');
        $to->modify('-4 hours');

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
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }

        $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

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
            $perPage = $request->input('perPage', 10);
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
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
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
        $current_date = date('Y-m-d');
        $from = new DateTime($current_date . 'T04:00:00Z');
        $to = new DateTime($current_date . 'T23:59:59Z');

        $from->modify('-4 hours');
        $to->modify('-4 hours');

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
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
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
        $current_date = date('Y-m-d');
        $from = new DateTime($current_date . 'T04:00:00Z');
        $to = new DateTime($current_date . 'T23:59:59Z');

        $from->modify('-4 hours');
        $to->modify('-4 hours');

        $from = $from->format('Y-m-d\TH:i:s\Z');
        $to = $to->format('Y-m-d\TH:i:s\Z');

        $forkliftQuery = Forklift::where('company_id', Auth::user()->company_id)
            ->with('pending_maintenance', 'general_hours')
            ->withCount('expired_general', 'expired_preventive', 'expired_corrective');

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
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

        $device_ids_str = implode('&deviceId=', $device_array);
        $alarms = $this->TcDeviceService->alarms($device_ids_str, $from, $to);
        $exitGeofenceEvents = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);

        foreach ($response as $object) {
            $object->totalExitGeofence = 0;
            foreach ($exitGeofenceEvents as $event) {
                if ($object->position && $object->position->deviceId == $event->deviceid) {
                    $object->totalExitGeofence++;
                }
            }

            foreach ($alarms as $val) {
                if ($object->position && $object->position->deviceId == $val['deviceId']) {
                    $object->braking = $val['hardBreaking'];
                    $object->impacts = $val['impacts'];
                    $object->accelerations = $val['harshAcceleration'];
                    $object->overspeed = $val['OverSpeed'];
                    $object->idle = $val['idle'];
                    $object->cornering = $val['harshCornering'];
                } else {
                    $object->braking = 0;
                    $object->impacts = 0;
                    $object->accelerations = 0;
                    $object->overspeed = 0;
                    $object->idle = 0;
                    $object->cornering = 0;
                }
            }
        }
        return view('user.real_time.dashboard.performance.equipment', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function performanceOperator(Request $request)
    {
        // if ($request->ajax()) {
        $operatorQuery = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator")->with('company', 'warehouse', 'daily_inspection');
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $operatorQuery->where('warehouse_id', $warehouse_id);
        }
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

        $current_date = date('Y-m-d');
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T23:59:59Z')));

        $fromDate = new DateTime($from);
        $toDate = new DateTime($to);
        $difference = $fromDate->diff($toDate)->days + 1;

        $inspections = ForkliftInspection::whereIn('operator_id', $operators_ids)
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $device_ids_str = implode('&deviceId=', $device_ids);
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
        $warehouseQuery = Warehouse::where('company_id', Auth::user()->company_id)->with('company');
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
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
                // $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
                array_push($device_ids, $value->device->tc_device_id);
            }
        }

        foreach ($warehouse as $value) {
            array_push($warehouse_ids, $value->id);
        }

        $current_date = date('Y-m-d');
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T23:59:59Z')));

        $fromDate = new DateTime($from);
        $toDate = new DateTime($to);
        $difference = $fromDate->diff($toDate)->days + 1;

        $device_ids_str = implode('&deviceId=', $device_ids);
        $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, $to);
        $exitGeofenceEvents = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);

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
        return view('user.real_time.dashboard.performance.warehouse', compact('response', 'warehouse'));
    }
    public function scoringForklift(Request $request)
    {
        $current_date = date('Y-m-d');
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T23:59:59Z')));

        $forkliftQuery = Forklift::where('company_id', Auth::user()->company_id)
            ->with('device', 'company', 'warehouse')
            ->with('pending_maintenance', 'general_hours')
            ->withCount('expired_general', 'expired_preventive', 'expired_corrective');

        // Filter by warehouse if provided
        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $forkliftQuery->where('warehouse_id', $warehouse_id);
        }
        $forklift = $forkliftQuery->paginate($request->input('perPage', 10));

        $data = $this->TcDeviceService->positions();
        $response = [];
        $found_position = 0;
        $device_array = [];

        $weights = Weight::whereNull('company_id')->pluck('value', 'name')->toArray();
        $limits = Limit::whereNull('company_id')->pluck('value', 'name')->toArray();
        $parameters = Parameter::whereNull('company_id')->pluck('value', 'name')->toArray();

        $defaultWeights = [
            'documentation' => 5,
            'excessiveAcceleration' => 5,
            'hardCornering' => 5,
            'idling' => 5,
            'hardBreaking' => 5,
            'speeding' => 5,
            'daily_checklist' => 5,
            'impacts' => 5,
        ];
        $defaultLimits = [
            'documentation' => 5,
            'excessiveAcceleration' => 5,
            'hardCornering' => 5,
            'idling' => 5,
            'hardBreaking' => 5,
            'speeding' => 5,
            'daily_checklist' => 5,
            'impacts' => 5,
        ];
        $weights = array_merge($defaultWeights, $weights);
        $limits = array_merge($defaultLimits, $limits);
        // dd($weights);
        $device_ids = $forklift->pluck('device.tc_device_id')->filter()->toArray();
        $device_ids_str = implode('&deviceId=', $device_ids);
        $alarms = $this->TcDeviceService->alarms($device_ids_str, $from, $to);

        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $found_position = 1;
                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->position = $val;
                        $object->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;

                        $events = $this->TcDeviceService->getSingleDayEvents($val->deviceId, $from, $to);

                        $metric = $value->expired_general_count + $value->expired_preventive_count + $value->expired_corrective_count;

                        $alarm_metric = 0;
                        $alarm_counts = [
                            'harshAcceleration' => 0,
                            'harshCornering' => 0,
                            'hardBreaking' => 0,
                            'overspeed' => 0,
                            'impacts' => 0,
                            'idling' => 0,
                        ];

                        foreach ($alarms as $alarm) {
                            if ($alarm['deviceId'] == $val->deviceId) {
                                $alarm_metric += $alarm['harshAcceleration'] * $weights['excessiveAcceleration'];
                                $alarm_metric += $alarm['harshCornering'] * $weights['hardCornering'];
                                $alarm_metric += $alarm['hardBreaking'] * $weights['hardBreaking'];
                                $alarm_metric += $alarm['OverSpeed'] * $weights['speeding'];
                                $alarm_metric += $alarm['impacts'] * $weights['impacts'];
                                $alarm_metric += $alarm['idle'] * $weights['idling'];

                                $alarm_counts['harshAcceleration'] = $alarm['harshAcceleration'];
                                $alarm_counts['harshCornering'] = $alarm['harshCornering'];
                                $alarm_counts['hardBreaking'] = $alarm['hardBreaking'];
                                $alarm_counts['overspeed'] = $alarm['OverSpeed'];
                                $alarm_counts['impacts'] = $alarm['impacts'];
                                $alarm_counts['idling'] = $alarm['idle'];
                                break;
                            }
                        }

                        $total_metric = $metric + $alarm_metric;

                        $weight = $weights['documentation'] + $weights['excessiveAcceleration'] + $weights['hardCornering'] + $weights['idling'] + $weights['hardBreaking'] +
                            $weights['speeding'] + $weights['impacts'] + $weights['daily_checklist'];

                        $limit = $limits['documentation'] + $limits['excessiveAcceleration'] + $limits['hardCornering'] + $limits['idling'] + $limits['hardBreaking'] +
                            $limits['speeding'] + $limits['impacts'] + $limits['daily_checklist'];

                        // dd($weight, $limit);
                        $object->score = $this->calculateScore($total_metric, $events, $limit, $weight, $total_metric);
                        $object->alarm_counts = $alarm_counts;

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
                    $object->score = 0;
                    $object->alarm_counts = [
                        'harshAcceleration' => 0,
                        'harshCornering' => 0,
                        'hardBreaking' => 0,
                        'overspeed' => 0,
                        'impacts' => 0,
                        'idling' => 0,
                    ];
                    array_push($response, $object);
                } else {
                    $found_position = 0;
                }
            } else {
                $object = new stdClass();
                $object->forklift = $value;
                $object->position = null;
                $object->score = 0;
                $object->alarm_counts = [
                    'harshAcceleration' => 0,
                    'harshCornering' => 0,
                    'hardBreaking' => 0,
                    'overspeed' => 0,
                    'impacts' => 0,
                    'idling' => 0,
                ];
                array_push($response, $object);
            }
        }
        // dd($response);
        return view('user.real_time.dashboard.scoring.equipment', compact('response', 'forklift', 'warehouses', 'warehouse_id'));
    }

    public function scoringOperator(Request $request)
    {
        $operatorQuery = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator")->with('company', 'warehouse');
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $operatorQuery->where('warehouse_id', $warehouse_id);
        }
        $operator = $operatorQuery->paginate($request->input('perPage', 10));

        $device_ids = [];
        $operators_ids = [];
        $response = [];
        foreach ($forklift as $value) {
            if (isset($value->device)) {
                array_push($device_ids, $value->device->tc_device_id);
            }
        }

        foreach ($operator as $value) {
            array_push($operators_ids, $value->id);
        }

        $current_date = date('Y-m-d');
        $from = new DateTime($current_date . 'T04:00:00Z');
        $to = new DateTime($current_date . 'T23:59:59Z');

        $from->modify('-4 hours');
        $to->modify('-4 hours');

        $from = $from->format('Y-m-d\TH:i:s\Z');
        $to = $to->format('Y-m-d\TH:i:s\Z');

        $fromDate = new DateTime($from);
        $toDate = new DateTime($to);

        $difference = $fromDate->diff($toDate)->days + 1;

        $inspections = ForkliftInspection::whereIn('operator_id', $operators_ids)
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, $to);

        // Define weights and limits
        $weights = [
            'braking' => 5,
            'impacts' => 5,
            'accelerations' => 5,
            'speed' => 5,
            'idle' => 5,
            'cornering' => 5,
            'daily_inspection' => 5,
        ];

        $limits = [
            'braking' => 5,
            'impacts' => 5,
            'accelerations' => 5,
            'speed' => 5,
            'idle' => 5,
            'cornering' => 5,
            'daily_inspection' => 5,
        ];

        $counter = 0;
        foreach ($operator as $key => $value) {
            $response[$key] = $value;
            $response[$key]->braking = 0;
            $response[$key]->impacts = 0;
            $response[$key]->accelerations = 0;
            $response[$key]->speed = 0;
            $response[$key]->idle = 0;
            $response[$key]->cornering = 0;

            $response[$key]->daily_inspection = $difference;
            $response[$key]->total_inspection = 0;
            foreach ($inspections as $ins) {
                if ($ins->operator_id == $value->id) {
                    $response[$key]->daily_inspection = $difference - $ins->count;
                    $response[$key]->total_inspection++;
                }
            }

            $total_metric = 0;
            foreach ($data as $d) {
                foreach ($d['hardBreaking'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->braking++;
                        $total_metric += $weights['braking'];
                    }
                }
                foreach ($d['impacts'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->impacts++;
                        $total_metric += $weights['impacts'];
                    }
                }
                foreach ($d['harshAcceleration'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->accelerations++;
                        $total_metric += $weights['accelerations'];
                    }
                }
                foreach ($d['OverSpeed'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->speed++;
                        $total_metric += $weights['speed'];
                    }
                }
                foreach ($d['idle'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->idle++;
                        $total_metric += $weights['idle'];
                    }
                }
                foreach ($d['hardCornering'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->cornering++;
                        $total_metric += $weights['cornering'];
                    }
                }
            }

            $total_weight = array_sum($weights);
            $total_limit = array_sum($limits);

            $events = $this->TcDeviceService->getSingleDayEvents($value->ibutton_key, $from, $to);
            $response[$key]->score = $this->calculateScore($total_metric, $events, $total_limit, $total_weight, $total_metric);
        }
        return view('user.real_time.dashboard.scoring.operator', compact('response', 'operator', 'warehouses', 'warehouse_id'));
    }

    public function scoringWarehouse(Request $request)
    {
        $warehouseQuery = User::where('company_id', Auth::user()->company_id)->with('company', 'warehouse');
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();

        $warehouses = User::where('type', "Forklift Operator");
        $warehouses = $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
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

        $current_date = date('Y-m-d');
        $from = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T00:00:00Z')));
        $to = date('Y-m-d\TH:i:s\Z', strtotime('+4 hours', strtotime($current_date . 'T23:59:59Z')));

        $fromDate = new DateTime($from);
        $toDate = new DateTime($to);

        $difference = $fromDate->diff($toDate)->days + 1;

        $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, $to);
        // $device_ids_str = implode('&deviceId=', $device_ids);
        // $events = $this->TcDeviceService->getExitGeofence($device_ids_str, $from, $to);

        $counter = 0;
        foreach ($warehouse as $key => $value) {
            $response[$key] = $value;
            $response[$key]->braking = 0;
            $response[$key]->impacts = 0;
            $response[$key]->accelerations = 0;
            $response[$key]->speed = 0;
            $response[$key]->idle = 0;
            $response[$key]->cornering = 0;

            $response[$key]->daily_inspection = $difference;
            $response[$key]->total_inspection = 0;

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
        }

        return view('user.real_time.dashboard.scoring.warehouse', compact('response', 'warehouse', 'warehouses', 'warehouse_id'));
    }
}
