<?php

namespace App\Http\Controllers\Admin\RealTime;

use App\Http\Controllers\Controller;
use App\Models\Forklift;
use App\Models\Maintenance;
use App\Models\User;
use App\Services\TcDeviceService;
use DB;
use Illuminate\Http\Request;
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

    public function control(Request $request)
    {
        $forklift = Forklift::
            leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names FROM forklifts LEFT JOIN users ON FIND_IN_SET(users.id, forklifts.operator_id) > 0 GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->with('device', 'company', 'warehouse')
            ->paginate($request->input('perPage', 10));

        $operators = User::where('type', 'Forklift Operator')->get();
        $device_ids = '';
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
                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->forklift->current_operator = '';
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
        $from = $current_date . 'T00:00:00Z';
        $to = $current_date . 'T23:59:59Z';

        $data = $this->TcDeviceService->alarms($device_ids, $from, $to);

        foreach ($response as $key => $value) {
            foreach ($data as $val) {
                if ($value->position != null) {
                    if ($value->position->deviceId == $val['deviceId']) {
                        $response[$key]->braking = $val['hardBreaking'];
                        $response[$key]->impacts = $val['impacts'];
                        $response[$key]->accelerations = $val['harshAcceleration'];
                        $response[$key]->overspeed = $val['OverSpeed'];
                        $response[$key]->idle = $val['idle'];
                    }
                } else {
                    $response[$key]->braking = 0;
                    $response[$key]->impacts = 0;
                    $response[$key]->accelerations = 0;
                    $response[$key]->overspeed = 0;
                    $response[$key]->idle = 0;
                }
            }
        }
        return view('admin.real_time.dashboard.operational.control', compact('response', 'forklift'));
    }
}
