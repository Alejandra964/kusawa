<?php

namespace App\Http\Controllers\User\Historical;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\ForkliftUsage;
use App\Models\InspectionGroup;
use App\Models\InspectionQuestion;
use App\Models\OperatorUsage;
use App\Models\Parameter;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseUsage;
use App\Models\Weight;
use App\Services\TcDeviceService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Yajra\DataTables\DataTables;

class DashboardController extends Controller
{
    public function performanceForklift(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

        // $service = new TcDeviceService();
        // $positions  =  $service->devicePositions('deviceId=39','2025-07-20T00:00:00Z','2025-07-31T00:00:00Z');   

        // $positions = DB::connection('server_db')->table('tc_positions')
        //     ->where('deviceId', 39)
        //     ->whereBetween('serverTime', ['2025-07-01 00:00:00', '2025-07-31 00:00:00'])
        //     ->get();

        // foreach ($positions as $key => $value) {
        //     // dd($value);
        //     print_r(json_decode($value->attributes)->io449 ?? "n/a");
        //     print_r(PHP_EOL);
        // }
        // die();
        

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();
        // dd($from,$to,$forklift_ids);

        $warehouseIds = Warehouse::where('company_id', Auth::user()->company_id)
            ->pluck('id')
            ->toArray();


        $query = ForkliftUsage::query()
            ->selectRaw('
                    forklift_usages.forklift_id,
                    SUM(forklift_usages.working_hours) as working_hours,
                    SUM(forklift_usages.displacement_hours) as displacement_hours,
                    AVG(forklift_usages.potential_utilization) as potential_utilization,
                    SUM(forklift_usages.inspection_count) as inspection_count,
                    SUM(forklift_usages.impact_count) as impact_count,
                    SUM(forklift_usages.idling_count) as idling_count,
                    SUM(forklift_usages.overspeed_count) as overspeed_count,
                    SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                    SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                    SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                    SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                    SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                    AVG(forklift_usages.productivity) as productivity,
                    SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                    SUM(forklift_usages.traveling_hours) as traveling_hours,
                    SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                    SUM(forklift_usages.general_maintenance_count) as general_maintenance_count,
                    AVG(forklift_usages.working_productivity) as working_productivity,
                    AVG(forklift_usages.driving_productivity) as driving_productivity,
                    AVG(forklift_usages.operating_hours) as operating_hours,
                    operator_names.operator_names,
                    warehouse_names.warehouse_names
                ')
            ->whereBetween('forklift_usages.usage_date', [$from, $to])
            ->whereIn('forklift_usages.forklift_id', $forklift_ids)
            ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
            ->leftJoin(
                DB::raw('(SELECT forklifts.id, 
                        GROUP_CONCAT(DISTINCT users.name) as operator_names 
                   FROM forklifts 
                   LEFT JOIN users 
                       ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
                   GROUP BY forklifts.id) as operator_names'),
                'forklifts.id',
                '=',
                'operator_names.id'
            )
            ->leftJoin(
                DB::raw('(SELECT forklift_usages.forklift_id, 
                        GROUP_CONCAT(DISTINCT warehouses.name) as warehouse_names 
                   FROM forklift_usages 
                   JOIN warehouses 
                       ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                        WHERE warehouses.id IN (' . implode(',', $warehouseIds) . ')
                   GROUP BY forklift_usages.forklift_id) as warehouse_names'),
                'forklift_usages.forklift_id',
                '=',
                'warehouse_names.forklift_id'
            )
            ->groupBy('forklift_usages.forklift_id')
            ->with([
                'forklift.device',
                'forklift.company',
                'forklift.daily_checklist',
            ]);
        // ->get();

        // dd($query->pluck('forklift_id'));
        // $forklifts = Forklift::with(['device', 'company', 'make', 'model'])
        //     ->whereIn('id', $query->pluck('forklift_id'))
        //     ->get()
        //     ->keyBy('id');
        // $query->transform(function ($item) use ($forklifts) {
        //     $item->forklift = $forklifts[$item->forklift_id] ?? null;
        //     return $item;
        // });
        // // dd($query);
        // dd($query->get());
        if (!$query->exists()) {
            $defaultData = [];
            // foreach ($forklift_ids as $forklift_id) {
            //     $defaultData[] = [
            //         'forklift_id' => $forklift_id,
            //         'operator_names' => '',
            //         'warehouse_names' => '',
            //         'working_hours' => 0,
            //         'displacement_hours' => 0,
            //         'potential_utilization' => 0,
            //         'inspection_count' => 0,
            //         'impact_count' => 0,
            //         'idling_count' => 0,
            //         'overspeed_count' => 0,
            //         'harsh_braking_count' => 0,
            //         'harsh_cornering_count' => 0,
            //         'excessive_acceleration_count' => 0,
            //         'geofence_exit_count' => 0,
            //         'ignition_contact_count' => 0,
            //         'productivity' => 0,
            //         'corrective_maintenance_count' => 0,
            //         'preventive_maintenance_count' => 0,
            //         'general_maintenance_count' => 0,
            //     ];
            // }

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
            // dd($forklift[0]);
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
                ->whereNotNull('warehouse_names')
                ->paginate($request->input('perPage', 10));

            // dd($forklift);
            // dd($forklift);
            return view('user.historical.dashboard.warehouse.performance.forklift', compact('forklift', 'from', 'to'));
        } else {
            // dd($query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')->get()->toArray());
            $forklift = $query
                ->paginate($request->input('perPage', 10));
        }
        // dd($forklift[0]->toArray());
        return view('user.historical.dashboard.performance.forklift', compact('forklift', 'from', 'to'));
    }

    public function performanceOperator(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() :  Carbon::yesterday()->toDateString();
        $operator_ids = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->pluck('id')->toArray();

        // dd( Auth::user()->company_id);
        // $query = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
        //     // ->with('events')
        //     ->whereIn('operator_usages.operator_id', $operator_ids)
        //     ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
        //     ->leftJoin(
        //         DB::raw('(SELECT operator_usages.operator_id, 
        //                 GROUP_CONCAT(DISTINCT warehouses.name ORDER BY warehouses.name) as warehouse_names 
        //                FROM operator_usages 
        //                LEFT JOIN warehouses 
        //                    ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
        //                GROUP BY operator_usages.operator_id) as warehouse_names'),
        //         'operator_usages.operator_id',
        //         '=',
        //         'warehouse_names.operator_id'
        //     );

        $query = OperatorUsage::query()
            ->selectRaw('
                    operator_usages.operator_id,
                    SUM(operator_usages.working_hours) as working_hours,
                    SUM(operator_usages.displacement_hours) as displacement_hours,
                    AVG(operator_usages.potential_utilization) as potential_utilization,
                    SUM(operator_usages.inspection_count) as inspection_count,
                    SUM(operator_usages.impact_count) as impact_count,
                    SUM(operator_usages.idling_count) as idling_count,
                    SUM(operator_usages.overspeed_count) as overspeed_count,
                    SUM(operator_usages.harsh_braking_count) as harsh_braking_count,
                    SUM(operator_usages.harsh_cornering_count) as harsh_cornering_count,
                    SUM(operator_usages.excessive_acceleration_count) as excessive_acceleration_count,
                    SUM(operator_usages.geofence_exit_count) as geofence_exit_count,
                    SUM(operator_usages.ignition_contact_count) as ignition_contact_count,
                    AVG(operator_usages.productivity) as productivity,
                    AVG(operator_usages.working_productivity) as working_productivity,
                    AVG(operator_usages.driving_productivity) as driving_productivity,
                    AVG(operator_usages.operating_hours) as operating_hours,
                    users.name as operator_name,
                    warehouse_names.warehouse_names
                ')
            ->whereBetween('operator_usages.usage_date', [$from, $to])
            ->whereIn('operator_usages.operator_id', $operator_ids)
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(
                DB::raw('(SELECT operator_usages.operator_id, 
                  GROUP_CONCAT(DISTINCT warehouses.name ORDER BY warehouses.name) as warehouse_names 
                  FROM operator_usages 
                  LEFT JOIN warehouses 
                      ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                  GROUP BY operator_usages.operator_id) as warehouse_names'),
                'operator_usages.operator_id',
                '=',
                'warehouse_names.operator_id'
            )
            ->with([
                'user',
            ])
            ->groupBy('operator_usages.operator_id');

        if (!$query->exists()) {
            $defaultData = [];
            // foreach ($operator_ids as $forklift_id) {
            //     $defaultData[] = [
            //         'operator_names' => '',
            //         'warehouse_names' => '',
            //         'working_hours' => 0,
            //         'displacement_hours' => 0,
            //         'potential_utilization' => 0,
            //         'inspection_count' => 0,
            //         'impact_count' => 0,
            //         'idling_count' => 0,
            //         'overspeed_count' => 0,
            //         'harsh_braking_count' => 0,
            //         'harsh_cornering_count' => 0,
            //         'excessive_acceleration_count' => 0,
            //         'geofence_exit_count' => 0,
            //         'ignition_contact_count' => 0,
            //         'productivity' => 0,
            //         'corrective_maintenance_count' => 0,
            //         'preventive_maintenance_count' => 0,
            //         'general_maintenance_count' => 0,
            //         'forklift_ids' => json_encode([$forklift_id]),
            //     ];
            // }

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
            return view('user.historical.dashboard.performance.operator', compact('operator', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $operator = $query
                ->groupBy('warehouse_names.warehouse_names')
                ->whereNotNull('warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.performance.operator', compact('operator', 'from', 'to'));
        } else {
            $operator = $query->paginate($request->input('perPage', 10));
        }
        // dd($operator);

        return view('user.historical.dashboard.performance.operator', compact('operator', 'from', 'to'));
    }

    public function performanceWarehouse(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();
        $warehouse_ids = Warehouse::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $query = WarehouseUsage::whereBetween('usage_date', [$from, $to])
            ->whereIn('warehouse_id', $warehouse_ids)
            ->select([
                'warehouse_id',
                DB::raw('SUM(working_hours) as working_hours'),
                DB::raw('SUM(displacement_hours) as displacement_hours'),
                DB::raw('AVG(potential_utilization) as potential_utilization'),
                DB::raw('SUM(inspection_count) as inspection_count'),
                DB::raw('SUM(impact_count) as impact_count'),
                DB::raw('SUM(idling_count) as idling_count'),
                DB::raw('SUM(overspeed_count) as overspeed_count'),
                DB::raw('SUM(harsh_braking_count) as harsh_braking_count'),
                DB::raw('SUM(harsh_cornering_count) as harsh_cornering_count'),
                DB::raw('SUM(excessive_acceleration_count) as excessive_acceleration_count'),
                DB::raw('SUM(geofence_exit_count) as geofence_exit_count'),
                DB::raw('SUM(ignition_contact_count) as ignition_contact_count')
            ])
            ->groupBy('warehouse_id')
            ->with([
                'warehouse' => function ($q) {
                    $q->select('id', 'name');
                }
            ]);

        if (!$query->exists()) {
            $defaultData = [];
            // foreach ($warehouse_ids as $id) {
            //     $defaultData[] = [
            //         'operator_names' => '',
            //         'warehouse_names' => '',
            //         'working_hours' => 0,
            //         'displacement_hours' => 0,
            //         'potential_utilization' => 0,
            //         'inspection_count' => 0,
            //         'impact_count' => 0,
            //         'idling_count' => 0,
            //         'overspeed_count' => 0,
            //         'harsh_braking_count' => 0,
            //         'harsh_cornering_count' => 0,
            //         'excessive_acceleration_count' => 0,
            //         'geofence_exit_count' => 0,
            //         'ignition_contact_count' => 0,
            //         'productivity' => 0,
            //         'working_productivity' => 0,
            //         'driving_productivity' => 0,
            //         'load_productivity' => 0,
            //         'warehouse_ids' => json_encode([$id]),
            //     ];
            // }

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
            AVG(warehouse_usages.potential_utilization) as potential_utilization,
            SUM(warehouse_usages.inspection_count) as inspection_count,
            SUM(warehouse_usages.impact_count) as impact_count,
            SUM(warehouse_usages.idling_count) as idling_count,
            SUM(warehouse_usages.overspeed_count) as overspeed_count,
            SUM(warehouse_usages.harsh_braking_count) as harsh_braking_count,
            SUM(warehouse_usages.harsh_cornering_count) as harsh_cornering_count,
            SUM(warehouse_usages.excessive_acceleration_count) as excessive_acceleration_count,
            SUM(warehouse_usages.geofence_exit_count) as geofence_exit_count,
            SUM(warehouse_usages.ignition_contact_count) as ignition_contact_count,
            AVG(warehouse_usages.productivity) as productivity
            ')
                ->groupBy('warehouses.name')
                ->paginate($request->input('perPage', 10));
            // dd($warehouse);
            return view('user.historical.dashboard.warehouse.performance.warehouse', compact('warehouse', 'from', 'to'));
        } else {
            $warehouse = $query
                ->paginate($request->input('perPage', 10));
        }
        // dd("HI");
        // dd($warehouse);
        return view('user.historical.dashboard.performance.warehouse', compact('warehouse', 'from', 'to'));
    }

    public function productivityForklift(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->whereIn('forklift_usages.forklift_id', $forklift_ids)
            ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
            ->leftJoin(
                DB::raw('(
                    SELECT 
                        forklift_usages.forklift_id, 
                        GROUP_CONCAT(DISTINCT users.name ORDER BY users.name) as operator_names 
                    FROM forklift_usages
                    LEFT JOIN users 
                        ON JSON_CONTAINS(forklift_usages.operator_ids, CAST(users.id AS JSON))
                    GROUP BY forklift_usages.forklift_id
                ) as operator_names'),
                'forklift_usages.forklift_id',
                '=',
                'operator_names.forklift_id'
            )
            ->leftJoin(
                DB::raw('(SELECT forklift_usages.forklift_id, 
                        GROUP_CONCAT(DISTINCT warehouses.name ORDER BY warehouses.name) as warehouse_names 
                       FROM forklift_usages 
                       LEFT JOIN warehouses 
                           ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                       GROUP BY forklift_usages.forklift_id) as warehouse_names'),
                'forklift_usages.forklift_id',
                '=',
                'warehouse_names.forklift_id'
            );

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
                    'working_productivity' => 0,
                    'driving_productivity' => 0,
                    'load_productivity' => 0,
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
            return view('user.historical.dashboard.productivity.forklift', compact('forklift', 'from', 'to'));
        }

        if ($request->by_warehouse) {
            $forklift = $query->selectRaw('
                warehouse_names.warehouse_names,
                SUM(forklift_usages.working_hours) as working_hours,
                SUM(forklift_usages.displacement_hours) as displacement_hours,
                AVG(forklift_usages.potential_utilization) as potential_utilization,
                SUM(forklift_usages.inspection_count) as inspection_count,
                SUM(forklift_usages.impact_count) as impact_count,
                SUM(forklift_usages.idling_count) as idling_count,
                SUM(forklift_usages.overspeed_count) as overspeed_count,
                SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                AVG(forklift_usages.productivity) as productivity,
                SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
            ')
                ->groupBy('warehouse_names.warehouse_names')
                ->whereNotNull('warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.productivity.forklift', compact('forklift', 'from', 'to'));
        } else {

            // $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
            //     ->paginate($request->input('perPage', 10));

            // dd($query->get()->toArray());
            $forklift = $query->selectRaw('
                forklift_usages.forklift_id,
                operator_names.operator_names,
                warehouse_names.warehouse_names,
                forklifts.reg_no,
                SUM(forklift_usages.working_hours) as working_hours,
                SUM(forklift_usages.displacement_hours) as displacement_hours,
                AVG(forklift_usages.potential_utilization) as potential_utilization,
                SUM(forklift_usages.inspection_count) as inspection_count,
                SUM(forklift_usages.impact_count) as impact_count,
                SUM(forklift_usages.idling_count) as idling_count,
                SUM(forklift_usages.overspeed_count) as overspeed_count,
                SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                AVG(forklift_usages.productivity) as productivity,
                SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
            ')
                ->groupBy('forklift_usages.forklift_id')
                ->paginate($request->input('perPage', 10));
        }

        // dd($forklift[0]);

        return view('user.historical.dashboard.productivity.forklift', compact('forklift', 'from', 'to'));
    }

    public function productivityOperator(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

        $operator_ids = User::where('company_id', Auth::user()->company_id)->where('type', 'Forklift Operator')->pluck('id')->toArray();
        // dd($operator_ids);


        $query = OperatorUsage::query()
            ->selectRaw('
                operator_usages.operator_id,
                SUM(operator_usages.working_hours) as working_hours,
                SUM(operator_usages.displacement_hours) as displacement_hours,
                AVG(operator_usages.potential_utilization) as potential_utilization,
                SUM(operator_usages.inspection_count) as inspection_count,
                SUM(operator_usages.impact_count) as impact_count,
                SUM(operator_usages.idling_count) as idling_count,
                SUM(operator_usages.overspeed_count) as overspeed_count,
                SUM(operator_usages.harsh_braking_count) as harsh_braking_count,
                SUM(operator_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(operator_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(operator_usages.geofence_exit_count) as geofence_exit_count,
                SUM(operator_usages.ignition_contact_count) as ignition_contact_count,
                AVG(operator_usages.productivity) as productivity,
                AVG(operator_usages.working_productivity) as working_productivity,
                AVG(operator_usages.driving_productivity) as driving_productivity,
                AVG(operator_usages.operating_hours) as operating_hours,
                users.name as operator_name,
                warehouse_names.warehouse_names
            ')
            ->whereBetween('operator_usages.usage_date', [$from, $to])
            ->whereIn('operator_usages.operator_id', $operator_ids)
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(
                DB::raw('(SELECT operator_usages.operator_id, 
              GROUP_CONCAT(DISTINCT warehouses.name ORDER BY warehouses.name) as warehouse_names 
              FROM operator_usages 
              LEFT JOIN warehouses 
                  ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
              GROUP BY operator_usages.operator_id) as warehouse_names'),
                'operator_usages.operator_id',
                '=',
                'warehouse_names.operator_id'
            )
            ->with([
                'user',
            ])
            ->groupBy('operator_usages.operator_id');

        // dd($query->get());
        if (!$query->exists()) {
            $defaultData = [];
            // foreach ($forklift_ids as $forklift_id) {
            //     $defaultData[] = [
            //         'operator_names' => '',
            //         'warehouse_names' => '',
            //         'working_hours' => 0,
            //         'displacement_hours' => 0,
            //         'potential_utilization' => 0,
            //         'inspection_count' => 0,
            //         'impact_count' => 0,
            //         'idling_count' => 0,
            //         'overspeed_count' => 0,
            //         'harsh_braking_count' => 0,
            //         'harsh_cornering_count' => 0,
            //         'excessive_acceleration_count' => 0,
            //         'geofence_exit_count' => 0,
            //         'ignition_contact_count' => 0,
            //         'productivity' => 0,
            //         'forklift_ids' => json_encode([$forklift_id]),
            //     ];
            // }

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
            $operator = $query
                ->groupBy('warehouse_names.warehouse_names')
                ->whereNotNull('warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.productivity.operator', compact('operator', 'from', 'to'));
        } else {
            $operator = $query->paginate($request->input('perPage', 10));
        }

        // dd($operator[0]);

        return view('user.historical.dashboard.productivity.operator', compact('operator', 'from', 'to'));
    }

    public function productivityWarehouse(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

        $warehouse_ids = Warehouse::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $query = WarehouseUsage::whereBetween('usage_date', [$from, $to])
            ->whereIn('warehouse_id', $warehouse_ids)
            ->select([
                'warehouse_id',
                DB::raw('SUM(working_hours) as working_hours'),
                DB::raw('SUM(displacement_hours) as displacement_hours'),
                DB::raw('SUM(potential_utilization) as potential_utilization'),
                DB::raw('SUM(inspection_count) as inspection_count'),
                DB::raw('SUM(impact_count) as impact_count'),
                DB::raw('SUM(idling_count) as idling_count'),
                DB::raw('SUM(overspeed_count) as overspeed_count'),
                DB::raw('SUM(harsh_braking_count) as harsh_braking_count'),
                DB::raw('SUM(harsh_cornering_count) as harsh_cornering_count'),
                DB::raw('SUM(excessive_acceleration_count) as excessive_acceleration_count'),
                DB::raw('SUM(geofence_exit_count) as geofence_exit_count'),
                DB::raw('SUM(ignition_contact_count) as ignition_contact_count')
            ])
            ->groupBy('warehouse_id')
            ->with([
                'warehouse' => function ($q) {
                    $q->select('id', 'name');
                }
            ]);

        if (!$query->exists()) {
            $defaultData = [];
            foreach ($warehouse_ids as $forklift_id) {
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
                ->whereNotNull('warehouse_names')
                ->paginate($request->input('perPage', 10));
            return view('user.historical.dashboard.warehouse.productivity.warehouse', compact('warehouse', 'from', 'to'));
        } else {
            $warehouse = $query->with('warehouse')
                ->paginate($request->input('perPage', 10));
        }

        return view('user.historical.dashboard.productivity.warehouse', compact('warehouse', 'from', 'to'));
    }


    // public function maintenanceForklift(Request $request)
    // {
    //     $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
    //     $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();
    //     $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

    //     $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
    //         ->with('events')
    //         ->whereIn('forklift_usages.forklift_id', $forklift_ids)
    //         ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
    //         ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names 
    //                             FROM forklifts 
    //                             LEFT JOIN users ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
    //                             GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
    //         ->leftJoin(DB::raw('(SELECT forklift_usages.forklift_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
    //                             FROM forklift_usages 
    //                             LEFT JOIN warehouses ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
    //                             GROUP BY forklift_usages.forklift_id) as warehouse_names'), 'forklift_usages.forklift_id', '=', 'warehouse_names.forklift_id')
    //         ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse');

    //     if (!$query->exists()) {
    //         $defaultData = [];
    //         foreach ($forklift_ids as $forklift_id) {
    //             $defaultData[] = [
    //                 'forklift_id' => $forklift_id,
    //                 'operator_names' => '',
    //                 'warehouse_names' => '',
    //                 'working_hours' => 0,
    //                 'displacement_hours' => 0,
    //                 'potential_utilization' => 0,
    //                 'inspection_count' => 0,
    //                 'impact_count' => 0,
    //                 'idling_count' => 0,
    //                 'overspeed_count' => 0,
    //                 'harsh_braking_count' => 0,
    //                 'harsh_cornering_count' => 0,
    //                 'excessive_acceleration_count' => 0,
    //                 'geofence_exit_count' => 0,
    //                 'ignition_contact_count' => 0,
    //                 'productivity' => 0,
    //                 'corrective_maintenance_count' => 0,
    //                 'preventive_maintenance_count' => 0,
    //                 'general_maintenance_count' => 0,
    //             ];
    //         }

    //         $collection = collect($defaultData);

    //         $page = $request->input('page', 1);

    //         $perPage = $request->input('perPage', 10);

    //         $paginatedData = $collection->forPage($page, $perPage);

    //         $forklift = new LengthAwarePaginator(
    //             $paginatedData,
    //             $collection->count(),
    //             $perPage,
    //             $page,
    //             ['path' => $request->url(), 'query' => $request->query()]
    //         );
    //         // dd($forklift);
    //         return view('user.historical.dashboard.maintenance.forklift', compact('forklift', 'from', 'to'));
    //     }
    //     if ($request->by_warehouse) {
    //         $forklift = $query->selectRaw('
    //             warehouse_names.warehouse_names,
    //             SUM(forklift_usages.working_hours) as working_hours,
    //             SUM(forklift_usages.displacement_hours) as displacement_hours,
    //             SUM(forklift_usages.potential_utilization) as potential_utilization,
    //             SUM(forklift_usages.inspection_count) as inspection_count,
    //             SUM(forklift_usages.impact_count) as impact_count,
    //             SUM(forklift_usages.idling_count) as idling_count,
    //             SUM(forklift_usages.overspeed_count) as overspeed_count,
    //             SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
    //             SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
    //             SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
    //             SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
    //             SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
    //             SUM(forklift_usages.productivity) as productivity,
    //             SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
    //             SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
    //             SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
    //         ')
    //             ->groupBy('warehouse_names.warehouse_names')
    //             ->paginate($request->input('perPage', 10));
    //         return view('user.historical.dashboard.warehouse.maintenance.forklift', compact('forklift', 'from', 'to'));
    //     } else {
    //         $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
    //             ->paginate($request->input('perPage', 10));
    //     }

    //     return view('user.historical.dashboard.maintenance.forklift', compact('forklift', 'from', 'to'));
    // }


    public function maintenanceForklift(Request $request)
    {
        ini_set('memory_limit', '4096M');
        ini_set('max_execution_time', 300);
        // Validate date inputs
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

        // Fetch forklift IDs for the authenticated user's company
        $forkliftIds = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        // Base query for forklift usage
        $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->with([
                // 'events',
                'forklift.device',
                'forklift.company',
                'forklift.warehouse'
            ])
            ->whereIn('forklift_usages.forklift_id', $forkliftIds)
            ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
            ->leftJoin(
                DB::raw('(SELECT forklifts.id, 
                    GROUP_CONCAT(DISTINCT users.name ORDER BY users.name) as operator_names 
                   FROM forklifts 
                   LEFT JOIN users 
                       ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
                   GROUP BY forklifts.id) as operator_names'),
                'forklifts.id',
                '=',
                'operator_names.id'
            )
            ->leftJoin(
                DB::raw('(SELECT forklift_usages.forklift_id, 
                    GROUP_CONCAT(DISTINCT warehouses.name ORDER BY warehouses.name) as warehouse_names 
                   FROM forklift_usages 
                   LEFT JOIN warehouses 
                       ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                   GROUP BY forklift_usages.forklift_id) as warehouse_names'),
                'forklift_usages.forklift_id',
                '=',
                'warehouse_names.forklift_id'
            );


        // Check if data exists
        if (!$query->exists()) {
            // Default data for forklifts with no usage
            $defaultData = $forkliftIds->map(function ($forkliftId) {
                return [
                    'forklift_id' => $forkliftId,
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
            });

            // Paginate default data
            $page = $request->input('page', 1);
            $perPage = $request->input('perPage', 10);
            $paginatedData = $defaultData->forPage($page, $perPage);

            $forklift = new LengthAwarePaginator(
                $paginatedData,
                $defaultData->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return view('user.historical.dashboard.maintenance.forklift', compact('forklift', 'from', 'to'));
        }

        // Handle warehouse-specific data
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
                ->whereNotNull('warehouse_names')
                ->paginate($request->input('perPage', 10));

            return view('user.historical.dashboard.warehouse.maintenance.forklift', compact('forklift', 'from', 'to'));
        }

        // Default case: fetch all forklift usage data
        // $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
        //     ->paginate($request->input('perPage', 10));
        $forklift = $query->selectRaw('
                forklift_usages.forklift_id,
                operator_names.operator_names,
                warehouse_names.warehouse_names,
                forklifts.reg_no,
                SUM(forklift_usages.working_hours) as working_hours,
                SUM(forklift_usages.displacement_hours) as displacement_hours,
                AVG(forklift_usages.potential_utilization) as potential_utilization,
                SUM(forklift_usages.inspection_count) as inspection_count,
                SUM(forklift_usages.impact_count) as impact_count,
                SUM(forklift_usages.idling_count) as idling_count,
                SUM(forklift_usages.overspeed_count) as overspeed_count,
                SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
                SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
                SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
                SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
                SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
                AVG(forklift_usages.productivity) as productivity,
                SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
                SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
                SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
            ')
                ->groupBy('forklift_usages.forklift_id')
                ->paginate($request->input('perPage', 10));

        return view('user.historical.dashboard.maintenance.forklift', compact('forklift', 'from', 'to'));
    }

    public function maintenanceWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])
            ->with('warehouse')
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

    // public function scoringForklift(Request $request)
    // {
    //     $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
    //     $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

    //     $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

    //     $query = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
    //         ->with('forklift.daily_checklist', 'events')
    //         ->whereIn('forklift_usages.forklift_id', $forklift_ids)
    //         ->leftJoin('forklifts', 'forklift_usages.forklift_id', '=', 'forklifts.id')
    //         ->leftJoin(DB::raw('(SELECT forklifts.id, GROUP_CONCAT(users.name) as operator_names 
    //                             FROM forklifts 
    //                             LEFT JOIN users ON JSON_CONTAINS(forklifts.operator_id, CAST(users.id AS JSON)) 
    //                             GROUP BY forklifts.id) as operator_names'), 'forklifts.id', '=', 'operator_names.id')
    //         ->leftJoin(DB::raw('(SELECT forklift_usages.forklift_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
    //                             FROM forklift_usages 
    //                             LEFT JOIN warehouses ON JSON_CONTAINS(forklift_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
    //                             GROUP BY forklift_usages.forklift_id) as warehouse_names'), 'forklift_usages.forklift_id', '=', 'warehouse_names.forklift_id')
    //         ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse');

    //     if (!$query->exists()) {
    //         $defaultData = [];
    //         foreach ($forklift_ids as $forklift_id) {
    //             $defaultData[] = [
    //                 'forklift_id' => $forklift_id,
    //                 'operator_names' => '',
    //                 'warehouse_names' => '',
    //                 'working_hours' => 0,
    //                 'displacement_hours' => 0,
    //                 'potential_utilization' => 0,
    //                 'inspection_count' => 0,
    //                 'impact_count' => 0,
    //                 'idling_count' => 0,
    //                 'overspeed_count' => 0,
    //                 'harsh_braking_count' => 0,
    //                 'harsh_cornering_count' => 0,
    //                 'excessive_acceleration_count' => 0,
    //                 'geofence_exit_count' => 0,
    //                 'ignition_contact_count' => 0,
    //                 'productivity' => 0,
    //                 'corrective_maintenance_count' => 0,
    //                 'preventive_maintenance_count' => 0,
    //                 'general_maintenance_count' => 0,
    //             ];
    //         }

    //         $collection = collect($defaultData);

    //         $page = $request->input('page', 1);

    //         $perPage = $request->input('perPage', 10);

    //         $paginatedData = $collection->forPage($page, $perPage);

    //         $forklift = new LengthAwarePaginator(
    //             $paginatedData,
    //             $collection->count(),
    //             $perPage,
    //             $page,
    //             ['path' => $request->url(), 'query' => $request->query()]
    //         );
    //         // dd($forklift);
    //         return view('user.historical.dashboard.scoring.forklift', compact('forklift', 'from', 'to'));
    //     }

    //     if ($request->by_warehouse) {
    //         $forklift = $query->selectRaw('
    //             warehouse_names.warehouse_names,
    //             SUM(forklift_usages.working_hours) as working_hours,
    //             SUM(forklift_usages.displacement_hours) as displacement_hours,
    //             SUM(forklift_usages.potential_utilization) as potential_utilization,
    //             SUM(forklift_usages.inspection_count) as inspection_count,
    //             SUM(forklift_usages.impact_count) as impact_count,
    //             SUM(forklift_usages.idling_count) as idling_count,
    //             SUM(forklift_usages.overspeed_count) as overspeed_count,
    //             SUM(forklift_usages.harsh_braking_count) as harsh_braking_count,
    //             SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count,
    //             SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count,
    //             SUM(forklift_usages.geofence_exit_count) as geofence_exit_count,
    //             SUM(forklift_usages.ignition_contact_count) as ignition_contact_count,
    //             SUM(forklift_usages.productivity) as productivity,
    //             SUM(forklift_usages.corrective_maintenance_count) as corrective_maintenance_count,
    //             SUM(forklift_usages.preventive_maintenance_count) as preventive_maintenance_count,
    //             SUM(forklift_usages.general_maintenance_count) as general_maintenance_count
    //         ')
    //             ->groupBy('warehouse_names.warehouse_names')
    //             ->paginate($request->input('perPage', 10));
    //         return view('user.historical.dashboard.warehouse.scoring.forklift', compact('forklift', 'from', 'to'));
    //     } else {
    //         $forklift = $query->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
    //             ->paginate($request->input('perPage', 10));
    //     }

    //     return view('user.historical.dashboard.scoring.forklift', compact('forklift', 'from', 'to'));
    // }


    // public function scoringOperator(Request $request)
    // {
    //     $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
    //     $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

    //     $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

    //     $query = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
    //         ->with('events')
    //         ->where(function ($query) use ($forklift_ids) {
    //             foreach ($forklift_ids as $id) {
    //                 $query->orWhereRaw("JSON_CONTAINS(operator_usages.forklift_ids, ?, '$')", [json_encode($id)]);
    //             }
    //         })
    //         ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
    //         ->leftJoin(DB::raw('(SELECT operator_usages.operator_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
    //                             FROM operator_usages 
    //                             LEFT JOIN warehouses ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
    //                             GROUP BY operator_usages.operator_id) as warehouse_names'), 'operator_usages.operator_id', '=', 'warehouse_names.operator_id');

    //     if (!$query->exists()) {
    //         $defaultData = [];
    //         foreach ($forklift_ids as $forklift_id) {
    //             $defaultData[] = [
    //                 'operator_names' => '',
    //                 'warehouse_names' => '',
    //                 'working_hours' => 0,
    //                 'displacement_hours' => 0,
    //                 'potential_utilization' => 0,
    //                 'inspection_count' => 0,
    //                 'impact_count' => 0,
    //                 'idling_count' => 0,
    //                 'overspeed_count' => 0,
    //                 'harsh_braking_count' => 0,
    //                 'harsh_cornering_count' => 0,
    //                 'excessive_acceleration_count' => 0,
    //                 'geofence_exit_count' => 0,
    //                 'ignition_contact_count' => 0,
    //                 'productivity' => 0,
    //                 'forklift_ids' => json_encode([$forklift_id]),
    //             ];
    //         }

    //         $collection = collect($defaultData);

    //         $page = $request->input('page', 1);

    //         $perPage = $request->input('perPage', 10);

    //         $paginatedData = $collection->forPage($page, $perPage);

    //         $operator = new LengthAwarePaginator(
    //             $paginatedData,
    //             $collection->count(),
    //             $perPage,
    //             $page,
    //             ['path' => $request->url(), 'query' => $request->query()]
    //         );
    //         // dd($operator);
    //         return view('user.historical.dashboard.scoring.operator', compact('operator', 'from', 'to'));
    //     }
    //     if ($request->by_warehouse) {
    //         $operator = $query->selectRaw('
    //             warehouse_names.warehouse_names,
    //             SUM(operator_usages.working_hours) as working_hours,
    //             SUM(operator_usages.displacement_hours) as displacement_hours,
    //             SUM(operator_usages.potential_utilization) as potential_utilization,
    //             SUM(operator_usages.inspection_count) as inspection_count,
    //             SUM(operator_usages.impact_count) as impact_count,
    //             SUM(operator_usages.idling_count) as idling_count,
    //             SUM(operator_usages.overspeed_count) as overspeed_count,
    //             SUM(operator_usages.harsh_braking_count) as harsh_braking_count,
    //             SUM(operator_usages.harsh_cornering_count) as harsh_cornering_count,
    //             SUM(operator_usages.excessive_acceleration_count) as excessive_acceleration_count,
    //             SUM(operator_usages.geofence_exit_count) as geofence_exit_count,
    //             SUM(operator_usages.ignition_contact_count) as ignition_contact_count,
    //             SUM(operator_usages.productivity) as productivity
    //         ')
    //             ->groupBy('warehouse_names.warehouse_names')
    //             ->paginate($request->input('perPage', 10));
    //         return view('user.historical.dashboard.warehouse.scoring.operator', compact('operator', 'from', 'to'));
    //     } else {
    //         $operator = $query->select('operator_usages.*', 'users.name', 'warehouse_names.warehouse_names')
    //             ->paginate($request->input('perPage', 10));
    //     }

    //     return view('user.historical.dashboard.scoring.operator', compact('operator', 'from', 'to'));
    // }

    // public function scoringWarehouse(Request $request)
    // {
    //     $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
    //     $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::yesterday()->toDateString();

    //     $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

    //     $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse', 'events')
    //         ->where(function ($query) use ($forklift_ids) {
    //             foreach ($forklift_ids as $id) {
    //                 $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
    //             }
    //         })
    //         ->paginate($request->input('perPage', 10));
    //     // dd($warehouse);
    //     if ($warehouse->isEmpty()) {
    //         $defaultData = [];
    //         foreach ($forklift_ids as $forklift_id) {
    //             $defaultData[] = [
    //                 'operator_names' => '',
    //                 'warehouse_names' => '',
    //                 'working_hours' => 0,
    //                 'displacement_hours' => 0,
    //                 'potential_utilization' => 0,
    //                 'inspection_count' => 0,
    //                 'impact_count' => 0,
    //                 'idling_count' => 0,
    //                 'overspeed_count' => 0,
    //                 'harsh_braking_count' => 0,
    //                 'harsh_cornering_count' => 0,
    //                 'excessive_acceleration_count' => 0,
    //                 'geofence_exit_count' => 0,
    //                 'ignition_contact_count' => 0,
    //                 'productivity' => 0,
    //                 'forklift_ids' => json_encode([$forklift_id]),
    //             ];
    //         }

    //         $collection = collect($defaultData);

    //         $page = $request->input('page', 1);

    //         $perPage = $request->input('perPage', 10);

    //         $paginatedData = $collection->forPage($page, $perPage);

    //         $warehouse = new LengthAwarePaginator(
    //             $paginatedData,
    //             $collection->count(),
    //             $perPage,
    //             $page,
    //             ['path' => $request->url(), 'query' => $request->query()]
    //         );
    //         // dd($warehouse);
    //         return view('user.historical.dashboard.scoring.warehouse', compact('warehouse', 'from', 'to'));
    //     }
    //     return view('user.historical.dashboard.scoring.warehouse', compact('warehouse', 'from', 'to'));
    // }

    function scoringForklift(Request $request)
    {
        $companyId = Auth::user()->company_id;

        // --- STEP 1: Fetch Forklifts and Weights ---
        $companyForklifts = Forklift::where('company_id', $companyId)->get();
        $forklifts = $companyForklifts->pluck('id')->toArray(); // Get forklift IDs

        // Fetch alarm weights and merge with defaults.
        $alarmWeights = Weight::where('company_id', $companyId)->pluck('value', 'name');
        $defaultWeights = [
            'impacts' => 10,
            'daily_checklist' => 20,
            'speeding' => 10,
            'idling' => 10,
            'hardBraking' => 10,
            'hardCornering' => 10,
            'excessiveAcceleration' => 10,
            'documentation' => 20,
        ];
        $weights = array_merge($defaultWeights, $alarmWeights->toArray());

        $alarmParameters = Parameter::where('company_id', $companyId)->pluck('value', 'name')->toArray();
        $defaultParameters = [
            'parameter_model_operator' => 80,
            'parameter_safe_operator' => 50,
            'parameter_risky_operator' => 49,
        ];
        $parameters = array_merge($defaultParameters, $alarmParameters);

        // --- STEP 2: Set Time Range and Fetch Events ---
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse(date('Y-m-d', strtotime($request->to . "+1 day")))->toDateString() : Carbon::now()->toDateString();

        $from = Carbon::parse($from . ' 04:00:00');
        $to = Carbon::parse($to . ' 04:00:00');

        $eventTypes = [
            "hardBraking",
            "Idle",
            "driverChanged",
            "OverSpeed",
            "hardCornering",
            "hardAcceleration",
            "crash detection"  // corresponds to impacts
        ];

        $events = Event::whereBetween('event_time', [$from, $to])
            ->whereIn('event_type', $eventTypes)
            ->whereIn('forklift_id', $forklifts)
            ->orderBy('event_time')
            ->get();

        // Organize events by forklift id.
        $forkliftEvents = [];
        foreach ($events as $event) {
            $forkliftEvents[$event->forklift_id][] = $event;
        }

        // --- STEP 3: Calculate Working Hours ---
        $forkliftWorkingHours = array_fill_keys($forklifts, 0.0);
        $lastIo449 = [];

        foreach ($events as $event) {
            $positionData = json_decode($event->position, true);
            if (!isset($positionData['attributes'])) {
                continue;
            }
            $attributes = json_decode($positionData['attributes']);
            if (!isset($attributes->io449)) {
                continue;
            }
            $currentIo449 = (int) $attributes->io449;
            $forkliftId = $event->forklift_id;

            if (isset($lastIo449[$forkliftId])) {
                $workedHours = abs($currentIo449 - $lastIo449[$forkliftId]) / 3600;
                if (isset($forkliftWorkingHours[$forkliftId]))
                    $forkliftWorkingHours[$forkliftId] += $workedHours;
            }
            $lastIo449[$forkliftId] = $currentIo449;
        }

        foreach ($forkliftWorkingHours as $forkliftId => $hours) {
            if ($hours <= 0.1) {
                unset($forkliftWorkingHours[$forkliftId]);
            }
        }

        // --- STEP 4: Compute Event Counts per Forklift ---
        $eventCounts = [];
        foreach ($forkliftEvents as $forkliftId => $fkEvents) {
            foreach ($eventTypes as $type) {
                $eventCounts[$forkliftId][$type] = collect($fkEvents)->where('event_type', $type)->count();
            }
        }

        // --- STEP 5: Calculate Score per Event Type ---
        $finalScores = [];
        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            $finalScores[$forkliftId] = [
                'final' => 0,
                'details' => [],
                'working_hours' => $wh
            ];
        }

        $I28 = 30; // Minimum base score constant

        foreach ($weights as $weightKey => $weightValue) {
            if ($weightKey == 'impacts') {
                $eventType = 'crash detection';
            } elseif ($weightKey == 'idling') {
                $eventType = 'Idle';
            } elseif ($weightKey == 'speeding') {
                $eventType = 'OverSpeed';
            } elseif ($weightKey == 'excessiveAcceleration') {
                $eventType = 'hardAcceleration';
            } elseif ($weightKey == 'daily_checklist') {
                continue;
            } else {
                $eventType = $weightKey;
            }
            $H11_all = [];
            $H11_per_forklift = [];

            foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                $count = isset($eventCounts[$forkliftId][$eventType]) ? $eventCounts[$forkliftId][$eventType] : 0;
                $H11 = ($wh > 0) ? ($count / $wh) : 0;
                $H11_per_forklift[$forkliftId] = $H11;
                $H11_all[] = $H11;
            }


            $allZero = empty(array_filter($H11_all, function ($value) {
                return $value != 0; // Loose comparison (0.0 == 0 is true)
            }));

            // dd($operatorWorkingHours);
            if ($allZero == true) {
                foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                    // $baseScore = ($wh > 0) ? $I28 : 0;
                    // $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    // $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$forkliftId]['details'][$weightKey] = $weightValue;
                    $finalScores[$forkliftId]['final'] += $weightValue;
                    $finalScores[$forkliftId]['working_hours'] = $wh;
                }
                continue;
            }

            if (count($H11_all) < 2) {
                foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                    $baseScore = ($wh > 0) ? $I28 : 0;
                    $finalScores[$forkliftId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    $finalScores[$forkliftId]['final'] += ($weightValue / 100) * $baseScore;
                }
                continue;
            }

            $H24 = array_sum($H11_all) / count($H11_all);
            $H25 = $this->standard_deviation($H11_all);

            $I11_all = [];
            foreach ($H11_per_forklift as $forkliftId => $H11) {
                $I11_all[$forkliftId] = ($H25 == 0) ? 0 : (($H11 - $H24) / $H25);
            }

            $I26 = max($I11_all);
            $I27 = min($I11_all);

            foreach ($I11_all as $forkliftId => $I11) {
                $J11 = ($I27 != $I26) ? (($I11 - $I26) / ($I27 - $I26)) * 100 : 0;
                $K11 = ((($J11) * (100 - $I28)) / 100) + $I28;
                $eventScore = ($weightValue / 100) * $K11;
                $finalScores[$forkliftId]['details'][$weightKey] = $eventScore;
                $finalScores[$forkliftId]['final'] += $eventScore;
            }
        }


        $checklists = ForkliftInspection::selectRaw('forklift_id, COUNT(*) as checklist_count')
            ->whereBetween('created_at', [$from, $to])
            ->whereIn('forklift_id', $forklifts)
            ->groupBy('forklift_id')
            ->pluck('checklist_count', 'forklift_id');


        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            // Get counts
            $driverChangedCount = $eventCounts[$forkliftId]['driverChanged'] ?? 0;
            $checklistCount = $checklists[$forkliftId] ?? 0;


            if ($driverChangedCount > 0) {
                if ($driverChangedCount < $checklistCount) {
                    $driverChangedCount = $checklistCount;
                }
                $checklistScore = ($checklistCount / $driverChangedCount) * 100;
                $checklistScore = (($weights['daily_checklist'] ?? 20) / 100) * $checklistScore;
            } else {
                $checklistScore = 0;
            }


            // Store checklist score
            $finalScores[$forkliftId]['details']['daily_checklist'] = $checklistScore;
            $finalScores[$forkliftId]['final'] += $checklistScore;
        }


        $warehouse_id = 0;
        // --- STEP 6: Sort Scores in Descending Order ---
        uasort($finalScores, function ($a, $b) {
            return $b['final'] <=> $a['final'];
        });

        $sortedIds = array_keys($finalScores);

        // --- STEP 7: Fetch Forklifts in Sorted Order ---
        $forkliftQuery = Forklift::whereIn('id', $sortedIds)->where('company_id', $companyId)
            ->orderByRaw("FIELD(id, " . implode(',', $sortedIds) . ")");

        // --- STEP 8: Apply Warehouse Filter if Provided ---
        if (!empty($request->warehouse_id) && $request->warehouse_id != 0) {
            $forkliftQuery->where('warehouse_id', $request->warehouse_id);
        }

        // --- STEP 9: Paginate Data ---
        $perPage = request()->input('perPage', 10);
        $response = $forkliftQuery->paginate($perPage);

        // Attach score details to each forklift
        foreach ($response as $forklift) {
            $forklift->score_details = $finalScores[$forklift->id] ?? null;
            if (isset($forklift->score_details['working_hours'])) {
                $forklift->working_hours = number_format($forklift->score_details['working_hours'], 2);
            } else {
                $forklift->working_hours = 0.00;
            }
        }

        // dd($finalScores, $forkliftWorkingHours, $eventCounts, $weights, $parameters,$forklifts,$companyForklifts, $response);
        if ($request->ajax()) {
            return [$response, $parameters];
        }
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        $from = date("Y-m-d", strtotime($from));
        $to = date("Y-m-d", strtotime($to . ' -1 day'));


        return view('user.historical.dashboard.scoring.forklift', compact('response', 'warehouses', 'warehouse_id', 'from', 'to', 'parameters'));
    }

    // public function calculateOperatorWorkingHours($fromDate, $toDate, $operators_keys)
    // {
    //     // Get all events in chronological order between dates
    //     $events = Event::whereBetween('event_time', [$fromDate, $toDate])
    //         ->whereIn('operator_key', $operators_keys)
    //         ->orderBy('event_time')
    //         ->get();

    //     $operatorWorkingHours = [];
    //     $lastOperatorForklift = []; // Tracks last seen operator/forklift combination

    //     foreach ($events as $event) {
    //         $position = json_decode($event->position, true);
    //         $attributes = json_decode($position['attributes'] ?? '{}', true);

    //         $currentIo449 = $attributes['io449'] ?? 0;
    //         $operatorId = $event->operator_id;
    //         $forkliftId = $event->forklift_id;

    //         // Initialize if not exists
    //         if (!isset($operatorWorkingHours[$operatorId])) {
    //             $operatorWorkingHours[$operatorId] = [
    //                 'total_hours' => 0,
    //                 'forklifts' => []
    //             ];
    //         }

    //         if (!isset($operatorWorkingHours[$operatorId]['forklifts'][$forkliftId])) {
    //             $operatorWorkingHours[$operatorId]['forklifts'][$forkliftId] = [
    //                 'hours' => 0,
    //                 'last_io449' => null
    //             ];
    //         }

    //         $currentForkliftData = &$operatorWorkingHours[$operatorId]['forklifts'][$forkliftId];

    //         // If we have a previous reading for this operator/forklift combo
    //         if ($currentForkliftData['last_io449'] !== null) {
    //             $hoursDifference = ($currentIo449 - $currentForkliftData['last_io449']) / 3600;

    //             // Only add positive differences (ignore counter resets or invalid data)
    //             if ($hoursDifference > 0) {
    //                 $currentForkliftData['hours'] += $hoursDifference;
    //                 $operatorWorkingHours[$operatorId]['total_hours'] += $hoursDifference;
    //             }
    //         }

    //         // Update last io449 value for this operator/forklift combo
    //         $currentForkliftData['last_io449'] = $currentIo449;
    //     }

    //     // Simplify the output if needed (just total hours per operator)
    //     $result = [];
    //     foreach ($operatorWorkingHours as $operatorId => $data) {
    //         $result[$operatorId] = $data['total_hours'];
    //     }

    //     return $result;
    // }

    public function calculateOperatorWorkingHours($fromDate, $toDate, $operators_keys)
    {
        $from = date('Y-m-d', strtotime($fromDate));
        $to = date('Y-m-d', strtotime($toDate));

        $results = OperatorUsage::select('operator_id')
            ->selectRaw('SUM(working_hours) as total_hours')
            ->where('usage_date', '>=', $from)
            ->where('usage_date', '<=', $to)
            ->groupBy('operator_id')
            ->orderBy('operator_id')
            ->pluck('total_hours', 'operator_id')->toArray();
        // ->get();
        // dd($from,$to,$results);
        return $results;
    }

    function scoringOperator(Request $request)
    {
        $companyId = Auth::user()->company_id;

        // --- STEP 1: Fetch Operators and Weights ---
        $companyOperators = User::where('company_id', $companyId)
            ->where('type', "Forklift Operator");


        if ($request->has('warehouse') && request()->warehouse != null) {
            $companyOperators = $companyOperators->where('warehouse_id', request()->warehouse);
        }

        $operators = $companyOperators->pluck('ibutton_key', 'id'); // key: operator id, value: ibutton_key

        $alarmWeights = Weight::where('company_id', $companyId)->pluck('value', 'name');
        $defaultWeights = [
            'impacts' => 10,
            'daily_checklist' => 20,
            'speeding' => 10,
            'idling' => 10,
            'hardBraking' => 10,
            'hardCornering' => 10,
            'excessiveAcceleration' => 10,
            'documentation' => 20,
        ];
        $weights = array_merge($defaultWeights, $alarmWeights->toArray());

        // dd($alarmWeights, $weights);
        $alarmParameters = Parameter::where('company_id', $companyId)->pluck('value', 'name')->toArray();
        $defaultParameters = [
            'parameter_model_operator' => 80,
            'parameter_safe_operator' => 50,
            'parameter_risky_operator' => 49,
        ];
        $parameters = array_merge($defaultParameters, $alarmParameters);
        // --- STEP 2: Set Time Range and Fetch Events ---
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        // $to = $request->to ? Carbon::parse(date('Y-m-d', strtotime($request->to . "+1 day")))->toDateString() : Carbon::now()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() :  Carbon::yesterday()->toDateString();
        $from = Carbon::parse($from . ' 04:00:00');
        $to = Carbon::parse($to . ' 04:00:00');


        $eventTypes = [
            "hardBraking",
            "Idle",
            "driverChanged",
            "OverSpeed",
            "hardCornering",
            "hardAcceleration",
            "crash detection"
        ];

        $events = Event::whereBetween('event_time', [$from, $to])
            ->whereIn('event_type', $eventTypes)
            ->whereIn('operator_key', $operators->values())
            ->orderBy('event_time')
            ->get();

        $operatorEvents = [];
        foreach ($events as $event) {
            $operatorId = $operators->search($event->operator_key);
            if ($operatorId !== false) {
                $operatorEvents[$operatorId][] = $event;
            }
        }

        $operatorWorkingHours = $this->calculateOperatorWorkingHours($from, $to, $operators->values());
        // dd($operatorWorkingHours);

        // --- STEP 4: Compute Event Counts per Operator ---
        $eventCounts = [];
        foreach ($operatorEvents as $operatorId => $opEvents) {
            foreach ($eventTypes as $type) {
                $eventCounts[$operatorId][$type] = collect($opEvents)->where('event_type', $type)->count();
            }
        }
        // dd($operatorWorkingHours,$eventCounts);

        // --- STEP 5: Calculate Score per Event Type using your methodology ---
        $finalScores = [];
        foreach ($operatorWorkingHours as $operatorId => $wh) {
            $finalScores[$operatorId] = [
                'final' => 0,
                'details' => []
            ];
        }
        $I28 = 30;

        foreach ($weights as $weightKey => $weightValue) {
            if ($weightKey == 'impacts') {
                $eventType = 'crash detection';
            } elseif ($weightKey == 'idling') {
                $eventType = 'Idle';
            } elseif ($weightKey == 'speeding') {
                $eventType = 'OverSpeed';
            } elseif ($weightKey == 'excessiveAcceleration') {
                $eventType = 'hardAcceleration';
            } else {
                $eventType = $weightKey;
            }
            $H11_all = [];
            $H11_per_operator = [];


            foreach ($operatorWorkingHours as $operatorId => $wh) {
                if ($wh < 0.1) {
                    unset($operatorWorkingHours[$operatorId]);
                    continue;
                }

                $count = isset($eventCounts[$operatorId][$eventType]) ? $eventCounts[$operatorId][$eventType] : 0;
                // dd($eventCounts[$operatorId][$eventType] );
                $H11 = ($wh > 0) ? ($count / $wh) : 0;
                $H11_per_operator[$operatorId] = $H11;
                $H11_all[] = $H11;
            }


            $allZero = empty(array_filter($H11_all, function ($value) {
                return $value != 0; // Loose comparison (0.0 == 0 is true)
            }));

            if ($allZero == true) {
                foreach ($operatorWorkingHours as $operatorId => $wh) {
                    // $baseScore = ($wh > 0) ? $I28 : 0;
                    // $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    // $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['details'][$weightKey] = $weightValue;
                    $finalScores[$operatorId]['final'] += $weightValue;
                    $finalScores[$operatorId]['working_hours'] = $wh;
                }
                continue;
            }


            // If we have fewer than 2 valid values, we cannot compute std dev: use base score.
            if (count($H11_all) < 2) {
                foreach ($operatorWorkingHours as $operatorId => $wh) {
                    $baseScore = ($wh > 0) ? $I28 : 0;
                    $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['working_hours'] = $wh;
                }
                continue;
            }
            $H24 = array_sum($H11_all) / count($H11_all);
            $H25 = $this->standard_deviation($H11_all); // helper function below

            // dd($H25,$operatorWorkingHours, $eventCounts, $H11_per_operator, $H11_all);
            $I11_all = [];
            foreach ($H11_per_operator as $operatorId => $H11) {
                $I11_all[$operatorId] = ($H25 == 0) ? 0 : (($H11 - $H24) / $H25);
            }
            $I26 = max($I11_all);
            $I27 = min($I11_all);

            // if ($eventType == "OverSpeed")
            //     dd($I11_all,$I26,$I27);

            foreach ($I11_all as $operatorId => $I11) {
                $J11 = ($I27 != $I26) ? (($I11 - $I26) / ($I27 - $I26)) * 100 : 0;
                $K11 = ((($J11) * (100 - $I28)) / 100) + $I28;
                $eventScore = ($weightValue / 100) * $K11;
                $finalScores[$operatorId]['details'][$weightKey] = $eventScore;
                $finalScores[$operatorId]['final'] += $eventScore;
            }
        }
        // dd($finalScores);

        // --- STEP 6: Documentation and Daily Checklist Overrides ---
        foreach ($finalScores as $operatorId => &$scoreData) {
            $user = (clone $companyOperators)->where('id', $operatorId)->first();
            // dd($companyOperators->get());
            $now = Carbon::now();
            $docScore = $weights['documentation'];
            $expired = 0;
            $totalDocs = 3;

            if ($user && ($user->training_image == null || $user->training_expiry == null || strtotime($user->training_expiry) < time())) {
                $expired++;
            }
            if ($user && ($user->id_card == null || $user->id_expiry == null || strtotime($user->training_expiry) < time())) {
                $expired++;
            }
            if ($user && ($user->license_image == null || $user->license_expiry == null || strtotime($user->training_expiry) < time())) {
                $expired++;
            }

            $docScore = $docScore * (($totalDocs - $expired) / $totalDocs);

            $scoreData['details']['documentation'] = number_format($docScore, 2);
            $scoreData['final'] = array_sum($scoreData['details']);
            // dd($docScore, $totalDocs, $expired, $user, $scoreData);
        }
        unset($scoreData);

        $inspections = ForkliftInspection::whereIn('operator_id', array_keys($operatorWorkingHours))
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $inspectionCounts = $inspections->groupBy('operator_id')->map(fn($group) => $group->count())->toArray();

        $operatorForklifts = [];
        foreach ($events as $event) {
            $operatorId = $operators->search($event->operator_key);
            if ($operatorId !== false) {
                $operatorForklifts[$operatorId][] = $event->forklift_id;
            }
        }

        $uniqueForklifts = [];
        foreach ($operatorForklifts as $operatorId => $forklifts) {
            $uniqueForklifts[$operatorId] = count(array_unique($forklifts));
        }

        foreach ($finalScores as $operatorId => &$scoreData) {
            $uniqueCount = $uniqueForklifts[$operatorId] ?? 0;
            $insCount = $inspectionCounts[$operatorId] ?? 0;

            if ($uniqueCount < $insCount) {
                $uniqueCount = $insCount;
            }
            $checklistScore = ($uniqueCount > 0) ? ($insCount / $uniqueCount) * 100 : 0;

            $scoreData['details']['daily_checklist'] = ($weights['daily_checklist'] / 100) * $checklistScore;
            $scoreData['details']['daily_checklist'] = $scoreData['details']['daily_checklist'] > $weights['daily_checklist'] ? $weights['daily_checklist'] : $scoreData['details']['daily_checklist'];


            $scoreData['final'] = array_sum($scoreData['details']);
        }

        unset($scoreData);

        uasort($finalScores, function ($a, $b) {
            return $b['final'] <=> $a['final'];
        });
        $sortedIds = array_keys($finalScores);

        $operatorQuery = User::whereIn('id', $sortedIds)->where('company_id', $companyId)
            ->orderByRaw("FIELD(id, " . implode(',', $sortedIds) . ")");

        $warehouse_id = 0;
        if (isset($request->warehouse) && $request->warehouse != 0) {
            $warehouse_id = $request->warehouse;
            $operatorQuery->where('warehouse_id', $warehouse_id);
        }

        $perPage = request()->input('perPage', 10);
        $response = $operatorQuery->paginate($perPage);

        foreach ($response as $operator) {
            $operator->score_details = $finalScores[$operator->id] ?? null;
        }
        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();


        if ($request->ajax()) {
            return [$response, $parameters];
        }
        $from = date("Y-m-d", strtotime($from));
        $to = date("Y-m-d", strtotime($to));
        // dd($response);

        return view('user.historical.dashboard.scoring.operator', compact('response', 'warehouses', 'parameters', 'warehouse_id', 'from', 'to'));
        // return view('user.real_time.dashboard.scoring.operator', compact('response', 'warehouses', 'parameters', 'warehouse_id'));
    }

    function standard_deviation(array $values)
    {
        $mean = array_sum($values) / count($values);
        $variance = array_reduce($values, function ($carry, $item) use ($mean) {
            return $carry + pow($item - $mean, 2);
        }, 0) / count($values);
        return sqrt($variance);
    }

    function scoringWarehouse(Request $request)
    {
        $companyId = Auth::user()->company_id;

        // Fetch forklifts and their respective warehouses
        $companyForklifts = Forklift::where('company_id', $companyId)->get();
        $companyWarehouses = Warehouse::where('company_id', $companyId)->get();
        $warehouse = $companyWarehouses->pluck('id')->toArray();

        $warehouse_forklift = [];
        foreach ($companyForklifts as $forklift) {
            $warehouse_forklift[$forklift->warehouse_id][] = $forklift->id;
        }


        $forklifts = $companyForklifts->pluck('id')->toArray();


        // Fetch alarm weights and merge with defaults.
        $alarmWeights = Weight::where('company_id', $companyId)->pluck('value', 'name');
        $defaultWeights = [
            'impacts' => 10,
            'daily_checklist' => 20,
            'speed' => 10,
            'idle' => 10,
            'hardBraking' => 10,
            'cornering' => 10,
            'accelerations' => 10,
            'documentation' => 20,
        ];
        $weights = array_merge($defaultWeights, $alarmWeights->toArray());

        $alarmParameters = Parameter::where('company_id', $companyId)->pluck('value', 'name')->toArray();
        $defaultParameters = [
            'parameter_model_operator' => 80,
            'parameter_safe_operator' => 50,
            'parameter_risky_operator' => 49,
        ];
        $parameters = array_merge($defaultParameters, $alarmParameters);

        // --- STEP 2: Set Time Range and Fetch Events ---
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse(date('Y-m-d', strtotime($request->to . "+1 day")))->toDateString() : Carbon::now()->toDateString();

        $from = Carbon::parse($from . ' 04:00:00');
        $to = Carbon::parse($to . ' 04:00:00');

        $eventTypes = [
            "hardBraking",
            "Idle",
            "driverChanged",
            "OverSpeed",
            "hardCornering",
            "hardAcceleration",
            "crash detection"  // corresponds to impacts
        ];

        $events = Event::whereBetween('event_time', [$from, $to])
            ->whereIn('event_type', $eventTypes)
            ->whereIn('warehouse_id', $warehouse)
            ->orderBy('event_time')
            ->get();

        // Organize events by forklift id.
        $forkliftEvents = [];
        foreach ($events as $event) {
            $forkliftEvents[$event->forklift_id][] = $event;
        }

        // --- STEP 3: Calculate Working Hours ---
        $forkliftWorkingHours = array_fill_keys($forklifts, 0.0);
        $lastIo449 = [];

        foreach ($events as $event) {
            $positionData = json_decode($event->position, true);
            if (!isset($positionData['attributes'])) {
                continue;
            }
            $attributes = json_decode($positionData['attributes']);
            if (!isset($attributes->io449)) {
                continue;
            }
            $currentIo449 = (int) $attributes->io449;
            $forkliftId = $event->forklift_id;

            if (isset($lastIo449[$forkliftId])) {
                $workedHours = abs($currentIo449 - $lastIo449[$forkliftId]) / 3600;
                if (isset($forkliftWorkingHours[$forkliftId]))
                    $forkliftWorkingHours[$forkliftId] += $workedHours;
            }
            $lastIo449[$forkliftId] = $currentIo449;
        }

        foreach ($forkliftWorkingHours as $forkliftId => $hours) {
            if ($hours <= 0.1) {
                unset($forkliftWorkingHours[$forkliftId]);
            }
        }

        // --- STEP 4: Compute Event Counts per Forklift ---
        $eventCounts = [];
        foreach ($forkliftEvents as $forkliftId => $fkEvents) {
            foreach ($eventTypes as $type) {
                $eventCounts[$forkliftId][$type] = collect($fkEvents)->where('event_type', $type)->count();
            }
        }

        // --- STEP 5: Calculate Score per Event Type ---
        $finalScores = [];
        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            $finalScores[$forkliftId] = [
                'final' => 0,
                'details' => []
            ];
        }

        $I28 = 30; // Minimum base score constant

        foreach ($weights as $weightKey => $weightValue) {
            if ($weightKey == 'impacts') {
                $eventType = 'crash detection';
            } elseif ($weightKey == 'idling') {
                $eventType = 'Idle';
            } elseif ($weightKey == 'speeding') {
                $eventType = 'OverSpeed';
            } elseif ($weightKey == 'excessiveAcceleration') {
                $eventType = 'hardAcceleration';
            } elseif ($weightKey == 'daily_checklist') {
                continue;
            } else {
                $eventType = $weightKey;
            }
            $H11_all = [];
            $H11_per_forklift = [];

            foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                $count = isset($eventCounts[$forkliftId][$eventType]) ? $eventCounts[$forkliftId][$eventType] : 0;
                $H11 = ($wh > 0) ? ($count / $wh) : 0;
                $H11_per_forklift[$forkliftId] = $H11;
                $H11_all[] = $H11;
            }

            $allZero = empty(array_filter($H11_all, function ($value) {
                return $value != 0;
            }));

            // dd($allZero);
            if ($allZero == true) {
                foreach ($forkliftWorkingHours as $operatorId => $wh) {
                    // $baseScore = ($wh > 0) ? $I28 : 0;
                    // $finalScores[$operatorId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    // $finalScores[$operatorId]['final'] += ($weightValue / 100) * $baseScore;
                    $finalScores[$operatorId]['details'][$weightKey] = $weightValue;
                    $finalScores[$operatorId]['final'] += $weightValue;
                    $finalScores[$operatorId]['working_hours'] = $wh;
                }
                continue;
            }



            if (count($H11_all) < 2) {
                foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                    $baseScore = ($wh > 0) ? $I28 : 0;
                    $finalScores[$forkliftId]['details'][$weightKey] = ($weightValue / 100) * $baseScore;
                    $finalScores[$forkliftId]['final'] += ($weightValue / 100) * $baseScore;
                }
                continue;
            }

            $H24 = array_sum($H11_all) / count($H11_all);
            $H25 = $this->standard_deviation($H11_all);

            $I11_all = [];
            foreach ($H11_per_forklift as $forkliftId => $H11) {
                $I11_all[$forkliftId] = ($H25 == 0) ? 0 : (($H11 - $H24) / $H25);
            }

            $I26 = max($I11_all);
            $I27 = min($I11_all);

            foreach ($I11_all as $forkliftId => $I11) {
                $J11 = ($I27 != $I26) ? (($I11 - $I26) / ($I27 - $I26)) * 100 : 0;
                $K11 = ((($J11) * (100 - $I28)) / 100) + $I28;
                $eventScore = ($weightValue / 100) * $K11;
                $finalScores[$forkliftId]['details'][$weightKey] = $eventScore;
                $finalScores[$forkliftId]['final'] += $eventScore;
            }
        }

        $checklists = ForkliftInspection::selectRaw('forklift_id, COUNT(*) as checklist_count')
            ->whereBetween('created_at', [$from, $to])
            ->whereIn('forklift_id', $forklifts)
            ->groupBy('forklift_id')
            ->pluck('checklist_count', 'forklift_id');


        foreach ($forkliftWorkingHours as $forkliftId => $wh) {
            // Get counts
            $driverChangedCount = $eventCounts[$forkliftId]['driverChanged'] ?? 0;
            $checklistCount = $checklists[$forkliftId] ?? 0;

            if ($driverChangedCount > 0) {
                if ($driverChangedCount < $checklistCount) {
                    $driverChangedCount = $checklistCount;
                }
                $checklistScore = ($checklistCount / $driverChangedCount) * 100;
                $checklistScore = (($weights['daily_checklist'] ?? 20) / 100) * $checklistScore;
            } else {
                $checklistScore = 0;
            }

            // Store checklist score
            $finalScores[$forkliftId]['details']['daily_checklist'] = $checklistScore;
            $finalScores[$forkliftId]['final'] += $checklistScore;
        }


        $warehouse_id = 0;
        // --- STEP 6: Sort Scores in Descending Order ---
        uasort($finalScores, function ($a, $b) {
            return $b['final'] <=> $a['final'];
        });

        $sortedIds = array_keys($finalScores);


        $forkliftQuery = [];
        $forkliftScores = [];
        // --- STEP 7: Fetch Forklifts in Sorted Order ---
        if (count($sortedIds) > 0) {
            $forkliftQuery = Forklift::whereIn('id', $sortedIds)
                ->where('company_id', Auth::user()->company_id)
                ->orderByRaw("FIELD(id, " . implode(',', $sortedIds) . ")");
            $forkliftScores = $forkliftQuery->get();
        }
        // dd($forkliftQuery->toSql());

        // dd($forkliftQuery->get());
        // --- STEP 9: Paginate Data ---
        // dd($forkliftQuery->toSql(), $sortedIds, count($sortedIds),$forkliftWorkingHours,$finalScores);

        // Attach score details to each forklift
        foreach ($forkliftScores as $forklift) {
            $forklift->score_details = $finalScores[$forklift->id] ?? null;
        }
        // --- STEP 5: Paginate Data ---
        $perPage = $request->input('perPage', 10);
        $response = Warehouse::where('company_id', Auth::user()->company_id)->paginate($perPage);


        $warehouse_hours = [];
        foreach ($warehouse_forklift as $warehouse_id => $value) {
            foreach ($forkliftWorkingHours as $forkliftId => $wh) {
                if (in_array($forkliftId, $value)) {
                    if (!isset($warehouse_hours[$warehouse_id])) {
                        $warehouse_hours[$warehouse_id] = 0;
                    }
                    $warehouse_hours[$warehouse_id] += $wh;
                }
            }
        }
        // dd($finalScores);

        $warehouse_scores = [];
        foreach ($warehouse_forklift as $warehouse_id => $forks) {
            $details = [
                "impacts" => 0,
                "daily_checklist" => 0,
                "hardBraking" => 0,
                "documentation" => 0,
                "speeding" => 0,
                "idling" => 0,
                "hardCornering" => 0,
                "excessiveAcceleration" => 0,
            ];
            foreach ($forks as $counter => $forkId) {

                if (isset($finalScores[$forkId])) {
                    $details['impacts'] += $finalScores[$forkId]['details']['impacts'];
                    $details['daily_checklist'] += $finalScores[$forkId]['details']['daily_checklist'];
                    $details['hardBraking'] += $finalScores[$forkId]['details']['hardBraking'];
                    $details['documentation'] += $finalScores[$forkId]['details']['documentation'];
                    $details['speeding'] += $finalScores[$forkId]['details']['speeding'];
                    $details['idling'] += $finalScores[$forkId]['details']['idling'];
                    $details['hardCornering'] += $finalScores[$forkId]['details']['hardCornering'];
                    $details['excessiveAcceleration'] += $finalScores[$forkId]['details']['excessiveAcceleration'];
                } else {
                    // dd($forkId);
                }
            }
            $details['impacts'] = $details['impacts'] / count($forks);
            $details['daily_checklist'] = $details['daily_checklist'] / count($forks);
            $details['hardBraking'] = $details['hardBraking'] / count($forks);
            $details['documentation'] = $details['documentation'] / count($forks);
            $details['speeding'] = $details['speeding'] / count($forks);
            $details['idling'] = $details['idling'] / count($forks);
            $details['hardCornering'] = $details['hardCornering'] / count($forks);
            $details['excessiveAcceleration'] = $details['excessiveAcceleration'] / count($forks);
            $warehouse_scores[$warehouse_id]['final'] = $total = array_sum($details);
            $warehouse_scores[$warehouse_id]['details'] = $details;
        }
        // dd($warehouse_scores);

        foreach ($response as $warehouse) {
            $warehouse->score_details = $warehouse_scores[$warehouse->id];
            $warehouse->hours = isset($warehouse_hours[$warehouse->id]) ? $warehouse_hours[$warehouse->id] : 0;
        }
        $from = date("Y-m-d", strtotime($from));
        $to = date("Y-m-d", strtotime($to . ' -1 day'));

        return view('user.historical.dashboard.scoring.warehouse', compact('response', 'parameters', 'from', 'to'));

        // dd($response[0]);
    }

    public function fuel(Request $request)
    {
        if ($request->ajax()) {
            $from = date('Y-m-d 04:00:00', strtotime($request->from));
            $to = date('Y-m-d 04:00:00', strtotime($request->to . " +1 day"));

            // dd($from,$to);
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            // dd(Auth::user()->company_id);
            $inspections = ForkliftInspection::whereIn('forklift_id', $forklift_ids)
                ->where('custom', 1)
                ->where('forklift_type', 'fuel')
                ->where('rotuine', 1)
                ->whereBetween('created_at', [$from, $to])
                ->with('forklift.company', 'operator', 'bad', 'group', 'subgroup')
                ->orderBy('created_at', 'desc')
                ->get();

            return DataTables::of($inspections)->make(true);
        }



        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        return view('user.historical.dashboard.geoliftcheck.fuel_inspections', compact('warehouses'));
    }

    public function electric(Request $request)
    {
        if ($request->ajax()) {
            $from = date('Y-m-d 04:00:00', strtotime($request->from));
            $to = date('Y-m-d 04:00:00', strtotime($request->to . " +1 day"));
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)
                ->where([
                    ['custom', 1],
                    ['forklift_type', 'electric'],
                    ['rotuine', 1]
                ])
                ->whereBetween('created_at', [$from, $to])
                ->with(['forklift.warehouse', 'operator', 'bad', 'group', 'subgroup'])
                ->orderByDesc('created_at')
                ->get();

            return DataTables::of($users)->make(true);
        }



        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        return view('user.historical.dashboard.geoliftcheck.electric_inspections', compact('warehouses'));
    }
}
