<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\User;
use App\Models\Device;
use App\Models\Forklift;
use App\Models\Warehouse;
use Yajra\DataTables\DataTables;
use URL;
use App\Services\GeofenceService;
use App\Services\TcUserService;

class ForkliftController extends Controller
{
    protected $TcUserService;
    protected $GeofenceService;

    public function __construct(TcUserService $TcUserService, GeofenceService $GeofenceService)
    {
        $this->TcUserService = $TcUserService;
        $this->GeofenceService = $GeofenceService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $forklifts = Forklift::with('company', 'device', 'operator', 'warehouse')->get();
            return DataTables::of($forklifts)->editColumn('logo', function ($img) {
                $path = URL::asset('assets/media/company-profile-images/' . $img->logo);
                return "<img src='" . $path . "' height='120' width='120'>";
            })->escapeColumns([])->make(true);
        }
        $companies = Company::get();
        $devices = Device::whereDoesntHave('forklift')->get();
        $drivers = User::where('type', 'Forklift Operator')
            ->whereDoesntHave('forklift', function ($query) {
                $query->whereNotNull('operator_id');
            })
            ->get();



        return view('admin/forklifts', compact('companies', 'drivers', 'devices'));
    }

    public function create(Request $request)
    {

        $newDevice = Device::find($request->device_id);
        if(!empty($request->device_id) && !empty($request->operator_id)){
            $newOperator = User::find($request->operator_id);
            $this->TcUserService->assginDeviceToTcUser($newOperator->tc_user_id, $newDevice->tc_device_id);
        }
        if(!empty($request->device_id)  && !empty($request->warehouse_id)){
            $newWarehouse = Warehouse::find($request->warehouse_id);
            $this->GeofenceService->assignGeofence($newDevice->tc_device_id, $newWarehouse->geofence_id);
        }

        $forklift = new Forklift();
        $forklift->make = $request->make;
        $forklift->model = $request->model;
        $forklift->reg_date = $request->reg_date;
        $forklift->device_id = $request->device_id;
        $forklift->warehouse_id = $request->warehouse_id;
        $forklift->reg_no = $request->reg_no;
        $forklift->company_id = $request->company_id;
        $forklift->operator_id = $request->operator_id;
        if ($forklift->save()) {
            return redirect('admin/forklifts')->with('success', 'Compnay registered successfully.');
        }
        return redirect('/admin/forklifts')->with('error', 'Something went wrong.');
    }



    public function get($id)
    {
        $data['forklift'] = Forklift::find($id);
        $data['operator'] = User::find($data['forklift']->operator_id);
        $data['device'] = Device::find($data['forklift']->device_id);
        $data['warehouses'] = Warehouse::where('company_id', $data['forklift']->company_id)->get();
        return $data;
    }

    public function update(Request $request)
    {
        $forklift = Forklift::find($request->hidden_id);

        $oldOperator = User::find($forklift->operator_id);
        $oldDevice = Device::find($forklift->device_id);
        $oldWarehouse= Device::find($forklift->warehouse_id);
        $newDevice = Device::find($request->device_id);
        if($oldOperator && $oldDevice){
            $this->TcUserService->unAssignDeviceFromTcUser($oldOperator->tc_user_id, $oldDevice->tc_device_id);
        }

        if($oldDevice && $oldWarehouse){
            $this->GeofenceService->unAssignGeofence($oldDevice->tc_device_id, $oldWarehouse->geofence_id);
        }

        

        if(!empty($request->device_id) && !empty($request->operator_id)){
            $newOperator = User::find($request->operator_id);
            $this->TcUserService->assginDeviceToTcUser($newOperator->tc_user_id, $newDevice->tc_device_id);
        }
        
        if(!empty($request->device_id)  && !empty($request->warehouse_id)){
            $newWarehouse = Warehouse::find($request->warehouse_id);
            $this->GeofenceService->assignGeofence($newDevice->tc_device_id, $newWarehouse->geofence_id);
        }


        $forklift->make = $request->make;
        $forklift->model = $request->model;
        $forklift->reg_date = $request->reg_date;
        $forklift->device_id = $request->device_id;
        $forklift->warehouse_id = $request->warehouse_id;
        $forklift->reg_no = $request->reg_no;
        $forklift->company_id = $request->company_id;
        $forklift->operator_id = $request->operator_id;
        if ($forklift->save()) {
            return redirect('admin/forklifts')->with('success', 'Compnay registered successfully.');
        }
        return redirect('/admin/forklifts')->with('error', 'Something went wrong.');
    }
}
