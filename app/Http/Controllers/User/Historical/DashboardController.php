<?php

namespace App\Http\Controllers\User\Historical;

use App\Http\Controllers\Controller;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\ForkliftUsage;
use App\Models\InspectionGroup;
use App\Models\InspectionQuestion;
use App\Models\OperatorUsage;
use App\Models\Warehouse;
use App\Models\WarehouseUsage;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Yajra\DataTables\DataTables;

class DashboardController extends Controller
{
    public function performanceForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->with('forklift.daily_checklist', 'events')
            ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names 
                                FROM forklifts 
                                LEFT JOIN users ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
                                GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->leftJoin(DB::raw('(SELECT forklift_usages.forklift_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM forklift_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY forklift_usages.forklift_id) as warehouse_names'), 'forklift_usages.forklift_id', '=', 'warehouse_names.forklift_id')
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'forklift_id' => $forklift_id,
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'corrective_maintenance_count' => 0,
                    'preventive_maintenance_count' => 0,
                    'general_maintenance_count' => 0,
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $forklift = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($forklift);
            return view('user.historical.dashboard.performance.forklift', compact('forklift', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $forklift = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(forklift_usages.working_hours) as working_hours,
                SUM(forklift_usages.displacement_hours) as displacement_hours,
                SUM(forklift_usages.potential_utilization) as potential_utilization,
                SUM(forklift_usages.inspection_count) as inspection_count,
                SUM(forklift_usages.impact_count) as impact_count,
                SUM(forklift_usages.idling_count) as idling_count,
                SUM(forklift_usages.overspeed_count) as overspeed_count,
                SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                SUM(forklift_usages.productivity) as productivity,
                SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));

