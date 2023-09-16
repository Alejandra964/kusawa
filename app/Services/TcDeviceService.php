<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Helpers\Curl;
use App\Helpers\Helpers;
use DateTimeZone;
use DateTime;
use stdClass;
use Config;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\DB;
use PhpParser\JsonDecoder;

class TcDeviceService
{
    use Curl;

    public function __construct()
    {
        $this->adminLogin();
    }

    public function adminLogin()
    {
        $adminEmail =  Config::get('constants.Constants.adminEmail');
        $adminPassword = Config::get('constants.Constants.adminPassword');
        $data = 'email=' . $adminEmail . '&password=' . $adminPassword;
        $response = static::curl('/api/session', 'POST', '', $data, array(Config::get('constants.Constants.urlEncoded')));
        $res = json_decode($response->response);
        // dd(!isset($res->id));
        if (!isset($res->id))
            return redirect()->back()->with('error', 'Internet Connection error not found.');
        session(['tc_id' => $res->id]);
    }
    public function getDeviceByID($device_id)
    {

        $id = $device_id;
        $sessionId = Session('cookie');
        if ($id != '') {
            $data = '?id=' . $id;
        }
        $data = static::curl('/api/devices' . $data, 'GET', $sessionId, '', array());
        $veh_data = json_decode($data->response);
        return $veh_data;
    }

    public function getAll()
    {
        $sessionId = Session('cookie');
        $data = static::curl('/api/devices', 'GET', $sessionId, '', array());
        $veh_data = json_decode($data->response);
        return $veh_data;
    }



    public static function deviceAdd($data)
    {
        $id = '-1';
        $name = $data['name'];
        $uniqueId = $data['unique_identifier'];
        $phone = $data['phone'];

        $data = '{"id":"' . $id . '","name":"' . $name . '","uniqueId":"' . $uniqueId . '","phone":"' . $phone . '"}';
        $sessionId = session('cookie');
        return self::curl('/api/devices', 'POST', $sessionId, $data, array('Content-Type: application/json', 'Accept: application/json'));
    }

