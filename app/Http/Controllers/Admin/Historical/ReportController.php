<?php

namespace App\Http\Controllers\Admin\Historical;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Event;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\ForkliftUsage;
use App\Models\Limit;
use App\Models\Maintenance;
use App\Models\OperatorUsage;
use App\Models\Parameter;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Weight;
use App\Services\TcDeviceService;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }

    private function calculateScore($metric, $events, $limit, $weight, $total)
    {
        if ($metric > 0 && count($events) > 0 && $weight > 0) {

            $firstEventTime = strtotime($events[0]['eventtime']);
            $lastEventTime = strtotime($events[count($events) - 1]['eventtime']);
            $timeDifference = $lastEventTime - $firstEventTime;
            if ($timeDifference > 0) {

                $engineHours = $timeDifference / 3600;
                $engineHours = $engineHours < 1 ? 1 : $engineHours;

                $valuePerHour = $metric / $engineHours;

                $valueLimit = $valuePerHour - $limit;
                $valueLimit = $valueLimit < 0 ? 0 : $valueLimit;

                $deviation = $total > 0 ? $valueLimit / $total : 0;

                $score = $weight * $deviation;
                $score = $weight - $score;

                return round($score, 2);
            }
        }
        return 0;
    }

    private function getOperatorName($operatorId)
    {
        $operator = User::where('id', $operatorId)->first();
        return $operator ? $operator->name : 'Unknown';
    }

    private function convertStringToPattern($input)
    {
        return $input;
        if (strlen($input) % 2 !== 0) {
            return "Input string must have an even number of characters.";
        }
    }
    public function checklists()
    {
        return view('admin.historical.stats.checklists');
    }

    public function control()
    {
        return view('admin.historical.stats.control');
    }
    public function maintenance()
    {
        return view('admin.historical.stats.maintenance');
    }
    public function productivity()
    {
        return view('admin.historical.stats.productivity');
    }

    public function security()
    {
        return view('admin.historical.stats.security');
    }
    public function scoring()
    {
        return view('admin.historical.stats.scoring');
    }

    public function documents()
    {
        return view('admin.historical.stats.documents');
    }

    public function status(Request $request)
    {
        // Get all forklifts with their latest event
        $forklifts = Forklift::with([
            'eventsDate' => function ($query) {
                $query->orderBy('event_time', 'desc')->limit(1);
            }
        ]);



        $status = [
            'no_data' => 0,
            'maintenance' => 0,
            'transit' => 0,
            'idle' => 0,
            'moving' => 0,
            'shutdown' => 0,
        ];

        foreach ($forklifts as $forklift) {
            if ($forklift->status == 'Transit') {
                $status['transit']++;
            } elseif ($forklift->status == 'Maintenance') {
                $status['maintenance']++;
            } elseif ($forklift->events->isEmpty()) {
                $status['no_data']++;
            } else {
                $latestEvent = $forklift->events->first();

                switch ($latestEvent->event_type) {
                    case 'moving':
                        $status['moving']++;
                        break;
                    case 'idle':
                        $status['idle']++;
                        break;
                    case 'shutdown':
                        $status['shutdown']++;
                        break;
                    default:
                        $status['no_data']++;
                        break;
                }
            }
        }
        return $status;
    }

    public function forkliftUsage(Request $request)
    {
        $forklifts = Forklift::where('id', '>', 0);

        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklifts = $forklifts->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $forklifts->pluck('id')->toArray();

        // dd($request->all());
        $events = Event::whereIn('forklift_id', $forklifts)
            ->whereBetween(DB::raw('DATE(event_time)'), [
                $request->input('from', Carbon::today()->toDateString()),
                $request->input('to', Carbon::today()->toDateString())
            ])->select('forklift_id')
            ->groupBy('forklift_id')
            ->pluck('forklift_id')->toArray();

        $data['working'] = count($events);
        $data['forklifts'] = count($forklifts);
        $data['usage'] = count($forklifts) > 0 ? (count($events) / count($forklifts)) * 100 : 0;
        // dd($events,$forklifts,$usage);

        return response()->json($data);
    }

    public function operatorUsage(Request $request)
    {
        $operators = User::where('type', 'Forklift Operator');

        if ($request->has('warehouse') && $request->warehouse != null) {
            $operators = $operators->where('warehouse_id', $request->warehouse);
        }
        $operators = $operators->pluck('id')->toArray();

        $events = Event::whereIn('operator_id', $operators)
            ->whereBetween(DB::raw('DATE(event_time)'), [
                $request->input('from', Carbon::today()->toDateString()),
                $request->input('to', Carbon::today()->toDateString())
            ])->select('operator_id')
            ->groupBy('operator_id')
            ->pluck('operator_id')->toArray();

        $data['working'] = count($events);
        $data['operators'] = count($operators);
        $data['usage'] = count($operators) > 0 ? (count($events) / count($operators)) * 100 : 0;
        // dd($events,$forklifts,$usage);

        return response()->json($data);
    }

    public function getOperatorStats(Request $request)
    {
        $startDate = $request->input('from', Carbon::today()->toDateString());
        $endDate = $request->input('to', Carbon::today()->toDateString());

        $operatorStats = DB::table('operator_usages')
            ->select(
                DB::raw('COUNT(DISTINCT operator_id) as total_operators'),
                DB::raw('SUM(CASE WHEN working_hours > 0 THEN 1 ELSE 0 END) as active_operators'),
                DB::raw('SUM(CASE WHEN working_hours = 0 THEN 1 ELSE 0 END) as non_active_operators')
            )
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->first();

        $daysDifference = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;

        $averageActiveOperators = $operatorStats->active_operators / $daysDifference;
        $averageNonActiveOperators = $operatorStats->non_active_operators / $daysDifference;

        return response()->json([
            'total_operators' => $operatorStats->total_operators,
            'average_active_operators' => $averageActiveOperators,
            'average_non_active_operators' => $averageNonActiveOperators,
        ]);
    }

    public function working_hours($from, $to)
    {
        $fromDate = date('Y-m-d', strtotime($from));
        $toDate = date('Y-m-d', strtotime($to));

        $result = ForkliftUsage::whereBetween('usage_date', [$fromDate, $toDate])
            ->selectRaw('SUM(working_hours) as total_working_hours, SUM(displacement_hours) as total_displacement_hours, SUM(traveling_hours) as total_traveling_hours')
            ->first();

        return [
            'working_hours' => $result->total_working_hours ?? 0,
            'displacement_hours' => $result->total_displacement_hours ?? 0,
            'traveling_hours' => $result->total_traveling_hours ?? 0,
        ];
    }

    public function idleEvents($from, $to)
    {
        $operators = User::where('type', "Forklift Operator")->with('company')->get();
        $forklifts = Forklift::where('id', '>', 0)->with('device')->get();
        $device_ids = $forklifts->pluck('device.tc_device_id')->filter()->toArray();

        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';

        $idleEvents = DB::table('events')
            ->whereIn('forklift_id', $forklifts->pluck('id')->toArray())
            ->where('event_type', 'Idle')
            ->whereBetween('event_time', [$from, $to])
            ->get();

        $response = [];

        foreach ($operators as $operator) {
            $response[$operator->id] = $operator;
            $response[$operator->id]->idle = 0;

            foreach ($idleEvents as $event) {
                $eventAttributes = json_decode($event->event);
                $driverUniqueId = json_decode($eventAttributes->attributes)->driverUniqueId ?? null;

                if ($operator->ibutton_key == $this->convertStringToPattern($driverUniqueId)) {
                    $response[$operator->id]->idle++;
                }
            }
        }

        usort($response, function ($a, $b) {
            return $b->idle - $a->idle;
        });

        return array_values($response);
    }

    public function eventsLocations($from, $to)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        $forklifts = Forklift::where('id', '>', 0)->with('device')->get();
        $devices = [];
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                array_push($devices, $value->device->tc_device_id);
            }
        }

        // Adjust the time range
        $from = $from . ' 04:00:00';
        $to = $to . ' 23:59:59';

        // Fetch events from the events table
        $events = DB::table('events')
            ->where('event_time', '>=', $from)
            ->where('event_time', '<=', $to)
            ->whereIn('forklift_id', $forklifts->pluck('id')->toArray())
            ->get();

        // Fetch all forklift operators
        $operators = User::where('type', 'Forklift Operator')->get();


        $geofence_ids = Warehouse::pluck('geofence_id')->toArray();

        // Initialize the data structure
        $eventsData = [
            'geofences' =>  $this->TcDeviceService->allGeofences($geofence_ids),
            'idle' => [],
            'idle_operators' => 0,
            'hardBreaking' => [],
            'hardBreaking_operators' => 0,
            'harshAcceleration' => [],
            'harshAcceleration_operators' => 0,
            'overspeed' => [],
            'overspeed_operators' => 0,
            'impacts' => [],
            'impacts_operators' => 0,
        ];

        // Temporary arrays to store unique operator IDs for each event type
        $idle_operators = [];
        $hardBreaking_operators = [];
        $harshAcceleration_operators = [];
        $overspeed_operators = [];
        $impacts_operators = [];

        $forkliftMap = $forklifts->keyBy('id');
        $operatorMap = $operators->keyBy('id');

        foreach ($events as $event) {
            $eventDetails = json_decode($event->event);
            $position = json_decode($event->position);
            $positionAttributes = json_decode($position->attributes);

            if (!is_object($position)) {
                continue;
            }

            $eventType = $event->event_type;

            $forklift = $forkliftMap->get($event->forklift_id);
            $operator = $operatorMap->get($event->operator_id);
            $eventsData[$eventType][] = [
                'eventDetails' => $eventDetails,
                'latitude' => $position->latitude,
                'longitude' => $position->longitude,
                'forklift' => $forklift,
                'operator' => $operator,
            ];

            if (isset($positionAttributes->driverUniqueId)) {
                $driverUniqueId = $positionAttributes->driverUniqueId;

                switch ($eventType) {
                    case 'Idle':
                        if (!in_array($driverUniqueId, $idle_operators)) {
                            $eventsData['idle_operators']++;
                            array_push($idle_operators, $driverUniqueId);
                        }
                        break;
                    case 'hardBraking':
                        if (!in_array($driverUniqueId, $hardBreaking_operators)) {
                            $eventsData['hardBreaking_operators']++;
                            array_push($hardBreaking_operators, $driverUniqueId);
                        }
                        break;
                    case 'hardAcceleration':
                        if (!in_array($driverUniqueId, $harshAcceleration_operators)) {
                            $eventsData['harshAcceleration_operators']++;
                            array_push($harshAcceleration_operators, $driverUniqueId);
                        }
                        break;
                    case 'OverSpeed':
                        if (!in_array($driverUniqueId, $overspeed_operators)) {
                            $eventsData['overspeed_operators']++;
                            array_push($overspeed_operators, $driverUniqueId);
                        }
                        break;
                    case 'crash detection':
                        if (!in_array($driverUniqueId, $impacts_operators)) {
                            $eventsData['impacts_operators']++;
                            array_push($impacts_operators, $driverUniqueId);
                        }
                        break;
                }
            }
        }
        return $eventsData;
    }

    public function countChecklists($from, $to)
    {
        $from = $from . ' 04:00:00';
        $to = date('Y-m-d 04:00:00', strtotime($to . " +1 day"));


        $inspections = ForkliftInspection::where('rotuine', 1)
            ->whereDate('forklift_inspections.created_at', '>=', $from)
            ->whereDate('forklift_inspections.created_at', '<=', $to)
            ->with('bad')
            ->get();

        $data = [
            'fuel' => [
                'total' => 0,
                'observed' => 0,
                'no_comments' => 0,
            ],
            'electric' => [
                'total' => 0,
                'observed' => 0,
                'no_comments' => 0,
            ],
        ];

        foreach ($inspections as $inspection) {
            $type = $inspection->forklift_type;

            if (!isset($data[$type])) {
                continue;
            }

            $data[$type]['total']++;

            if (count($inspection->bad) > 0) {
                $data[$type]['observed']++;
            } else {
                $data[$type]['no_comments']++;
            }
        }

        return $data;
    }

    public function inspection_operator($from, $to)
    {
        // $operator = OperatorUsage::whereBetween('usage_date', [$from, $to])->with('user')->get();
        $from = $from . ' 04:00:00';
        $to = date('Y-m-d 04:00:00', strtotime($to . " +1 day"));



        $operator = ForkliftInspection::where('rotuine', 1)
            ->whereDate('forklift_inspections.created_at', '>=', $from)
            ->whereDate('forklift_inspections.created_at', '<=', $to)
            ->with('operator')
            ->get();


        return $operator;
    }

    public function forklift_operator($from, $to)
    {
        // $forklift = ForkliftUsage::whereBetween('usage_date', [$from, $to])->get();
          $from = $from . ' 04:00:00';
        $to = date('Y-m-d 04:00:00', strtotime($to . " +1 day"));



        $forklift = ForkliftInspection::where('rotuine', 1)
            ->whereDate('forklift_inspections.created_at', '>=', $from)
            ->whereDate('forklift_inspections.created_at', '<=', $to)
            ->with('forklift')
            ->get();

        return $forklift;
    }

    public function getMaintenanceByEquipment(Request $request, $from, $to)
    {
        $maintenanceData = Forklift::where('id', '>', 0)
            ->leftJoin('maintenances', function ($join) use ($from, $to) {
                $join->on('forklifts.id', '=', 'maintenances.forklift_id')
                    ->where('maintenances.status', 1)
                    ->whereBetween('maintenances.created_at', [$from, $to]);
            })
            ->select(
                'forklifts.reg_no',
                DB::raw('SUM(CASE WHEN maintenances.preventive = 0 THEN 1 ELSE 0 END) as general'),
                DB::raw('SUM(CASE WHEN maintenances.preventive = 1 THEN 1 ELSE 0 END) as preventive'),
                DB::raw('SUM(CASE WHEN maintenances.preventive = 2 THEN 1 ELSE 0 END) as corrective')
            )
            ->groupBy('forklifts.reg_no')
            ->get()
            ->mapWithKeys(function ($item) {
                return [
                    $item->reg_no => [
                        'general' => (int)$item->general,
                        'preventive' => (int)$item->preventive,
                        'corrective' => (int)$item->corrective
                    ]
                ];
            });
        return $maintenanceData;
    }

    public function getMaintenanceHoursByEquipment($from, $to)
    {
        $response = $this->TcDeviceService->positions();

        $maintenanceData = Forklift::with(['device', 'maintenances' => function ($query) use ($from, $to) {
            $query->whereBetween('created_at', [$from, $to])
                ->where('status', 0)
                ->whereIn('preventive', [0, 1])
                ->orderBy('created_at', 'asc');
        }])
            ->get()
            ->map(function ($forklift) use ($response) {
                // Get current engine hours
                $currentHours = 0;
                if ($forklift->device) {
                    foreach ($response as $val) {
                        if ($forklift->device->tc_device_id == $val->deviceId) {
                            $currentHours = isset($val->attributes->io449)
                                ? round($val->attributes->io449 / 3600)
                                : 0;
                            break;
                        }
                    }
                }

                // Get one maintenance of each type
                $general = $forklift->maintenances->firstWhere('preventive', 0);
                $preventive = $forklift->maintenances->firstWhere('preventive', 1);

                // Calculate remaining hours
                $generalRemaining = $general
                    ? max(0, $general->hours - ($currentHours - $general->engine_hours))
                    : 0;

                $preventiveRemaining = $preventive
                    ? max(0, $preventive->hours - ($currentHours - $preventive->engine_hours))
                    : 0;

                return [
                    'reg_no' => $forklift->reg_no,
                    'general_remaining_hours' => $generalRemaining,
                    'preventive_remaining_hours' => $preventiveRemaining,
                    'current_engine_hours' => $currentHours,
                    'has_general' => !is_null($general),
                    'has_preventive' => !is_null($preventive)
                ];
            })
            ->keyBy('reg_no');

        return response()->json($maintenanceData);
    }

    public function geofence($from, $to)
    {
        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';

        $results = Event::where('event_time', '>=', $from)
            ->where('event_time', '<=', date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z")
            ->whereIn('event_type', ['geofenceEnter', 'geofenceExit'])
            ->with('forklift', 'operator')
            ->get();

        $results = $results->map(function ($event) {
            $event->position = json_decode($event->position, true);
            return $event;
        });
        return $results;
    }

    public function impacts($from, $to)
    {
        $from = $from . ' 04:00:00';
        $to = $to . ' 23:59:59';

        $results = Event::where('event_time', '>=', $from)
            ->where('event_time', '<=', date('Y-m-d', strtotime($to . " +1 day")) . " 04:00:00")
            ->where('event', 'like', '%crash%')
            ->with('forklift', 'operator')
            ->get();

        $results = $results->map(function ($event) {
            $event->position = json_decode($event->position, true);
            return $event;
        });

        return $results;
    }

    public function forklift_scoring(Request $request)
    {
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('-4 hours'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $forklift = Forklift::where('id', '>', 0)
            ->withCount([
                'corrective' => function ($query) use ($from, $to) {
                    $query->whereBetween('created_at', [$from, $to]);
                }
            ])
            ->with('device', 'company', 'warehouse')->withCount('expired_general', 'expired_preventive')->get();
        // dd($forklift);


        $data['optimum'] = 0;
        $data['medium'] = 0;
        $data['defficient'] = 0;
        $data['list'] = [];

        $total = 0;

        foreach ($forklift as $value) {
            $gas = 0;
            $ability = 0;
            if ($value->gas_certificate_expiry != null && $value->gas_certificate_expiry < date('Y-m-d', strtotime('now'))) {
                $gas = 1;
            }
            if ($value->ability_certificate_expiry != null && $value->ability_certificate_expiry < date('Y-m-d', strtotime('now'))) {
                $ability = 1;
            }
            $score = $value->expired_general_count + $value->expired_preventive_count + $value->corrective_count + $gas + $ability;

            if ($score == 0) {
                $data['optimum']++;
            } elseif ($score < 3) {
                $data['medium']++;
            } else {
                $data['defficient']++;
            }
            $data['list'][] = ['id' => $value->reg_no, "score" => $score];

            $total += $score;
        }
        $data['avg'] = number_format(($total / count($forklift)), 1);
        return $data;
    }



    public function operator_scoring($from, $to)
    {
        $events = DB::table('events')
            ->where('event_time', '>=', $from)
            ->where('event_time', '<=', $to)
            ->get();

        $response = [];

        $counts = [
            'optimum' => 0,
            'medium' => 0,
            'deficient' => 0,
        ];

        // Process each event
        foreach ($events as $event) {
            $eventAttributes = json_decode($event->event, true);

            if (!isset($response[$event->operator_id])) {
                $response[$event->operator_id] = [
                    'operator_id' => $event->operator_id,
                    'braking' => 0,
                    'impacts' => 0,
                    'accelerations' => 0,
                    'cornering' => 0,
                    'speed' => 0,
                    'idle' => 0,
                    'braking_event' => [],
                    'impacts_event' => [],
                    'accelerations_event' => [],
                    'cornering_event' => [],
                    'speed_event' => [],
                    'idle_event' => [],
                ];
            }

            switch ($event->event_type) {
                case 'hardBraking':
                    $response[$event->operator_id]['braking']++;
                    $response[$event->operator_id]['braking_event'][] = $eventAttributes;
                    break;
                case 'crash detection':
                    $response[$event->operator_id]['impacts']++;
                    $response[$event->operator_id]['impacts_event'][] = $eventAttributes;
                    break;
                case 'hardAcceleration':
                    $response[$event->operator_id]['accelerations']++;
                    $response[$event->operator_id]['accelerations_event'][] = $eventAttributes;
                    break;
                case 'hardCornering':
                    $response[$event->operator_id]['cornering']++;
                    $response[$event->operator_id]['cornering_event'][] = $eventAttributes;
                    break;
                case 'OverSpeed':
                    $response[$event->operator_id]['speed']++;
                    $response[$event->operator_id]['speed_event'][] = $eventAttributes;
                    break;
                case 'Idle':
                    $response[$event->operator_id]['idle']++;
                    $response[$event->operator_id]['idle_event'][] = $eventAttributes;
                    break;
            }
        }

        $alarmWeights = Weight::whereNull('company_id')->get();
        $weights = [
            'impacts' => 10,
            'speeding' => 10,
            'idling' => 10,
            'hardBraking' => 10,
            'hardCornering' => 10,
            'excessiveAcceleration' => 10,
        ];

        foreach ($alarmWeights as $value) {
            $weights[$value->name] = $value->value;
        }

        $alarmLimits = Limit::whereNull('company_id')->get();
        $limits = [
            'impacts' => 10,
            'speeding' => 10,
            'idling' => 10,
            'hardBraking' => 10,
            'hardCornering' => 10,
            'excessiveAcceleration' => 10,
        ];

        foreach ($alarmLimits as $value) {
            $limits[$value->name] = $value->value;
        }

        $parametersArray = Parameter::whereNull('company_id')->get();
        $parameters = [
            'parameter_model_operator' => 80,
            'parameter_safe_operator' => 50,
            'parameter_risky_operator' => 49,
        ];

        foreach ($parametersArray as $value) {
            $parameters[$value->name] = $value->value;
        }

        foreach ($response as &$operator) {
            $brakingScore = $this->calculateScore(
                $operator['braking'],
                $operator['braking_event'],
                $limits['hardBraking'],
                $weights['hardBraking'],
                array_sum(array_column($response, 'braking'))
            );

            $impactScore = $this->calculateScore(
                $operator['impacts'],
                $operator['impacts_event'],
                $limits['impacts'],
                $weights['impacts'],
                array_sum(array_column($response, 'impacts'))
            );

            $corneringScore = $this->calculateScore(
                $operator['cornering'],
                $operator['cornering_event'],
                $limits['hardCornering'],
                $weights['hardCornering'],
                array_sum(array_column($response, 'cornering'))
            );

            $accelerationScore = $this->calculateScore(
                $operator['accelerations'],
                $operator['accelerations_event'],
                $limits['excessiveAcceleration'],
                $weights['excessiveAcceleration'],
                array_sum(array_column($response, 'accelerations'))
            );

            $speedScore = $this->calculateScore(
                $operator['speed'],
                $operator['speed_event'],
                $limits['speeding'],
                $weights['speeding'],
                array_sum(array_column($response, 'speed'))
            );

            $idleScore = $this->calculateScore(
                $operator['idle'],
                $operator['idle_event'],
                $limits['idling'],
                $weights['idling'],
                array_sum(array_column($response, 'idle'))
            );

            $totalScore = 100 - ($impactScore + $speedScore + $brakingScore + $idleScore + $accelerationScore + $corneringScore);

            $operator['score'] = $totalScore;

            if ($totalScore >= $parameters['parameter_model_operator']) {
                $counts['optimum']++;
                $operator['performance'] = 'optimum';
            } elseif ($totalScore >= $parameters['parameter_safe_operator']) {
                $counts['medium']++;
                $operator['performance'] = 'medium';
            } else {
                $counts['deficient']++;
                $operator['performance'] = 'deficient';
            }
        }

        $simplifiedResponse = [];
        foreach ($response as $operator) {
            $simplifiedResponse[] = [
                'name' => $this->getOperatorName($operator['operator_id']),
                'score' => $operator['score'],
            ];
        }

        return [
            'counts' => $counts,
            'operators' => $simplifiedResponse,
        ];
    }
    public function utilization($from, $to)
    {
        $data['not'] = Forklift::where('status', 'Maintenance')->count();
        $data['fit'] = Forklift::where('status', '!=', 'Maintenance')->count();

        return $data;
    }

    public function idlingEvents($from, $to)
    {
        $idlingEventsCount = Event::where('event_type', 'Idle')
            ->whereBetween('event_time', [$from, $to])
            ->count();

        return $idlingEventsCount;
    }

    public function grossUtilization($from, $to)
    {

        $forklift = Forklift::where('id', ">", 0)
            ->with('device')
            ->get();

        $operator_ids = Forklift::where('id', ">", 0)
            ->pluck('operator_id');
        $operators = [];
        foreach ($operator_ids as $idsString) {
            $ids = explode(',', trim($idsString, ','));

            $operators = array_merge($operators, $ids);
        }
        $operators = array_values(array_unique($operators));

        $operators = User::whereIn('id', $operators)->with('shift')->get();

        $shift_hours = 0;
        foreach ($operators as $op) {
            if ($op->shift != null) {
                $shift_hours += $op->shift->hours;
            }
        }
        $shift_hours = $shift_hours != 0 ? $shift_hours : 8;
        $device_ids = '';
        $device_array = [];
        foreach ($forklift as $value) {
            if ($value->device != null) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
                array_push($device_array, $value->device->tc_device_id);
            }
        }
        $device_ids = substr($device_ids, 0, -1);
        if (isset($from)) {
            $from = $from . 'T04:00:00Z';
            $to = $to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('-4 hours'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $idle = $this->TcDeviceService->idleTime($device_array, $from, $to);
        $trips = $this->TcDeviceService->trips($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        $dateTime1 = new DateTime($from);
        $dateTime2 = new DateTime($to);

        $interval = $dateTime1->diff($dateTime2);

        $daysDifference = $interval->days + 1;

        $moving = 0;

        $percent_utilization = 0;
        $counter = 1;
        foreach ($trips as $t => $trip) {
            $counter++;
            $moving += (int) $trip['totalDuration'];

            $shift_hours = ($trip['totalDuration'] / $daysDifference) > 8 ? 16 : $shift_hours;
            $percent_utilization += (int) ($trip['totalDuration'] * 100 / ($shift_hours * $daysDifference));
        }
        $percent_utilization = $percent_utilization / $counter;


        $from = new DateTime($from);
        $to = new DateTime($to);

        $from->setTime(4, 0, 0);
        $to->setTime(23, 59, 59);

        $interval = $from->diff($to);
        $daysDifference = ($interval->days > 0 ? $interval->days : 1);

        $data['days'] = $daysDifference + 1;
        $data['idle'] = ($idle * 5) / 60;
        $data['moving'] = $moving;
        $data['fit'] = $percent_utilization;
        $data['not'] = ((isset($key) && $key != 0 ? $key + 1 : 1) * 8);

        return $data;
    }

    public function equipmentHours($from, $to)
    {
        $forkliftUsages = ForkliftUsage::where('id', '>', 0)
            ->whereBetween('usage_date', [$from, $to])
            ->with('forklift')
            ->get();

        $totalDays = $forkliftUsages->isNotEmpty() ? $forkliftUsages->groupBy('forklift_id')->count() : 1;

        $forkliftData = $forkliftUsages->groupBy('forklift_id')->map(function ($usages) use ($totalDays) {
            $totalWorkingHours = $usages->sum('working_hours');
            $ignitionContactCount = $usages->sum('ignition_contact_count');
            $averageDailyUse = ($ignitionContactCount / $totalDays) * 100;
            return [
                'reg_no' => $usages->first()->forklift->reg_no,
                'working_hours' => $totalWorkingHours,
                'average_daily_use' => $averageDailyUse,
                'ignition_count' => $ignitionContactCount,
            ];
        });

        $totalWorkingHours = $forkliftData->sum('working_hours');
        $forkliftCount = $forkliftData->isNotEmpty() ? $forkliftData->count() : 1;
        $averageWorkingHours = $totalWorkingHours / $forkliftCount;
        $averageDailyUse = $forkliftData->sum('average_daily_use') / $forkliftCount;
        $averageIgnition_count = $forkliftData->sum('ignition_count') / $forkliftCount;

        return response()->json([
            'forklift' => $forkliftData->values(),
            'averageWorkingHours' => $averageWorkingHours,
            'averageDailyUse' => $averageDailyUse,
            'averageIgnition_count' => $averageIgnition_count,
        ]);
    }

    public function eventsList(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();
        $from .= ' 04:00:00';
        $to = date('Y-m-d 04:00:00', strtotime($to . " +1 day"));

        if ($request->has('forklift_id') && $request->forklift_id != null) {
            $events = Event::where('forklift_id', $request->forklift_id)
                ->where('event_type', $request->type)
                ->whereBetween('event_time', [$from, $to])
                ->with('forklift', 'operator', 'warehouse')
                ->get();
        } elseif ($request->has('operator_id') && $request->operator_id != null) {
            $events = Event::where('operator_id', $request->operator_id)
                ->where('event_type', $request->type)
                ->whereBetween('event_time', [$from, $to])
                ->with('forklift', 'operator', 'warehouse')
                ->get();
        } elseif ($request->has('warehouse_id') && $request->warehouse_id != null) {
            $events = Event::where('warehouse_id', $request->warehouse_id)
                ->where('event_type', $request->type)
                ->whereBetween('event_time', [$from, $to])
                ->with('forklift', 'operator', 'warehouse')
                ->get();
        } else {
            $events = [];
        }
        return response()->json($events);
    }
}
