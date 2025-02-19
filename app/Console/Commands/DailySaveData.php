<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DailySaveData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:daily-save-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Save daily forklift usage data into the forklift_usages table';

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

                // Count specific events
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
                    // case 'maintenance':
                    //     if ($event->attributes->maintenance_type == 'corrective') {
                    //         $correctiveMaintenanceCount++;
                    //     } elseif ($event->attributes->maintenance_type == 'preventive') {
                    //         $preventiveMaintenanceCount++;
                    //     } else {
                    //         $generalMaintenanceCount++;
                    //     }
                    //     break;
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
        //hours value will be used from position attributes
        $workingHours = 0;
        $ignitionOnTime = null;

        foreach ($events as $event) {
            if ($event->event_type == 'ignitionOn') {
                $ignitionOnTime = $event->event_time;
            } elseif ($event->event_type == 'ignitionOff' && $ignitionOnTime) {
                $workingHours += Carbon::parse($event->event_time)->diffInHours($ignitionOnTime);
                $ignitionOnTime = null;
            }
        }

        return $workingHours;
    }

    /**
     * Calculate displacement hours based on events.
     *
     * @param \Illuminate\Support\Collection $events
     * @return float
     */
    private function calculateDisplacementHours($events)
    {
        // Example logic: Sum of time differences when the forklift is moving

        //IO449 VALUE WILL BE USED
        $displacementHours = 0;
        $lastMovementTime = null;

        foreach ($events as $event) {
            if ($event->event_type == 'movementStart') {
                $lastMovementTime = $event->event_time;
            } elseif ($event->event_type == 'movementEnd' && $lastMovementTime) {
                $displacementHours += Carbon::parse($event->event_time)->diffInHours($lastMovementTime);
                $lastMovementTime = null;
            }
        }

        return $displacementHours;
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