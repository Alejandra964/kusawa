<?php

namespace App\Services;


use stdClass;
use App\Helpers\Curl;

class GeofenceService
{
    use curl;
    public function createGeofence($request)
    {
        $sessionId = session('cookie');

        $geofence = new stdClass();
        $geofence->id = -1;
        $geofence->name = $request->name;
        // $geofence->password = "password";
        $geofence->area =  $request->geofence;

        $geofence = self::curl('/api/geofences', 'POST', $sessionId, json_encode($geofence), array('Content-Type: application/json', 'Accept: application/json'));
        $geofence = json_decode($geofence->response);

        return $geofence;
    }

    public function updateGeofence($request)
    {
        $sessionId = session('cookie');

        $geofence = self::curl('/api/geofences', 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        $geofence = json_decode($geofence->response);
        foreach ($geofence as $value) {
            if ($value->id == $request->geofence_id) {
                $data = $value;
            }
        }
        $new_data = new stdClass();
        $new_data->name = $request->name;
        $new_data->area = $request->geofence;
        $new_data->id = $request->geofence_id;
        $geofence = self::curl('/api/geofences/' . $request->geofence_id, 'PUT', $sessionId, json_encode($new_data), array('Content-Type: application/json', 'Accept: application/json'));
        $geofence = json_decode($geofence->response);
        return $geofence;
    }

    public function deleteGeofence($id)
    {
        $sessionId = session('cookie');

        $geofence = self::curl('/api/geofences/' . $id, 'DELETE', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));

        return $geofence;
    }

    public function unAssignGeofence($device_id,$geo_id){
        $sessionId = Session('cookie');
        $data='{"deviceId":"'.$device_id.'","geofenceId":"'.$geo_id.'"}';
        $data =  static::curl('/api/permissions', 'DELETE', $sessionId, $data,array('Content-Type: application/json', 'Accept: application/json'));
        return $data;
        // dd($data);
    }    

    public function assignGeofence($device_id,$geo_id){
        $sessionId = Session('cookie');
        $data='{"deviceId":"'.$device_id.'","geofenceId":"'.$geo_id.'"}';
        return static::curl('/api/permissions', 'POST', $sessionId, $data,array('Content-Type: application/json', 'Accept: application/json'));

    }
}
