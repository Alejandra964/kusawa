<?php

namespace App\Http\Controllers\User\RealTime;

use App\Http\Controllers\Controller;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\InspectionQuestion;
use App\Models\Limit;
use App\Models\Maintenance;
use App\Models\Parameter;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Weight;
use App\Services\TcDeviceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use DateTime;

class ReportController extends Controller
{

    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }

    public function calculateScore($metric, $events, $limit, $weight, $total)
    {
        if ($metric > 0 && count($events) > 0 && $weight > 0) {
            $start = json_decode($events[0]->p_attributes)->io449 ?? 0;
            $end =
                json_decode($events[count($events) - 1]->p_attributes)->io449 ?? 0;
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
                $socre = $weight - $score;
                return round($score, 2);
            }
        }
        return 0;
    }

    function convertStringToPattern($input)
    {
        return $input;
        // Check if the input string has an even length
        if (strlen($input) % 2 !== 0) {
            return "Input string must have an even number of characters.";
        }

        // Split the input string into an array of characters
        $characters = str_split($input, 2);

        // Reverse the order of the array
        $reversed = array_reverse($characters);

        // Join the reversed characters to form the output string
        $output = implode('', $reversed);

        return $output;
    }
    public function checklists()
    {
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();
        return view('user.real_time.stats.checklists', compact('warehouses'));
    }

    public function countChecklists(Request $request, $from, $to)
    {

        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklifts = $forklifts->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $forklifts->pluck('id')->toArray();
        $response = ForkliftInspection::whereIn('forklift_id', $forklifts)
            ->whereDate('forklift_inspections.created_at', '>=', $from)
            ->whereDate('forklift_inspections.created_at', '<=', $to)
            ->where('rotuine', 1)
            ->with('bad')
            ->get();

        // dd($response);
        $data['observed'] = 0;
        $data['no_comments'] = 0;


        foreach ($response as $value) {
            // dd($value->bad);
            if (count($value->bad) > 0) {
                $data['observed']++;
            } else {
                $data['no_comments']++;
            }
        }
        return $data;
    }


    public function distribution(Request $request, $from, $to)
    {
        // $columns = ['radiator_level', 'engine_oil', 'hydraulic_oil', 'brake_fluid', 'battery_electrolyte', 'fuel', 'Leaks', 'mast_chains', 'hydraulic_drive', 'hydraulic_hoses', 'mirrors', 'pedals', 'tires', 'forks', 'retro_horn', 'flasher_beacon'];

        $forklift = Forklift::where('company_id', Auth::user()->company_id);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->where('device_id', '!=', null)->pluck('id')->toArray();
        // dd($forklift);

        $data = [];
        $response = ForkliftInspection::whereIn('forklift_id', $forklift)
            ->whereDate('forklift_inspections.created_at', '>=', $from)
            ->whereDate('forklift_inspections.created_at', '<=', $to)
            ->where('rotuine', 1)
            ->with('bad', 'good')
            ->get();
        $i = 0;
        $data['details'] = [];


        $data['observations'] = [];

        foreach ($response as $value) {
            if (count($value->bad) == 0) {
                $bad = 0;
            } else {
                $bad = count($value->bad);
            }
            if ($value->good == null) {
                $good = 0;
            } else {
                $good = count($value->good);
            }
            $data['details'][$i]['total_cases'] = $good + $bad;
            $data['details'][$i]['cases'] = $bad;
            foreach ($value->bad as $case) {
                array_push($data['observations'], $case);
            }
        }
        $data['questions'] = InspectionQuestion::where('company_id', Auth::user()->company_id)->get();
        return $data;
    }

    public function remark(Request $request, $from, $to)
    {
        $columns = [];

        $data = [];

        $forklift = Forklift::where('company_id', Auth::user()->company_id);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->where('device_id', '!=', null)->pluck('id')->toArray();
        $response = ForkliftInspection::whereIn('forklift_id', $forklift)
            ->whereDate('forklift_inspections.created_at', '>=', $from)
            ->whereDate('forklift_inspections.created_at', '<=', $to)

            ->with('bad')
            ->get();

        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)->get();
        foreach ($questions as $value) {
            $columns[$value->question] = 0;
        }

        foreach ($response as $value) {
            if (count($value->bad) == 0) {
                // $bad = 0;
            } else {
                // $bad = count($value->bad);

                foreach ($value->bad as $bad) {
                    foreach ($columns as $colum => $c) {
                        if ($colum == $bad->question) {
                            $columns[$colum]++;
                        }
                    }
                }
            }
        }

        return $columns;
    }

    public function control()
    {
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();
        return view('user.real_time.stats.control', compact('warehouses'));
    }

    public function working_hours($from, $to)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
        $device_ids = '';
        foreach ($forklifts as $key => $value) {
            if ($value->device != null) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }
        $device_ids = substr($device_ids, 0, -1);
        $from = date('Y-m-d', strtotime($from));
        $from = $from . 'T04:00:00Z';
        $to = date('Y-m-d', strtotime($to . '+1 day'));
        $to = $to . 'T04:00:00Z';
        // $summary =  $this->TcDeviceService->summary($device_ids, $from, $to);
        $trips = $this->TcDeviceService->trips($device_ids, $from, $to);
        // dd($trips);
        $hours = 0;
        // dd($summary);
        foreach ($trips as $value) {
            $hours += $value['totalDuration'];
        }
        // dd($hours);
        $time = $hours;
        return response()->json(['time' => $time]);
    }

    public function status(Request $request)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklifts = $forklifts->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $forklifts->get();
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

    public function idleEvents(Request $request, $from, $to)
    {
        $operator = User::where('type', "Forklift Operator")->where('company_id', Auth::user()->company_id)->with('company');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $operator = $operator->where('warehouse_id', $request->warehouse);
        }
        $operator = $operator->get();

        $forklift = Forklift::where('company_id', Auth::user()->company_id)->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->get();

        $device_ids = [];
        $response = [];
        foreach ($forklift as $value) {
            if (isset($value->device)) {
                array_push($device_ids, $value->device->tc_device_id);
            }
        }
        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';
        $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        $counter = 0;
        foreach ($operator as $key => $value) {
            $response[$key] = $value;
            $response[$key]->idle = 0;
            foreach ($data as $d) {
                foreach ($d['idle'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->idle++;
                        $counter++;
                    }
                }
            }
        }
        // dd($response);
        return $response;
    }

    public function idlingEvents(Request $request, $from, $to)
    {
        $forklift = Forklift::where('company_id', Auth::user()->company_id);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->where('device_id', '!=', null)->with('device')->get();
        $device_ids = '';
        foreach ($forklift as $value) {
            if (isset($value->device)) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }
        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';
        $data = $this->TcDeviceService->idlingEvents(substr($device_ids, 0, -1), $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        return $data;
    }


    public function ignition(Request $request)
    {
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('status', '!=', "Maintenance")->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->get();

        $maintenance = Forklift::where('company_id', Auth::user()->company_id)->where('status', "Maintenance")->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $maintenance = $maintenance->where('warehouse_id', $request->warehouse);
        }
        $maintenance = $maintenance->get();
        $device_ids = [];
        $maintenance_device_ids = [];
        foreach ($maintenance as $key => $value) {
            if ($value->device != null) {
                array_push($maintenance_device_ids, $value->device->tc_device_id);
            }
        }
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                array_push($device_ids, $value->device->tc_device_id);
            }
        }
        $data = $this->TcDeviceService->deviceStatus($device_ids);
        $data2 = $this->TcDeviceService->deviceStatus($maintenance_device_ids);

        // dd(($data));
        $response[0]['moving'] = $data['moving'];
        $response[0]['idle'] = $data['idle'];
        $response[0]['maintenance_on'] = $data2['idle'] + $data2['moving'];
        $response[1]['stopped'] = $data['shutdown'];
        $response[1]['maintenance_off'] = $data2['shutdown'];
        $response[1]['moving_off'] = $data['moving_engine_off'] + $data2['moving_engine_off'];
        // dd($response);
        return $response;
    }


    public function eventsLocations(Request $request, $from, $to)
    {
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklifts = $forklifts->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $forklifts->get();

        $devices = [];
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                array_push($devices, $value->device->tc_device_id);
            }
        }

        $geofence_ids = Warehouse::where('company_id', Auth::user()->company_id)->pluck('geofence_id')->toArray();

        // dd($geofence_ids);
        $from = $from . ' 04:00:00';
        $to = $to . ' 23:59:59';
        $events = $this->TcDeviceService->eventsLocations($devices, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z", $geofence_ids);

        $operators = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->get();
        foreach ($forklifts as $forklift) {
            if ($forklift->device != null) {
                foreach ($events['idle'] as &$idle) {
                    if ($forklift->device->tc_device_id == $idle->deviceid) {
                        $idle->forklift = $forklift;
                    }
                    foreach ($operators as $operator) {
                        $iButton = $this->convertStringToPattern($idle->p_attributes->driverUniqueId);
                        // dd($iButton);
                        if ($iButton == $operator->ibutton_key) {
                            $idle->operator = $operator;
                        }
                    }
                }

                foreach ($events['hardBreaking'] as &$hardBreaking) {
                    if ($forklift->device->tc_device_id == $hardBreaking->deviceid) {
                        $hardBreaking->forklift = $forklift;
                    }
                    foreach ($operators as $operator) {
                        $iButton = $this->convertStringToPattern($hardBreaking->p_attributes->driverUniqueId);
                        if ($iButton == $operator->ibutton_key) {
                            $hardBreaking->operator = $operator;
                        }
                    }
                }

                foreach ($events['harshAcceleration'] as &$harshAcceleration) {
                    if ($forklift->device->tc_device_id == $harshAcceleration->deviceid) {
                        $harshAcceleration->forklift = $forklift;
                    }
                    foreach ($operators as $operator) {
                        $iButton = $this->convertStringToPattern($harshAcceleration->p_attributes->driverUniqueId);
                        if ($iButton == $operator->ibutton_key) {
                            $harshAcceleration->operator = $operator;
                        }
                    }
                }

                foreach ($events['overspeed'] as &$overspeed) {
                    if ($forklift->device->tc_device_id == $overspeed->deviceid) {
                        $overspeed->forklift = $forklift;
                    }
                    foreach ($operators as $operator) {
                        $iButton = $this->convertStringToPattern($overspeed->p_attributes->driverUniqueId);
                        if ($iButton == $operator->ibutton_key) {
                            $overspeed->operator = $operator;
                        }
                    }
                }

                foreach ($events['impacts'] as &$impact) {
                    if ($forklift->device->tc_device_id == $impact->deviceid) {
                        $impact->forklift = $forklift;
                    }
                    foreach ($operators as $operator) {
                        $iButton = $this->convertStringToPattern($impact->p_attributes->driverUniqueId);
                        if ($iButton == $operator->ibutton_key) {
                            $impact->operator = $operator;
                        }
                    }
                }
            }
        }
        return $events;
    }

    public function maintenance()
    {
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();
        return view('user.real_time.stats.maintenance', compact('warehouses'));
    }
    public function maintenanceCount(Request $request, $from, $to)
    {
        $from .= " 04:00:00";
        $to =  date('Y-m-d 04:00:00', strtotime($to . " +1 day"));

        // dd($from,$to);
        $query = Forklift::where('company_id', Auth::user()->company_id);

        // Add warehouse filter if requested
        if ($request->has('warehouse') && $request->warehouse != null) {
            $query->where('warehouse_id', $request->warehouse);
        }

        $forklift_id = $query->pluck('id');

        $forklifts['all'] = $query->count();

        $forklifts['maintenance'] = $query->where('status', 'Maintenance')->get();

        $forklifts['preventive'] = Maintenance::whereIn('forklift_id', $forklift_id)
            ->where('preventive', 1)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=', $to)
            ->count();

        $forklifts['general'] = Maintenance::whereIn('forklift_id', $forklift_id)
            ->where('preventive', 0)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=', $to)
            ->count();

        $forklifts['corrective'] = Maintenance::whereIn('forklift_id', $forklift_id)
            ->where('preventive', 2)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=', $to)
            ->count();
        return $forklifts;
    }

    public function nextPreventiveHours(Request $request)
    {

        $query = Forklift::where('company_id', Auth::user()->company_id);
        // dd($forklifts);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $query->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $query->pluck('id');


        $data = Maintenance::whereIn('forklift_id', $forklifts)->where('preventive', 1)->with('forklift', 'forklift.device')->whereNull('completed_at')->orderBy('created_at', 'DESC')->get();
        $response = $this->TcDeviceService->positions();
        foreach ($data as &$value) {
            foreach ($response as $val) {
                if ($value->forklift->device != null) {
                    if ($value->forklift->device->tc_device_id == $val->deviceId) {
                        $value->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                        $remaining = $value->current_engine_hours - $value->engine_hours;
                        $value->hours = $value->hours - $remaining;
                    }
                }
            }
        }

        $data = $data->sortBy('hours');
        $response = [];
        $prev = 0;
        foreach ($data as $value) {
            if ($prev != $value->forklift_id) {
                array_push($response, $value);
                $prev = $value->forklift_id;
            }
        }

        return $response;
    }
    public function nextGeneralHours(Request $request)
    {
        $query = Forklift::where('company_id', Auth::user()->company_id);
        // dd($forklifts);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $query->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $query->pluck('id');

        $data = Maintenance::whereIn('forklift_id', $forklifts)->where('preventive', 0)->with('forklift', 'forklift.device')->whereNull('completed_at')->orderBy('created_at', 'DESC')->get();
        $response = $this->TcDeviceService->positions();
        foreach ($data as &$value) {
            foreach ($response as $val) {
                if ($value->forklift->device != null) {
                    if ($value->forklift->device->tc_device_id == $val->deviceId) {
                        $value->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                        $remaining = $value->current_engine_hours - $value->engine_hours;
                        $value->hours = $value->hours - $remaining;
                    }
                }
            }
        }

        $data = $data->sortBy('hours');
        $response = [];
        $prev = 0;
        foreach ($data as $value) {
            if ($prev != $value->forklift_id) {
                array_push($response, $value);
                $prev = $value->forklift_id;
            }
        }

        return $response;
    }
    public function odometerMaintenance(Request $request)
    {
        $query = Forklift::where('company_id', Auth::user()->company_id);
        // dd($forklifts);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $query->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $query->pluck('id');


        $data = Maintenance::whereIn('forklift_id', $forklifts)->where('preventive', 0)->with('forklift', 'forklift.device')->orderBy('created_at', 'DESC')->get();
        $response = $this->TcDeviceService->positions();
        foreach ($data as &$value) {
            foreach ($response as $val) {
                if ($value->forklift->device != null) {
                    if ($value->forklift->device->tc_device_id == $val->deviceId) {
                        $value->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                        $remaining = $value->current_engine_hours - $value->engine_hours;
                        $value->hours = $value->hours - $remaining;
                    }
                }
            }
        }

        return $data;
    }
    public function alarms($from, $to)
    {
        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('device')->get();
        $device_ids = '';
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
        }

        $data = $this->TcDeviceService->maintenanceAlarmsCount(substr($device_ids, 0, -1), $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        $response['temperature'] = 0;
        $response['oil'] = 0;
        $response['transmission'] = 0;
        foreach ($data as $item) {
            if ($item['temperature'] > 0) {
                $response['temperature']++;
            }
            if ($item['oil'] > 0) {
                $response['oil']++;
            }
            if ($item['transmission'] > 0) {
                $response['transmission']++;
            }
        }

        // dd($data);

        return $response;
    }
    public function accumulatedHours(Request $request)
    {
        $data = Forklift::where('company_id', Auth::user()->company_id);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $data = $data->where('warehouse_id', $request->warehouse);
        }
        $data = $data->where('device_id', '!=', null)->with('device')->get();
        $response = $this->TcDeviceService->positions();
        $brands = [];
        foreach ($data as &$value) {
            foreach ($response as $val) {
                if ($value->device != null) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                        array_push($brands, [$current_engine_hours, $value->reg_no]);
                    }
                }
            }
        }

        return $brands;
    }

    public function productivity()
    {
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();
        return view('user.real_time.stats.productivity', compact('warehouses'));
    }
    public function utilization($from, $to)
    {
        $data['not'] = Forklift::where('company_id', Auth::user()->company_id)->where('status', 'Maintenance')->count();
        $data['fit'] = Forklift::where('company_id', Auth::user()->company_id)->where('status', '!=', 'Maintenance')->count();

        return $data;
    }
    public function inactivity($from, $to)
    {
        $startDate = new DateTime($from);
        $endDate = new DateTime($to);
        $interval = $startDate->diff($endDate);
        $interval = $interval->format('%a');
        $interval++;

        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();
        $device_ids = '';
        foreach ($forklift as $value) {
            if ($value->device != null) {
                $device_ids .= 'deviceId=' . $value->device->tc_device_id . "&";
            }
        }
        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';

        $summary = $this->TcDeviceService->summary(substr($device_ids, 0, -1), $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        $time = 0;

        if ($summary != null) {
            foreach ($summary as $value) {
                $time += ($value->engineHours / 3600000);
            }
            // dd($time);
            $data['total'] = ($interval * 8);
            $data['inactive'] = $data['total'] - $time;
            $data['inactive'] = $data['inactive'] < 1 ? 0 : $data['inactive'];
        } else {
            $data['total'] = ($interval * 8);
            $data['inactive'] = $data['total'];
            $data['inactive'] = $data['inactive'] < 1 ? 0 : $data['inactive'];
        }
        return $data;
    }
    public function grossUtilization(Request $request, $from, $to)
    {

        $forklift = Forklift::where('company_id', Auth::user()->company_id);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->where('device_id', '!=', null)->with('device')->get();


        $operator_ids = Forklift::where('id', ">", 0)
            ->pluck('operator_id');
        $operators = [];
        foreach ($operator_ids as $idsString) {
            $ids = explode(',', trim($idsString, ','));

            $operators = array_merge($operators, $ids);
        }
        $operators = array_values(array_unique($operators));

        $operators = User::whereIn('id', $operators);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $operators = $operators->where('warehouse_id', $request->warehouse);
        }
        $operators = $operators->where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->with('shift')->get();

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
            $to   = date('Y-m-d\T04:00:00\Z', strtotime('+1 day'));
        } else {
            $current_date = date('Y-m-d', strtotime('-4 hours'));
            $from = date('Y-m-d\T04:00:00\Z', strtotime($current_date));
            $to   = date('Y-m-d\TH:i:s\Z', strtotime('now'));
        }
        // $summary = $this->TcDeviceService->summary($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        $idle = $this->TcDeviceService->idleTime($device_array, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // $movingTime = $this->TcDeviceService->io499($device_array, date('Y-m-d 04:00:00', strtotime($from)), date('Y-m-d', strtotime($to . " +1 day")) . " 04:00:00");
        $trips = $this->TcDeviceService->trips($device_ids, $from, $to);
        // dd($trips, $device_ids,$from, $to);

        $dateTime1 = new DateTime($from);
        $dateTime2 = new DateTime($to);

        $interval = $dateTime1->diff($dateTime2);

        $daysDifference = $interval->days + 1;

        $moving = 0;
        // foreach ($movingTime as $val) {
        //     $moving += (int) $val['movingTime'];
        // }
        $percent_utilization = 0;
        $counter = 0;
        foreach ($trips as $t => $trip) {
            $counter++;
            // dd($trip);
            $moving += (int) $trip['totalDuration'];

            $shift_hours = ($trip['totalDuration'] / $daysDifference) > 8 ? 16 : $shift_hours;
            $percent_utilization += (int) ($trip['totalDuration'] * 100 / ($shift_hours * $daysDifference));

            // $percent_utilization += (int) $trip['totalDistance'];
        }
        $percent_utilization = $counter == 0 ? 0 : $percent_utilization / $counter;


        $from = new DateTime($from);
        $to = new DateTime($to);

        // Set the time portion of $from and $to
        $from->setTime(4, 0, 0);
        $to->setTime(23, 59, 59);

        // Calculate the difference in days
        $interval = $from->diff($to);
        $daysDifference = ($interval->days > 0 ? $interval->days : 1);

        $data['days'] = $daysDifference + 1;
        $data['idle'] = ($idle * 5) / 60;
        $data['moving'] = $moving;
        $data['fit'] = $percent_utilization;
        $data['not'] = ((isset($key) && $key != 0 ? $key + 1 : 1) * 8);


        return $data;
    }

    public function security()
    {
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();
        return view('user.real_time.stats.security', compact('warehouses'));
    }
    public function operator(Request $request)
    {
        $users['training'] = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
            ->where(function ($query) {
                $query->whereNull('training_expiry')
                    ->orWhere('training_expiry', '<=', now());
            });
        if ($request->has('warehouse') && $request->warehouse != null) {
            $users['training'] = $users['training']->where('warehouse_id', $request->warehouse);
        }
        $users['training'] = $users['training']->count();

        $users['id'] = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
            ->where(function ($query) {
                $query->whereNull('id_expiry')
                    ->orWhere('id_expiry', '<=', now());
            });
        if ($request->has('warehouse') && $request->warehouse != null) {
            $users['id'] = $users['id']->where('warehouse_id', $request->warehouse);
        }
        $users['id'] = $users['id']->count();

        $users['license'] = User::where('company_id', Auth::user()->company_id)
            ->where('type', 'Forklift Operator')
            ->where(function ($query) {
                $query->whereNull('license_expiry')
                    ->orWhere('license_expiry', '<=', now());
            });
        if ($request->has('warehouse') && $request->warehouse != null) {
            $users['license'] = $users['license']->where('warehouse_id', $request->warehouse);
        }
        $users['license'] = $users['license']->count();

        $users['total'] = User::where('type', 'Forklift Operator');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $users['total'] = $users['total']->where('warehouse_id', $request->warehouse);
        }
        $users['total'] = $users['total']->where('company_id', Auth::user()->company_id)->count();

        return $users;
    }

    public function geofence(Request $request, $from, $to)
    {

        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';
        $devices = [];
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklifts = $forklifts->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $forklifts->get();
        foreach ($forklifts as $value) {
            if ($value->device != null) {
                $devices[] = $value->device->tc_device_id;
            }
        }
        // dd($devices);
        $results = DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.*')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z")
            ->whereIn('tc_events.deviceid', $devices)
            ->whereIn('tc_events.type', ['geofenceEnter', 'geofenceExit'])
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        return $results;
    }

    public function impacts(Request $request, $from, $to)
    {

        $from = $from . 'T04:00:00Z';
        $to = $to . 'T23:59:59Z';
        $devices = [];
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('device');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklifts = $forklifts->where('warehouse_id', $request->warehouse);
        }
        $forklifts = $forklifts->get();

        foreach ($forklifts as $value) {
            if ($value->device != null) {
                $devices[] = $value->device->tc_device_id;
            }
        }
        $results = DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.*')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z")
            ->whereIn('tc_events.deviceid', $devices)
            ->where('tc_events.attributes', "like", '%crash%')
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        return $results;
    }

    public function scoring()
    {
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();
        return view('user.real_time.stats.scoring', compact('warehouses'));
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
        $forklift = Forklift::where('company_id', Auth::user()->company_id);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->where('device_id', '!=', null)->withCount([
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
        // dd($data);
        $data['avg'] = number_format(($total / count($forklift)), 1);
        return $data;
    }
    public function operator_scoring(Request $request, $from, $to)
    {
        $operator = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator")->with('company', 'daily_inspection', 'warehouse');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $operator = $operator->where('warehouse_id', $request->warehouse);
        }
        $operator = $operator->get();
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->with('device')->get();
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
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = date('Y-m-d', strtotime($request->to . "+1 day")) . 'T04:00:00Z';
        } else {
            $current_date = date('Y-m-d', strtotime('-4 hours'));
            $from = $current_date . 'T04:00:00Z';
            $to = date('Y-m-d', strtotime($current_date . "+1 day")) . 'T04:00:00Z';
        }

        $fromDate = new DateTime($from);
        $toDate = new DateTime($to);

        $difference = $fromDate->diff($toDate)->days + 1;

        $inspections = ForkliftInspection::whereIn('operator_id', $operators_ids)
            ->whereBetween('created_at', [$from, $to])
            ->get();


        $data = $this->TcDeviceService->operatorAlarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        foreach ($operator as $key => $value) {
            $response[$key] = $value;
            $response[$key]->braking = 0;
            $braking_event = [];
            $response[$key]->impacts = 0;
            $impacts_event = [];
            $response[$key]->accelerations = 0;
            $accelerations_event = [];
            $response[$key]->cornering = 0;
            $cornering_event = [];
            $response[$key]->speed = 0;
            $speed_event = [];
            $response[$key]->idle = 0;
            $idle_event = [];


            $response[$key]->daily_inspection = $difference;
            $op_fork_array = [];
            $ins_count = 0;
            foreach ($inspections as $ins) {
                if ($ins->operator_id == $value->id) {
                    if (!in_array($ins->forklift_id, $op_fork_array))
                        $op_fork_array[] = $ins->forklift_id;

                    $ins_count++;
                    $response[$key]->daily_inspection = $ins_count > 0 ? round(($ins_count / count($op_fork_array)), 2) : 0;
                }
            }
            $response[$key]->daily_inspection = $response[$key]->daily_inspection > 1 ? 1 : 0;
            foreach ($data as $d) {
                foreach ($d['hardBreaking'] as $val) {
                    // dd($val);
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->braking++;
                        $braking_event[] = $val;
                    }
                }
                foreach ($d['impacts'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->impacts++;
                        $impacts_event[] = $val;
                    }
                }
                foreach ($d['harshAcceleration'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->accelerations++;
                        $accelerations_event[] = $val;
                    }
                }
                foreach ($d['OverSpeed'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->speed++;
                        $speed_event[] = $val;
                    }
                }
                foreach ($d['idle'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->idle++;
                        $idle_event[] = $val;
                    }
                }
                foreach ($d['hardCornering'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->cornering++;
                        $cornering_event[] = $val;
                    }
                }
            }

            $response[$key]->braking_event = $braking_event;
            $response[$key]->impacts_event = $impacts_event;
            $response[$key]->accelerations_event = $accelerations_event;
            $response[$key]->cornering_event = $cornering_event;
            $response[$key]->idle_event = $idle_event;
        }

        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        // dd($response);
        $alarmWeights = Weight::where('company_id', Auth::user()->company_id)->get();
        // $weights = [];
        $weights['impacts'] = 10;
        $weights['daily_checklist'] = 20;
        $weights['speeding'] = 10;
        $weights['idling'] = 10;
        $weights['hardBraking'] = 10;
        $weights['hardCornering'] = 10;
        $weights['excessiveAcceleration'] = 10;
        $weights['documentation'] = 20;
        foreach ($alarmWeights as $key => $value) {
            $weights[$value->name] = $value->value;
        }
        // dd($weights);
        $alarmLimits = Limit::where('company_id', Auth::user()->company_id)->get();

        $limits['impacts'] = 10;
        $limits['speeding'] = 10;
        $limits['idling'] = 10;
        $limits['hardBraking'] = 10;
        $limits['hardCornering'] = 10;
        $limits['excessiveAcceleration'] = 10;

        foreach ($alarmLimits as $key => $value) {
            $limits[$value->name] = $value->value;
        }
        // dd($limits);

        $parametersArray = Parameter::where('company_id', Auth::user()->company_id)->get();
        // dd($parametersArray);


        $parameters['parameter_model_operator'] = 80;
        $parameters['parameter_safe_operator'] = 50;
        $parameters['parameter_risky_operator'] = 49;
        foreach ($parametersArray as $key => $value) {
            $parameters[$value->name] = $value->value;
        }

        $data = [];
        $data['optimum'] = 0;
        $data['medium'] = 0;
        $data['defficient'] = 0;
        $data['total'] = 0;
        $total = 0;



        foreach ($response as &$value) {

            if (!isset($value->total_braking)) {
                $value->total_braking = $value->braking;
            } else {
                $value->total_braking += $value->braking;
            }

            if (!isset($value->total_impact)) {
                $value->total_impact = $value->impacts;
            } else {
                $value->total_impact += $value->impacts;
            }

            if (!isset($value->total_cornering)) {
                $value->total_cornering = $value->cornering;
            } else {
                $value->total_cornering += $value->cornering;
            }

            if (!isset($value->total_acceleration)) {
                $value->total_acceleration = $value->accelerations;
            } else {
                $value->total_acceleration += $value->accelerations;
            }

            if (!isset($value->total_speed)) {
                $value->total_speed = $value->speed;
            } else {
                $value->total_speed += $value->speed;
            }

            if (!isset($value->total_idle)) {
                $value->total_idle = $value->idle;
            } else {
                $value->total_idle += $value->idle;
            }

            $document = $weights['documentation'] ?? 5;
            if (
                in_array(null, [
                    $value->id_card,
                    $value->license_image,
                    $value->training_image,
                ])
            ) {
                $document = 0;
            } else {
                $expiryDates = [
                    $value->training_expiry,
                    $value->id_expiry,
                    $value->license_expiry,
                ];
                $currentDate = strtotime('now');
                foreach ($expiryDates as $expiryDate) {
                    if ($expiryDate !== null && strtotime($expiryDate) < $currentDate) {
                        $document = 0;
                        break;
                    }
                }
            }

            $brakingScore = isset($weights['hardBraking'], $limits['hardBraking'])
                ? $this->calculateScore(
                    $value->braking,
                    $value->braking_event ?? [],
                    $limits['hardBraking'],
                    $weights['hardBraking'],
                    $value->total_braking,
                )
                : 0;

            $impactScore = isset($weights['impacts'], $limits['impacts'])
                ? $this->calculateScore(
                    $value->impacts,
                    $value->impacts_event ?? [],
                    $limits['impacts'],
                    $weights['impacts'],
                    $value->total_impact,
                )
                : 0;

            $corneringScore = isset($weights['hardCornering'], $limits['hardCornering'])
                ? $this->calculateScore(
                    $value->cornering,
                    $value->cornering_event ?? [],
                    $limits['hardCornering'],
                    $weights['hardCornering'],
                    $value->total_cornering,
                )
                : 0;

            $accelerationScore = isset(
                $weights['excessiveAcceleration'],
                $limits['excessiveAcceleration'],
            )
                ? $this->calculateScore(
                    $value->accelerations,
                    $value->accelerations_event ?? [],
                    $limits['excessiveAcceleration'],
                    $weights['excessiveAcceleration'],
                    $value->total_acceleration,
                )
                : 0;

            $speedScore = isset($weights['speeding'], $limits['speeding'])
                ? $this->calculateScore(
                    $value->speed,
                    $value->speed_event ?? [],
                    $limits['speeding'],
                    $weights['speeding'],
                    $value->total_speed,
                )
                : 0;

            $idleScore = isset($weights['idle'], $limits['idle'])
                ? $this->calculateScore(
                    $value->idle,
                    $value->idle_event ?? [],
                    $limits['idle'],
                    $weights['idle'],
                    $value->total_idle,
                )
                : 0;
            $score = number_format(
                100 -
                    ($impactScore +
                        $speedScore +
                        $brakingScore +
                        $idleScore +
                        $accelerationScore +
                        $corneringScore) +
                    (($value->daily_inspection * $weights['daily_checklist']) - $weights['daily_checklist']) +
                    ($document != 0 ? 0 : (0 - $weights['documentation'])),
                2,
            );

            if ($score >= $parameters['parameter_model_operator']) {
                $data['optimum']++;
            } elseif ($score >= $parameters['parameter_safe_operator']) {
                $data['medium']++;
            } else {
                $data['defficient']++;
            }

            $value->score = $score;
        }
        $data['response'] = $response;
        return $data;
    }

    public function documents()
    {
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();
        return view('user.real_time.stats.documents', compact('warehouses'));
    }

    public function forklift_documents(Request $request)
    {
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('forklifts.id', '>', 0);
        if ($request->has('warehouse') && $request->warehouse != null) {
            $forklift = $forklift->where('warehouse_id', $request->warehouse);
        }
        $forklift = $forklift->with('device')->get();
        $data = [];
        $data['response'] = [];
        $data['expired'] = 0;
        $data['valid'] = 0;

        // dd($response);
        foreach ($forklift as &$value) {

            if ($value->ability_certificate_expiry == null || $value->gas_certificate_expiry == null || now()->format('Y-m-d') > explode(' ', $value->ability_certificate_expiry)[0] || now()->format('Y-m-d') > explode(' ', $value->gas_certificate_expiry)[0]) {
                $data['expired']++;
            } else {
                $data['valid']++;
            }



            if ($value->ability_certificate_expiry == null || now()->format('Y-m-d') > explode(' ', $value->ability_certificate_expiry)[0]) {
                $value->ability_certificate_expiry = __("messages.expired");
            } else {
                $value->ability_certificate_expiry = __("messages.valid");
            }

            if ($value->gas_certificate_expiry == null || now()->format('Y-m-d') > explode(' ', $value->gas_certificate_expiry)[0]) {
                $value->gas_certificate_expiry = __("messages.expired");
            } else {
                $value->gas_certificate_expiry = __("messages.valid");
            }


            $data['response'][] = $value;
        }

        return $data;
    }

    public function operator_documents(Request $request)
    {
        $operators = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator');
        if ($request->has('warehouse') && $request->warehouse != null) {
            $operators = $operators->where('warehouse_id', $request->warehouse);
        }
        $operators = $operators->get();

        $data = [];
        $data['response'] = [];
        $data['expired'] = 0;
        $data['valid'] = 0;

        // dd($response);
        foreach ($operators as &$value) {


            if ($value->id_expiry == null || $value->license_expiry == null || now()->format('Y-m-d') > explode(' ', $value->id_expiry)[0] || now()->format('Y-m-d') > explode(' ', $value->license_expiry)[0] || $value->training_expiry == null || now()->format('Y-m-d') > explode(' ', $value->training_expiry)[0]) {
                $data['expired']++;
            } else {
                $data['valid']++;
            }

            if ($value->id_expiry == null || now()->format('Y-m-d') > explode(' ', $value->id_expiry)[0]) {
                $value->id_expiry = __("messages.expired");
            } else {
                $value->id_expiry = __("messages.valid");
            }

            if ($value->license_expiry == null || now()->format('Y-m-d') > explode(' ', $value->license_expiry)[0]) {
                $value->license_expiry = __("messages.expired");
            } else {
                $value->license_expiry = __("messages.valid");
            }

            if ($value->training_expiry == null || now()->format('Y-m-d') > explode(' ', $value->training_expiry)[0]) {
                $value->training_expiry = __("messages.expired");
            } else {
                $value->training_expiry = __("messages.valid");
            }


            $data['response'][] = $value;
        }

        return $data;
    }
}
