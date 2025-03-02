<?php

namespace App\Console\Commands;

use App\Models\Forklift;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DailyOperatorUsage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:daily-operator-usage';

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
            $fromDate = Carbon::yesterday()->setHour(4)->setMinute(0)->setSecond(0);
            $toDate = Carbon::now()->setHour(4)->setMinute(0)->setSecond(0);

            $operators = DB::table('users')
                ->whereNotNull('ibutton_key')
                ->pluck('ibutton_key', 'id');

            $eventCounts = DB::table('events')->whereBetween('event_time', [$fromDate, $toDate])
                ->selectRaw(
                    'operator_id, 
                COUNT(CASE WHEN event_type = "impact" THEN 1 END) as impact_count,
                COUNT(CASE WHEN event_type = "idling" THEN 1 END) as idling_count,
                COUNT(CASE WHEN event_type = "overspeed" THEN 1 END) as overspeed_count,
                COUNT(CASE WHEN event_type = "harsh_braking" THEN 1 END) as harsh_braking_count,
                COUNT(CASE WHEN event_type = "harsh_cornering" THEN 1 END) as harsh_cornering_count,
                COUNT(CASE WHEN event_type = "excessive_acceleration" THEN 1 END) as excessive_acceleration_count,
                COUNT(CASE WHEN event_type = "geofence_exit" THEN 1 END) as geofence_exit_count,
                COUNT(CASE WHEN event_type = "ignition_contact" THEN 1 END) as ignition_contact_count'
                )
                ->groupBy('operator_id')
                ->get()
                ->keyBy('operator_id');

            $forkliftData = DB::table('events')
                ->whereBetween('event_time', [$fromDate, $toDate])
                ->select('operator_id', 'forklift_id', 'warehouse_id')
                ->get()
                ->groupBy('operator_id');

            $inspectionCounts = DB::table('forklift_inspections')
                ->where('rotuine', 1)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->select('forklift_id', DB::raw('COUNT(*) as inspection_count'))
                ->groupBy('forklift_id')
                ->pluck('inspection_count', 'forklift_id');

            $operatorUsages = [];
            foreach ($eventCounts as $operatorId => $data) {
                $forkliftIds = $forkliftData->get($operatorId, collect())->pluck('forklift_id')->unique()->values();
                $warehouseIds = $forkliftData->get($operatorId, collect())->pluck('warehouse_id')->unique()->values();

                $inspectionCount = $forkliftIds->sum(fn($id) => $inspectionCounts->get($id, 0));


                $ibuttonKey = $operators->get($operatorId);


                $filteredEvents = DB::table('events')
                    ->where('operator_id', $operatorId)
                    ->whereBetween('event_time', [$fromDate, $toDate])
                    ->whereRaw('JSON_EXTRACT(position, "$.attributes.driverUniqueId") = ?', [$ibuttonKey])
                    ->get();


                $workingHours = $this->calculateWorkingHours($filteredEvents);
                $displacementHours = $this->calculateDisplacementHours($filteredEvents);
                $productivity = $this->calculateProductivity($filteredEvents);

                $potentialUtilization = ($workingHours / 24) * 100;

                $operatorUsages[] = [
                    'operator_id' => $operatorId,
                    'created_at' => Carbon::today(),
                    'forklift_ids' => $forkliftIds->toJson(),
                    'warehouse_ids' => $warehouseIds->toJson(),
                    'inspection_count' => $inspectionCount,
                    'impact_count' => $data->impact_count,
                    'idling_count' => $data->idling_count,
                    'overspeed_count' => $data->overspeed_count,
                    'harsh_braking_count' => $data->harsh_braking_count,
                    'harsh_cornering_count' => $data->harsh_cornering_count,
                    'excessive_acceleration_count' => $data->excessive_acceleration_count,
                    'geofence_exit_count' => $data->geofence_exit_count,
                    'ignition_contact_count' => $data->ignition_contact_count,
                    'working_hours' => $workingHours,
                    'displacement_hours' => $displacementHours,
                    'productivity' => $productivity,
                    'potential_utilization' => $potentialUtilization,
                    'usage_date' => $fromDate->toDateString(),
                    'updated_at' => now()
                ];
            }

            DB::table('operator_usages')->upsert($operatorUsages, ['operator_id', 'created_at'], [
                'forklift_ids',
                'warehouse_ids',
                'inspection_count',
                'impact_count',
                'idling_count',
                'overspeed_count',
                'harsh_braking_count',
                'harsh_cornering_count',
                'excessive_acceleration_count',
                'geofence_exit_count',
                'ignition_contact_count',
                'working_hours',
                'displacement_hours',
                'productivity',
                'potential_utilization',
                'updated_at'
            ]);
            $this->info('Operator usage calculations completed.');
        } catch (\Throwable $th) {
            Log::error("Dailhy Operator Usage Error: " . $th->getMessage());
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

        $displacementHours = ($endDisplacement - $startDisplacement) / 3600;

        return max($displacementHours, 0);
    }

    /**
     * Calculate productivity based on events.
     *
     * @param \Illuminate\Support\Collection $events
     * @return float
     */
    // private function calculateProductivity($events)
    // {
    //     if ($events->isEmpty()) {
    //         return 0;
    //     }

    //     $totalDistance = 0;
    //     foreach ($events as $event) {
    //         $position = json_decode($event->position);

    //         if ($position && isset($position->attributes)) {
    //             $attributes = json_decode($position->attributes);

    //             if (isset($attributes->totalDistance)) {
    //                 $totalDistance += $attributes->totalDistance;
    //             }
    //         }
    //     }

    //     $totalDistance = $totalDistance / 1000;

    //     $workingHours = $this->calculateWorkingHours($events);

    //     $productivity = $workingHours > 0 ? $totalDistance / $workingHours : 0;
    //     return $productivity;
    // }

    /**
     * Calculate productivity based on working hours and operating hours.
     *
     * @param \Illuminate\Support\Collection $events
     * @return float
     */
    private function calculateProductivity($events)
    {
        if ($events->isEmpty()) {
            return 0;
        }
        $workingHours = $this->calculateWorkingHours($events);

        $operatorId = $events->first()->operator_id;

        $operator = DB::table('users')
            ->where('id', $operatorId)
            ->where('type', 'Forklift Operator')
            ->first();

        $totalOperatingHours = 0;
        if ($operator && $operator->shift_id) {
            $shift = DB::table('shifts')
                ->where('id', $operator->shift_id)
                ->first();

            if ($shift) {
                $totalOperatingHours = $shift->hours;
            }
        }
        
        $totalOperatingHours = min($totalOperatingHours, 24);

        $productivity = $totalOperatingHours > 0 ? ($workingHours / $totalOperatingHours) * 100 : 0;

        return $productivity;
    }
}