            return view('user.historical.dashboard.warehouse.performance.forklift', compact('forklift', 'from', 'to'));
        } else {
            $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
        }
        // dd($forklift);
        return view('user.historical.dashboard.performance.forklift', compact('forklift', 'from', 'to'));
    }

    public function performanceOperator(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $query = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
            ->with('events')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(operator_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(DB::raw('(SELECT operator_usages.operator_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM operator_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY operator_usages.operator_id) as warehouse_names'), 'operator_usages.operator_id', '=', 'warehouse_names.operator_id');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'corrective_maintenance_count' => 0,
                    'preventive_maintenance_count' => 0,
                    'general_maintenance_count' => 0,
                    'forklift_ids' => json_encode([$forklift_id]),
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $operator = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($operator);
            return view('user.historical.dashboard.performance.operator', compact('operator', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $operator = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(operator_usages.working_hours) as working_hours,
                SUM(operator_usages.displacement_hours) as displacement_hours,
                SUM(operator_usages.potential_utilization) as potential_utilization,
                SUM(operator_usages.inspection_count) as inspection_count,
                SUM(operator_usages.impact_count) as impact_count,
                SUM(operator_usages.idling_count) as idling_count,
                SUM(operator_usages.overspeed_count) as overspeed_count,
                SUM(operator_usages.harsh_braking_count) as harsh_braking_count,
                SUM(operator_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(operator_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(operator_usages.geofence_exit_count) as geofence_exit_count,
                SUM(operator_usages.ignition_contact_count) as ignition_contact_count,
                SUM(operator_usages.productivity) as productivity
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.performance.operator', compact('operator', 'from', 'to'));
        } else {
            $operator = $query->select('operator_usages.*', 'users.name', 'warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.performance.operator', compact('operator', 'from', 'to'));
    }

    public function performanceWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $query = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse')
            ->with('events')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('warehouses', 'warehouse_usages.warehouse_id', '=', 'warehouses.id');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'forklift_ids' => json_encode([$forklift_id]),
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $warehouse = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($warehouse);
            return view('user.historical.dashboard.performance.warehouse', compact('warehouse', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $warehouse = $query->selectRaw('
            warehouses.name as warehouse_name,
            SUM(warehouse_usages.working_hours) as working_hours,
            SUM(warehouse_usages.displacement_hours) as displacement_hours,
            SUM(warehouse_usages.potential_utilization) as potential_utilization,
            SUM(warehouse_usages.inspection_count) as inspection_count,
            SUM(warehouse_usages.impact_count) as impact_count,
            SUM(warehouse_usages.idling_count) as idling_count,
            SUM(warehouse_usages.overspeed_count) as overspeed_count,
            SUM(warehouse_usages.harsh_braking_count) as harsh_braking_count,
            SUM(warehouse_usages.harsh_cornering_count) as harsh_cornering_count,
            SUM(warehouse_usages.excessive_acceleration_count) as excessive_acceleration_count,
            SUM(warehouse_usages.geofence_exit_count) as geofence_exit_count,
            SUM(warehouse_usages.ignition_contact_count) as ignition_contact_count,
            SUM(warehouse_usages.productivity) as productivity
        ')
                ->groupBy('warehouses.name')
                ->paginate($request->input('perPage', 10));
            // dd($warehouse);
            return view('user.historical.dashboard.warehouse.performance.warehouse', compact('warehouse', 'from', 'to'));
        } else {
            $warehouse = $query->with('warehouse')
                ->paginate($request->input('perPage', 10));
        }
        // dd($warehouse);
        return view('user.historical.dashboard.performance.warehouse', compact('warehouse', 'from', 'to'));
    }

    public function productivityForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->with('events')
            ->whereIn('forklift_usages.forklift_id', $forklift_ids)
            ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names 
                                FROM forklifts 
                                LEFT JOIN users ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
                                GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->leftJoin(DB::raw('(SELECT forklift_usages.forklift_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM forklift_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY forklift_usages.forklift_id) as warehouse_names'), 'forklift_usages.forklift_id', '=', 'warehouse_names.forklift_id')
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'forklift_id' => $forklift_id,
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'corrective_maintenance_count' => 0,
                    'preventive_maintenance_count' => 0,
                    'general_maintenance_count' => 0,
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $forklift = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($forklift);
            return view('user.historical.dashboard.productivity.forklift', compact('forklift', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $forklift = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(forklift_usages.working_hours) as working_hours,
                SUM(forklift_usages.displacement_hours) as displacement_hours,
                SUM(forklift_usages.potential_utilization) as potential_utilization,
                SUM(forklift_usages.inspection_count) as inspection_count,
                SUM(forklift_usages.impact_count) as impact_count,
                SUM(forklift_usages.idling_count) as idling_count,
                SUM(forklift_usages.overspeed_count) as overspeed_count,
                SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                SUM(forklift_usages.productivity) as productivity,
                SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.productivity.forklift', compact('forklift', 'from', 'to'));
        } else {
            $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.productivity.forklift', compact('forklift', 'from', 'to'));
    }

    public function productivityOperator(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $query = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
            ->with('events')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(operator_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(DB::raw('(SELECT operator_usages.operator_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM operator_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY operator_usages.operator_id) as warehouse_names'), 'operator_usages.operator_id', '=', 'warehouse_names.operator_id');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'forklift_ids' => json_encode([$forklift_id]),
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $operator = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            return view('user.historical.dashboard.productivity.operator', compact('operator', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $operator = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(operator_usages.working_hours) as working_hours,
                SUM(operator_usages.displacement_hours) as displacement_hours,
                SUM(operator_usages.potential_utilization) as potential_utilization,
                SUM(operator_usages.inspection_count) as inspection_count,
                SUM(operator_usages.impact_count) as impact_count,
                SUM(operator_usages.idling_count) as idling_count,
                SUM(operator_usages.overspeed_count) as overspeed_count,
                SUM(operator_usages.harsh_braking_count) as harsh_braking_count,
                SUM(operator_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(operator_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(operator_usages.geofence_exit_count) as geofence_exit_count,
                SUM(operator_usages.ignition_contact_count) as ignition_contact_count,
                SUM(operator_usages.productivity) as productivity
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.productivity.operator', compact('operator', 'from', 'to'));
        } else {
            $operator = $query->select('operator_usages.*', 'users.name', 'warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.productivity.operator', compact('operator', 'from', 'to'));
    }

    public function productivityWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $query = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse')
            ->with('events')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('warehouses', 'warehouse_usages.warehouse_id', '=', 'warehouses.id');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'forklift_ids' => json_encode([$forklift_id]),
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $warehouse = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($warehouse);
            return view('user.historical.dashboard.productivity.warehouse', compact('warehouse', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $warehouse = $query->selectRaw('
                warehouses.name as warehouse_name,
                SUM(warehouse_usages.working_hours) as working_hours,
                SUM(warehouse_usages.displacement_hours) as displacement_hours,
                SUM(warehouse_usages.potential_utilization) as potential_utilization,
                SUM(warehouse_usages.inspection_count) as inspection_count,
                SUM(warehouse_usages.impact_count) as impact_count,
                SUM(warehouse_usages.idling_count) as idling_count,
                SUM(warehouse_usages.overspeed_count) as overspeed_count,
                SUM(warehouse_usages.harsh_braking_count) as harsh_braking_count,
                SUM(warehouse_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(warehouse_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(warehouse_usages.geofence_exit_count) as geofence_exit_count,
                SUM(warehouse_usages.ignition_contact_count) as ignition_contact_count,
                SUM(warehouse_usages.productivity) as productivity
            ')
                ->groupBy('warehouses.name')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.productivity.warehouse', compact('warehouse', 'from', 'to'));
        } else {
            $warehouse = $query->with('warehouse')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.productivity.warehouse', compact('warehouse', 'from', 'to'));
    }


    public function maintenanceForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->with('events')
            ->whereIn('forklift_usages.forklift_id', $forklift_ids)
            ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names 
                                FROM forklifts 
                                LEFT JOIN users ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
                                GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->leftJoin(DB::raw('(SELECT forklift_usages.forklift_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM forklift_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY forklift_usages.forklift_id) as warehouse_names'), 'forklift_usages.forklift_id', '=', 'warehouse_names.forklift_id')
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'forklift_id' => $forklift_id,
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'corrective_maintenance_count' => 0,
                    'preventive_maintenance_count' => 0,
                    'general_maintenance_count' => 0,
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $forklift = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($forklift);
            return view('user.historical.dashboard.maintenance.forklift', compact('forklift', 'from', 'to'));
        }
        if ($request->by_warehouse) {
            $forklift = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(forklift_usages.working_hours) as working_hours,
                SUM(forklift_usages.displacement_hours) as displacement_hours,
                SUM(forklift_usages.potential_utilization) as potential_utilization,
                SUM(forklift_usages.inspection_count) as inspection_count,
                SUM(forklift_usages.impact_count) as impact_count,
                SUM(forklift_usages.idling_count) as idling_count,
                SUM(forklift_usages.overspeed_count) as overspeed_count,
                SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                SUM(forklift_usages.productivity) as productivity,
                SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.maintenance.forklift', compact('forklift', 'from', 'to'));
        } else {
            $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.maintenance.forklift', compact('forklift', 'from', 'to'));
    }

    public function maintenanceWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])
            ->with('events', 'warehouse')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->paginate($request->input('perPage', 10));
        // dd($warehouse);

        if ($warehouse->isEmpty()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'forklift_ids' => json_encode([$forklift_id]),
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $warehouse = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($warehouse);
            return view('user.historical.dashboard.maintenance.warehouse', compact('warehouse', 'from', 'to'));
        }

        return view('user.historical.dashboard.maintenance.warehouse', compact('warehouse', 'from', 'to'));
    }

    public function scoringForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->with('forklift.daily_checklist', 'events')
            ->whereIn('forklift_usages.forklift_id', $forklift_ids)
            ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
            ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names 
                                FROM forklifts 
                                LEFT JOIN users ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
                                GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
            ->leftJoin(DB::raw('(SELECT forklift_usages.forklift_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM forklift_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY forklift_usages.forklift_id) as warehouse_names'), 'forklift_usages.forklift_id', '=', 'warehouse_names.forklift_id')
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'forklift_id' => $forklift_id,
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'corrective_maintenance_count' => 0,
                    'preventive_maintenance_count' => 0,
                    'general_maintenance_count' => 0,
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $forklift = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($forklift);
            return view('user.historical.dashboard.scoring.forklift', compact('forklift', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $forklift = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(forklift_usages.working_hours) as working_hours,
                SUM(forklift_usages.displacement_hours) as displacement_hours,
                SUM(forklift_usages.potential_utilization) as potential_utilization,
                SUM(forklift_usages.inspection_count) as inspection_count,
                SUM(forklift_usages.impact_count) as impact_count,
                SUM(forklift_usages.idling_count) as idling_count,
                SUM(forklift_usages.overspeed_count) as overspeed_count,
                SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                SUM(forklift_usages.productivity) as productivity,
                SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.scoring.forklift', compact('forklift', 'from', 'to'));
        } else {
            $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.scoring.forklift', compact('forklift', 'from', 'to'));
    }


    public function scoringOperator(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $query = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
            ->with('events')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(operator_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(DB::raw('(SELECT operator_usages.operator_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM operator_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY operator_usages.operator_id) as warehouse_names'), 'operator_usages.operator_id', '=', 'warehouse_names.operator_id');

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'forklift_ids' => json_encode([$forklift_id]),
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $operator = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($operator);
            return view('user.historical.dashboard.scoring.operator', compact('operator', 'from', 'to'));
        }
        if ($request->by_warehouse) {
            $operator = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(operator_usages.working_hours) as working_hours,
                SUM(operator_usages.displacement_hours) as displacement_hours,
                SUM(operator_usages.potential_utilization) as potential_utilization,
                SUM(operator_usages.inspection_count) as inspection_count,
                SUM(operator_usages.impact_count) as impact_count,
                SUM(operator_usages.idling_count) as idling_count,
                SUM(operator_usages.overspeed_count) as overspeed_count,
                SUM(operator_usages.harsh_braking_count) as harsh_braking_count,
                SUM(operator_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(operator_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(operator_usages.geofence_exit_count) as geofence_exit_count,
                SUM(operator_usages.ignition_contact_count) as ignition_contact_count,
                SUM(operator_usages.productivity) as productivity
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.scoring.operator', compact('operator', 'from', 'to'));
        } else {
            $operator = $query->select('operator_usages.*', 'users.name', 'warehouse_names.warehouse_names')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.scoring.operator', compact('operator', 'from', 'to'));
    }

    public function scoringWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse', 'events')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->paginate($request->input('perPage', 10));
        // dd($warehouse);
        if ($warehouse->isEmpty()) {
            $defaultData = [];
            foreach ($forklift_ids as $forklift_id) {
                $defaultData[] = [
                    'operator_names' => '',
                    'warehouse_names' => '',
                    'working_hours' => 0,
                    'displacement_hours' => 0,
                    'potential_utilization' => 0,
                    'inspection_count' => 0,
                    'impact_count' => 0,
                    'idling_count' => 0,
                    'overspeed_count' => 0,
                    'harsh_braking_count' => 0,
                    'harsh_cornering_count' => 0,
                    'excessive_acceleration_count' => 0,
                    'geofence_exit_count' => 0,
                    'ignition_contact_count' => 0,
                    'productivity' => 0,
                    'forklift_ids' => json_encode([$forklift_id]),
                ];
            }

            $collection = collect($defaultData);

            $page = $request->input('page', 1);

            $perPage = $request->input('perPage', 10);

            $paginatedData = $collection->forPage($page, $perPage);

            $warehouse = new LengthAwarePaginator(
                $paginatedData,
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            // dd($warehouse);
            return view('user.historical.dashboard.scoring.warehouse', compact('warehouse', 'from', 'to'));
        }
        return view('user.historical.dashboard.scoring.warehouse', compact('warehouse', 'from', 'to'));
    }

    public function fuel(Request $request)
    {
        if ($request->ajax()) {
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)
                ->when($request->company_id && $request->company_id != 0, function ($query) use ($request) {
                    return $query->where('company_id', $request->company_id);
                })
                ->pluck('id');

            $inspections = ForkliftInspection::whereIn('forklift_id', $forklift_ids)
                ->where([
                    ['custom', 1],
                    ['forklift_type', 'fuel'],
                    ['rotuine', 1]
                ])
                ->when($request->from && $request->to, function ($query) use ($request) {
                    $from = Carbon::parse($request->from)->startOfDay();
                    $to = Carbon::parse($request->to)->endOfDay();
                    return $query->whereBetween('created_at', [$to, $from]);
                })
                ->with(['forklift.warehouse', 'operator', 'bad', 'group', 'subgroup'])
                ->orderByDesc('created_at')
                ->get();

            return DataTables::of($inspections)->make(true);
        }

        $groups = InspectionGroup::where('company_id', Auth::user()->company_id)
            ->with('subGroups')
            ->get();

        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)
            ->where('type', 'fuel')
            ->get();

        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        return view('user.historical.dashboard.geoliftcheck.fuel_inspections', compact('questions', 'groups', 'warehouses'));
    }

    public function electric(Request $request)
    {
        if ($request->ajax()) {
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)
                ->when($request->company_id && $request->company_id != 0, function ($query) use ($request) {
                    return $query->where('company_id', $request->company_id);
                })
                ->pluck('id');

            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)
                ->where([
                    ['custom', 1],
                    ['forklift_type', 'electric'],
                    ['rotuine', 1]
                ])
                ->when($request->from && $request->to, function ($query) use ($request) {
                    $from = Carbon::parse($request->from)->startOfDay();
                    $to = Carbon::parse($request->to)->endOfDay();
                    return $query->whereBetween('created_at', [$from, $to]);
                })
                ->with(['forklift.warehouse', 'operator', 'bad', 'group', 'subgroup'])
                ->orderByDesc('created_at')
                ->get();

            return DataTables::of($users)->make(true);
        }

        $groups = InspectionGroup::where('company_id', Auth::user()->company_id)
            ->with('subGroups')
            ->get();

        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)
            ->where('type', 'electric')
            ->get();

        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        return view('user.historical.dashboard.geoliftcheck.electric_inspections', compact('questions', 'groups', 'warehouses'));
    }
}
