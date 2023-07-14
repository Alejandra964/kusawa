<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Forklift;
use App\Models\Maintenance;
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
            $data = Maintenance::where('id', '>', 0)->with('forklift')->orderBy('created_at', 'DESC')->get();
            $device_ids = '';
            foreach ($data as $key => $value) {
                if($value->forklift->company_id != Auth::user()->company_id){
                    $data->forget($key);
                }
                if ($value->device != null)
                    $device_ids .= "deviceId=" . $value->device->tc_device_id . "&";
            }
            $response  = $this->TcDeviceService->devicePosition($device_ids);
            return DataTables::of($data)->addIndexColumn()->make(true);
        }
        $forklift_ids = Forklift::where('company_id',Auth::user()->company_id)->pluck('id');
        $pending = Maintenance::whereIn('forklift_id',$forklift_ids)->where('completed_at',null)->count();
        $performed = Maintenance::whereIn('forklift_id',$forklift_ids)->where('completed_at','!=',null)->count();
        $forklifts = Forklift::where('company_id',Auth::user()->company_id)->get();
        // dd($forklifts);
        return view('user.maintenance', compact('forklifts','pending','performed'));
    }


    public function create(Request $request)
    {
        // dd($request->type == "Time");
        $data = new Maintenance();
        $data->forklift_id = $request->forklift_id;
        $data->preventive = $request->preventive;
        $data->type = $request->type;
        $data->description = $request->description;
        $data->status = 0;
        $data->days = 0;
        if ($request->type == "Time") {
            $current_timestamp = time();
            $new_timestamp = strtotime('+' . ($request->hours == null ? 0 : ($request->hours - 4)) . ' hours', $current_timestamp);
            $data->maintenance_at = date('Y-m-d H:i:s',$new_timestamp);
            $data->hours = $request->hours;
        }else{
            // $forklift = Forklift::where('id',$request->forklift_id)->with('device')->first();
            // $device = $forklift->device->tc_device_id;
            // $position = $this->TcDeviceService->devicePosition('deviceId='.$device);
            // dd($position[0]->attributes->totalDistance);
            $data->odometer = $request->odometer;
        }
     
        if ($data->save()) {
            return redirect()->back()->with('success', 'Maintenance added successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }


    public function updateStatus(Request $request)
    {
        // dd($request->all());
        $data = Maintenance::find($request->maintenance_id);
        $data->status = $request->status;
        if($data->status == 1){
            $data->completed_at = Carbon::now();
        }
        if ($data->save()) {
            return redirect()->back()->with('success', 'Status updated successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $data = Maintenance::find($request->maintenance_id);
        $data->forklift_id = $request->forklift_id;
        $data->preventive = $request->preventive;
        $data->type = $request->type;
        $data->description = $request->description;
        if ($request->type == "Time") {
            $current_timestamp = strtotime($data->created_at);
            $new_timestamp = strtotime('+' . ($request->hours == null ? 0 : ($request->hours - 4)) . ' hours', $current_timestamp);
            $data->maintenance_at = date('Y-m-d H:i:s',$new_timestamp);
            // $data->days = $request->days;
            $data->hours = $request->hours;
            $data->odometer = null;
        }else{
            $data->hours = 0;
            $data->odometer = $request->odometer;
        }
        if ($data->save()) {
            return redirect()->back()->with('success', 'Maintenance updated successfully.');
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
        if($data != null){
            if ($data->delete()) {
                return redirect()->back()->with('success', 'Maintenance deleted successfully.');
            }
            return redirect()->back()->with('error', 'Something went wrong.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
}