    public function delete($id)
    {
        $sessionId = Session('cookie');
        $deleted =  static::curl('/api/devices/' . $id, 'DELETE', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        if ($deleted->responseCode == 204) {
            return response()->json(['result' => true]);
        }
        return response()->json(['result' => false]);
    }


    public function update($request)
    {
        $sessionId = session('cookie');
        $tc_device = new stdClass();
        $tc_device->id = $request->user_id;
        $tc_device->phone = $request->phone;
        $tc_device->name =  $request->name;
        $tc_device->uniqueId =  $request->unique_identifier;
        return self::curl('/api/devices/' . $request->device_id, 'PUT', $sessionId, json_encode($tc_device), array('Content-Type: application/json', 'Accept: application/json'));
    }

    public function positions()
    {
        $this->adminLogin();
        $sessionId = session('cookie');
        $data =  self::curl('/api/positions', 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $data = json_decode($data->response);
        // dd($data);
        foreach ($data as $key => $value) {
            // print_r($data[$key]->serverTime);
            $data[$key]->serverTime = date('Y-m-d H:i:s', strtotime($value->serverTime));
            $data[$key]->serverTimeLocal = date('Y-m-d H:i:s', strtotime($value->serverTime . ' -4 hours'));
            // print_r($data[$key]->serverTime);
            // die();
        }
        return $data;
    }

    public function devicePosition($device)
    {
        $sessionId = session('cookie');
        // $tc_device = new stdClass();
        $data =  self::curl('/api/positions?' . $device, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        // dd($data);
        return json_decode($data->response);
    }
    public function devicePositions($device, $from, $to)
    {
        $sessionId = session('cookie');
        // $tc_device = new stdClass();
        $data = $device . '&from=' . $from . '&to=' . $to;

        $data =  self::curl('/api/positions?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $data = json_decode($data->response);
        $latlongs = [];
        foreach ($data as $value) {
            array_push($latlongs, [$value->latitude, $value->longitude]);
        }
        // dd($latlongs);
        return $latlongs;
    }
    public function playback($id, $fromTime, $toTime)
    {
        $this->adminLogin();
        $sessionId = Session('cookie');
        $from = date('Y-m-d\TH:i', strtotime(($fromTime)));
        $to = date('Y-m-d\TH:i', strtotime(($toTime)));
        $from = $from . ":00Z";
        $to = $to . ":00Z";
        $latlongs = array();
        $routes = $id . '&from=' . $from . '&to=' . $to;
        $routes = self::curl('/api/reports/route?' . $routes, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $routes = json_decode($routes->response);
        // print_r($routes);
        foreach ($routes as $i => $value) {

            $dateTime = new DateTime($value->deviceTime);
            $dateTime->modify('-4 hour');
            $latlongs[$i]['latitude'] = $value->latitude;
            $latlongs[$i]['longitude'] = $value->longitude;
            $latlongs[$i]['speed'] = $value->speed * 1.852;
            $latlongs[$i]['address'] = $value->address;
            $latlongs[$i]['updatedTime'] = $dateTime->format('M d, Y H:i ');
            $latlongs[$i]['course'] = $value->course;
        }
        // dd($latlongs);
        return $latlongs;
    }
    public function getIgnitionTime($device, $from, $to)
    {
        $sessionId = session('cookie');
        // $tc_device = new stdClass();
        $data = $device . '&from=' . $from . '&to=' . $to . "&type=ignitionOn";
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        $latlongs = [];
        if (count($events) == 0) {
            return date('Y-m-d H:i:s', strtotime('now'));;
        }
        $from_date = date('Y-m-d H:i:s', strtotime($events[count($events) - 1]->eventTime));
        return $from_date;
    }

    public function getEvents($device)
    {
        // dd($device);
        $this->adminLogin();
        $sessionId = session('cookie');
        // $tc_device = new stdClass();
        $from = date('Y-m-d H:i:s', strtotime('-30 days'));
        $from = str_replace(' ', 'T', $from);
        $from .= 'Z';
        $to = date('Y-m-d H:i:s', strtotime('now'));
        $to = str_replace(' ', 'T', $to);
        $to .= 'Z';
        $data = $device . '&from=' . $from . '&to=' . $to;
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        // dd($events);
        return $events;
    }

    public function all_alarms($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        // $current_date = date('Y-m-d', strtotime('now'));
        // $from = $current_date . 'T00:00:00Z';
        // $to = $current_date . 'T23:59:59Z';
        // $device = static::curl('/api/devices?all=true', 'GET', $sessionId, '', array());
        // $device = json_decode($device->response);
        // $device_ids = '';
        // foreach ($device as $key => $value) {
        //     $device_ids .= 'deviceId=' . $value->id;
        //     if ($key < (count($device) - 1)) {
        //         $device_ids .= "&";
        //     }
        // }
        $events = [];
        $data = $device_ids . '&from=' . $from . '&to=' . $to;
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        // dd($events);
        $device_array = [];
        // $data['harshAcceleration'] = 0;
        $i = 0;
        $data = [];
        $data['alarms'] = [];
        $data['activities'] = [];
        foreach ($events as $key => $event) {

            if ($event->type == 'driverChanged') {
                $data['activities'][] = $event;
            } elseif ($event->type == 'geofenceExit') {
                $data['activities'][] = $event;
            } elseif ($event->type == 'geofenceEnter') {
                $data['activities'][] = $event;
            } elseif ($event->type == 'ignitionOn') {
                $data['activities'][] = $event;
            } elseif ($event->type == 'ignitionOff') {
                $data['activities'][] = $event;
            } elseif ($event->type == 'alarm') {
                // if($event->attributes->alarm == "hardBraking")
                $data['alarms'][] = $event;
            }
            // if ($key > 0 && !in_array($event->deviceId, $device_array)) {
            //     $i++;
            //     // $event= $event->deviceId;
            //     array_push($device_array, $event->deviceId);
            // }
        }
        foreach ($data['alarms'] as &$value) {
            $value->eventTime  = date('d-m-Y H:i:s', strtotime($value->eventTime . " -4 hours"));
        }
        foreach ($data['activities'] as &$value) {
            $value->eventTime  = date('d-m-Y H:i:s', strtotime($value->eventTime . " -4 hours"));
        }
        // dd($data);
        return $data;
    }

    public function eventsLocations($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        $events = [];
        // $current_date = date('Y-m-d',strtotime('-5 days'));
        // $from = $current_date . 'T00:00:00Z';
        // $to = $current_date . 'T23:59:59Z';
        $data = $device_ids . '&from=' . $from . '&to=' . $to . '&type=alarm';
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        $device_array = [];
        // dd($events[0]->attributes);
        // $data['harshAcceleration'] = 0;
        $i = 0;
        $data = [];
        $data['hardBreaking'] = [];
        $data['harshAcceleration'] = [];
        $data['impacts'] = [];
        foreach ($events as $key => $event) {
            // $position = null;
            // if ($event->positionId != 0) {
            //     $position = DB::connection('server_db')->table('tc_positions')
            //         // ->select('tc_events.*', 'tc_positions.*')
            //         ->where('id', $event->positionId)
            //         // ->where('tc_events.type', 'ignitionOn')
            //         // ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            //         ->first();
            //     // dd($position);
            //     $event->latitude = $position->latitude;
            //     $event->longitude = $position->longitude;
            // }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardBraking") {
                $data['hardBreaking'][] = $event;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardAcceleration") {
                $data['harshAcceleration'][] = $event;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "impact") {
                $data['impacts'][] = $event;
            }
        }
        return $data;
    }
    public function alarms($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        $events = [];
        $data = $device_ids . '&from=' . $from . '&to=' . $to;
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        $device_array = [];
        // dd($events);
        // $data['harshAcceleration'] = 0;
        $i = 0;
        $data = [];
        foreach ($events as $key => $event) {
            if ($key == 0) {
                $data[$i]['deviceId']  = $event->deviceId;
                array_push($device_array, $event->deviceId);
                $data[$i]['hardBreaking'] = 0;
                $data[$i]['harshAcceleration'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['temperature'] = 0;
                $data[$i]['impacts'] = 0;
            }

            if ($event->type == 'alarm' && $event->attributes->alarm == "hardBraking") {
                $data[$i]['hardBreaking']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardAcceleration") {
                $data[$i]['harshAcceleration']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "impact") {
                $data[$i]['impacts']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Transmission") {
                $data[$i]['transmission']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "oil") {
                $data[$i]['oil']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "temperature") {
                $data[$i]['temperature']++;
            }
            if ($key > 0 && !in_array($event->deviceId, $device_array)) {
                $i++;
                $data[$i]['deviceId']  = $event->deviceId;
                $data[$i]['hardBreaking'] = 0;
                $data[$i]['harshAcceleration'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['temperature'] = 0;
                $data[$i]['impacts'] = 0;
                array_push($device_array, $event->deviceId);
            }
        }
        return $data;
    }
    public function maintenanceAlarmsCount($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        $current_date = date('Y-m-d', strtotime('now'));
        // $from = $current_date . 'T00:00:00Z';
        // $to = $current_date . 'T23:59:59Z';
        // $device = static::curl('/api/devices?all=true', 'GET', $sessionId, '', array());
        // $device = json_decode($device->response);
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
        // dd($events); 
        $data = [];
        $device_array = [];
        $i = 0;
        foreach ($events as $key => $event) {

            if ($key == 0) {
                $data[$i]['deviceId']  = $event->deviceId;
                array_push($device_array, $event->deviceId);
                $data[$i]['temperature'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['braking'] = 0;
                $data[$i]['acceleration'] = 0;
                $data[$i]['impacts'] = 0;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Temperature") {
                $data[$i]['temperature']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Transmission") {
                $data[$i]['transmission']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == 'hardBraking') {
                $data[$i]['braking']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == 'hardAcceleration') {
                $data[$i]['acceleration']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == 'alarm' && $event->attributes->alarm == "impact") {
                $data[$i]['impacts']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == 'alarm' && $event->attributes->alarm == "Oil") {
                $data[$i]['oil']++;
            }
            if ($key > 0 && !in_array($event->deviceId, $device_array)) {
                $i++;
                $data[$i]['deviceId']  = $event->deviceId;
                $data[$i]['temperature'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['braking'] = 0;
                $data[$i]['acceleration'] = 0;
                $data[$i]['impacts'] = 0;
                array_push($device_array, $event->deviceId);
            }
        }
        return $data;
    }
    public function maintenanceAlarms($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        $from_date = date('Y-m-d', strtotime($from));
        $from = $from_date . 'T00:00:00Z';
        $to_date = date('Y-m-d', strtotime($to));
        $to = $to_date . 'T23:59:59Z';
        // $device = static::curl('/api/devices?all=true', 'GET', $sessionId, '', array());
        // $device = json_decode($device->response);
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
        // dd($events);
        $data = [];
        $data['temperature'] = [];
        $data['oil'] = [];
        $data['transmission'] = [];
        $data['braking'] = [];
        $data['acceleration'] = [];
        $data['impacts'] = [];
        foreach ($events as $key => $event) {
            if ($event->type == 'alarm' && $event->attributes->alarm == "Temperature") {
                $data['temperature'][] = $event;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Transmission") {
                $data['transmission'][] = $event;
            }
            if ($event->type == 'hardBraking') {
                $data['braking'][] = $event;
            }
            if ($event->type == 'hardAcceleration') {
                $data['acceleration'][] = $event;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Impact") {
                $data['impacts'][] = $event;
            }
        }
        return $data;
    }


    public function deviceStatus($devices)
    {
        $sessionId = Session('cookie');
        $position_response = static::curl('/api/positions', 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        // dd($position_response);
        // dd($devices);

        $position_response = json_decode($position_response->response);
        $count['moving'] = 0;
        $count['idle'] = 0;
        $count['shutdown'] = 0;
        $count['no_data'] = 0;
        $count['moving_engine_off'] = 0;
        $count['stopped'] = 0;
        foreach ($position_response as $key => $value) {
            foreach ($devices as $device) {
                if ($device == $value->deviceId) {
                    $id_found = array_search($value->deviceId, $devices);
                    unset($devices[$id_found]);
                    $devices = array_values($devices);
                    if (strtotime($value->serverTime) <= strtotime('-1 hour')) {
                        $count['shutdown']++;
                    } else {
                        if ($value->speed > 0 && isset($value->attributes->ignition) && $value->attributes->ignition == 1) {
                            $count['moving']++;
                        } else if (isset($value->attributes->ignition) && $value->attributes->ignition == 0 && $value->speed > 0) {
                            $count['moving_engine_off']++;
                        } elseif (isset($value->attributes->ignition) && $value->attributes->ignition == 1 && $value->speed == 0) {
                            $count['idle']++;
                        } else {
                            $count['shutdown']++;
                        }
                        if (((isset($value->speed) && $value->speed == 0)) && (!isset($value->attributes->ignition) || (isset($value->attributes->ignition) && $value->attributes->ignition == 0))) {
                            $count['stopped']++;
                        }
                    }
                }
            }
        }
        // dd($devices);
        // dd($count);
        $count['no_data'] += count($devices);

        return $count;
    }

    public function immobilize($id, $type)
    {
        // dd($type);
        if ($type == "true") {
            $type = "engineStop";
        }
        if ($type == "false") {
            $type = "engineResume";
        }

        $sessionId = Session('cookie');
        $position = static::curl('/api/positions?deviceId=' . $id, 'GET', $sessionId, '', array());
        $position = json_decode($position->response);
        if (count($position) == 0) {
            return false;
        }
        $value = new stdClass();
        if ($position[0]->protocol == "teltonika") {
            $value->type = 'custom';
            if ($type == "engineResume") {
                $value->data = 'setdigout 0';
            } else {
                $value->data = 'setdigout 1';
            }
        } else {
            $value->type = $type;
            $value->description = "Auto Kill Command";
        }
        $value->deviceId = $id;

        $device = static::curl('/api/devices?id=' . $id, 'GET', $sessionId, '', array());
        $device = json_decode($device->response);
        if ($type == "engineStop") {
            $device[0]->attributes->engineKill = 1;
        } else {
            $device[0]->attributes->engineKill = 0;
        }
        // dd($device);     
        $data = static::curl('/api/commands/send', 'POST', $sessionId, json_encode($value), array('Content-Type: application/json', 'Accept: application/json'));
        if ($data->responseCode == 202 || $data->responseCode == 200) {
            $device = self::curl('/api/devices/' . $id, 'PUT', $sessionId, json_encode($device[0]), array('Content-Type: application/json', 'Accept: application/json'));
            return response()->json(['result' => true]);
        }
        return response()->json(['result' => false]);
    }

    public function summary($devices, $from, $to)
    {

        $data = $devices . "&from=" . $from . "&to=" . $to;
        $sessionId = Session('cookie');
        // dd($data);
        $summary = static::curl('/api/reports/summary?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $summary = json_decode($summary->response);
        // dd($summary);
        return $summary;
    }
    public function movingTime($devices, $from, $to)
    {

        $data = $devices . "&from=" . $from . "&to=" . $to . "&type=deviceMoving&type=deviceStopped&type=ignitionOn&type=ignitionOff";
        $sessionId = Session('cookie');
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        $result = [];
        $currentDeviceId = null;
        $currentMovingStartTime = null;
        foreach ($events as $item) {
            $deviceId = $item->deviceId;
            $eventType = $item->type;
            $eventTime = strtotime($item->eventTime);

            if ($eventType === 'deviceMoving') {
                // If a device is moving, record its start time
                if ($currentDeviceId === null || $currentDeviceId !== $deviceId) {
                    // Start tracking a new device
                    $currentDeviceId = $deviceId;
                    $currentMovingStartTime = $eventTime;
                }
            } elseif ($eventType === 'deviceStopped' && $currentDeviceId === $deviceId) {
                // If the device has stopped and we are tracking this device, calculate the duration
                $movingTime = $eventTime - $currentMovingStartTime;

                // Add or update the device's moving time in the result array
                if (!isset($result[$deviceId])) {
                    $result[$deviceId] = $movingTime;
                } else {
                    $result[$deviceId] += $movingTime;
                }

                // Reset tracking variables
                $currentDeviceId = null;
                $currentMovingStartTime = null;
            }
        }

        // Convert the result array to the desired format (deviceID and moving time in seconds)
        $resultArray = [];
        foreach ($result as $deviceId => $movingTime) {
            $resultArray[] = [
                'deviceId' => $deviceId,
                'movingTime' => $movingTime,
            ];
        }
        return $resultArray;
    }
}
