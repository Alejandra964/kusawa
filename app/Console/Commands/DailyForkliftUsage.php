<?php

namespace App\Console\Commands;

use App\Models\Maintenance;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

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
                'usage_date' => $from->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->aggregateWarehouseUsage($from);

        $this->info('Daily forklift usage data saved successfully.');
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

            if ($position && isset($position->attributes)) {
                $attributes = json_decode($position->attributes);

                if (isset($attributes->totalDistance)) {
                    $totalDistance += $attributes->totalDistance;
                }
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
        $today = now()->toDateString();

        foreach ($events as $event) {
            $maintenanceCount += Maintenance::where('forklift_id', $event->forklift_id)
                ->where('status', 1)
                ->whereDate('created_at', $today)
                ->count();
        }
        return $maintenanceCount;
    }

    private function aggregateWarehouseUsage($from)
    {
        $warehouseIds = DB::table('warehouses')->pluck('id');

        foreach ($warehouseIds as $warehouseId) {
            $forkliftUsages = DB::table('forklift_usages')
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
                $correctiveMaintenanceCount += $usage->corrective_maintenance_count;
                $preventiveMaintenanceCount += $usage->preventive_maintenance_count;
                $generalMaintenanceCount += $usage->general_maintenance_count;

                if (!in_array($usage->forklift_id, $forkliftIds)) {
                    $forkliftIds[] = $usage->forklift_id;
                }

                $decodedOperatorIds = json_decode($usage->operator_ids, true);
                if (is_array($decodedOperatorIds)) {
                    $operatorIds = array_unique(array_merge($operatorIds, $decodedOperatorIds));
                } else {
                    if (!in_array($usage->operator_ids, $operatorIds)) {
                        $operatorIds[] = $usage->operator_ids;
                    }
                }
            }

            $potentialUtilization = $potentialUtilization / count($forkliftUsages);
            $productivity = $productivity / count($forkliftUsages);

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
                'usage_date' => $from->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}