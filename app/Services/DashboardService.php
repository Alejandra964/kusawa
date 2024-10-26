<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Helpers\Curl;
use App\Helpers\Helpers;
use DateTimeZone;
use DateTime;
use stdClass;
use Config;
use Illuminate\Support\Facades\DB;
use Spatie\LaravelIgnition\Recorders\DumpRecorder\DumpHandler;

class DashboardService
{
    use Curl;


    public function getDeviceByID($device_id)
    {

        $id = $device_id;
        $sessionId = Session('cookie');
        if ($id != '') {
            $data = '?id=' . $id;
        }
        $data = static::curl('/api/devices' . $data, 'GET', $sessionId, '', array());
        $sessionId = Session('cookie');
        $veh_data = json_decode($data->response);
        return $veh_data;
    }

    public function idle_time()
    {

        $devices = \DB::connection('server_db')->table('tc_devices')->get();
        $device_ids = [];
        foreach ($devices as $key => $value) {
            array_push($device_ids, $value->id);
        }
        $from = date('Y-m-d', strtotime('now'));
        $from .= ' 00:00:00';
        $to  = date('Y-m-d H:i:s', strtotime('+1 day'));
        $events = \DB::connection('server_db')->table('tc_events')
            ->whereIn('deviceid', $device_ids)
            ->where('eventtime', '>', $from)
            ->where('eventtime', '<', $to)
            ->whereIn('type', ['ignitionOn', 'ignitionOff', 'deviceMoving', 'deviceStopped'])
            ->orderBy('deviceid', 'ASC')
            ->orderBy('eventtime', 'ASC')
            ->get();
        $idle_time = 0;
        $time = null;
        foreach ($events as $key => $value) {
            $event_time = $value->eventtime;
            $event_type = $value->type;
            if ($event_type == "igntionOn") {
                $time = $event_time;
            }
            if ($event_type == "deviceMoving" || $event_type == "ignitionOff") {
                if (isset($events[$key - 1]) && $events[$key - 1]->type != 'deviceMoving') {
                    $idle_time +=  round(abs(strtotime($time) - strtotime($event_time)));
                }
            }
            if ($event_type == "deviceStopped") {
                $time = $event_time;
            }
        }
        $idle_time =  gmdate('H:i:s', $idle_time);
        return response()->json(['idle_time' => $idle_time]);
    }

