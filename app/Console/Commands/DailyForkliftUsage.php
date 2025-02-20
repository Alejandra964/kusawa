<?php

namespace App\Console\Commands;

use App\Models\Maintenance;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DailyForkliftUsage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:daily-forklift-usage';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        try {
            $from = Carbon::yesterday()->setHour(4)->setMinute(0)->setSecond(0);
            $to = Carbon::now()->setHour(4)->setMinute(0)->setSecond(0);

            $forkliftIds = DB::table('forklifts')
                ->pluck('id');

            foreach ($forkliftIds as $forkliftId) {
                $events = DB::table('events')
                    ->where('forklift_id', $forkliftId)
                    ->whereBetween('event_time', [$from, $to])
                    ->get();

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
                    'corrective_maintenance_count' => $correctiveMaintenanceCount,
                    'preventive_maintenance_count' => $preventiveMaintenanceCount,
                    'general_maintenance_count' => $generalMaintenanceCount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->aggregateWarehouseUsage();

            $this->info('Daily forklift usage data saved successfully.');
        } catch (\Throwable $th) {
            Log::error("Daily Forklift Usage Error: " .  $th->getMessage());
        }
    }

    /**
     * Calculate working hours based on events.
     *
     * @param \Illuminate\Support\Collection $events
     * @return float
     */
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

    /**
     * Calculate displacement hours based on events.
     *
     * @param \Illuminate\Support\Collection $events
     * @return float
     */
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

        $displacementHours = ($endDisplacement - $startDisplacement) / 3600000;

        return max($displacementHours, 0);
    }


    /**
     * Calculate productivity based on events.
     *
     * @param \Illuminate\Support\Collection $events
     * @return float
     */
    /**
     * Calculate productivity based on events.
     *
     * @param \Illuminate\Support\Collection $events
     * @return float
     */
    private function calculateProductivity($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }

        $totalDistance = 0;
        foreach ($events as $event) {
            $position = json_decode($event->position);
            if (isset($position->attributes->totalDistance)) {
                $totalDistance += $position->attributes->totalDistance;
            }
        }

        $totalDistance = $totalDistance / 1000;

        $workingHours = $this->calculateWorkingHours($events);

        $productivity = $workingHours > 0 ? $totalDistance / $workingHours : 0;
        return $productivity;
    }

    private function calculateGeneralMaintenanceCount($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }
        $maintenanceCount = 0;
        foreach ($events as $event) {
            $maintenanceCount += Maintenance::where('forklift_id', $event->forklift_id)
                ->where('status', 1)
                ->count();
        }
        return $maintenanceCount;
    }

    private function aggregateWarehouseUsage()
    {
        $warehouseUsages = DB::table('forklift_usages')
            ->join('warehouses', 'forklift_usages.warehouse_ids', '=', 'warehouses.id')
            ->select(
                'warehouses.id as warehouse_id',
                DB::raw('SUM(forklift_usages.working_hours) as working_hours'),
                DB::raw('SUM(forklift_usages.displacement_hours) as displacement_hours'),
                DB::raw('AVG(forklift_usages.potential_utilization) as potential_utilization'),
                DB::raw('SUM(forklift_usages.inspection_count) as inspection_count'),
                DB::raw('SUM(forklift_usages.impact_count) as impact_count'),
                DB::raw('SUM(forklift_usages.idling_count) as idling_count'),
                DB::raw('SUM(forklift_usages.overspeed_count) as overspeed_count'),
                DB::raw('SUM(forklift_usages.harsh_braking_count) as harsh_braking_count'),
                DB::raw('SUM(forklift_usages.harsh_cornering_count) as harsh_cornering_count'),
                DB::raw('SUM(forklift_usages.excessive_acceleration_count) as excessive_acceleration_count'),
                DB::raw('SUM(forklift_usages.geofence_exit_count) as geofence_exit_count'),
                DB::raw('SUM(forklift_usages.ignition_contact_count) as ignition_contact_count'),
                DB::raw('AVG(forklift_usages.productivity) as productivity')
            )
            ->groupBy('warehouses.id')
            ->get();

        foreach ($warehouseUsages as $warehouseUsage) {
            DB::table('warehouse_usages')->insert([
                'warehouse_id' => $warehouseUsage->warehouse_id,
                'forklift_ids' => json_encode(DB::table('forklift_usages')
                    ->where('warehouse_ids', 'like', '%"' . $warehouseUsage->warehouse_id . '"%')
                    ->pluck('forklift_id')),
                'operator_ids' => json_encode(DB::table('forklift_usages')
                    ->where('warehouse_ids', 'like', '%"' . $warehouseUsage->warehouse_id . '"%')
                    ->pluck('operator_ids')),
                'working_hours' => $warehouseUsage->working_hours,
                'displacement_hours' => $warehouseUsage->displacement_hours,
                'potential_utilization' => $warehouseUsage->potential_utilization,
                'inspection_count' => $warehouseUsage->inspection_count,
                'impact_count' => $warehouseUsage->impact_count,
                'idling_count' => $warehouseUsage->idling_count,
                'overspeed_count' => $warehouseUsage->overspeed_count,
                'harsh_braking_count' => $warehouseUsage->harsh_braking_count,
                'harsh_cornering_count' => $warehouseUsage->harsh_cornering_count,
                'excessive_acceleration_count' => $warehouseUsage->excessive_acceleration_count,
                'geofence_exit_count' => $warehouseUsage->geofence_exit_count,
                'ignition_contact_count' => $warehouseUsage->ignition_contact_count,
                'productivity' => $warehouseUsage->productivity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
