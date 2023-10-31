<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Forklift;
use App\Models\Maintenance;
use App\Models\MaintenanceParameter;
use Illuminate\Http\Request;
use App\Services\TcDeviceService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $forklifts = Forklift::where('company_id',Auth::user()->company_id)->pluck('id');
            $data = Maintenance::whereIn('forklift_id',$forklifts)->with('forklift')->orderBy('created_at', 'DESC')->get();
            $data = $data->filter(function ($value) {
                return $value->forklift->company_id == Auth::user()->company_id;
            });
            $response  = $this->TcDeviceService->positions();
            foreach($data as &$value){
                foreach($response as $val){
                    if($value->forklift->device != null){
                        if($value->forklift->device->tc_device_id == $val->deviceId){
                            $value->current_engine_hours = isset($val->attributes->io449) ? round($val->attributes->io449 / 3600) : 0;
                            $remaining = $value->current_engine_hours - $value->engine_hours;
                            $value->hours = $value->hours - $remaining;
                        }
                    }
                }
            }
            return DataTables::of($data)->addIndexColumn()->make(true);
        }
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
        $pending = Maintenance::whereIn('forklift_id', $forklift_ids)->where('completed_at', null)->count();
        $performed = Maintenance::whereIn('forklift_id', $forklift_ids)->where('completed_at', '!=', null)->count();
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('parameter')->get();
        // dd($forklifts);
        // $data['preventive_hours'] = MaintenanceParameter::where('key', 'preventive_hours')->first();
        // $data['general_hours'] = MaintenanceParameter::where('key', 'general_hours')->first();
        // $data['odometer'] = MaintenanceParameter::where('key', 'odometer')->first();
        return view('user.maintenance', compact('forklifts', 'pending', 'performed'));
    }

    public function parameters(Request $request)
    {
        // dd($request->all());
        $parameter = MaintenanceParameter::where('forklift_id', $request->forklift_id)->first();
        if ($parameter == null) {
            $parameter = new MaintenanceParameter();
            // $parameter->key = 'preventive_hours';
            // $preventive->company_id = Auth::user()->company_id;
            $parameter->forklift_id = $request->forklift_id;
        }
        $parameter->preventive_hours = $request->preventive_hours;
        $parameter->general_hours = $request->general_hours;
        $parameter->save();

        return redirect('/maintenance')->with('success', 'Parameters updated successfully');
    }



    public function create(Request $request)
    {
        // dd($request->all());
        // date_default_timezone_set('UTC');

        // date_default_timezone_set('UTC');

        $parameter = MaintenanceParameter::where('forklift_id', $request->forklift_id)->first();
        if ($request->preventive != 2 && $parameter == null) {
            return redirect('maintenance')->with('error', 'No parammeter found for selected forklift');
        }

        $device = Forklift::where('id', $request->forklift_id)->with('device')->first();
        if ($device->device == null) {
            return redirect('/maintenance')->with('error', 'No devce attached to the forklift. Kindly attach a device before adding maintenance.');
        } else {
            $device = $device->device->tc_device_id;
        }

        $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
        if(!isset($position[0])){
            return redirect()->back()->with('error', 'No data found from the tracking device. Try again later');
        }
        if(isset($position[0]->attributes->io449)){
            $engineHours = $position[0]->attributes->io449;
            $engineHours = floor($engineHours / 3600);
        }else{
            $engineHours = 0;            
        }
        // dd(floor($engineHours));

        $data = new Maintenance();
        $data->forklift_id = $request->forklift_id;
        $data->preventive = $request->preventive;
        if ($request->preventive == 1) {
            $data->hours = $parameter->preventive_hours;
            $data->engine_hours = $engineHours;
        } elseif ($request->preventive == 0) {
            $data->hours = $parameter->general_hours;
            $data->engine_hours = $engineHours;
        }
        $data->maintenance_at = date('Y-m-d H:i:s', strtotime($request->date));
        $data->type = "Time";
        $data->description = $request->description;
        $data->days = $request->duration;
        $data->status = 0;
        // dd($data);



        if ($data->save()) {
            return redirect('maintenance')->with('success', 'Maintenance added successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }


    public function updateStatus(Request $request)
    {
        // dd($request->all());
        $data = Maintenance::find($request->maintenance_id);
        $data->status = $request->status;
        $data->completed_at = Carbon::now()->subHours(4);
        $data->feedback = $request->description;
        $data->observation = $request->observation;
        if ($data->save()) {
            $parameter = MaintenanceParameter::where('forklift_id', $data->forklift_id)->first();

            $device = Forklift::where('id', $data->forklift_id)->with('device')->first();
            if ($device->device == null) {
                return redirect('admin/maintenance')->with('success', 'Maintenance completed successfully but no device is attached to the forklift. New maintenance cannot be created');
            } else {
                $device = $device->device->tc_device_id;
            }
    
            $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
            if(isset($position[0]->attributes->io449)){
                $engineHours = $position[0]->attributes->io449;
                $engineHours = floor($engineHours / 3600);
            }else{
                $engineHours = 0;            
            }
            // dd(floor($engineHours));
    
            $maintenance = new Maintenance();
            $maintenance->forklift_id = $data->forklift_id;
            $maintenance->preventive = $data->preventive;
            if ($data->preventive == 1) {
                $maintenance->hours = $parameter->preventive_hours;
                $maintenance->engine_hours = $engineHours;
            } elseif ($data->preventive == 0) {
                $maintenance->hours = $parameter->general_hours;
                $maintenance->engine_hours = $engineHours;
            }
            $maintenance->maintenance_at = date('Y-m-d H:i:s', strtotime('now'));
            $maintenance->type = "Time";
            $maintenance->description = $data->description;
            $maintenance->days = $data->duration;
            $maintenance->status = 0;
            $maintenance->save();
    
            return redirect()->back()->with('success', 'Maintenance completed successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function update(Request $request)
    {
        // dd($request->all());

        $parameter = MaintenanceParameter::where('forklift_id', $request->forklift_id)->first();
        if ($request->preventive != 2 && $parameter == null) {
            return redirect('maintenance')->with('error', 'No parammeter found for selected forklift');
        }

        $device = Forklift::where('id', $request->forklift_id)->with('device')->first();
        if ($device->device == null) {
            return redirect('/maintenance')->with('error', 'No devce attached to the forklift. Kindly attach a device before adding maintenance.');
        } else {
            $device = $device->device->tc_device_id;
        }

        $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
        $engineHours = isset($position[0]->attributes->io449) ? round($position[0]->attributes->io449 / 3600) :  0;
        $engineHours = floor($engineHours / 3600);
        // dd(floor($engineHours));

        $data = Maintenance::find($request->maintenance_id);
        $data->forklift_id = $request->forklift_id;
        $data->preventive = $request->preventive;
        if ($request->preventive == 1) {
            $data->hours = $parameter->preventive_hours;
            $data->engine_hours = $engineHours;
        } elseif ($request->preventive == 0) {
            $data->hours = $parameter->general_hours;
            $data->engine_hours = $engineHours;
        }
        $data->maintenance_at = date('Y-m-d H:i:s', strtotime($request->date));
        $data->type = "Time";
        $data->description = $request->description;
        $data->days = $request->duration;
        $data->status = 0;
        // dd($data);



        if ($data->save()) {
            return redirect('maintenance')->with('success', 'Maintenance updated successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');

    }
    public function get($id)
    {
        $data  = Maintenance::find($id);
        return $data;
    }

    public function delete($id)
    {
        $data  = Maintenance::find($id);
        if ($data != null) {
            if ($data->delete()) {
                return redirect()->back()->with('success', 'Maintenance deleted successfully.');
            }
            return redirect()->back()->with('error', 'Something went wrong.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
}
