<?php

namespace App\Repositories;

use App\Enums\CombatShiftStatus;
use App\DTOs\DutyReportCombatShiftDTO;
use App\Collections\DRCombatShiftDTOCollection;
use App\Enums\PositionTypesEnum;
use Carbon\Carbon;

class CombatShiftsRepository
{
    public function getClosedShiftIdsForPosition(int $positionId, Carbon $from, Carbon $to): array
    {
        return \DB::connection('mysql')
            ->table('combat_shifts')
            ->where('position_id', $positionId)
            ->where('status', CombatShiftStatus::CLOSED->value)
            ->whereNull('deleted_at')
            ->whereBetween('ended_at', [$from, $to])
            ->pluck('id')
            ->all();
    }

    public function getActiveShifts(): DRCombatShiftDTOCollection
    {
        $activeShifts = \DB::connection('mysql')
                ->table('combat_shifts as cs')
                ->join('positions as p', 'cs.position_id', '=', 'p.id')
                ->where('cs.status', CombatShiftStatus::OPENED->value)
                ->where('cs.deleted_at', null)
                ->select([
                    "cs.id as combat_shift_id",
                    "cs.position_id as position_id",
                    "p.name as position_name",
                    "p.type as type",
                    "p.team_number as team_number",
                    "cs.status as status",
                    "cs.user_id as user_id",
                    "cs.started_at as started_at"
                ])
                ->orderBy('p.type')
                ->get();

        $collection = new DRCombatShiftDTOCollection();

        foreach ($activeShifts as $activeShift) {
            $activeShiftDTO = new DutyReportCombatShiftDTO(
                $activeShift->combat_shift_id,
                $activeShift->position_id,
                $activeShift->position_name,
                PositionTypesEnum::from($activeShift->type),
                $activeShift->team_number,
                CombatShiftStatus::from($activeShift->status),
                $activeShift->user_id,
                $activeShift->started_at
            );

            $collection->push($activeShiftDTO);
        }

        return $collection;
    }
}
