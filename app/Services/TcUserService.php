<?php

namespace App\Services;


use stdClass;
use App\Helpers\Curl;

class TcUserService
{
    use curl;
    public function createTcUser($request)
    {
        $sessionId = session('cookie');
        // $tc_device = new stdClass();
        // $tc_device->uniqueId = time();
        // $tc_device->name = $request->first_name . " " . $request->last_name;
        // $device =  self::curl('/api/devices', 'POST', $sessionId, json_encode($tc_device), array('Content-Type: application/json', 'Accept: application/json'));

        // dd($device   );
        $tc_user = new stdClass();
        $tc_user->password = "password";
        $tc_user->phone = $request->phone;
        $tc_user->email = $request->email;
        $tc_user->name =  $request->name;
        $user = self::curl('/api/users', 'POST', $sessionId, json_encode($tc_user), array('Content-Type: application/json', 'Accept: application/json'));

        $assign = new stdClass();
        $assign->userId = isset(json_decode($user->response)->id) ? json_decode($user->response)->id : false;
        // $assign->deviceId = json_decode($device->response)->id;
        // $attach  = self::curl('/api/permissions',"POST", $sessionId, json_encode($assign), array('Content-Type: application/json', 'Accept: application/json'));
        // $attach = json_decode($attach->response);

        return $assign->userId;
    }

    public function updateTcUser($request)
    {
        $sessionId = session('cookie');
        $tc_user = new stdClass();
        $tc_user->id = $request->tc_user_id;
        // $tc_user->password = "password";
        $tc_user->phone = $request->phone;
        $tc_user->email = $request->email;
        $tc_user->name =  $request->name;
        $user = self::curl('/api/users/' . $request->tc_user_id, 'PUT', $sessionId, json_encode($tc_user), array('Content-Type: application/json', 'Accept: application/json'));

        // $uniqueId = $this->getDevice($request->device_id)->uniqueId;
        // dd($uniqueId);

        // $tc_device = new stdClass();
        // $tc_device->id = $request->device_id ;
        // $tc_device->uniqueId = $uniqueId;
        // $tc_device->name = $request->first_name . " " . $request->last_name;
        // $device =  self::curl('/api/devices/' . $request->device_id, 'PUT', $sessionId, json_encode($tc_device), array('Content-Type: application/json', 'Accept: application/json'));
        // dd($device);
        return true;
        // die();
        // dd($request->all());
    }

    // public function getDevice($id)
    // {
    //     $sessionId = session('cookie');
    //     $device =  self::curl('/api/devices/' . $id, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
    //     return json_decode($device->response);
    // }

    public function tcPassChange($data, $password)
    {
        $sessionId = session('cookie');
        $tc_user = new stdClass();
        $tc_user->id = $data->tc_user_id;
        $tc_user->password = $password;
        $tc_user->email = $data->email;
        $tc_user->name =  $data->name;
        $user = self::curl('/api/users/' . $data->tc_user_id, 'PUT', $sessionId, json_encode($tc_user), array('Content-Type: application/json', 'Accept: application/json'));
        return true;
    }

    public function deteleTcUser($request)
    {
        $sessionId = session('cookie');
        self::curl('/api/users/' . $request->tc_user_id, 'DELETE', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        return true;
    }

    public function assginDeviceToTcUser($tc_user_id, $tc_device_id)
    {
        $sessionId = session('cookie');
        $assign = new stdClass();
        $assign->userId = $tc_user_id;
        $assign->deviceId =  $tc_device_id;
        $attach  = self::curl('/api/permissions',"POST", $sessionId, json_encode($assign), array('Content-Type: application/json', 'Accept: application/json'));
    }


    public function unAssignDeviceFromTcUser($tc_user_id, $tc_device_id)
    {
        $sessionId = session('cookie');
        $assign = new stdClass();
        $assign->userId = $tc_user_id;
        $assign->deviceId =  $tc_device_id;
        $attach  = self::curl('/api/permissions',"POST", $sessionId, json_encode($assign), array('Content-Type: application/json', 'Accept: application/json'));
    }
    


















    public function assignGeofence($device_id,$geo_id){
        $sessionId = Session('cookie');
        $data='{"deviceId":"'.$device_id.'","geofenceId":"'.$geo_id.'"}';
        $permission = static::curl('/api/permissions', 'POST', $sessionId, $data,array('Content-Type: application/json', 'Accept: application/json'));
        // $permission=json_decode($permission->response);
        // print_r($permission);die();

        return $permission;
    }
    public function unassignGeofence($device_id,$geo_id){
        $sessionId = Session('cookie');
        $data='{"deviceId":"'.$device_id.'","geofenceId":"'.$geo_id.'"}';
        $permission = static::curl('/api/permissions', 'DELETE', $sessionId, $data,array('Content-Type: application/json', 'Accept: application/json'));
        // $permission=json_decode($permission->response);
        // print_r($permission);die();

        return $permission;
    }    







    
}
