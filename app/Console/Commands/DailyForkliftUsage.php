<?php

namespace App\Console\Commands;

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
        $from = Carbon::yesterday()->startOfDay()->toDateTimeString();
        $to = Carbon::yesterday()->endOfDay()->toDateTimeString();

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
    private function calculateProductivity($events)
    {
        // Example logic: Number of tasks completed per working hour
        $taskCount = $events->where('event_type', 'taskCompleted')->count();
        $workingHours = $this->calculateWorkingHours($events);

        return $workingHours > 0 ? $taskCount / $workingHours : 0;
    }
}
