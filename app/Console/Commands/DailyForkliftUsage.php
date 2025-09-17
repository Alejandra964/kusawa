<?php

namespace App\Console\Commands;

use App\Models\Forklift;
use App\Models\ForkliftUsage;
use App\Services\tc_DeviceService;
use App\Models\Maintenance;
use App\Models\Shift;
use App\Services\TcDeviceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use DateTime;

class DailyForkliftUsage extends Command
{
    protected $signature = 'app:daily-forklift-usage';

    protected $description = 'Command description';


    protected $deviceService;


    public function __construct(TcDeviceService $deviceService)
    {
        parent::__construct();
        $this->deviceService = $deviceService;
    }




    public function handle()
    {
        $from = Carbon::yesterday()->setHour(4)->setMinute(0)->setSecond(0);
        $to = Carbon::now()->setHour(4)->setMinute(0)->setSecond(0);

        // $from = Carbon::now()->subDay()->setHour(4)->setMinute(0)->setSecond(0);
        // $to = Carbon::now()->subDays(3)->setHour(4)->setMinute(0)->setSecond(0);


        // $forkliftUsages = DB::table('forklift_usages')
        //         ->whereJsonContains('warehouse_ids', 3)
        //         ->get();

        // dd($forkliftUsages);
        $totalHoursByCompany = Shift::select('company_id', DB::raw('SUM(hours) as total_hours'))
            ->groupBy('company_id')
            ->pluck('total_hours', 'company_id');
        // dd($totalHoursByCompany);

        $startDate = new DateTime($from);
        $endDate = new DateTime($to);
        $forkliftIds = Forklift::pluck('id');
        $forkliftDevices = Forklift::with('device')->whereHas('device')->get();
        $deviceIds = $forkliftDevices->pluck('device.tc_device_id')->toArray();

        $deviceIdsFormatted = implode('&', array_map(fn($id) => "deviceId=$id", $deviceIds));
        // dd($forkliftIds);
        // ForkliftUsage::where('usage_date',$from->toDateString())->delete();
        $fromDate = $startDate->format('Y-m-d') . 'T04:00:00Z';
        $toDate = $endDate->format('Y-m-d') . 'T04:00:00Z';
        // dd($from, $to,$fromDate,$toDate);

        $tripData = $this->deviceService->summary($deviceIdsFormatted, $fromDate, $toDate);
        $tripData = collect($tripData);

        // dd($forkliftDevices->toArray());


        foreach ($forkliftIds as $forkliftId) {

            $events = DB::table('events')
                ->where('forklift_id', $forkliftId)
                ->whereBetween('event_time', [$from, $to])
                ->get();

            // dd($events->toArray(),$forkliftId,count($events));
            $operatorIds = [];
            $warehouseIds = [];
            $workingHours = 0;
            $displacementHours = 0;
            $inspectionCount = 0;
            $impactCount = 0;
            $idlingCount = 0;
            $overspeedCount = 0;
            $harshBrakingCount = 0;
            $harshCorneringCount = 0;
            $excessiveAccelerationCount = 0;
            $geofenceExitCount = 0;
            $ignitionContactCount = 0;
            $correctiveMaintenanceCount = 0;
            $preventiveMaintenanceCount = 0;
            $generalMaintenanceCount = 0;
            $travelingHours = 0;

            $inspectionCount = DB::table('forklift_inspections')
                ->where('rotuine', 1)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->where('forklift_id', $forkliftId)
                ->count();



            $device = null;
            $forklift = null;
            foreach ($forkliftDevices as $fork) {
                if ($fork->id == $forkliftId) {
                    if ($fork->device != null) {
                        $device = $fork->device->tc_device_id;
                        $forklift = $fork;
                        break;
                    }
                }
            }
            if ($forklift == null) {
                continue;
            }

            if ($device != null) {
                $deviceData = $tripData->where('deviceId', $device)->first();
                if ($deviceData) {
                    // dd($deviceData);
                    $distanceInKm = $deviceData->distance / 1000;
                    $travelingHours = $distanceInKm;
                }
            }

            foreach ($events as $event) {
                if (!in_array($event->operator_id, $operatorIds)) {
                    $operatorIds[] = $event->operator_id;
                }
                if (!in_array($event->warehouse_id, $warehouseIds)) {
                    $warehouseIds[] = $event->warehouse_id;
                }

                switch ($event->event_type) {
                    case 'hardBraking':
                        $harshBrakingCount++;
                        break;
                    case 'hardAcceleration':
                        $excessiveAccelerationCount++;
                        break;
                    case 'crash detection':
                        $impactCount++;
                        break;
                    case 'OverSpeed':
                        $overspeedCount++;
                        break;
                    case 'Idle':
                        $idlingCount++;
                        break;
                    case 'hardCornering':
                        $harshCorneringCount++;
                        break;
                    case 'geofenceExit':
                        $geofenceExitCount++;
                        break;
                    case 'ignitionOff':
                        break;
                    case 'ignitionOn':
                        $ignitionContactCount++;
                        break;
                    default:
                        break;
                }
            }

            $workingHours = $this->calculateWorkingHours($events);
            $displacementHours = $this->calculateDisplacementHours($events);
            $generalMaintenanceCount = $this->calculateGeneralMaintenanceCount($events);

            $potentialUtilization = ($workingHours / 24) * 100;

            $productivity = $this->calculateProductivity($events);


            $operating_hours = $totalHoursByCompany[$forklift->company_id] ?? 8;
            $working_productivity = $workingHours * 100 / ($operating_hours);
            $driving_productivity = $operating_hours > 0 ? $displacementHours * 100 / ($operating_hours ?? 8) : 0;


            DB::table('forklift_usages')->insert([
                'forklift_id' => $forkliftId,
                'operator_ids' => json_encode($operatorIds),
                'warehouse_ids' => json_encode($warehouseIds),
                'working_hours' => $workingHours,
                'displacement_hours' => $displacementHours,
                'potential_utilization' => $potentialUtilization,
                'inspection_count' => $inspectionCount,
                'impact_count' => $impactCount,
                'idling_count' => $idlingCount,
                'overspeed_count' => $overspeedCount,
                'harsh_braking_count' => $harshBrakingCount,
                'harsh_cornering_count' => $harshCorneringCount,
                'excessive_acceleration_count' => $excessiveAccelerationCount,
                'geofence_exit_count' => $geofenceExitCount,
                'ignition_contact_count' => $ignitionContactCount,
                'productivity' => $productivity,
                'operating_hours' => $operating_hours,
                'working_productivity' => $working_productivity,
                'driving_productivity' => $driving_productivity,
                'corrective_maintenance_count' => $correctiveMaintenanceCount,
                'preventive_maintenance_count' => $preventiveMaintenanceCount,
                'general_maintenance_count' => $generalMaintenanceCount,
                'traveling_hours' => $travelingHours,
                'usage_date' => $from->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->aggregateWarehouseUsage($from);

        $this->info('Daily forklift usage data saved successfully.');
    }

    private function calculateWorkingHours($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }

        $sortedEvents = $events->sortBy('event_time');

        $firstEvent = $sortedEvents->first();
        $lastEvent = $sortedEvents->last();

        $firstPosition = json_decode($firstEvent->position);
        $lastPosition = json_decode($lastEvent->position);

        $firstAttributes = json_decode($firstPosition->attributes ?? '{}');
        $lastAttributes = json_decode($lastPosition->attributes ?? '{}');

        $startHours = $firstAttributes->hours ?? 0;
        $endHours = $lastAttributes->hours ?? 0;

        $workingHours = ($endHours - $startHours) / 3600000;

        return max($workingHours, 0);
    }

    private function calculateDisplacementHours($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }

        $sortedEvents = $events->sortBy('event_time');

        $firstEvent = $sortedEvents->first();
        $lastEvent = $sortedEvents->last();

        $firstPosition = json_decode($firstEvent->position);
        $lastPosition = json_decode($lastEvent->position);

        $firstAttributes = json_decode($firstPosition->attributes ?? '{}');
        $lastAttributes = json_decode($lastPosition->attributes ?? '{}');

        $startDisplacement = $firstAttributes->io449 ?? 0;
        $endDisplacement = $lastAttributes->io449 ?? 0;

        $displacementHours = ($endDisplacement - $startDisplacement) / 3600;

        return max($displacementHours, 0);
    }

    private function calculateProductivity($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }

        $workingHours = $this->calculateWorkingHours($events);

        $operatorIds = [];

        foreach ($events as $event) {
            if (!in_array($event->operator_id, $operatorIds)) {
                $operatorIds[] = $event->operator_id;
            }
        }
        $operatorIds = array_unique($operatorIds);

        $totalOperatingHours = 0;
        foreach ($operatorIds as $operatorId) {
            $operator = DB::table('users')
                ->where('id', $operatorId)
                ->where('type', 'Forklift Operator')
                ->first();

            if ($operator) {
                $shift = DB::table('shifts')
                    ->where('id', $operator->shift_id)
                    ->first();
                $totalOperatingHours += !empty($shift) && !empty($shift->hours) ? $shift->hours : 8;
            }
        }

        $totalOperatingHours = min($totalOperatingHours, 24);

        $productivity = $totalOperatingHours > 0 ? ($workingHours / $totalOperatingHours) * 100 : 0;

        return $productivity;
    }

