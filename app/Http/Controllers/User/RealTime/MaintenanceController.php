<?php

namespace App\Http\Controllers\User\RealTime;

use App\Http\Controllers\Controller;
use App\Models\CompanyEmail;
use App\Models\Forklift;
use App\Models\Maintenance;
use App\Models\MaintenanceParameter;
use App\Models\User;
use App\Services\TcDeviceService;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
class MaintenanceController extends Controller
{
    protected $TcDeviceService;

    public function __construct(TcDeviceService $TcDeviceService)
    {
        $this->TcDeviceService = $TcDeviceService;
    }

    public function maintenancePerformed(Request $request)
    {
        if ($request->ajax()) {
            $forklifts = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            $data = Maintenance::whereIn('forklift_id', $forklifts)->where('status', 0)->with('forklift.company','forklift.warehouse', 'user')->orderBy('created_at', 'DESC')->get();
            $response = $this->TcDeviceService->positions();
            foreach ($data as &$value) {
                foreach ($response as $val) {
                    if ($value->forklift->device != null) {
                        if ($value->forklift->device->tc_device_id == $val->deviceId) {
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
        $pending = Maintenance::whereIn('forklift_id', $forklift_ids)->where('status', 0)->count();
        $performed = Maintenance::whereIn('forklift_id', $forklift_ids)->where('completed_at', '!=', null)->count();
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('parameter')->get();
        $technicians = User::where('type','Technician')->where('company_id',Auth::user()->company_id)->get();
        return view('user.real_time.dashboard.geoliftcare', compact('forklifts', 'pending', 'performed','technicians'));
    }

    public function historicalMaintenancePerformed(Request $request)
    {
        if ($request->ajax()) {
            $from = $request->input('from');
            $to = $request->input('to');
            
            $forklifts = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            $query = Maintenance::whereIn('forklift_id', $forklifts)->where('status', 1)->with('forklift')->orderBy('created_at', 'DESC');
            if ($from && $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            }
            $data = $query->get();
            $response = $this->TcDeviceService->positions();
            foreach ($data as &$value) {
                foreach ($response as $val) {
                    if ($value->forklift->device != null) {
                        if ($value->forklift->device->tc_device_id == $val->deviceId) {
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
        $pending = Maintenance::whereIn('forklift_id', $forklift_ids)->where('status', 1)->count();
        $performed = Maintenance::whereIn('forklift_id', $forklift_ids)->where('completed_at', '!=', null)->count();
        $forklifts = Forklift::where('company_id', Auth::user()->company_id)->with('parameter')->get();
        return view('user.historical.dashboard.geoliftcare', compact('forklifts', 'pending', 'performed'));
    }
    public function create(Request $request)
    {

        // dd($request->all());
        $parameter = MaintenanceParameter::where('forklift_id', $request->forklift_id)->first();
        if ($request->preventive != 2 && $parameter == null) {
            return redirect('/real/time/maintenance/performed')->with('error', 'No parammeter found for selected forklift');
        }

        $device = Forklift::where('id', $request->forklift_id)->with('device')->first();
        if ($device->device == null) {
            return redirect('/real/time/maintenance/performed')->with('error', 'No devce attached to the forklift. Kindly attach a device before adding maintenance.');
        } else {
            $device = $device->device->tc_device_id;
        }

        $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
        if (!isset($position[0])) {
            return redirect()->back()->with('error', 'No data found from the tracking device. Try again later');
        }
        if (isset($position[0]->attributes->io449)) {
            $engineHours = $position[0]->attributes->io449;
            $engineHours = floor($engineHours / 3600);
        } else {
            $engineHours = 0;
        }

        $data = new Maintenance();
        $data->forklift_id = $request->forklift_id;
        $data->technician = $request->technician;
        $data->preventive = $request->preventive;
        if ($request->preventive == 1) {
            $data->hours = $parameter->preventive_hours;
            $data->engine_hours = $engineHours;
            $data->status = 0;
        } elseif ($request->preventive == 0) {
            $data->hours = $parameter->general_hours;
            $data->engine_hours = $engineHours;
            $data->status = 0;
        } elseif ($request->preventive == 2) {
            $data->status = 1;
        }
        if(isset($request->end_date) && $request->end_date != null){
            $data->maintenance_at = date('Y-m-d H:i:s', strtotime($request->end_date));
            $data->end_date = date('Y-m-d', strtotime($request->end_date));
        }
        if(isset($request->start_date) && $request->start_date != null){
            $data->start_date = date('Y-m-d', strtotime($request->start_date));
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            if (in_array($extension, ['pdf', 'jpeg'])) {
                $filename = time() . '.' . $extension;
                $destinationPath = public_path('assets/media/storage');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);
                $data->image = asset('assets/media/storage/' . $filename);
            } else {
                return redirect()->back()->with('error', 'Invalid file type. Only PDF and JPG are allowed.');
            }
        }

        $data->type = "Time";
        $data->description = $request->description;
        $data->days = $request->duration;

        if ($data->save()) {
            return redirect('/real/time/maintenance/performed')->with('success', 'Maintenance added successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function update(Request $request)
    {
        $parameter = MaintenanceParameter::where('forklift_id', $request->forklift_id)->first();
        if ($request->preventive != 2 && $parameter == null) {
            return redirect('/real/time/maintenance/performed')->with('error', 'No parammeter found for selected forklift');
        }

        $device = Forklift::where('id', $request->forklift_id)->with('device')->first();
        if ($device->device == null) {
            return redirect('/real/time/maintenance/performed')->with('error', 'No devce attached to the forklift. Kindly attach a device before adding maintenance.');
        } else {
            $device = $device->device->tc_device_id;
        }

        $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
        $engineHours = isset($position[0]->attributes->io449) ? round($position[0]->attributes->io449 / 3600) : 0;
        $engineHours = floor($engineHours / 3600);

        $data = Maintenance::find($request->maintenance_id);
        $data->forklift_id = $request->forklift_id;
        $data->technician = $request->technician;
        $data->preventive = $request->preventive;
        if ($request->preventive == 1) {
            $data->hours = $parameter->preventive_hours;
            $data->engine_hours = $engineHours;
        } elseif ($request->preventive == 0) {
            $data->hours = $parameter->general_hours;
            $data->engine_hours = $engineHours;
        }
        $data->maintenance_at = date('Y-m-d H:i:s', strtotime($request->end_date));
        $data->end_date = date('Y-m-d', strtotime($request->end_date));
        $data->start_date = date('Y-m-d', strtotime($request->start_date));
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            if (in_array($extension, ['pdf', 'jpeg'])) {
                $filename = time() . '.' . $extension;
                $destinationPath = public_path('assets/media/storage');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);
                $data->image = asset('assets/media/storage/' . $filename);
            } else {
                return redirect()->back()->with('error', 'Invalid file type. Only PDF and JPG are allowed.');
            }
        }
        $data->type = "Time";
        $data->description = $request->description;
        $data->days = $request->duration;
        // $data->status = 0;
        if ($data->save()) {
            return redirect()->back()->with('success', 'Maintenance updated successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');

    }

    public function get($id)
    {
        $data['maintenance'] = Maintenance::find($id);
        $data['previous'] = Maintenance::where('forklift_id', $data['maintenance']->forklift_id)->where('status', 1)->orderBy('created_at', 'DESC')->first();
        return $data;
    }

    public function updateStatus(Request $request)
    {
        $data = Maintenance::find($request->maintenance_id);
        $data->status = $request->status;
        $data->completed_at = Carbon::now()->subHours(4);



        if (isset($request->start_date)) {
            $data->start_date = date('Y-m-d', strtotime($request->start_date));
        }
        if (isset($request->end_date)) {
            $data->end_date = date('Y-m-d', strtotime($request->end_date));
        }
        if (isset($request->start_time)) {
            $data->start_time = $request->start_time;
        }
        if (isset($request->end_time)) {
            $data->end_time = $request->end_time;
        }
        if (isset($request->effective_work_hour)) {
            $data->effective_work_hour = $request->effective_work_hour;
        }
        if (isset($request->operational_equipment)) {
            $data->operational_eq = $request->operational_equipment;
        }
        if (isset($request->maintenance_company)) {
            $data->maintenance_company = $request->maintenance_company;
        }
        if (isset($request->performed_repair)) {
            $data->performed_repair = $request->performed_repair;
        }
        if (isset($request->spare_part)) {
            $data->spare_part = $request->spare_part;
        }
        if (isset($request->required_repair)) {
            $data->required_repair = $request->required_repair;
        }
        if (isset($request->last_required_repair)) {
            $data->last_required_repair = $request->last_required_repair;
        }
        if (isset($request->observation)) {
            $data->observation = $request->observation;
        }
        if ($request->image) {

            $image = time() . '' . rand(10, 10000) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->image->move(public_path('assets/media/storage'), $image);
            $data->image = 'assets/media/storage/' . $image;
        }

        $data->feedback = $request->description;
        if ($data->save()) {
            $parameter = MaintenanceParameter::where('forklift_id', $data->forklift_id)->first();

            $device = Forklift::where('id', $data->forklift_id)->with('device')->first();
            if ($device->device == null) {
                return redirect('/real/time/maintenance/performed')->with('success', 'Maintenance completed successfully but no device is attached to the forklift. New maintenance cannot be created');
            } else {
                $device = $device->device->tc_device_id;
            }

            $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
            if (isset($position[0]->attributes->io449)) {
                $engineHours = $position[0]->attributes->io449;
                $engineHours = floor($engineHours / 3600);
            } else {
                $engineHours = 0;
            }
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

    public function delete($id)
    {
        $data = Maintenance::find($id);
        if ($data != null) {
            if ($data->delete()) {
                return redirect()->back()->with('success', 'Maintenance deleted successfully.');
            }
            return redirect()->back()->with('error', 'Something went wrong.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function print_qr(Request $request)
    {
        $ids = explode(',', $request->ids);
        $forklifts = Forklift::whereIn('id', $ids)->get();

        foreach ($forklifts as $forklift) {
            $qrCode = QrCode::size(150)->generate($forklift->reg_no);
            $forklift->qr_code = 'data:image/png;base64,' . base64_encode($qrCode);
        }

        $pdf = PDF::loadView('user.printqr', compact('forklifts'));

        return $pdf->stream('QrCode.pdf');
    }
}
