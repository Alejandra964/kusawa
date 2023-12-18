<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Services\TcDeviceService;


class DeviceController extends Controller
{
    protected $TcDeviceService;
    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Device::all();
            return DataTables::of($data)->addIndexColumn()->make(true);
        }
        return view('admin/devices');
    }


    public function create(Request $request)
    {
        $device = Device::where('unique_identifier', $request->unique_identifier)->first();
        if (isset($device->id)) {
            return redirect()->back()->withErrors(['unique_identifier' => 'Unique Identifier already exists.']);
        }
        //    $this->TcDeviceService->deviceAdd($request);
        $tc_response = $this->TcDeviceService->deviceAdd($request);
        // dd($tc_response);
        if ($tc_response->responseCode == 200 || $tc_response->responseCode == 201) {
            $tc_response = json_decode($tc_response->response);
            $device = new Device();
            $device->name = $request->name;
            $device->unique_identifier = $request->unique_identifier;
            $device->device_contact = $request->phone;
            $device->carrier = $request->carrier;
            $device->tc_device_id =  $tc_response->id;
            if ($device->save()) {
                return redirect()->back()->with('success', 'Device registered successfully.');
            }
        }
        return redirect('/admin/devices')->with('error', 'Something went wrong.');
    }

    public function get($id)
    {
        return Device::find($id);
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $device = Device::where('unique_identifier', $request->unique_identifier)->where('id', '!=', $request->device_id)->first();
        if (isset($device->id)) {
            return redirect()->back()->withErrors(['unique_identifier' => 'Unique Identifier already exists.']);
        }

        $device = Device::find($request->device_id);
        $tc_response = $this->TcDeviceService->update($request,$device->tc_device_id);
        // dd($tc_response);
        if ($tc_response->responseCode == 200) {
            $device->name = $request->name;
            $device->carrier = $request->carrier;
            $device->device_contact = $request->phone;
            $device->unique_identifier = $request->unique_identifier;
            if ($device->save()) {
                return redirect()->back()->with('success', 'Device updated successfully.');
            }
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
}
