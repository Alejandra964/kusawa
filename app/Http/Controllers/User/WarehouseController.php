<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GeofenceService;
use App\Models\Warehouse;
use App\Models\Forklift;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class WarehouseController extends Controller
{
    protected $Forklift;
    protected $GeofenceService;
    public function __construct(GeofenceService $GeofenceService, Forklift $Forklift)
    {
        $this->GeofenceService = $GeofenceService;
        $this->Forklift = $Forklift;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Warehouse::where('company_id', Auth::user()->company_id)->with('Company')->get();
            return DataTables::of($data)->addIndexColumn()->make(true);
        }
        $totalWarehouses = Warehouse::where('company_id', Auth::user()->company_id)->count();
        return view('user/warehouses', compact('totalWarehouses'));
    }

    public function create(Request $request)
    {
        $geofence = $this->GeofenceService->createGeofence($request);
        $warehouse = new Warehouse();
        $warehouse->name = $request->name;
        $warehouse->city = $request->city;
        $warehouse->address = $request->address;
        $warehouse->geofence = $geofence->area;
        $warehouse->company_id = Auth::user()->company_id;
        $warehouse->geofence_id = $geofence->id;
        if ($warehouse->save()) {
            return redirect()->back()->with('success', 'Warehouse created successfully');
        }
        return redirect()->back()->with('error', 'Something went wrong');
    }

    public function update(Request $request)
    {
        $geofence = $this->GeofenceService->updateGeofence($request);
        $warehouse = Warehouse::find($request->warehouse_id);
        $warehouse->name = $request->name;
        $warehouse->city = $request->city;
        $warehouse->address = $request->address;
        $warehouse->geofence = $geofence->area;
        $warehouse->company_id =Auth::user()->company_id;
        $warehouse->geofence_id = $geofence->id;
        if ($warehouse->save()) {
            Forklift::where('warehouse_id' ,$request->warehouse_id)->update(["company_id" => Auth::user()->company_id]);
            return redirect()->back()->with('success', 'Warehouse updated successfully');
        }
        return redirect()->back()->with('error', 'Something went wrong');
    }

    public function delete($id)
    {
        $warehouse = Warehouse::find($id);
        $this->GeofenceService->deleteGeofence($warehouse->geofence_id);
        if ($warehouse->delete()) {
            Forklift::where('warehouse_id' ,$id)->update(["warehouse_id" => null]);
            return redirect()->back()->with('success', 'Warehouse deleted successfully');
        }
        return redirect()->back()->with('error', 'Something went wrong');
    }

    public function get($id)
    {
        $warehouse =  Warehouse::find($id);

        $arr1 = str_split($warehouse['geofence']);
        $type = true;
        $long = false;
        $lat = false;
        $rad = false;
        $round_bracket = 0;
        $latlng = "";
        $latlngArrayIndex = 0;
        $response['type'] = "";
        $response['radius'] = "";
        $response['latitude'] = "";
        $response['longitude'] = "";
        $response['latLongs'] = [];

        foreach ($arr1 as $key => $value) {

            if ($arr1[0] == 'P') {
                if ($value >= 'A' && $value <= 'Z') {
                    $response['type'] = $response['type'] . $value;
                } else {
                    if ($value != '(' && $value != ')') {

                        if ($lat == true && $round_bracket == 2) {

                            if ($value == ' ' && $arr1[$key - 1] != ',') {
                                $lat = false;
                                $long = true;
                                $response['latitude'] = $latlng;
                                $response['latLongs'][$latlngArrayIndex][0] = $latlng;
                                $response['latLongs'][$latlngArrayIndex][0] = (float)$response['latLongs'][$latlngArrayIndex][0];
                                $latlng = '';
                            } else {
                                $latlng = $latlng . $value;
                            }
                        } elseif ($long == true && $round_bracket == 2) {

                            if ($value == ',') {
                                $lat = true;
                                $long = false;
                                $response['longitude'] = $latlng;
                                $response['latLongs'][$latlngArrayIndex][1] = $latlng;
                                $response['latLongs'][$latlngArrayIndex][1] = (float)$response['latLongs'][$latlngArrayIndex][1];
                                $latlng = '';
                                $latlngArrayIndex++;
                            } else {
                                $latlng = $latlng . $value;
                            }
                        }
                    } else if ($value == '(' ||  $value == ')') {
                        $round_bracket++;
                        if ($value == ')') {
                            $response['longitude'] = $latlng;
                            $response['latLongs'][$latlngArrayIndex][1] = $latlng;
                            $response['latLongs'][$latlngArrayIndex][1] = (float)$response['latLongs'][$latlngArrayIndex][1];
                        }
                        if ($round_bracket == 2) {
                            $lat = true;
                        }
                    }
                }
            }
        }

        $response['radius'] = (float)$response['radius'];
        $response['longitude'] = (float)$response['longitude'];
        $response['latitude'] = (float)$response['latitude'];
        $response['name'] = $warehouse['name'];
        $response['geofence'] = $warehouse['geofence'];
        $response['company_id'] = $warehouse['company_id'];
        $response['id'] = $warehouse['id'];
        $response['geofence_id'] = $warehouse['geofence_id'];
        $response['address'] = $warehouse['address'];
        $response['city'] = $warehouse['city'];
        unset($response['latLongs'][ count($response['latLongs']) -1 ]);
        return $response;
    }
        
    public function compayWarehouses($id)
    {
        $warehouse = Warehouse::where('company_id', $id)->get();
        return $warehouse;
    }
}
