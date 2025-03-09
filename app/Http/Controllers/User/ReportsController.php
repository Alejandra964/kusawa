<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\Limit;
use App\Models\Maintenance;
use App\Models\Parameter;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Weight;
use App\Services\TcDeviceService;
use DateTime;
use stdClass;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService =  $TcDeviceService;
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





    public function control(Request $request)
    {
        // dd($request->all());    
        // $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id','!=', null)->with('device', 'company', 'warehouse', 'operator')->paginate($request->input('perPage', 10));
        $forklift = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            // ->where('device_id', '!=', null)
            // ->where('device_id', '!=', 'Not assigned')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse')
            ->paginate($request->input('perPage', 10));
        $operators = User::where('type', 'Forklift Operator')->get();

        $device_ids = '';
        $data =  $this->TcDeviceService->positions();
        $response = [];
        $found_position = 0;
        $device_array  = [];
        // dd($forklift);
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $found_position = 1;
                        $device_ids .= "deviceId=" . $val->deviceId . "&";
                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->forklift->current_operator = '-';
                        foreach ($operators as $operator) {
                            if (isset($val->attributes->driverUniqueId)) {
                                $result = $this->convertStringToPattern($val->attributes->driverUniqueId);
                                if ($operator->ibutton_key == $result) {
                                    $object->forklift->current_operator = $operator->name;
                                }
                            }
                        }
                        $object->position = $val;
                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } else {
                            if ($val->speed > 0 && isset($val->attributes->ignition) && $val->attributes->ignition == true) {
                                $object->position->status = "moving";
                            } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->speed == 0) {
                                $object->position->status = "idle";
                                // } else if (((isset($value->speed) && $value->speed == 0)) && (!isset($value->attributes->ignition) || (isset($value->attributes->ignition) && $value->attributes->ignition == 0))) {
                                //     $object->position->status = "stopped";
                            } else {
                                $object->position->status = "stopped";
                            }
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

        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $data =  $this->TcDeviceService->alarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        foreach ($response as $key => $value) {
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking  = $val['hardBreaking'];
                        $response[$key]->impacts  = $val['impacts'];
                        $response[$key]->accelerations  = $val['harshAcceleration'];
                        $response[$key]->overspeed  = $val['OverSpeed'];
                        $response[$key]->idle  = $val['idle'];
                    }
                } else {
                    $response[$key]->braking  = 0;
                    $response[$key]->impacts  = 0;
                    $response[$key]->accelerations  = 0;
                    $response[$key]->overspeed  = 0;
                    $response[$key]->idle  = 0;
                }
            }
        }
        // dd($response);   
        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        return view('user.reports.operational.control', compact('response', 'forklift', 'from', 'to'));
    }

    public function getAlarms(Request $request)
    {
        // dd($request->all());
        $from_date = date('Y-m-d', strtotime($request->from));
        $to_date = date('Y-m-d', strtotime($request->to . "+1 day"));
        $from = $from_date . 'T04:00:00Z';
        $to = $to_date . 'T04:00:59Z';
        $data =  $this->TcDeviceService->all_alarms($request->deviceId, $from, $to);
        // dd($data);

        $operators = User::where('type', 'Forklift Operator')->get();
        // dd($operators);

        foreach ($operators as $operator) {
            foreach ($data['alarms'] as $key => &$val) {
                $attr = json_decode($val->p_attributes);

                // $val->operator = null;
                $result = $this->convertStringToPattern($attr->driverUniqueId);

                if ($operator->ibutton_key == $result) {
                    $val->operator = $operator->toArray();
                }
            }

            foreach ($data['activities'] as $key => &$val2) {
                $attr = json_decode($val2->p_attributes);
                // $val2->operator = null;
                if (isset($attr->driverUniqueId)) {
                    $result = $this->convertStringToPattern($attr->driverUniqueId);
                    if ($operator->ibutton_key == $result) {
                        $val2->operator = $operator;
                    }
                }
            }
        }
        // dd($data['alarms']);
        return $data;
    }
    public function getDevicePathIgnition(Request $request)
    {
        // dd($request->all());
        $from_date = date('Y-m-d', strtotime('-10 days'));
        $to_date = date('Y-m-d', strtotime('now'));
        $from = $from_date . 'T00:00:00Z';
        $to = $to_date . 'T23:59:59Z';
        $from =  $this->TcDeviceService->getIgnitionTime("deviceId=" . $request->device, $from, $to);
        // dd($from);
        $data =  $this->TcDeviceService->playback("deviceId=" . $request->device, $from, $to);

        return $data;
    }
    public function getDevicePath(Request $request)
    {
        // dd($request->all());
        $from_date = date('Y-m-d', strtotime($request->from));
        $to_date = date('Y-m-d', strtotime($request->to . "+1 day"));
        $from = $from_date . 'T00:00:00Z';
        $to = $to_date . 'T04:00:59Z';
        $data =  $this->TcDeviceService->playback("deviceId=" . $request->device, $from, $to);
        return $data;
    }

    public function maintenance(Request $request)
    {
        if (isset($request->from)) {
            $from = $request->from . ' 00:00:00';
            $to = $request->to . ' 23:59:59';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . ' 00:00:00';
            $to = $current_date . ' 23:59:59';
        }
        // $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id','!=', null)->with('device', 'pending_maintenance', 'company', 'warehouse', 'operator')->withCount('total_inspections', 'observed_inspections', 'preventive')->paginate($request->input('perPage', 10));
        // dd($forklift);
        $forklift = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            // ->where('device_id', '!=', null)
            // ->where('device_id', '!=', 'Not assigned')
            ->with('device', 'pending_maintenance', 'daily_observed', 'daily_observed.bad', 'general_hours', 'company', 'warehouse', 'latest_corrective')
            ->withCount(['total_inspections', 'observed_inspections', 'completed_corrective' => function ($query) use ($from, $to) {
                $query->where('completed_at', '>=', $from)
                    ->where('completed_at', '<=', $to);
            }])
            ->paginate($request->input('perPage', 10));
        // dd($forklift);
        $device_ids = '';
        $data =  $this->TcDeviceService->positions();
        $tc_devices =  $this->TcDeviceService->getAll();
        // dd($tc_devices);
        $response = [];
        $found_position = 0;
        $device_array  = [];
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
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0  && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "idle";
                        } else if ((!isset($val->attributes->motion) || (isset($val->attributes->motion) && $val->attributes->motion == 0)) && (!isset($val->attributes->ignition) || (isset($val->attributes->ignition) && $val->attributes->ignition == 0)) && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "stopped";
                        }
                        foreach ($tc_devices as $tc_device) {
                            if ($tc_device->id == $value->device->tc_device_id) {
                                $object->engineKill =  !isset($tc_device->attributes->engineKill) ? 0 : ($tc_device->attributes->engineKill == 0 ? 0 : 1);
                            }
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
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $data =  $this->TcDeviceService->maintenanceAlarmsCount($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        // dd($data);
        foreach ($response as $key => $value) {
            $response[$key]->temperature  = 0;
            $response[$key]->oil  = 0;
            $response[$key]->transmission  = 0;
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->temperature  = $val['temperature'];
                        $response[$key]->oil  = $val['oil'];
                        $response[$key]->transmission  = $val['transmission'];
                    }
                } else {
                    $response[$key]->temperature  = 0;
                    $response[$key]->oil  = 0;
                    $response[$key]->transmission  = 0;
                }
            }
        }
        // dd($response);
        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        return view('user.reports.operational.maintenance', compact('response', 'forklift', 'from', 'to'));
    }

    public function maintenanceAlarms(Request $request)
    {

        $from_date = date('Y-m-d', strtotime($request->from));
        $to_date = date('Y-m-d', strtotime($request->to));
        $from = $from_date . 'T04:00:00Z';
        $to = $to_date . 'T23:59:59Z';
        $data =  $this->TcDeviceService->maintenanceAlarms("deviceId=" . $request->deviceId, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        // dd($data);
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
        $data['maintenance'] = Maintenance::whereIn('forklift_id', $forklift_ids)->where('preventive', 1)->where('status', 1)->where('maintenance_at', '>=', $from_date)->where('maintenance_at', '<=', $to_date)->count();

        return $data;
    }
    public function maintenanceCount(Request $request)
    {
        $from_date = date('Y-m-d', strtotime($request->from));
        $to_date = date('Y-m-d', strtotime($request->to));
        $from = $from_date . 'T04:00:00Z';
        $to = $to_date . 'T23:59:59Z';
        // $data =  $this->TcDeviceService->maintenanceAlarms("deviceId=" . $request->deviceId, $from, $to);
        $data = [];
        $data['preventive'] = Maintenance::where('forklift_id', $request->forklift_id)
            ->where('status', 1)
            ->where('preventive', 1)
            ->where('completed_at', '>', $from)
            ->where('completed_at', '<', $to)
            ->count();

        $data['general'] = Maintenance::where('forklift_id', $request->forklift_id)
            ->where('status', 1)
            ->where('preventive', 0)
            ->where('completed_at', '>', $from)
            ->where('completed_at', '<', $to)
            ->count();

        $data['corrective'] = Maintenance::where('forklift_id', $request->forklift_id)
            ->where('status', 1)
            ->where('preventive', 2)
            ->where('completed_at', '>', $from)
            ->where('completed_at', '<', $to)
            ->count();


        // dd($data);
        // $data['maintenance'] = Maintenance::where('preventive', 1)->where('status', 1)->where('maintenance_at', '>=', $from_date)->where('maintenance_at', '<=', $to_date)->count();

        return $data;
    }

    public function immobilize($id, $type)
    {
        // print_r($id);
        // dd($type);
        $device_id = (Forklift::find($id))->device_id;
        if ($device_id == "Not assigned") {
            return response()->json(['result' => 'device']);
        }
        // dd($device_id);
        $device_id = (Device::find($device_id))->tc_device_id;
        $response = $this->TcDeviceService->immobilize($device_id, $type);
        if (!$response) {
            return response()->json(['result' => 'failed']);
        }
        return response()->json(['result' => 'success']);
    }

    public function productivity(Request $request)
    {
        // if ($request->ajax()) {
        // $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('device', 'company', 'warehouse', 'operator')->paginate($request->input('perPage', 10));
        $forklift = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            // ->where('device_id', '!=', null)
            // ->where('device_id', '!=', 'Not assigned')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse')
            ->paginate($request->input('perPage', 10));
        $device_ids = '';
        $operators = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->with('shift')->get();
        $data =  $this->TcDeviceService->positions();
        $response = [];
        $device_array = [];
        $found_position = 0;
        $device_array  = [];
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
                        $object->forklift->current_operator = '-';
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
                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "moving";
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0  && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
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
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $data =  $this->TcDeviceService->alarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // $summary = $this->TcDeviceService->summary($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // $movingTime = $this->TcDeviceService->io499($device_array, date('Y-m-d 04:00:00', strtotime($from)), date('Y-m-d', strtotime($to . " +1 day")) . " 04:00:00");
        $trips = $this->TcDeviceService->trips($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // dd($summary);

        $dateTime1 = new DateTime($from);
        $dateTime2 = new DateTime($to);

        $interval = $dateTime1->diff($dateTime2);

        $daysDifference = $interval->days + 1;
        // dd($daysDifference);

        foreach ($response as $key => $value) {
            // if($value->forklift->shift != null){

            //     dd($value);
            // }
            $shift_hours = (int) ($value->forklift->shift != 0 ? $value->forklift->shift : 8);

            $response[$key]->braking  = 0;
            $response[$key]->impacts  = 0;
            $response[$key]->idle  = 0;
            $response[$key]->accelerations  = 0;
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking  = $val['hardBreaking'];
                        $response[$key]->impacts  = $val['impacts'];
                        $response[$key]->accelerations  = $val['harshAcceleration'];
                        $response[$key]->idle  = $val['idle'];
                    }
                }
            }

            $response[$key]->drivingProductivity = 0;
            $response[$key]->movingTime = 0;
            $response[$key]->utilization = 0;
            $response[$key]->ignitionTime = 0;


            if ($value->position != null) {
                foreach ($trips as $t => $trip) {
                    // dd($trip);
                    if ($t == $value->position->deviceId) {
                        $response[$key]->ignitionTime = (float) $trip['totalDuration'];
                        $response[$key]->movingTime = $trip['totalDuration'];
                        $shift_hours = ($trip['totalDuration'] / $daysDifference) > 8 ? 16 : $shift_hours;
                        $response[$key]->utilization = $trip['totalDuration'] * 100 / ($shift_hours * $daysDifference);
                        $response[$key]->utilization = $response[$key]->utilization > 100 ? 100 : $response[$key]->utilization;
                        $response[$key]->drivingProductivity = $trip['totalDistance'];
                    }
                }
                // foreach ($summary as $util) {

                //     if ($value->position->deviceId == $util->deviceId) {
                //         // ($value->forklift->shift);
                //         $utilizationSeconds = ($util->engineHours / 1000);
                //         $utilization = $utilizationSeconds / 3600;

                //         if ($daysDifference == 1) {
                //             $response[$key]->drivingProductivity = $utilization * 100 / $shift_hours;
                //         } else {
                //             $response[$key]->drivingProductivity = $utilization * 100 / ($shift_hours * $daysDifference);
                //         }
                //         $response[$key]->drivingProductivity = $response[$key]->drivingProductivity < 100 ? $response[$key]->drivingProductivity : 100;


                //         foreach ($movingTime as $moving) {
                //             if ($moving['deviceId'] = $value->position->deviceId && $utilizationSeconds != 0) {
                //                 // if ($value->forklift->shift == null) {
                //                 $response[$key]->utilization = ($moving['movingTime']) * 100 / ($shift_hours * $daysDifference);
                //                 $response[$key]->utilization = $response[$key]->utilization < 100 ? $response[$key]->utilization : 100;
                //                 $response[$key]->ignitionTime = (int) number_format($moving['movingTime'], 1);
                //                 // } else {
                //                 // $response[$key]->utilization = ($moving['movingTime'] / 3600 ) * 100 / $value->forklift->shift->hours;
                //                 // }
                //             }
                //         }

                //         $response[$key]->utilization = number_format($response[$key]->utilization, 0);
                //         $response[$key]->drivingProductivity = number_format($response[$key]->drivingProductivity, 0);
                //         $response[$key]->movingTime = $utilization;
                //     }
                // }
            }
        }

        // dd($response);   
        // }
        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        // dd($response);
        return view('user.reports.operational.productivity', compact('response', 'forklift', 'from', 'to'));
    }

    public function productivityUtilization(Request $request)
    {
        if (isset($request->from)) {
            $from = date('Y-m-d', strtotime($request->from)) . 'T04:00:00Z';
            $to = date('Y-m-d', strtotime($request->to)) . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        // if ($request->ajax()) {
        // $forklift  = Forklift::where('id', '>', 0)->where('device_id', '!=', null)->with('device', 'company', 'warehouse', 'operator')->paginate($request->input('perPage', 10));;
        $forklift = Forklift::select('forklifts.*', DB::raw('operator_names.operator_names'))
            ->where('forklifts.id', $request->forklift_id)
            // ->where('device_id', '!=', 'Not assigned')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse')
            ->paginate($request->input('perPage', 10));
        $device_ids = '';
        $operators = User::where('type', 'Forklift Operator')->with('shift')->get();
        $data =  $this->TcDeviceService->positions();
        $response = [];
        $device_array = [];
        $found_position = 0;
        $device_array  = [];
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
                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = "in_active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "moving";
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0  && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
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

        // dd($from);
        $data =  $this->TcDeviceService->alarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // $summary = $this->TcDeviceService->summary($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // $movingTime = $this->TcDeviceService->io499($device_array, date('Y-m-d 04:00:00', strtotime($from)), date('Y-m-d', strtotime($to . " +1 day")) . " 04:00:00");
        $trips = $this->TcDeviceService->trips($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // dd($summary);

        $dateTime1 = new DateTime($from);
        $dateTime2 = new DateTime($to);

        $interval = $dateTime1->diff($dateTime2);

        $daysDifference = $interval->days + 1;
        // dd($daysDifference);

        foreach ($response as $key => $value) {
            // if($value->forklift->shift != null){

            //     dd($value);
            // }
            $shift_hours = (int) ($value->forklift->shift != 0 ? $value->forklift->shift : 8);

            $response[$key]->braking  = 0;
            $response[$key]->impacts  = 0;
            $response[$key]->idle  = 0;
            $response[$key]->accelerations  = 0;
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking  = $val['hardBreaking'];
                        $response[$key]->impacts  = $val['impacts'];
                        $response[$key]->accelerations  = $val['harshAcceleration'];
                        $response[$key]->idle  = $val['idle'];
                    }
                }
            }

            $response[$key]->drivingProductivity = 0;
            $response[$key]->movingTime = 0;
            $response[$key]->utilization = 0;
            $response[$key]->ignitionTime = 0;


            if ($value->position != null) {
                foreach ($trips as $t => $trip) {
                    // dd($trip);
                    if ($t == $value->position->deviceId) {
                        $response[$key]->ignitionTime = (float) $trip['totalDuration'];
                        $response[$key]->movingTime = $trip['totalDuration'];
                        $shift_hours = ($trip['totalDuration'] / $daysDifference) > 8 ? 16 : $shift_hours;
                        $response[$key]->utilization = $trip['totalDuration'] * 100 / ($shift_hours * $daysDifference);
                        $response[$key]->utilization = $response[$key]->utilization > 100 ? 100 : $response[$key]->utilization;
                        $response[$key]->drivingProductivity = $trip['totalDistance'];
                    }
                }
                // foreach ($summary as $util) {

                //     if ($value->position->deviceId == $util->deviceId) {
                //         // ($value->forklift->shift);
                //         $utilizationSeconds = ($util->engineHours / 1000);
                //         $utilization = $utilizationSeconds / 3600;

                //         if ($daysDifference == 1) {
                //             $response[$key]->drivingProductivity = $utilization * 100 / $shift_hours;
                //         } else {
                //             $response[$key]->drivingProductivity = $utilization * 100 / ($shift_hours * $daysDifference);
                //         }
                //         $response[$key]->drivingProductivity = $response[$key]->drivingProductivity < 100 ? $response[$key]->drivingProductivity : 100;


                //         foreach ($movingTime as $moving) {
                //             if ($moving['deviceId'] = $value->position->deviceId && $utilizationSeconds != 0) {
                //                 // if ($value->forklift->shift == null) {
                //                 $response[$key]->utilization = ($moving['movingTime']) * 100 / ($shift_hours * $daysDifference);
                //                 $response[$key]->utilization = $response[$key]->utilization < 100 ? $response[$key]->utilization : 100;
                //                 $response[$key]->ignitionTime = (int) number_format($moving['movingTime'], 1);
                //                 // } else {
                //                 // $response[$key]->utilization = ($moving['movingTime'] / 3600 ) * 100 / $value->forklift->shift->hours;
                //                 // }
                //             }
                //         }

                //         $response[$key]->utilization = number_format($response[$key]->utilization, 0);
                //         $response[$key]->drivingProductivity = number_format($response[$key]->drivingProductivity, 0);
                //         $response[$key]->movingTime = $utilization;
                //     }
                // }
            }
        }

        // dd($forklift);   
        // }
        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        return response()->json(['response' => $response]);
        // return view('admin.reports.operational.productivity', compact('response', 'forklift', 'from', 'to'));
    }


    public function security(Request $request)
    {
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        // if ($request->ajax()) {
        // $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('device', 'company', 'warehouse', 'operator', 'daily_checklist', 'pending_maintenance')->paginate($request->input('perPage', 10));
        // $forklift = Forklift::where('forklifts.company_id', Auth::user()->company_id)
        //     // ->where('device_id', '!=', null)
        //     // ->where('device_id', '!=', 'Not assigned')
        //     ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
        //     ->withCount(['total_inspections', 'observed_inspections', 'completed_corrective' => function ($query) use ($from, $to) {
        //         $query->where('completed_at', '>=', $from)
        //             ->where('completed_at', '<=', $to);
        //     }])
        //     ->with('device', 'company', 'warehouse', 'daily_checklist', 'daily_observed', 'daily_observed.bad', 'daily_observed.good', 'pending_maintenance')->paginate($request->input('perPage', 10));

        $forklift = Forklift::where('forklifts.company_id', Auth::user()->company_id)
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->withCount(['inspections as inspections_count' => function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [$from, $to]);
            }])
            ->with('device', 'company', 'warehouse', 'daily_checklist', 'daily_observed', 'daily_observed.bad', 'daily_observed.good', 'pending_maintenance')
            ->paginate($request->input('perPage', 10));
        $device_ids = '';
        $operators = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->get();
        $data =  $this->TcDeviceService->positions();
        $response = [];
        $found_position = 0;
        $device_array  = [];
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
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0  && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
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

        $data =  $this->TcDeviceService->alarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        foreach ($response as $key => $value) {
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking  = $val['hardBreaking'];
                        $response[$key]->impacts  = $val['impacts'];
                        $response[$key]->accelerations  = $val['harshAcceleration'];
                        // dd($response);
                    }
                } else {
                    $response[$key]->braking  = 0;
                    $response[$key]->impacts  = 0;
                    $response[$key]->accelerations  = 0;
                }
            }
        }

        // dd($response);   

        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        return view('user.reports.operational.security', compact('response', 'forklift', 'from', 'to'));
    }

    public function getChecklists(Request $request)
    {
        // dd($request->all());
        // $data = 0;
        // if ($request->operatorId == 0) {
        //     return $data;
        // }

        $from = date('y-m-d H:i:s', strtotime($request->from));
        $to = date('y-m-d H:i:s', strtotime($request->to));

        // dd($to);
        // die();
        $data['good'] = ForkliftInspection::where('forklift_id', $request->forkId)
            ->where('created_at', '>', $from)
            ->where('created_at', '<', $to)
            ->select(
                'radiator_level',
                'engine_oil',
                'hydraulic_oil',
                'brake_fluid',
                'battery_electrolyte',
                'fuel',
                'Leaks',
                'mast_chains',
                'hydraulic_drive',
                'hydraulic_hoses',
                'mirrors',
                'pedals',
                'tires',
                'forks',
                'retro_horn',
                'flasher_beacon'
            )
            ->get()
            ->reduce(function ($carry, $item) {
                $goodPartsCount = 0;
                $parts = [
                    'radiator_level',
                    'engine_oil',
                    'hydraulic_oil',
                    'brake_fluid',
                    'battery_electrolyte',
                    'fuel',
                    'Leaks',
                    'mast_chains',
                    'hydraulic_drive',
                    'hydraulic_hoses',
                    'mirrors',
                    'pedals',
                    'tires',
                    'forks',
                    'retro_horn',
                    'flasher_beacon'
                ];

                foreach ($parts as $part) {
                    if ($item->{$part} === 'Good') {
                        $goodPartsCount++;
                    }
                }

                return $carry + $goodPartsCount;
            }, 0);
        $data['bad'] = ForkliftInspection::where('forklift_id', $request->forkId)
            ->where('created_at', '>', $from)
            ->where('created_at', '<', $to)
            ->select(
                'radiator_level',
                'engine_oil',
                'hydraulic_oil',
                'brake_fluid',
                'battery_electrolyte',
                'fuel',
                'Leaks',
                'mast_chains',
                'hydraulic_drive',
                'hydraulic_hoses',
                'mirrors',
                'pedals',
                'tires',
                'forks',
                'retro_horn',
                'flasher_beacon'
            )
            ->get()
            ->reduce(function ($carry, $item) {
                $badPartsCount = 0;
                $parts = [
                    'radiator_level',
                    'engine_oil',
                    'hydraulic_oil',
                    'brake_fluid',
                    'battery_electrolyte',
                    'fuel',
                    'Leaks',
                    'mast_chains',
                    'hydraulic_drive',
                    'hydraulic_hoses',
                    'mirrors',
                    'pedals',
                    'tires',
                    'forks',
                    'retro_horn',
                    'flasher_beacon'
                ];

                foreach ($parts as $part) {
                    if ($item->{$part} === 'Bad') {
                        $badPartsCount++;
                    }
                }

                return $carry + $badPartsCount;
            }, 0);
        // dd($data);
        return $data;
    }
    public function forklift(Request $request)
    {
        // if ($request->ajax()) {
        // $forklift  = Forklift::where('company_id', Auth::user()->company_id)->where('device_id', '!=', null)->with('device', 'company', 'warehouse', 'operator')->paginate($request->input('perPage', 10));
        $forklift = Forklift::select('forklifts.*', DB::raw('operator_names.operator_names'))
            ->where('company_id', Auth::user()->company_id)
            // ->where('device_id', '!=', null)
            // ->where('device_id', '!=', 'Not assigned')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse')
            ->paginate($request->input('perPage', 10));
        $device_ids = '';
        $data =  $this->TcDeviceService->positions();
        $response = [];
        $found_position = 0;
        $device_array  = [];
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
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0  && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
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
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $data =  $this->TcDeviceService->alarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        foreach ($response as $key => $value) {
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking  = $val['hardBreaking'];
                        $response[$key]->impacts  = $val['impacts'];
                        $response[$key]->accelerations  = $val['harshAcceleration'];
                    }
                } else {
                    $response[$key]->braking  = 0;
                    $response[$key]->impacts  = 0;
                    $response[$key]->accelerations  = 0;
                }
            }
        }

        // dd($response);   
        // }

        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        return view('user.reports.documents.forklift', compact('response', 'forklift', 'from', 'to'));
    }
    public function operator(Request $request)
    {
        // if ($request->ajax()) {
        $operator  = User::where('type', "Forklift Operator")->where('company_id', Auth::user()->company_id)->with('company', 'warehouse')->paginate($request->input('perPage', 10));
        // dd($operator);

        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];

        return view('user.reports.documents.operator', compact('operator', 'from', 'to'));
    }
    public function operator_scoring(Request $request)
    {
        // if ($request->ajax()) {
        $operator  = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator")->with('company')->paginate($request->input('perPage', 10));
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();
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
        // dd($device_ids);
        // $device_ids = substr($device_ids, 0, -1);
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }

        $fromDate = new DateTime($request->from);
        $toDate = new DateTime($request->to);

        // Calculate the difference in days
        $difference = $fromDate->diff($toDate)->days + 1;

        // dd($difference);
        $inspections = ForkliftInspection::whereIn('operator_id', $operators_ids)
            ->whereBetween('created_at', [$from, $to])
            // ->selectRaw('operator_id, count(*) as count')
            // ->groupBy('operator_id')    
            ->get();
        // dd($inspections);



        $data =  $this->TcDeviceService->operatorAlarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");

        foreach ($operator as $key => $value) {
            $response[$key] = $value;
            $response[$key]->braking  = 0;
            $response[$key]->impacts  = 0;
            $response[$key]->accelerations  = 0;
            $response[$key]->speed  = 0;
            $response[$key]->idle  = 0;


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
                    }
                }
                foreach ($d['impacts'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->impacts++;
                    }
                }
                foreach ($d['harshAcceleration'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->accelerations++;
                    }
                }
                foreach ($d['OverSpeed'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->speed++;
                    }
                }
                foreach ($d['idle'] as $val) {
                    $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                    if ($value->ibutton_key == $result) {
                        $response[$key]->idle++;
                    }
                }
            }
        }

        // dd($response);  
        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        // dd($response);
        return view('user.reports.scoring.operator', compact('response', 'operator', 'from', 'to'));
    }

    public function forklift_scoring(Request $request)
    {
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = $request->to . 'T23:59:59Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = $current_date . 'T23:59:59Z';
        }
        $forklift  = Forklift::where('company_id', Auth::user()->company_id)
            // ->where('device_id', '!=', null)
            // ->where('device_id', '!=', 'Not assigned')
            ->with('pending_maintenance', 'general_hours')
            ->withCount('expired_general', 'expired_preventive', 'expired_corrective')
            ->paginate($request->input('perPage', 10));
        $device_ids = '';
        $data =  $this->TcDeviceService->positions();
        $response = [];
        $found_position = 0;
        $device_array  = [];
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
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0  && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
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
        // dd($response);

        $from = explode("T", $from)[0];
        $to = explode("T", $to)[0];
        return view('user.reports.scoring.forklift', compact('response', 'forklift', 'from', 'to'));
    }

    public function scoring_scoring(Request $request)
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);
        // dd($this->convertStringToPattern('95000001A1CE2E01'));
        // dd(md5('12345678'));
        // if ($request->ajax()) {
        // $operator  = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator")->with('company')->paginate($request->input('perPage', 10));
        $warehouses = $operator = User::where('company_id', Auth::user()->company_id)->where('type', "Forklift Operator");
        $warehouses =  $warehouses->pluck('warehouse_id')->toArray();
        $warehouses = Warehouse::whereIn('id', $warehouses)->where('company_id',Auth::user()->company_id)->get();
        $warehouse_id = 0;
        if (isset($request->warehouse_id) && $request->warehouse_id != 0) {
            $warehouse_id = $request->warehouse_id;
            $operator = $operator->where('warehouse_id', $request->warehouse_id);
        }
        $operator = $operator->with('company', 'warehouse')->paginate($request->input('perPage', 10));
        $forklift = Forklift::where('company_id', Auth::user()->company_id)->where('id', '>', 0)->with('device')->get();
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
        // dd($device_ids);
        // $device_ids = substr($device_ids, 0, -1);
        if (isset($request->from)) {
            $from = $request->from . 'T04:00:00Z';
            $to = date('Y-m-d', strtotime($request->to . "+1 day")) . 'T04:00:00Z';
        } else {
            $current_date = date('Y-m-d', strtotime('now'));
            $from = $current_date . 'T04:00:00Z';
            $to = date('Y-m-d', strtotime($current_date . "+1 day")) . 'T04:00:00Z';
            // $to = $current_date . 'T23:59:59Z';

        }

        $fromDate = new DateTime($request->from);
        $toDate = new DateTime($request->to);

        // Calculate the difference in days
        $difference = $fromDate->diff($toDate)->days + 1;

        // dd($difference);
        $inspections = ForkliftInspection::whereIn('operator_id', $operators_ids)
            ->whereBetween('created_at', [$from, $to])
            // ->selectRaw('operator_id, count(*) as count')
            // ->groupBy('operator_id')
            ->get();
        // dd($inspections);



        $data =  $this->TcDeviceService->operatorAlarms($device_ids, $from, date('Y-m-d', strtotime($to . " +1 day")) . "T04:00:00Z");
        // dd($data);

        foreach ($operator as $key => $value) {
            $response[$key] = $value;
            $response[$key]->braking  = 0;
            $braking_event  = [];
            $response[$key]->impacts  = 0;
            $impacts_event  = [];
            $response[$key]->accelerations  = 0;
            $accelerations_event  = [];
            $response[$key]->cornering  = 0;
            $cornering_event  = [];
            $response[$key]->speed  = 0;
            $speed_event  = [];
            $response[$key]->idle  = 0;
            $idle_event  = [];


            // $response[$key]->daily_inspection = 0;
            $op_fork_array = [];
            $ins_count = 0;
            foreach ($inspections as $ins) {
                if ($ins->operator_id == $value->id) {
                    if (!in_array($ins->forklift_id, $op_fork_array))
                        $op_fork_array[] = $ins->forklift_id;
                
                    $ins_count++;
                }
            }
            $response[$key]->daily_inspection = $ins_count > 0 ? ((($ins_count / count($op_fork_array)))) : 0;
            $response[$key]->daily_inspection  = $response[$key]->daily_inspection > 1 ? 1 : $response[$key]->daily_inspection;
            foreach ($data as $d) {
                foreach ($d['hardBreaking'] as $val) {
                    // dd($val);
                    if (isset(json_decode($val->p_attributes)->driverUniqueId)) {
                        $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                        if ($value->ibutton_key == $result) {
                            $response[$key]->braking++;
                            $braking_event[] = $val;
                        }
                    }
                }
                foreach ($d['impacts'] as $val) {
                    if (isset(json_decode($val->p_attributes)->driverUniqueId)) {
                        $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                        if ($value->ibutton_key == $result) {
                            $response[$key]->impacts++;
                            $impacts_event[] = $val;
                        }
                    }
                }
                foreach ($d['harshAcceleration'] as $val) {
                    if (isset(json_decode($val->p_attributes)->driverUniqueId)) {
                        $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                        if ($value->ibutton_key == $result) {
                            $response[$key]->accelerations++;
                            $accelerations_event[] = $val;
                        }
                    }
                }
                foreach ($d['OverSpeed'] as $val) {
                    if (isset(json_decode($val->p_attributes)->driverUniqueId)) {
                        $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                        if ($value->ibutton_key == $result) {
                            $response[$key]->speed++;
                            $speed_event[] = $val;
                        }
                    }
                }
                foreach ($d['idle'] as $val) {
                    if (isset(json_decode($val->p_attributes)->driverUniqueId)) {
                        $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                        if ($value->ibutton_key == $result) {
                            $response[$key]->idle++;
                            $idle_event[] = $val;
                        }
                    }
                }
                foreach ($d['hardCornering'] as $val) {
                    if (isset(json_decode($val->p_attributes)->driverUniqueId)) {
                        $result = $this->convertStringToPattern(json_decode($val->p_attributes)->driverUniqueId);
                        if ($value->ibutton_key == $result) {
                            $response[$key]->cornering++;
                            $cornering_event[] = $val;
                        }
                    }
                }
            }

            $response[$key]->braking_event = $braking_event;
            $response[$key]->impacts_event = $impacts_event;
            $response[$key]->accelerations_event = $accelerations_event;
            $response[$key]->cornering_event = $cornering_event;
            $response[$key]->idle_event = $idle_event;
            $response[$key]->speed_event = $speed_event;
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
        // dd($parameters);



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
        }
        // dd($response[3]);

        return view('user.reports.scoring.scoring', compact('response', 'operator', 'from', 'to', 'weights', 'limits', 'parameters', 'warehouses', 'warehouse_id'));
    }
}