    /**
     * Calculate general maintenance count based on events.
     *
     * @param \Illuminate\Support\Collection $events
     * @return int
     */
    private function calculateGeneralMaintenanceCount($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }

        $maintenanceCount = 0;
        $today = now()->toDateString();

        foreach ($events as $event) {
            $maintenanceCount += Maintenance::where('forklift_id', $event->forklift_id)
                ->where('status', 1)
                ->whereDate('completed_at', $today)
                ->count();
        }
        return $maintenanceCount;
    }

    /**
     * Aggregate warehouse usage data.
     *
     * @param Carbon $from
     */
    private function aggregateWarehouseUsage($from)
    {
        $warehouseIds = DB::table('warehouses')->pluck('id');

        foreach ($warehouseIds as $warehouseId) {
            $forkliftUsages = DB::table('forklift_usages')
                ->where('created_at', '>', $from)
                ->whereJsonContains('warehouse_ids', $warehouseId)
                ->get();

            if ($forkliftUsages->isEmpty()) {
                continue;
            }

            $workingHours = 0;
            $displacementHours = 0;
            $potentialUtilization = 0;
            $inspectionCount = 0;
            $impactCount = 0;
            $idlingCount = 0;
            $overspeedCount = 0;
            $harshBrakingCount = 0;
            $harshCorneringCount = 0;
            $excessiveAccelerationCount = 0;
            $geofenceExitCount = 0;
            $ignitionContactCount = 0;
            $productivity = 0;
            $correctiveMaintenanceCount = 0;
            $preventiveMaintenanceCount = 0;
            $generalMaintenanceCount = 0;
            $operating_hours = 0;
            $working_productivity = 0;
            $driving_productivity = 0;

            $forkliftIds = [];
            $operatorIds = [];

            foreach ($forkliftUsages as $usage) {
                $workingHours += $usage->working_hours;
                $displacementHours += $usage->displacement_hours;
                $potentialUtilization += $usage->potential_utilization;
                $inspectionCount += $usage->inspection_count;
                $impactCount += $usage->impact_count;
                $idlingCount += $usage->idling_count;
                $overspeedCount += $usage->overspeed_count;
                $harshBrakingCount += $usage->harsh_braking_count;
                $harshCorneringCount += $usage->harsh_cornering_count;
                $excessiveAccelerationCount += $usage->excessive_acceleration_count;
                $geofenceExitCount += $usage->geofence_exit_count;
                $ignitionContactCount += $usage->ignition_contact_count;
                $productivity += $usage->productivity;
                $operating_hours += $usage->operating_hours ?? 0;
                $working_productivity += $usage->working_productivity ?? 0;
                $driving_productivity += $usage->driving_productivity ?? 0;
                $correctiveMaintenanceCount += $usage->corrective_maintenance_count;
                $preventiveMaintenanceCount += $usage->preventive_maintenance_count;
                $generalMaintenanceCount += $usage->general_maintenance_count;
                if ($usage->operator_ids && is_array($usage->operator_ids)) {
                    $operatorIds = array_unique(array_merge($operatorIds, $usage->operator_ids));
                }
                $forkliftIds = array_unique(array_merge($forkliftIds, [$usage->forklift_id]));
            }

            $potentialUtilization = $potentialUtilization / count($forkliftUsages);
            $productivity = $productivity / count($forkliftUsages);
            $working_productivity = $working_productivity / count($forkliftUsages);
            $driving_productivity = $driving_productivity / count($forkliftUsages);

            DB::table('warehouse_usages')->insert([
                'warehouse_id' => $warehouseId,
                'forklift_ids' => json_encode($forkliftIds),
                'operator_ids' => json_encode($operatorIds),
                'working_hours' => $workingHours,
                'displacement_hours' => $displacementHours,
                'potential_utilization' => $potentialUtilization,
                'inspection_count' => $inspectionCount,
                'impact_count' => $impactCount,
                'idling_count' => $idlingCount,
                'overspeed_count' => $overspeedCount,
                'harsh_braking_count' => $harshBrakingCount,
                'harsh_cornering_count' => $harshCorneringCount,
                'excessive_acceleration_count' => $excessiveAccelerationCount,
                'geofence_exit_count' => $geofenceExitCount,
                'ignition_contact_count' => $ignitionContactCount,
                'productivity' => $productivity,
                'operating_hours' => $operating_hours,
                'working_productivity' => $working_productivity,
                'driving_productivity' => $driving_productivity,
                'usage_date' => $from->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