    public function alarms($device_ids)
    {
        $sessionId = session('cookie');
        $current_date = date('Y-m-d');
        $from = $current_date . 'T04:00:00Z';
        $to = $current_date . 'T23:59:59Z';
        $device = static::curl('/api/devices?all=true', 'GET', $sessionId, '', array());
        // dd($device);
        $device = json_decode($device->response);
        // $device_ids = '';
        // foreach ($device as $key => $value) {
        //     $device_ids .= 'deviceId=' . $value->id;
        //     if ($key < (count($device) - 1)) {
        //         $device_ids .= "&";
        //     }
        // }
        $data = $device_ids . '&from=' . $from . '&to=' . $to;
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        $data = [];
        $data['temperature_vehicles'] = 0;
        $data['temperature'] = 0;
        $data['oil_vehicles'] = 0;
        $data['oil'] = 0;
        $data['transmission_vehicles'] = 0;
        $data['transmission'] = 0;
        $data['braking_vehicles'] = 0;
        $data['braking'] = 0;
        $data['acceleration_vehicles'] = 0;
        $data['acceleration'] = 0;
        $data['impacts_vehicles'] = 0;
        $data['idle_vehicles'] = 0;
        $data['speed_vehicles'] = 0;
        $data['speed'] = 0;
        $data['idle'] = 0;
        $data['impacts'] = 0;

        $speed_vehicles = [];
        $temperature_vehicles = [];
        $oil_vehicles = [];
        $idle_vehicles = [];
        $acceleration_vehicles = [];
        $braking_vehicles = [];
        $impacts_vehicles = [];
        foreach ($events as $event) {
            if ($event->type == 'alarm' && $event->attributes->alarm == "temperature") {
                $data['temperature']++;
                if (!in_array($event->deviceId, $temperature_vehicles)) {
                    $data['temperature_vehicles']++;
                    array_push($temperature_vehicles, $event->deviceId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Idle") {
                $data['idle']++;
                if (!in_array($event->deviceId, $idle_vehicles)) {
                    $data['idle_vehicles']++;
                    array_push($idle_vehicles, $event->deviceId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "oil") {
                $data['braking']++;
                if (!in_array($event->deviceId, $oil_vehicles)) {
                    $data['oil_vehicles']++;
                    array_push($oil_vehicles, $event->deviceId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardBraking") {
                $data['braking']++;
                if (!in_array($event->deviceId, $braking_vehicles)) {
                    $data['braking_vehicles']++;
                    array_push($braking_vehicles, $event->deviceId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardAcceleration") {
                $data['acceleration']++;
                if (!in_array($event->deviceId, $acceleration_vehicles)) {
                    $data['acceleration_vehicles']++;
                    array_push($acceleration_vehicles, $event->deviceId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "crash detection") {
                $data['impacts']++;
                if (!in_array($event->deviceId, $impacts_vehicles)) {
                    $data['impacts_vehicles']++;
                    array_push($impacts_vehicles, $event->deviceId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "OverSpeed") {
                $data['speed']++;
                if (!in_array($event->deviceId, $speed_vehicles)) {
                    $data['speed_vehicles']++;
                    array_push($speed_vehicles, $event->deviceId);
                }
            }
        }
        // dd($data);
        return $data;
    }

    public function status()
    {
        $sessionId = Session('cookie');
        $position_response = static::curl('/api/positions', 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $position_response = json_decode($position_response->response);
        $count['moving'] = 0;
        $count['idle'] = 0;
        $count['inActive'] = 0;
        $count['stopped'] = 0;
        foreach ($position_response as $key => $value) {
            if (strtotime($value->serverTime) <= strtotime('-1 hour')) {
                $count['inActive']++;
            } else {
                if ($value->attributes->motion == 1) {
                    $count['moving']++;
                }
                if (isset($value->attributes->ignition) && $value->attributes->ignition == 1 && $value->attributes->motion == 0  && (strtotime($value->serverTime) >= strtotime('-1 hour'))) {
                    $count['idle']++;
                }
                if ((!isset($value->attributes->motion) || (isset($value->attributes->motion) && $value->attributes->motion == 0)) && (!isset($value->attributes->ignition) || (isset($value->attributes->ignition) && $value->attributes->ignition == 0)) && (strtotime($value->serverTime) >= strtotime('-1 hour'))) {
                    $count['stopped']++;
                }
            }
        }
        return $count;
    }

    public function shifts($device_ids)
    {
        $sessionId = Session('cookie');


        // $device = static::curl('/api/devices?all=true', 'GET', $sessionId, '', array());
        // $devices = json_decode($device->response);

        // $device_ids = '';
        // foreach ($devices as $key => $value) {
        //     $device_ids .= 'deviceId=' . $value->id;
        //     if ($key < (count($devices) - 1)) {
        //         $device_ids .= "&";
        //     }
        // }
        // $from = date('Y-m-d', strtotime('now'));
        // $from = date('Y-m-d H:i:s', strtotime('-3 hours' . $from));
        // $current_time = time();
        // $report = [];
        // for ($i = 0; $i < 8; $i++) {
        //     $from = date('Y-m-d H:i:s', strtotime('+3 hours'  . $from));
        //     $to = date('Y-m-d H:i:s', strtotime('+3 hours'  . $from));
        //     if (strtotime($from) > $current_time) {
        //         break;
        //     }
        //     $from_time = str_replace(' ', 'T', $from) . "Z";
        //     $to_time = str_replace(' ', 'T', $to) . "Z";
        //     $data = $device_ids . '&from=' . $from_time . '&to=' . $to_time;
        //     $summary = static::curl('/api/reports/summary?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        //     $summary = json_decode($summary->response);
        //     // dd($summary);
        //     array_push($report, $summary);
        // }

        $from = date('Y-m-d 00:00:00', strtotime('today')); // Start of the current day
        $current_time = time();
        $report = [];

        $total_summary = 0.0;

        for ($i = 0; $i < 8; $i++) {
            $to = date('Y-m-d H:i:s', strtotime("+3 hours", strtotime($from)));

            if (strtotime($to) > $current_time) {
                break;
            }

            $from_time = str_replace(' ', 'T', date("Y-m-d H:i:s", strtotime('+4 hours' . $from))) . "Z";
            $to_time = str_replace(' ', 'T', date("Y-m-d H:i:s", strtotime('+4 hours' . $to))) . "Z";
            $data = $device_ids . '&from=' . $from_time . '&to=' . $to_time;

            // Assuming you have a curl method similar to the one you used
            $summary = static::curl('/api/reports/summary?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
            $summary = json_decode($summary->response);

            $object = new stdClass();
            if ($summary != null) {
           
                $object->summary = $summary;
                $object->from = date("h a", strtotime($from));
                $object->to = date("h a", strtotime($to));
            } else {
                $object->summary = null;
                $object->from = date("h a", strtotime($from));
                $object->to = date("h a", strtotime($to));
            }
            array_push($report, $object);
            $from = $to;
        }
        // $response['report'] = $report;
        // $response['hours'] = $total_summary;

        return $report;
    }
}
