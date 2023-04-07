<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Helpers\Curl;
use App\Helpers\Helpers;
use DateTimeZone;
use DateTime;
use stdClass;
use Config;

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
        $sessionId = session('cookie');
        $tc_device = new stdClass();

        $current_date = date('Y-m-d');
        $from = $current_date . 'T00:00:00Z';
        $to = $current_date . 'T23:59:59Z';
        $min_duration = 1;

        $device = static::curl('/api/devices?all=true', 'GET', $sessionId, '', array());
        $device = json_decode($device->response);

        $device_ids = '';
        foreach ($device as $key => $value) {
            $device_ids .= 'deviceId=' . $value->id;
            if ($key < (count($device) - 1)) {
                $device_ids .= "&";
            }
        }

        // dd($device_ids);

        $data = $device_ids . '&from=' . $from . '&to=' . $to;
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        // dd($events);

        $ignitionOff = null;
        $geofenceEnter = null;
        $ignitionOn = null;
        $moving = false;
        $idle = false;
        $stopped = false;
        $ignition = false;
        $moving_time = 0;
        $stop_time = 0;
        $idle_time = 0;
        $idle_total = 0;

        // foreach ($events as $key => $value) {

        //     // if ($value->type == "geofenceEnter") {
        //     //     $i++;
        //     //     $geofenceIds .= "id=" . $value->geofenceId . "&";
        //     //     $deviceMoving = $value->eventTime;
        //     //     $moving = true;
        //     //     $idle = false;
        //     //     // dd($value);
        //     //     $deviceMoving = $value->eventTime;
        //     //     // $geofences[$i]['geofence_id'] = ;
        //     //     // $data = static::curl('/api/geofences?id=' . $value->geofenceId, 'GET', $sessionId, '', array());
        //     //     // $data = json_decode($data->response);
        //     //     $geofences[$i]['geofence'] = $value->geofenceId;
        //     //     $geofenceEnter = $value->eventTime;
        //     //     $geofences[$i]['enter_time'] = date('Y-m-d h:i:s A', strtotime($geofenceEnter));
        //     //     $geofences[$i]['start_position'] = $value->positionId;
        //     //     // dd($value);
        //     // }
        //     // if ($value->type == "geofenceExit") {
        //     //     // dd($value);
        //     //     // print_r(strtotime($geofenceEnter) - strtotime($value->eventTime));print_r("-----");
        //     //     // print_r(abs(strtotime($geofenceEnter) - strtotime($value->eventTime)));print_r("-----");
        //     //     // print_r(strtotime(abs(strtotime($geofenceEnter) - strtotime($value->eventTime))));print_r("-----");
        //     //     // print_r(date('h:i:s',strtotime(abs(strtotime($geofenceEnter) - strtotime($value->eventTime)))));print_r("-----");die();
        //     //     $geofences[$i]['duration'] = date('i:s', abs(strtotime($geofenceEnter) - strtotime($value->eventTime)));
        //     //     $geofences[$i]['exit_time'] = date('Y-m-d h:i:s A', strtotime($value->eventTime));
        //     //     $geofences[$i]['end_position'] = $value->positionId;
        //     //     if ($moving_time != 0)
        //     //         $geofences[$i]['moving_time'] = date('i:s', $moving_time);
        //     //     else
        //     //         $geofences[$i]['moving_time'] = $geofences[$i]['duration'];
        //     //     $geofences[$i]['idle_time'] = date('i:s', $idle_total);
        //     //     $geofences[$i]['stop_time'] = date('i:s', $stop_time);
        //     //     $geofenceEnter = null;
        //     //     $moving_time = 0;
        //     //     $idle_time = 0;
        //     //     $stop_time = 0;
        //     // }
        //     // if (1) {
        //     if ($value->type == "ignitionOn") {
        //         $idle = true;
        //         $ignition = true;
        //         // $stopped = false;
        //         $ignitionOn = $value->eventTime;
        //         // if ($ignitionOff != null)
        //         //     $stop_time +=  round(abs(strtotime($ignitionOff) - strtotime($value->eventTime)));
        //         $ignitionOff = null;
        //     }
        //     if ($value->type == "deviceMoving") {
        //         // $deviceMoving = $value->eventTime;
        //         // $moving = true;
        //         $idle = false;
        //             $idle_time = round(abs(strtotime($ignitionOn) - strtotime($value->eventTime)));
        //         $idle_total += $idle_time;
        //     }
        //     // if ($idle == true) {
        //     // }
        //     if ($value->type == "deviceStopped") {
        //         // $moving_time += round(abs(strtotime($deviceMoving) - strtotime($value->eventTime)));
        //         // $deviceMoving = $value->eventTime;
        //         // $moving = false;
        //         $idle = true;
        //     }
        //     if ($value->type == "ignitionOff") {
        //         $ignition = false;
        //         $ignitionOn = null;
        //         $stopped = true;
        //         $ignitionOff = $value->eventTime;
        //         $idle = false;
        //     }
        //     // }
        // }
        $ignitionOnTime = 0;
        $deviceStoppedTime = 0;
        $timeDifference =  0;
        
        foreach ($events as $event) {
            $eventType = $event->type;
            $eventTime = $event->eventTime;

            if ($eventType == 'ignitionOn') {
                $ignitionOnTime = $eventTime;
            }

            if ($eventType == 'deviceStopped') {
                $deviceStoppedTime = $eventTime;
            }

            if ($eventType == 'deviceMoving') {
                if ($ignitionOnTime > 0) {
                    // Calculate the time difference between ignitionOn and deviceMoving
                    $timeDifference +=  round(abs(strtotime($eventTime) - strtotime($ignitionOnTime)));
// dd($timeDifference);
                    // $timeDifference = $eventTime - $ignitionOnTime;
                    // echo "Time between ignitionOn and deviceMoving: " . $timeDifference . " seconds\n";
                    $idle_total += $timeDifference;

                    // Reset the ignitionOnTime to 0
                    $ignitionOnTime = 0;
                }
            }

            if ($eventType == 'ignitionOff' || $eventType == 'deviceMoving') {
                if ($deviceStoppedTime > 0) {
                    // Calculate the time difference between deviceStopped and ignitionOff or deviceMoving
                    $timeDifference +=  round(abs(strtotime($eventTime) - strtotime($deviceStoppedTime)));

                    // $timeDifference = $eventTime - $deviceStoppedTime;
                    // echo "Time between deviceStopped and " . ($eventType == 'ignitionOff' ? 'ignitionOff' : 'deviceMoving') . ": " . $timeDifference . " seconds\n";

                    $idle_total += $timeDifference;

                    // Reset the deviceStoppedTime to 0
                    $deviceStoppedTime = 0;
                }
            }
        }
        // dd($idle_total);
        $idle_total = $idle_total / 1000;

        $hours = floor($idle_total / 3600); // Get the number of hours
        $minutes = floor(($idle_total / 60) % 60); // Get the number of minutes
        
        $timeFormatted = $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT); // Format the time
        dd($timeFormatted);
        
        // $data = 'deviceId=23&from=' . $from . '&to=' . $to . '&minDuration=' . $min_duration;

        // $data =  self::curl('/api/reports/stops?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        // return json_decode($data->response);
    }
}
