<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Helpers\Curl;
use App\Helpers\Helpers;
use DateTimeZone;
use DateTime;
use stdClass;
use Config;
class TcDeviceService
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
    
    public function delete($id){
        $sessionId = Session('cookie');
        $deleted =  static::curl('/api/devices/'.$id,'DELETE',$sessionId,'',array('Content-Type: application/json', 'Accept: application/json'));
        if($deleted->responseCode == 204){
            return response()->json(['result' => true]);
        }
        return response()->json(['result' => false ]);
    }


    public function update($request){
        $sessionId = session('cookie');
        $tc_device = new stdClass();
        $tc_device->id = $request->user_id ;
        $tc_device->phone = $request->phone;
        $tc_device->name =  $request->name;
        $tc_device->uniqueId =  $request->unique_identifier;
        return self::curl('/api/devices/' . $request->device_id, 'PUT', $sessionId, json_encode($tc_device), array('Content-Type: application/json', 'Accept: application/json'));

    }

    public function positions($data){
        $sessionId = session('cookie');
        $tc_device = new stdClass();
        $data =  self::curl('/api/positions?' . $data, 'GET', $sessionId, '', array('Content-Type: application/json', 'Accept: application/json'));
        return json_decode($data->response);

    }


 


}