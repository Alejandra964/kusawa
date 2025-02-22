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
use Yajra\DataTables\DataTables;

class DashboardController extends Controller
{
    public function performanceForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $forklift = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->with('forklift.daily_checklist')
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
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse')
            ->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
            ->paginate($request->input('perPage', 10));

        // if ($request->by_warehouse) {

        // }
        return view('user.historical.dashboard.performance.forklift', compact('forklift', 'from', 'to'));
    }

    public function performanceOperator(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $operator = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(operator_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(DB::raw('(SELECT operator_usages.operator_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM operator_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY operator_usages.operator_id) as warehouse_names'), 'operator_usages.operator_id', '=', 'warehouse_names.operator_id')
            ->select('operator_usages.*', 'users.name', 'warehouse_names.warehouse_names')
            ->paginate($request->input('perPage', 10));
        // dd($operator);
        return view('user.historical.dashboard.performance.operator', compact('operator', 'from', 'to'));
    }

    public function performanceWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->paginate($request->input('perPage', 10));
        // dd($warehouse);
        return view('user.historical.dashboard.performance.warehouse', compact('warehouse', 'from', 'to'));
    }

    public function productivityForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $forklift = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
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
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse')
            ->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
            ->paginate($request->input('perPage', 10));
        // dd($forklift);
        return view('user.historical.dashboard.productivity.forklift', compact('forklift', 'from', 'to'));
    }

    public function productivityOperator(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $operator = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(operator_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(DB::raw('(SELECT operator_usages.operator_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM operator_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY operator_usages.operator_id) as warehouse_names'), 'operator_usages.operator_id', '=', 'warehouse_names.operator_id')
            ->select('operator_usages.*', 'users.name', 'warehouse_names.warehouse_names')
            ->paginate($request->input('perPage', 10));
        // dd($operator);
        return view('user.historical.dashboard.productivity.operator', compact('operator', 'from', 'to'));
    }

    public function productivityWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->paginate($request->input('perPage', 10));
        // dd($warehouse);
        return view('user.historical.dashboard.productivity.warehouse', compact('warehouse', 'from', 'to'));
    }

    public function maintenanceForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $forklift = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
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
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse')
            ->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
            ->paginate($request->input('perPage', 10));
        // dd($forklift);
        return view('user.historical.dashboard.maintenance.forklift', compact('forklift', 'from', 'to'));
    }

    public function maintenanceWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();
        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->paginate($request->input('perPage', 10));
        // dd($warehouse);
        return view('user.historical.dashboard.maintenance.warehouse', compact('warehouse', 'from', 'to'));
    }

    public function scoringForklift(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');

        $forklift = ForkliftUsage::whereBetween('forklift_usages.usage_date', [$from, $to])
            ->with('forklift.daily_checklist')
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
            ->with('forklift', 'forklift.device', 'forklift.company', 'forklift.warehouse')
            ->select('forklift_usages.*', 'operator_names.operator_names', 'warehouse_names.warehouse_names')
            ->paginate($request->input('perPage', 10));
        // dd($forklift);
        return view('user.historical.dashboard.scoring.forklift', compact('forklift', 'from', 'to'));
    }

    public function scoringOperator(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $operator = OperatorUsage::whereBetween('operator_usages.usage_date', [$from, $to])
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(operator_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->leftJoin('users', 'operator_usages.operator_id', '=', 'users.id')
            ->leftJoin(DB::raw('(SELECT operator_usages.operator_id, GROUP_CONCAT(warehouses.name) as warehouse_names 
                                FROM operator_usages 
                                LEFT JOIN warehouses ON JSON_CONTAINS(operator_usages.warehouse_ids, CAST(warehouses.id AS JSON)) 
                                GROUP BY operator_usages.operator_id) as warehouse_names'), 'operator_usages.operator_id', '=', 'warehouse_names.operator_id')
            ->select('operator_usages.*', 'users.name', 'warehouse_names.warehouse_names')
            ->paginate($request->input('perPage', 10));
        // dd($operator);
        return view('user.historical.dashboard.scoring.operator', compact('operator', 'from', 'to'));
    }

    public function scoringWarehouse(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::yesterday()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id')->toArray();

        $warehouse = WarehouseUsage::whereBetween('usage_date', [$from, $to])->with('warehouse')
            ->where(function ($query) use ($forklift_ids) {
                foreach ($forklift_ids as $id) {
                    $query->orWhereRaw("JSON_CONTAINS(warehouse_usages.forklift_ids, ?, '$')", [json_encode($id)]);
                }
            })
            ->paginate($request->input('perPage', 10));
        // dd($warehouse);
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
