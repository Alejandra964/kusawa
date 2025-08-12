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
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\DB;
use NumberFormatter;
use PhpParser\JsonDecoder;
use PHPUnit\Framework\Attributes\IgnoreFunctionForCodeCoverage;

class TcDeviceService
{
    use Curl;

    public function __construct()
    {
        $this->adminLogin();
    }

    public function adminLogin()
    {
        $adminEmail = Config::get('constants.Constants.adminEmail');
        $adminPassword = Config::get('constants.Constants.adminPassword');
        $data = 'email=' . $adminEmail . '&password=' . $adminPassword;
        $response = static::curl('/api/session', 'POST', '', $data, array(Config::get('constants.Constants.urlEncoded')));
        $res = json_decode($response->response);
        // dd($response);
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
        $deleted = static::curl('/api/devices/' . $id, 'DELETE', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        if ($deleted->responseCode == 204) {
            return response()->json(['result' => true]);
        }
        return response()->json(['result' => false]);
    }


    public function update($request, $id)
    {
        $sessionId = session('cookie');
        $tc_device = new stdClass();
        $tc_device->id = $id;
        $tc_device->phone = $request->phone;
        $tc_device->name = $request->name;
        $tc_device->uniqueId = $request->unique_identifier;
        return self::curl('/api/devices/' . $request->device_id, 'PUT', $sessionId, json_encode($tc_device), array('Content-Type: application/json', 'Accept: application/json'));
    }

    public function positions()
    {
        $this->adminLogin();
        $sessionId = session('cookie');
        $data = self::curl('/api/positions', 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $data = json_decode($data->response);
        // dd("HI");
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
        $data = self::curl('/api/positions?' . $device, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        // dd($data);
        return json_decode($data->response);
    }
    public function devicePositions($device, $from, $to)
    {
        $sessionId = session('cookie');
        // $tc_device = new stdClass();
        $data = $device . '&from=' . $from . '&to=' . $to;

        $data = self::curl('/api/positions?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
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
        $from = date('Y-m-d\TH:i', strtotime(($fromTime) . " +4 hours"));
        $to = date('Y-m-d\TH:i', strtotime(($toTime) . " +4 hours"));
        $from = $from . ":00Z";
        $to = $to . ":00Z";
        $latlongs = array();
        $routes = $id . '&from=' . $from . '&to=' . $to;
        $routes = self::curl('/api/reports/route?' . $routes, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $routes = json_decode($routes->response);
        // dd($routes);
        if ($routes == null) {
            return [];
        }
        foreach ($routes as $i => $value) {

            $dateTime = new DateTime($value->deviceTime);
            $dateTime->modify('-4 hour');
            $latlongs[$i]['latitude'] = $value->latitude;
            $latlongs[$i]['longitude'] = $value->longitude;
            $latlongs[$i]['speed'] = $value->speed * 1.852;
            $latlongs[$i]['address'] = $value->address;
            // $latlongs[$i]['updatedTime'] = $dateTime->format('M d, Y H:i ');
            $latlongs[$i]['updatedTime'] = date('M d, Y H:i', strtotime($value->serverTime . '-4 hours'));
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
        // dd($to);
        $sessionId = session('cookie');
        // $current_date = date('Y-m-d', strtotime('-4 hours'));
        // $from = $current_date . 'T04:00:00Z';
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
        // dd($from,$to);
        $events = [];
        // $data = $device_ids . '&from=' . $from . '&to=' . $to;
        // $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        // $events = json_decode($events->response);
        $events = DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.latitude', 'tc_positions.speed', 'tc_positions.longitude', 'tc_positions.attributes as p_attributes')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', $to)
            ->whereIn('tc_events.deviceid', [$device_ids])
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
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
                $event->type = 'alarm';
                $event->attributes = json_encode(["alarm" => "geofenceExit"]);
                $data['alarms'][] = $event;
            } elseif ($event->type == 'geofenceEnter') {
                $event->type = 'alarm';
                $event->attributes = json_encode(["alarm" => "geofenceEnter"]);
                $data['alarms'][] = $event;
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
            $value->eventtime = date('m/d/Y H:i:s', strtotime($value->eventtime . " -4 hours"));
            $value->attributes = json_decode($value->attributes);
        }
        foreach ($data['activities'] as &$value) {
            $value->eventtime = date('m/d/Y H:i:s', strtotime($value->eventtime . " -4 hours"));
            $value->attributes = json_decode($value->attributes);
        }
        // dd($data);
        return $data;
    }

    public function geofences($geofences)
    {
        $response = [];
        foreach ($geofences as $key => $value) {
            $arr1 = str_split($value->area);
            $type = true;
            $long = false;
            $lat = false;
            $rad = false;
            $round_bracket = 0;
            $latlng = "";
            $latlngArrayIndex = 0;
            $response[$key]['type'] = "";
            $response[$key]['radius'] = "";
            $response[$key]['latitude'] = "";
            $response[$key]['longitude'] = "";
            $response[$key]['latLongs'] = [];

            foreach ($arr1 as $i => $innerValue) {

                if ($arr1[0] == 'P') {
                    if ($innerValue >= 'A' && $innerValue <= 'Z') {
                        $response[$key]['type'] = $response[$key]['type'] . $innerValue;
                    } else {
                        if ($innerValue != '(' && $innerValue != ')') {

                            if ($lat == true && $round_bracket == 2) {

                                if ($innerValue == ' ' && $arr1[$i - 1] != ',') {
                                    $lat = false;
                                    $long = true;
                                    $response[$key]['latitude'] = $latlng;
                                    $response[$key]['latLongs'][$latlngArrayIndex][0] = $latlng;
                                    $response[$key]['latLongs'][$latlngArrayIndex][0] = (float) $response[$key]['latLongs'][$latlngArrayIndex][0];
                                    $latlng = '';
                                } else {
                                    $latlng = $latlng . $innerValue;
                                }
                            } elseif ($long == true && $round_bracket == 2) {

                                if ($innerValue == ',') {
                                    $lat = true;
                                    $long = false;
                                    $response[$key]['longitude'] = $latlng;
                                    $response[$key]['latLongs'][$latlngArrayIndex][1] = $latlng;
                                    $response[$key]['latLongs'][$latlngArrayIndex][1] = (float) $response[$key]['latLongs'][$latlngArrayIndex][1];
                                    $latlng = '';
                                    $latlngArrayIndex++;
                                } else {
                                    $latlng = $latlng . $innerValue;
                                }
                            }
                        } else if ($innerValue == '(' || $innerValue == ')') {
                            $round_bracket++;
                            if ($innerValue == ')') {
                                $response[$key]['longitude'] = $latlng;
                                $response[$key]['latLongs'][$latlngArrayIndex][1] = $latlng;
                                $response[$key]['latLongs'][$latlngArrayIndex][1] = (float) $response[$key]['latLongs'][$latlngArrayIndex][1];
                            }
                            if ($round_bracket == 2) {
                                $lat = true;
                            }
                        }
                    }
                }
            }

            $response[$key]['radius'] = (float) $response[$key]['radius'];
            $response[$key]['longitude'] = (float) $response[$key]['longitude'];
            $response[$key]['latitude'] = (float) $response[$key]['latitude'];
            $response[$key]['name'] = $value->name;
            // $response[$key]['geofence'] = $value->geofence;
            // $response[$key]['company_id'] = $value->company_id;
            // $response[$key]['id'] = $value->id;
            // $response[$key]['geofence_id'] = $value->geofence_id;
            // $response[$key]['address'] = $value->address;
            // $response[$key]['city'] = $value->city;
            unset($response[$key]['latLongs'][count($response[$key]['latLongs']) - 1]);
        }
        return $response;
    }

    public function eventsLocations($device_ids, $from, $to, $geofences_ids = [])
    {
        $sessionId = session('cookie');
        $events = [];
        // $current_date = date('Y-m-d',strtotime('-5 days'));
        // $from = $current_date . 'T04:00:00Z';
        // $to = $current_date . 'T23:59:59Z';
        // $data = $device_ids . '&from=' . $from . '&to=' . $to . '&type=alarm';
        // $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));

        $events = DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.latitude', 'tc_positions.speed', 'tc_positions.longitude', 'tc_positions.attributes as p_attributes')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', $to)
            ->whereIn('tc_events.deviceid', $device_ids)
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();

        // dd($events);
        // $events = json_decode($events->response);

        $geofences = static::curl('/api/geofences?', 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        // dd($geofences);
        $geofences = json_decode($geofences->response);

        $geofence_array = [];
        if (count($geofences_ids) > 0) {
            foreach ($geofences as $key => $value) {
                foreach ($geofences_ids as $geo_id) {
                    if ($value->id == $geo_id) {
                        array_push($geofence_array, $value);
                    }
                }
            }
        } else {
            $geofence_array = $geofences;
        }
        $geofence_array = $this->geofences($geofence_array);
        // dd($geofences, count($geofences_ids),$geofence_array);
        // dd($geofences);
        // dd($events[0]->attributes);
        // $data['harshAcceleration'] = 0;
        $i = 0;
        $harshAcceleration_operators = [];
        $impacts_operators = [];
        $idle_operators = [];
        $overspeed_operators = [];
        $hardBreaking_operators = [];
        $data = [];
        $data['geofences'] = $geofence_array;
        $data['idle'] = [];
        $data['overspeed'] = [];
        $data['hardBreaking'] = [];
        $data['overspeed_operators'] = 0;
        $data['idle_operators'] = 0;
        $data['hardBreaking_operators'] = 0;
        $data['harshAcceleration'] = [];
        $data['harshAcceleration_operators'] = 0;
        $data['impacts_operators'] = 0;
        $data['impacts'] = [];
        foreach ($events as $key => $event) {
            // dd($event);
            $event->eventtime = date('Y-m-d H:i:s', strtotime($event->eventtime . ' -4 hours'));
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
            $event->attributes = json_decode($event->attributes);
            $event->p_attributes = json_decode($event->p_attributes);
            if ($event->type == 'alarm' && $event->attributes->alarm == "Idle") {
                $data['idle'][] = $event;

                if (!in_array($event->p_attributes->driverUniqueId, $idle_operators)) {
                    $data['idle_operators']++;
                    array_push($idle_operators, $event->p_attributes->driverUniqueId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardBraking") {
                $data['hardBreaking'][] = $event;

                if (!in_array($event->p_attributes->driverUniqueId, $hardBreaking_operators)) {
                    $data['hardBreaking_operators']++;
                    array_push($hardBreaking_operators, $event->p_attributes->driverUniqueId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardAcceleration") {
                $data['harshAcceleration'][] = $event;

                if (!in_array($event->p_attributes->driverUniqueId, $harshAcceleration_operators)) {
                    $data['harshAcceleration_operators']++;
                    array_push($harshAcceleration_operators, $event->p_attributes->driverUniqueId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "crash detection") {
                $data['impacts'][] = $event;
                if (!in_array($event->p_attributes->driverUniqueId, $impacts_operators)) {
                    $data['impacts_operators']++;
                    array_push($impacts_operators, $event->p_attributes->driverUniqueId);
                }
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "OverSpeed") {
                $data['overspeed'][] = $event;
                if (!in_array($event->p_attributes->driverUniqueId, $overspeed_operators)) {
                    $data['overspeed_operators']++;
                    array_push($overspeed_operators, $event->p_attributes->driverUniqueId);
                }
            }
        }
        // dd($data);
        return $data;
    }

    public function allGeofences($geofence_ids = [])
    {
        $sessionId = session('cookie');
        $geofences = static::curl('/api/geofences?', 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $geofences = json_decode($geofences->response);
        $geofence_array = [];
        if (count($geofence_ids) > 0) {
            foreach ($geofences as $key => $value) {
                foreach ($geofence_ids as $geo_id) {
                    if ($value->id == $geo_id) {
                        array_push($geofence_array, $value);
                    }
                }
            }
        } else {
            $geofence_array = $geofences;
        }
        $geofences = $this->geofences($geofence_array);
        return $geofences;
    }

    public function alarms($device_ids, $from, $to)
    {
        $this->adminLogin();
        $sessionId = session('cookie');
        $events = [];
        $data =  $device_ids . '&from=' . $from . '&to=' . $to;
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        $device_array = [];
        // dd($events,$from,$to);
        // $data['harshAcceleration'] = 0;
        $i = 0;
        $data = [];
        foreach ($events as $key => $event) {
            if ($key == 0) {
                $data[$i]['deviceId'] = $event->deviceId;
                array_push($device_array, $event->deviceId);
                $data[$i]['hardBreaking'] = 0;
                $data[$i]['harshAcceleration'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['temperature'] = 0;
                $data[$i]['idle'] = 0;
                $data[$i]['OverSpeed'] = 0;
                $data[$i]['impacts'] = 0;
                $data[$i]['harshCornering'] = 0;
            }

            if ($event->type == 'alarm' && $event->attributes->alarm == "hardBraking") {
                $data[$i]['hardBreaking']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardAcceleration") {
                $data[$i]['harshAcceleration']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "crash detection") {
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
            if ($event->type == 'alarm' && $event->attributes->alarm == "OverSpeed") {
                $data[$i]['OverSpeed']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Idle") {
                $data[$i]['idle']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "hardCornering") {
                $data[$i]['harshCornering']++;
            }
            if ($key > 0 && !in_array($event->deviceId, $device_array)) {
                $i++;
                $data[$i]['deviceId'] = $event->deviceId;
                $data[$i]['hardBreaking'] = 0;
                $data[$i]['harshAcceleration'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['idle'] = 0;
                $data[$i]['OverSpeed'] = 0;
                $data[$i]['temperature'] = 0;
                $data[$i]['impacts'] = 0;
                $data[$i]['harshCornering'] = 0;
                array_push($device_array, $event->deviceId);
            }
        }

        // dd($data);
        return $data;
    }

    public function getExitGeofence($device_id, $from, $to)
    {
        preg_match_all('/\d+/', $device_id, $matches);
        $device_ids_array = $matches[0];
        $events = DB::connection('server_db')->table('tc_events')
            ->whereIn('deviceid', $device_ids_array)
            ->whereBetween('eventtime', [$from, $to])
            ->whereIn('type', ['geofenceExit'])
            ->get();
        return $events;
    }

    public function getIgnitionOn($device_id, $from, $to)
    {
        preg_match_all('/\d+/', $device_id, $matches);
        $device_ids_array = $matches[0];
        $events = DB::connection('server_db')->table('tc_events')
            ->whereIn('deviceid', $device_ids_array)
            ->whereBetween('eventtime', [$from, $to])
            ->whereIn('type', ['ignitionOn'])
            ->get();
        return $events;
    }

    public function getPositionAtTime($deviceId, $time)
    {
        $position = DB::connection('server_db')->table('tc_positions')
            ->where('deviceid', $deviceId)
            ->where('servertime', '<=', $time)
            ->orderBy('servertime', 'desc')
            ->first();
        if ($position) {
            return $position;
        }
        return null;
    }

    public function operatorAlarms($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        $events = [];
        $events = DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.attributes as p_attributes')
            ->where('tc_events.type', 'alarm')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', $to)
            ->whereIn('tc_events.deviceid', $device_ids)
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        // dd($events);
        $device_array = [];
        // $data['harshAcceleration'] = 0;
        $i = 0;
        $data = [];
        foreach ($events as $key => $event) {
            if ($key == 0) {
                $data[$i]['deviceId'] = $event->deviceid;
                array_push($device_array, $event->deviceid);
                $data[$i]['hardBreaking'] = [];
                $data[$i]['hardCornering'] = [];
                $data[$i]['harshAcceleration'] = [];
                $data[$i]['transmission'] = [];
                $data[$i]['oil'] = [];
                $data[$i]['temperature'] = [];
                $data[$i]['OverSpeed'] = [];
                $data[$i]['idle'] = [];
                $data[$i]['impacts'] = [];
            }

            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "hardBraking") {
                $data[$i]['hardBreaking'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "hardAcceleration") {
                $data[$i]['harshAcceleration'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "crash detection") {
                $data[$i]['impacts'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "Transmission") {
                $data[$i]['transmission'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "oil") {
                $data[$i]['oil'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "temperature") {
                $data[$i]['temperature'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "OverSpeed") {
                $data[$i]['OverSpeed'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "Idle") {
                $data[$i]['idle'][] = $event;
            }
            if ($event->type == 'alarm' && json_decode($event->attributes)->alarm == "hardCornering") {
                $data[$i]['hardCornering'][] = $event;
            }
            if ($key > 0 && !in_array($event->deviceid, $device_array)) {
                $i++;
                $data[$i]['deviceId'] = $event->deviceid;
                $data[$i]['hardBreaking'] = [];
                $data[$i]['hardCornering'] = [];
                $data[$i]['harshAcceleration'] = [];
                $data[$i]['transmission'] = [];
                $data[$i]['oil'] = [];
                $data[$i]['idle'] = [];
                $data[$i]['OverSpeed'] = [];
                $data[$i]['temperature'] = [];
                $data[$i]['impacts'] = [];
                array_push($device_array, $event->deviceid);
            }
        }
        // dd($data);
        return $data;
    }
    public function maintenanceAlarmsCount($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        $current_date = date('Y-m-d', strtotime('-4 hours'));
        // $from = $current_date . 'T04:00:00Z';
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
                $data[$i]['deviceId'] = $event->deviceId;
                array_push($device_array, $event->deviceId);
                $data[$i]['temperature'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['braking'] = 0;
                $data[$i]['acceleration'] = 0;
                $data[$i]['idle'] = 0;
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
            if ($event->type == 'alarm' && $event->attributes->alarm == "Idle") {
                $data[$i]['impacts']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == 'alarm' && $event->attributes->alarm == "crash detection") {
                $data[$i]['impacts']++;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == 'alarm' && $event->attributes->alarm == "Oil") {
                $data[$i]['oil']++;
            }
            if ($key > 0 && !in_array($event->deviceId, $device_array)) {
                $i++;
                $data[$i]['deviceId'] = $event->deviceId;
                $data[$i]['temperature'] = 0;
                $data[$i]['oil'] = 0;
                $data[$i]['transmission'] = 0;
                $data[$i]['braking'] = 0;
                $data[$i]['acceleration'] = 0;
                $data[$i]['idle'] = 0;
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
        $from = $from_date . 'T04:00:00Z';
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
        $data['idle'] = [];
        $data['impacts'] = [];
        foreach ($events as $key => $event) {
            if ($event->type == 'alarm' && $event->attributes->alarm == "Temperature") {
                $data['temperature'][] = $event;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Transmission") {
                $data['transmission'][] = $event;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "Idle") {
                $data['idle'][] = $event;
            }
            if ($event->type == 'hardBraking') {
                $data['braking'][] = $event;
            }
            if ($event->type == 'hardAcceleration') {
                $data['acceleration'][] = $event;
            }
            if ($event->type == 'alarm' && $event->attributes->alarm == "crash detection") {
                $data['impacts'][] = $event;
            }
        }
        return $data;
    }

    public function idlingEvents($device_ids, $from, $to)
    {
        $sessionId = session('cookie');
        $data = $device_ids . '&from=' . $from . '&to=' . $to . "&type=alarm";
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        // dd($events);
        $data = 0;
        foreach ($events as $event) {
            if ($event->type == 'alarm' && $event->attributes->alarm == "Idle") {
                $data++;
            }
        }
        return $data;
    }


    public function deviceStatus($devices)
    {
        $this->adminLogin();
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

        $data = $devices . "&from=" . $from . "&to=" . $to . "&daily=false";
        $sessionId = Session('cookie');
        // dd($data);
        $summary = static::curl('/api/reports/summary?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $summary = json_decode($summary->response);
        // print_r($summary);
        // print_r("___________________________________________");
        return $summary;
    }

    public function io499($device_ids, $from, $to)
    {
        // $result = DB::connection('server_db')->table('tc_positions')
        // ->select('deviceid')
        // ->selectRaw('MIN(ABS(TIMESTAMPDIFF(SECOND, servertime, ?))) as time_difference_from', [$from])
        // ->selectRaw('MIN(ABS(TIMESTAMPDIFF(SECOND, servertime, ?))) as time_difference_to', [$to])
        // ->selectRaw('JSON_UNQUOTE(JSON_EXTRACT(attributes, "$.io449")) as io449_from')
        // ->selectRaw('LAG(JSON_UNQUOTE(JSON_EXTRACT(attributes, "$.io449"))) OVER (PARTITION BY deviceid ORDER BY ABS(TIMESTAMPDIFF(SECOND, servertime, ?))) as io449_to', [$to])
        // ->whereIn('deviceid', $device_ids)
        // ->groupBy('deviceid')
        // ->get();
        // $result_from = DB::connection('server_db')->table('tc_positions')
        // ->select('deviceid', 'servertime', 'attributes')
        // ->selectRaw('ABS(TIMESTAMPDIFF(SECOND, servertime, ?)) as time_difference_from', [$from])
        // ->whereIn('deviceid', $device_ids)
        // ->orderBy('time_difference_from')
        // ->groupBy('deviceid')
        // ->havingRaw('time_difference_from = MIN(ABS(TIMESTAMPDIFF(SECOND, servertime, ?)))', [$from])
        // ->get();



        $result_from = DB::connection('server_db')
            ->table('tc_positions as p1')
            ->select('p1.*')
            ->join(DB::raw('(SELECT deviceid, MAX(servertime) as max_servertime
               FROM tc_positions
               WHERE servertime <= \'' . $from . '\'
               AND deviceid IN (' . implode(',', $device_ids) . ')
               GROUP BY deviceid) as p2'), function ($join) {
                $join->on('p1.deviceid', '=', 'p2.deviceid')
                    ->on('p1.servertime', '=', 'p2.max_servertime');
            })
            ->where('p1.servertime', '<=', $from)
            ->get();

        $result_to = DB::connection('server_db')
            ->table('tc_positions as p1')
            ->select('p1.*')
            ->join(DB::raw('(SELECT deviceid, MAX(servertime) as max_servertime
               FROM tc_positions
               WHERE servertime <= \'' . $to . '\'
               AND deviceid IN (' . implode(',', $device_ids) . ')
               GROUP BY deviceid) as p2'), function ($join) {
                $join->on('p1.deviceid', '=', 'p2.deviceid')
                    ->on('p1.servertime', '=', 'p2.max_servertime');
            })
            ->where('p1.servertime', '<=', $to)
            ->get();

        //     print_r($result_from);
        // print_r($result_to);
        $response = [];
        foreach ($result_from as $value) {
            foreach ($result_to as $val) {
                if ($value->deviceid == $val->deviceid) {
                    $attributes_from = json_decode($value->attributes);
                    $attributes_to = json_decode($val->attributes);
                    if ($attributes_from == null || $attributes_to == null) {
                        // print_r($attributes_from);
                        // print_r($attributes_to);
                    }
                    // print_r(property_exists($attributes_from,'io449'));die();
                    $io449_from = isset($attributes_from->io449) ? $attributes_from->io449 : 0;
                    $io449_to = isset($attributes_to->io449) ? $attributes_to->io449 : 0;
                    $hours = ($io449_to - $io449_from) / 3600;
                    // array_push($response, ['deviceId' => $value->deviceid, 'movingTime' => number_format($hours, 1)]);
                    $existingDeviceIds = array_column($response, 'deviceId');

                    if (!in_array($value->deviceid, $existingDeviceIds)) {
                        // If deviceId does not exist, push the data
                        array_push($response, ['deviceId' => $value->deviceid, 'movingTime' => number_format($hours, 1)]);
                    }
                }
            }
        }

        // print_r($result_from);
        // dd($response);
        return ($response);
    }
    public function movingTime($devices, $from, $to)
    {

        $data = $devices . "&from=" . $from . "&to=" . $to . "&type=deviceMoving&type=deviceStopped&type=ignitionOn&type=ignitionOff";
        // dd($from);
        $sessionId = Session('cookie');
        $events = static::curl('/api/reports/events?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $events = json_decode($events->response);
        $result = [];
        $currentDeviceId = null;
        $currentMovingStartTime = null;
        $ignition = false;
        // dd($events);
        // foreach ($events as $item) {
        //     $deviceId = $item->deviceId;
        //     $eventType = $item->type;
        //     $eventTime = strtotime($item->eventTime);

        //     if ($eventType == 'ignitionOn') {
        //         $ignition = true;
        //     }

        //     // if ($ignition == true) {
        //         if ($eventType === 'deviceMoving') {
        //             // If a device is moving, record its start time
        //             if ($currentDeviceId === null || $currentDeviceId !== $deviceId) {
        //                 // Start tracking a new device
        //                 $currentDeviceId = $deviceId;
        //                 $currentMovingStartTime = $eventTime;
        //             }
        //         } elseif (($eventType === 'deviceStopped' || $eventType === 'ignitionOff') && $currentDeviceId === $deviceId) {
        //             // If the device has stopped and we are tracking this device, calculate the duration
        //             $movingTime = $eventTime - $currentMovingStartTime;

        //             // Add or update the device's moving time in the result array
        //             if (!isset($result[$deviceId])) {
        //                 $result[$deviceId] = $movingTime;
        //             } else {
        //                 $result[$deviceId] += $movingTime;
        //             }

        //             // Reset tracking variables
        //             $currentDeviceId = null;
        //             $currentMovingStartTime = null;
        //         }
        //     // }
        //     if ($eventType == 'ignitionOff') {
        //         $ignition = false;
        //     }
        // }

        // // Convert the result array to the desired format (deviceID and moving time in seconds)
        // $resultArray = [];
        // foreach ($result as $deviceId => $movingTime) {
        //     $resultArray[] = [
        //         'deviceId' => $deviceId,
        //         'movingTime' => $movingTime,
        //     ];
        // }
        // return $resultArray;


        $deviceMovingTimes = [];

        foreach ($events as $event) {
            $deviceId = $event->deviceId;

            if (!isset($deviceMovingTimes[$deviceId])) {
                $deviceMovingTimes[$deviceId] = [
                    'isMoving' => false,
                    'movingStartTime' => null,
                    'totalMovingTime' => 0,
                ];
            }

            $deviceInfo = &$deviceMovingTimes[$deviceId];

            if ($event->type === 'deviceMoving' && !$deviceInfo['isMoving']) {
                // If a 'deviceMoving' event is encountered and the device is not already moving, start tracking moving time.
                $deviceInfo['isMoving'] = true;
                $deviceInfo['movingStartTime'] = strtotime($event->eventTime);
            } elseif (
                ($event->type === 'ignitionOff' || $event->type === 'deviceStopped')
                && $deviceInfo['isMoving']
            ) {
                // If an 'ignitionOff' or 'deviceStopped' event is encountered and the device is moving, calculate and add the moving time.
                $currentTime = strtotime($event->eventTime);
                $elapsedTime = $currentTime - $deviceInfo['movingStartTime'];
                $deviceInfo['totalMovingTime'] += $elapsedTime;
                $deviceInfo['isMoving'] = false; // Device is no longer moving
            }
        }

        // Add time from "2023-10-31T04:00:00Z" for devices that start with 'deviceStopped'
        foreach ($deviceMovingTimes as &$deviceInfo) {
            if (!$deviceInfo['isMoving'] && $deviceInfo['movingStartTime'] === null) {
                $startTime = strtotime("2023-10-31T04:00:00Z");
                $currentTime = time();
                $elapsedTime = $currentTime - $startTime;
                $deviceInfo['totalMovingTime'] += $elapsedTime;
            }
        }

        $resultArray = [];

        foreach ($deviceMovingTimes as $deviceId => $deviceInfo) {
            $resultArray[] = [
                'deviceId' => $deviceId,
                'movingTime' => $deviceInfo['totalMovingTime'] / 3600, // Convert to hours
            ];
        }


        return $resultArray;
    }

    public function trips($devices, $from, $to)
    {

        $sessionId = Session('cookie');
        $data = $devices . '&from=' . $from . '&to=' . $to;
        $trips = self::curl('/api/reports/trips?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        // dd($data,$trips);
        $trips = json_decode($trips->response);
        $totals = [];
        foreach ($trips as $entry) {
            // dd($entry);
            // Extract relevant information
            $deviceId = $entry->deviceId;
            $distance = $entry->distance / 1000;
            $duration = $entry->duration / 3600000;

            // If the device is not in the totals array, initialize it
            if (!isset($totals[$deviceId])) {
                $totals[$deviceId] = [
                    'totalDistance' => 0,
                    'totalDuration' => 0,
                ];
            }

            // Update totals for the device
            $totals[$deviceId]['totalDistance'] += number_format($distance, 1);
            $totals[$deviceId]['totalDuration'] += number_format($duration, 1);
        }

        // dd($totals);
        return $totals;
    }

    public function idleTime($device_id, $from, $to)
    {
        $events = DB::connection('server_db')->table('tc_events')
            // ->select('tc_events.*', 'tc_positions.latitude', 'tc_positions.longitude', 'tc_positions.attributes as p_attributes')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', $to)
            ->where('tc_events.attributes', 'LIKE', "%Idle%")
            ->whereIn('tc_events.deviceid', $device_id)
            // ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->count();

        return $events;
    }

    public function workingHours($devices)
    {
        // dd($devices);   
        $positions = DB::table('traccar.tc_positions')
            ->select('*')
            ->whereIn('deviceid', $devices)
            ->whereIn(DB::raw('(YEAR(servertime), MONTH(servertime))'), function ($query) {
                $query->select(DB::raw('YEAR(MIN(servertime)) as year, MONTH(MIN(servertime)) as month'))
                    ->from('traccar.tc_positions')
                    ->where('servertime', '>=', now()->subMonths(6))
                    ->groupBy(DB::raw('YEAR(servertime), MONTH(servertime)'));
            })
            ->orderBy('deviceid')
            ->orderBy('servertime')
            ->get();


        // dd($positions);
    }

    public function overspeedCount($devices)
    {
        // dd($devices);   
        //     $overspeedCounts = DB::table('traccar.tc_events')
        // ->select(DB::raw('COUNT(*) as count'), 'deviceid', DB::raw('YEAR(eventtime) as year, MONTH(eventtime) as month'))
        // ->whereIn('deviceid', $devices)
        // ->whereRaw('JSON_EXTRACT(attributes, "$.alarm") = "OverSpeed"')
        // ->whereBetween('eventtime', [now()->subMonths(6), now()])
        // ->groupBy('deviceid', DB::raw('YEAR(eventtime), MONTH(eventtime)'))
        // ->orderBy('deviceid')
        // ->orderBy('year')
        // ->orderBy('month')
        // ->get();
        $overspeedCounts = DB::connection('server_db')->table('traccar.tc_events')
            ->select(DB::raw('COUNT(*) as count'), DB::raw('YEAR(eventtime) as year, MONTH(eventtime) as month'))
            ->whereIn('deviceid', $devices)
            ->whereRaw('JSON_EXTRACT(attributes, "$.alarm") = "OverSpeed"')
            ->whereBetween('eventtime', [now()->subMonths(6), now()])
            ->groupBy(DB::raw('YEAR(eventtime), MONTH(eventtime)'))
            ->orderBy('year')
            ->orderBy('month')
            ->get();


        $currentMonth = date('F');
        $previousMonths = [];

        for ($i = 5; $i >= 0; $i--) {
            $previousMonths[] = date('F', strtotime("-$i month"));
        }

        // Output the result
        // dd($overspeedCounts);


        // dd($overspeedCounts);
        $currentMonth = now()->month;
        $monthlyCounts = $overspeedCounts
            ->sortBy(function ($item) use ($currentMonth) {
                $monthOrder = ($item->year * 12 + $item->month) - ($currentMonth - 1);
                return $monthOrder;
            })
            ->values();


        // Initialize the result array with counts set to zero
        $result = array_fill_keys($previousMonths, 0);

        // Map the counts to the corresponding month
        foreach ($overspeedCounts as $item) {
            $monthIndex = array_search(date('F', mktime(0, 0, 0, $item->month, 1)), $previousMonths);
            if ($monthIndex !== false) {
                $result[$previousMonths[$monthIndex]] = $item->count;
            }
        }

        // dd($result);
        return $result;
    }

    public function getSingleDayEvents($device, $from, $to)
    {
        // dd($device);
        $from = str_replace(['T', 'Z'], ' ', $from);
        $to = str_replace(['T', 'Z'], ' ', $to);
        $events = DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.attributes as p_attributes')
            ->where('tc_events.type', 'alarm')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', $to)
            ->where('tc_events.deviceid', $device)
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->get();
        return $events;
    }

    public function getSingleDayOperatorEvents($ibutton, $from, $to)
    {
        $from = str_replace(['T', 'Z'], ' ', $from);
        $to = str_replace(['T', 'Z'], ' ', $to);
        $events = DB::connection('server_db')->table('tc_events')
            ->select('tc_events.*', 'tc_positions.attributes as p_attributes')
            ->where('tc_events.type', 'alarm')
            ->where('tc_events.eventtime', '>=', $from)
            ->where('tc_events.eventtime', '<=', $to)
            ->join('tc_positions', 'tc_events.positionid', '=', 'tc_positions.id')
            ->whereRaw("JSON_EXTRACT(tc_positions.attributes, '$.driverUniqueId') = ?", [$ibutton])
            ->get();
        return $events;
    }
}
