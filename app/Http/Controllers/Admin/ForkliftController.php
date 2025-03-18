<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\User;
use App\Models\Device;
use App\Models\Forklift;
use App\Models\Maintenance;
use App\Models\Warehouse;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\DataTables;
use URL;
use App\Services\GeofenceService;
use App\Services\TcUserService;
use App\Services\TcDeviceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ForkliftController extends Controller
{
    protected $TcUserService;
    protected $GeofenceService;
    protected $TcDeviceService;

    public function __construct(TcUserService $TcUserService, GeofenceService $GeofenceService, TcDeviceService $TcDeviceService)
    {
        $this->TcUserService = $TcUserService;
        $this->GeofenceService = $GeofenceService;
        $this->TcDeviceService = $TcDeviceService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $forklifts = Forklift::with('company', 'device', 'warehouse')->get();
            foreach ($forklifts as $key => $value) {
                if ($value->operator_id != null) {
                    $operatorIds = explode(',', $value->operator_id);
                    $operatorNames = DB::table('users')
                        ->whereIn('id', $operatorIds)
                        ->pluck('name')
                        ->toArray();
                    $forklifts[$key]->operator_names = $operatorNames;
                }

                // Generate QR code for reg_no
                $qrCode = QrCode::size(100)->generate($value->reg_no);
                $forklifts[$key]->qr_code = $qrCode;
            }

            return DataTables::of($forklifts)
                ->editColumn('logo', function ($img) {
                    $path = URL::asset('assets/media/company-profile-images/' . $img->logo);
                    return "<img src='" . $path . "' height='120' width='120'>";
                })
                ->editColumn('qr_code', function ($forklift) {
                    return $forklift->qr_code;
                })
                ->escapeColumns([])
                ->make(true);
        }

        $companies = Company::get();
        $devices = Device::whereDoesntHave('forklift')->get();

        $operatorIds = Forklift::pluck('operator_id')->flatMap(function ($item) {
            return explode(',', $item);
        })->filter()->unique();

        $drivers = User::where('type', 'Forklift Operator')
            ->whereNotIn('operator_id', $operatorIds)
            ->get();

        return view('admin/forklifts', compact('companies', 'drivers', 'devices'));
    }

    public function create(Request $request)
    {
        // dd($request->all());
        $newDevice = Device::find($request->device_id);
        if ($newDevice != null) {
            if ($request->operator_id != null) {
                $operatorIds = $request->operator_id;
                foreach ($operatorIds as $value) {
                    $newOperator = User::find($value);
                    if ($newOperator != null)
                        $this->TcUserService->assginDeviceToTcUser($newOperator->tc_user_id, $newDevice->tc_device_id);
                }
            }
        }
        if (!empty($request->device_id) && !empty($request->warehouse_id)) {
            $newWarehouse = Warehouse::find($request->warehouse_id);
            if ($newWarehouse != null)
                $this->GeofenceService->assignGeofence($newDevice->tc_device_id, $newWarehouse->geofence_id);
        }
        $forklift = new Forklift();
        $forklift->make = $request->make;
        $forklift->model = $request->model;
        $forklift->electric = $request->electric;
        $forklift->reg_date = $request->reg_date;
        $forklift->device_id = $request->device_id;
        $forklift->warehouse_id = $request->warehouse_id;
        $forklift->reg_no = $request->reg_no;
        $forklift->company_id = $request->company_id;
        $forklift->rented = $request->asset_status;
        $forklift->serie = $request->serie;
        $forklift->b_sisa = $request->b_sisa;
        $forklift->dui = $request->dui;
        $forklift->frm = $request->frm;
        if (isset($request->operator_id) && !empty($request->operator_id)) {
            $forklift->operator_id = implode(',', $request->operator_id);
        }
        if ($request->file('gas_certificate')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('gas_certificate')->getClientOriginalExtension();
            $request->gas_certificate->move(public_path('assets/media/forklift-document-images'), $image);
            $forklift->gas_certificate = $image;
            $forklift->gas_certificate_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->gas_issue)));
            $forklift->gas_certificate_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->gas_expiry)));
        }
        if ($request->file('ability_certificate')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('ability_certificate')->getClientOriginalExtension();
            $request->ability_certificate->move(public_path('assets/media/forklift-document-images'), $image);
            $forklift->ability_certificate = $image;
            $forklift->ability_certificate_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->ability_issue)));
            $forklift->ability_certificate_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->ability_expiry)));
        }
        // if ($request->file('equipment_certificate')) {
        //     $image = time() . '' . rand(10, 10000) . '.' . $request->file('equipment_certificate')->getClientOriginalExtension();
        //     $request->equipment_certificate->move(public_path('assets/media/forklift-document-images'), $image);
        //     $forklift->equipment_certificate = $image;
        //     $forklift->equipment_certificate_renew = Carbon::now();
        //     $forklift->equipment_certificate_expiry = date('Y-m-d H:i:s',strtotime(str_replace('/', '-', $request->equipment_expiry)));       
        // }
        if ($forklift->save()) {
            return redirect()->back()->with('success', 'Forklift added successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }



    public function get($id)
    {
        $data['forklift'] = Forklift::find($id);
        $data['operator'] = User::whereIn('id', explode(',', $data['forklift']->operator_id))->get();
        $data['device'] = Device::find($data['forklift']->device_id);
        $data['warehouses'] = Warehouse::where('company_id', $data['forklift']->company_id)->get();

        $operatorIds = Forklift::pluck('operator_id');
        $operatorIdsArray = explode(',', $operatorIds); // Split the comma-separated string into an array of IDs
        $operatorIdsArray = array_map(function ($operatorId) {
            $operatorId = trim($operatorId, "[]\"");
            return ($operatorId !== "null") ? $operatorId : null;
        }, $operatorIdsArray);
        $operatorIdsArray = array_unique(array_filter($operatorIdsArray));
        // dd($operatorIdsArray);
        $data['availableOperators'] = User::where('type', 'Forklift Operator')->whereNotIn('id', $operatorIdsArray)->where('company_id', $data['forklift']->company_id)
            ->get();

        return $data;
    }

    public function getPosiiton($id)
    {
        $position = $this->TcDeviceService->devicePosition("deviceId=" . $id);
        return $position;
    }

    public function changeStatus($id)
    {
        $forklift = Forklift::find($id);
        if ($forklift->device_id == "Not assigned") {
            $message = trans('Device');
        } else {
            $device_id = (Device::find($forklift->device_id))->tc_device_id;
            if ($forklift->disabled == 1) {
                $forklift->disabled = 0;
                $response = $this->TcDeviceService->immobilize($device_id, 'false');
                $message = trans('Enabled Successfully');
                if (!$response) {
                    return response()->json('Error');
                }
            } else {
                $forklift->disabled = 1;
                $response = $this->TcDeviceService->immobilize($device_id, 'true');
                $message = trans('Disabled Successfully');
                if (!$response) {
                    return response()->json('Error');
                }
            }
            $forklift->save();
        }
        return response()->json($message);
    }


    public function changeAvailability(Request $request)
    {
        // dd($request->all());
        $data = Forklift::find($request->forklift_id);
        $data->status = $request->status;
        if ($data->save()) {
            return redirect()->back()->with('success', 'Status updated successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function updateRestriction($forklift, $status)
    {
        $forklift = Forklift::find($forklift);
        $forklift->restricted = $status;
        return $forklift->save();
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $forklift = Forklift::find($request->hidden_id);

        // $oldOperator = User::find($forklift->operator_id);
        $oldDevice = Device::find($forklift->device_id);
        $oldWarehouse = Warehouse::find($forklift->warehouse_id);
        $newDevice = Device::find($request->device_id);

        // dd($oldDevice , $oldWarehouse);
        if ($oldDevice && $oldWarehouse) {
            $this->GeofenceService->unAssignGeofence($oldDevice->tc_device_id, $oldWarehouse->geofence_id);
        }
        if (!empty($request->device_id) && !empty($request->warehouse_id)) {
            $newWarehouse = Warehouse::find($request->warehouse_id);
            if ($newWarehouse != null)

                $this->GeofenceService->assignGeofence($newDevice->tc_device_id, $newWarehouse->geofence_id);
        }
        $oldOperatorIds = explode(',', $forklift->operator_id);
        $newOperatorIds = $request->input('operator_id');
        if ($newOperatorIds != null) {
            $removedOperatorIds = array_diff($oldOperatorIds, $newOperatorIds);
            $newlyAddedOperatorIds = array_diff($newOperatorIds, $oldOperatorIds);

            // dd($commaSeparatedString);

            // dd($newlyAddedOperatorIds);
            if (!empty($request->device_id) && count($newlyAddedOperatorIds) != 0) {
                foreach ($newlyAddedOperatorIds as $newlyAddedOperatorId) {
                    if ($newlyAddedOperatorId != null) {
                        $newOperator = User::find($newlyAddedOperatorId);
                        $this->TcUserService->assginDeviceToTcUser($newOperator->tc_user_id, $newDevice->tc_device_id);
                    }
                }
            }
            if (!empty($request->device_id) && count($removedOperatorIds) != 0) {

                foreach ($removedOperatorIds as $removedOperatorId) {
                    $oldOperator = User::find($removedOperatorId);
                    if ($oldOperator) {
                        $this->TcUserService->unAssignDeviceFromTcUser($oldOperator->tc_user_id, $oldDevice->tc_device_id);
                    }
                }
            }
            $forklift->operator_id = implode(',', $newOperatorIds);
        }

        if ($request->company_id == null || $newOperatorIds == null) {
            $forklift->operator_id = null;
        }
        $forklift->make = $request->make;
        $forklift->model = $request->model;
        $forklift->electric = $request->electric;
        $forklift->reg_date = $request->reg_date;
        $forklift->device_id = $request->device_id;
        $forklift->warehouse_id = $request->warehouse_id;
        $forklift->reg_no = $request->reg_no;
        $forklift->company_id = $request->company_id;
        $forklift->rented = $request->asset_status;
        $forklift->serie = $request->serie;
        $forklift->b_sisa = $request->b_sisa;
        $forklift->dui = $request->dui;
        $forklift->frm = $request->frm;

        // dd($request->all());

        // if ($forklift->equipment_certificate_expiry < $request->equipment_expiry) {
        //     $forklift->equipment_certificate_renew = Carbon::now();
        // }
        // $forklift->gas_certificate_expiry = $request->gas_expiry;
        // $forklift->ability_certificate_expiry = $request->ability_expiry;
        // $forklift->equipment_certificate_expiry = $request->equipment_expiry;

        if ($request->gas_issue != null) {
            $forklift->gas_certificate_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->gas_issue)));
        }
        if ($request->ability_issue != null) {
            $forklift->ability_certificate_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->ability_issue)));
        }
        if ($request->gas_expiry != null) {
            $forklift->gas_certificate_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->gas_expiry)));
        }
        if ($request->ability_expiry != null) {
            $forklift->ability_certificate_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->ability_expiry)));
        }

        if ($request->file('gas_certificate')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('gas_certificate')->getClientOriginalExtension();
            $request->gas_certificate->move(public_path('assets/media/forklift-document-images'), $image);
            $forklift->gas_certificate = $image;
        }
        if ($request->file('ability_certificate')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('ability_certificate')->getClientOriginalExtension();
            $request->ability_certificate->move(public_path('assets/media/forklift-document-images'), $image);
            $forklift->ability_certificate = $image;
        }
        // if ($request->file('equipment_certificate')) {
        //     $image = time() . '' . rand(10, 10000) . '.' . $request->file('equipment_certificate')->getClientOriginalExtension();
        //     $request->equipment_certificate->move(public_path('assets/media/forklift-document-images'), $image);
        //     $forklift->equipment_certificate = $image;
        // }

        // dd($forklift);
        if ($forklift->save()) {
            return redirect()->back()->with('success', 'Forklift updated successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
    public function positions()
    {
        $forklifts = Forklift::where('id', '>', 0)->where('device_id', '!=', null)->with('device', 'company')->get();
        $device_ids = '';
        $data = [];
        // foreach ($forklifts as $value) {
        //     if($value->device != null)
        //     $device_ids .= 'deviceId=' . $value->device->tc_device_id . "&";
        // }
        // $device_ids = substr($device_ids, 0, -1);
        $positions = $this->TcDeviceService->positions();
        foreach ($forklifts as $key => $value) {
            // dd($value);
            foreach ($positions as $val) {
                if ($value->device != null)
                    if ($value->device->tc_device_id == $val->deviceId) {
                        $data[$key]['id'] = $value->device->tc_device_id;
                        $data[$key]['make'] = $value->make;
                        $data[$key]['model'] = $value->model;
                        $data[$key]['reg_date'] = $value->reg_date;
                        $data[$key]['reg_no'] = $value->reg_no;
                        $data[$key]['company'] = $value->company == null ? "Not Assigned" : $value->company;
                        $data[$key]['longitude'] = $val->longitude;
                        $data[$key]['latitude'] = $val->latitude;
                        $data[$key]['speed'] = $val->speed;
                        $data[$key]['time'] = date('Y-m-d h:i A', strtotime($val->serverTime . ' -4 hours'));
                        // $data[$key]['position']  = $val;
                    }
            }
        }
        // dd($data);
        return $data;
    }

    public function allMaintenance(Request $request, $id)
    {
        if ($request->ajax()) {
            $maintenances = Maintenance::where('forklift_id', $id)->with('forklift', 'forklift.device')->orderBy('created_at', 'DESC')->get();
            return DataTables::of($maintenances)->make(true);
        }
        $total = Maintenance::where('forklift_id', $id)->with('forklift', 'forklift.device')->orderBy('created_at', 'DESC')->count();
        return view('admin.forklift_maintenance', compact('id', 'total'));
    }
}
