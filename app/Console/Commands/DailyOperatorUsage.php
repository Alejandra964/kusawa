<?php

namespace App\Console\Commands;

use App\Models\Forklift;
use App\Models\Shift;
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


            // $shifts = Shift::where('company_id', )->get();
            $opreratorShifts = DB::table('users')->where('type','Forklift Operator')
            ->join('shifts', 'users.shift_id', '=', 'shifts.id')
            // ->get()
            // ->select('users.id', 'shifts.hours')
            ->pluck( 'shifts.hours','users.id');
            // dd($results);


            $operators = DB::table('users')
                ->whereNotNull('ibutton_key')
                ->pluck('ibutton_key', 'id');

            $eventCounts = DB::table('events')->whereBetween('event_time', [$fromDate, $toDate])
                ->selectRaw(
                    'operator_id, 
                COUNT(CASE WHEN event_type = "crash detection" THEN 1 END) as impact_count,
                COUNT(CASE WHEN event_type = "Idle" THEN 1 END) as idling_count,
                COUNT(CASE WHEN event_type = "OverSpeed" THEN 1 END) as overspeed_count,
                COUNT(CASE WHEN event_type = "hardBraking" THEN 1 END) as harsh_braking_count,
                COUNT(CASE WHEN event_type = "hardCornering" THEN 1 END) as harsh_cornering_count,
                COUNT(CASE WHEN event_type = "hardAcceleration" THEN 1 END) as excessive_acceleration_count,
                COUNT(CASE WHEN event_type = "geofenceExit" THEN 1 END) as geofence_exit_count,
                COUNT(CASE WHEN event_type = "ignitionOn" THEN 1 END) as ignition_contact_count'
                )
                ->groupBy('operator_id')
                ->get()
                ->keyBy('operator_id');

            // dd($eventCounts);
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
                    ->whereRaw('JSON_EXTRACT(JSON_UNQUOTE(JSON_EXTRACT(position, "$.attributes")), "$.driverUniqueId") = ?', [$ibuttonKey])
                    ->orderBy('event_time')
                    ->get();

                $workingHours = $this->calculateWorkingHours($filteredEvents);
                $displacementHours = $this->calculateDisplacementHours($filteredEvents);
                $productivity = $this->calculateProductivity($filteredEvents,$workingHours);
                $productivity = $productivity > 100 ? 100 : $productivity;

                $operating_hours = $opreratorShifts[$operatorId] ?? 8;
                $working_productivity = $workingHours * 100  / $operating_hours;
                $working_productivity = $working_productivity > 100 ? 100 : $working_productivity;
                $driving_productivity = $working_productivity;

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
                    'operating_hours' => $operating_hours,
                    'working_productivity' => $working_productivity,
                    'driving_productivity' => $driving_productivity,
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
                'operating_hours',
                'working_productivity',
                'driving_productivity',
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


    public function calculateWorkingHours($events)
    {

        $operatorWorkingHours = [];
        $lastOperatorForklift = [];
        $total_hours = 0;

        foreach ($events as $event) {
            $position = json_decode($event->position, true);
            $attributes = json_decode($position['attributes'] ?? '{}', true);

            $currentIo449 = $attributes['io449'] ?? 0;
            $operatorId = $event->operator_id;
            $forkliftId = $event->forklift_id;

            // dd($events->toArray());
            // Initialize if not exists
            if (!isset($operatorWorkingHours[$operatorId])) {
                $operatorWorkingHours[$operatorId] = [
                    'total_hours' => 0,
                    'forklifts' => []
                ];
            }

            if (!isset($operatorWorkingHours[$operatorId]['forklifts'][$forkliftId])) {
                $operatorWorkingHours[$operatorId]['forklifts'][$forkliftId] = [
                    'hours' => 0,
                    'last_io449' => null
                ];
            }

            $currentForkliftData = &$operatorWorkingHours[$operatorId]['forklifts'][$forkliftId];

            // If we have a previous reading for this operator/forklift combo
            if ($currentForkliftData['last_io449'] !== null) {
                $hoursDifference = ($currentIo449 - $currentForkliftData['last_io449']) / 3600;

                // Only add positive differences (ignore counter resets or invalid data)
                if ($hoursDifference > 0) {
                    $currentForkliftData['hours'] += $hoursDifference;
                    $total_hours += $hoursDifference;
                }
            }

            // Update last io449 value for this operator/forklift combo
            $currentForkliftData['last_io449'] = $currentIo449;
        }

         

        return $total_hours;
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

    private function calculateProductivity($events,$workingHours)
    {
        if ($events->isEmpty()) {
            return 0;
        }
        // $workingHours = $this->calculateWorkingHours($events);

        $operatorId = $events->first()->operator_id;

        $operator = DB::table('users')
            ->where('id', $operatorId)
            ->where('type', 'Forklift Operator')
            ->first();

        $totalOperatingHours = 0;
        if ($operator) {
            $shift = DB::table('shifts')
                ->where('id', $operator->shift_id)
                ->first();

            $totalOperatingHours += !empty($shift) && !empty($shift->hours) ? $shift->hours : 8;
        }

        $totalOperatingHours = min($totalOperatingHours, 24);

        $productivity = $totalOperatingHours > 0 ? ($workingHours / $totalOperatingHours) * 100 : 0;

        return $productivity;
    }
}
