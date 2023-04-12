<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Forklift;
use App\Services\TcDeviceService;
use stdClass;

class ReportsController extends Controller
{
    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService =  $TcDeviceService;
    }


    public function control(Request $request)
    {
        // if ($request->ajax()) {
        $forklift  = Forklift::where('id', '>', 0)->with('device', 'company', 'warehouse', 'operator')->get();
        $device_ids = '';
        $data =  $this->TcDeviceService->positions();
        $response = [];
        $device_array  = [];
        foreach ($forklift as $key => $value) {
            if ($value->device != null) {
                foreach ($data as $val) {
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $device_ids .= "deviceId=" . $val->deviceId . "&";
                        $object = new stdClass();
                        $object->forklift = $value;
                        $object->position = $val;
                        if (strtotime($val->serverTime) <= strtotime('-1 hour')) {
                            $object->position->status = " In-Active";
                        } elseif ($val->attributes->motion == 1) {
                            $object->position->status = "Moving";
                        } else if (isset($val->attributes->ignition) && $val->attributes->ignition == 1 && $val->attributes->motion == 0  && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "Idle";
                        } else if ((!isset($val->attributes->motion) || (isset($val->attributes->motion) && $val->attributes->motion == 0)) && (!isset($val->attributes->ignition) || (isset($val->attributes->ignition) && $val->attributes->ignition == 0)) && (strtotime($val->serverTime) >= strtotime('-1 hour'))) {
                            $object->position->status = "Stopped";
                        }
                        // }
                        array_push($device_array, $object->position->deviceId);
                        array_push($response, $object);
                    }
                }
            }
        }
        $device_ids = substr($device_ids, 0, -1);
        // dd($device_ids);
        $current_date = date('Y-m-d', strtotime('now'));
        $from = $current_date . 'T00:00:00Z';
        $to = $current_date . 'T23:59:59Z';
        $data =  $this->TcDeviceService->alarms($device_ids, $from, $to);

        foreach ($response as $key => $value) {
            foreach ($data as $val) {
                if ($value->position->deviceId == $val['deviceId']) {
                    $response[$key]->braking  = $val['hardBreaking'];
                    $response[$key]->impacts  = $val['impacts'];
                    $response[$key]->accelerations  = $val['harshAcceleration'];
                    // dd($response);
                }
            }
        }

        // dd($response);   
        // }
        return view('user.reports.operational.control', compact('response'));
    }

    public function getAlarms(Request $request)
    {
        // dd($request->all());
        $to_date = date('Y-m-d', strtotime('now'));
        if ($request->type == "Today")
            $from_date = date('Y-m-d', strtotime('now'));
        if ($request->type == "Week")
            $from_date = date('Y-m-d', strtotime('-7 days'));
        if ($request->type == "Month")
            $from_date = date('Y-m-d', strtotime('-30 days'));
        
        if ($request->type == "Yesterday") {
            $from_date = date('Y-m-d', strtotime('-1 day'));
            $to_date = $from_date;
        }
        $from = $from_date . 'T00:00:00Z';
        $to = $to_date . 'T23:59:59Z';
        $data =  $this->TcDeviceService->alarms("deviceId=" . $request->deviceId, $from, $to);
        // dd($data);

        $response = 0;
        // foreach ($response as $key => $value) {
        foreach ($data as $val) {
            // if ($value->position->deviceId == $val['deviceId']) {
            $response  = $val['hardBreaking'] +  $val['impacts'] +  $val['harshAcceleration'];
            // dd($response);
            // }
        }
        // }
        return $response;
    }
}
