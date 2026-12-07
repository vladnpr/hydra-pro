<?php

namespace Tests\Feature;

use App\Collections\AmmunitionRemainingDTOCollection;
use App\Collections\FPVDronesRemainingDTOCollection;
use App\Collections\FPVFlightDTOCollection;
use App\DTOs\DutyReportCombatShiftDTO;
use App\DTOs\FPVFlightDTO;
use App\Enums\CombatShiftStatus;
use App\Enums\PositionTypesEnum;
use App\Repositories\AmmunitionRepository;
use App\Repositories\CombatShiftsRepository;
use App\Repositories\FPVShiftDataRepository;
use App\Services\DutyReports\DutyReportsStrategy\FPVReportStrategy;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DutyReportShiftFlightsTest extends TestCase
{
    public function test_flights_from_closed_shifts_are_added_to_open_shift_report(): void
    {
        $from = Carbon::parse('2026-01-01');
        $to = Carbon::parse('2026-01-02');
        $shift = new DutyReportCombatShiftDTO(1, 10, 'Позиція', PositionTypesEnum::FPV, 1, CombatShiftStatus::OPENED, null, '2026-01-01 00:00:00');
        $remaining = new FPVDronesRemainingDTOCollection();

        $this->mock(CombatShiftsRepository::class)->shouldReceive('getClosedShiftIdsForPosition')
            ->once()->with(10, $from, $to)->andReturn([2, 3]);
        $repository = $this->mock(FPVShiftDataRepository::class);
        $repository->shouldReceive('getFPVDronesRemaining')->once()->with(1)->andReturn($remaining);
        $repository->shouldReceive('getFPVFlights')->times(3)->andReturnUsing(
            fn ($actualFrom, $actualTo, $id) => new FPVFlightDTOCollection([
                new FPVFlightDTO($id, $from, '', '', $id === 2 ? 'влучання' : 'втрата', '', '', '', null),
            ])
        );
        $this->mock(AmmunitionRepository::class)->shouldReceive('getAmmunitionRemaining')
            ->once()->with(1)->andReturn(new AmmunitionRemainingDTOCollection());

        $report = app(FPVReportStrategy::class)->getReport($shift, $from, $to);

        $this->assertSame($remaining, $report->getDronesRemainingCollection());
        $this->assertEquals(['Всього вильотів' => 3, 'втрата' => 2, 'влучання' => 1], $report->getFlights());
    }

    public function test_closed_shift_lookup_filters_position_status_period_and_deleted_records(): void
    {
        config(['database.connections.mysql' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        DB::purge('mysql');
        Schema::connection('mysql')->create('combat_shifts', function (Blueprint $table) {
            $table->integer('id');
            $table->integer('position_id');
            $table->string('status');
            $table->dateTime('ended_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
        });
        DB::connection('mysql')->table('combat_shifts')->insert([
            ['id' => 1, 'position_id' => 10, 'status' => 'closed', 'ended_at' => '2026-01-01 00:00:00', 'deleted_at' => null],
            ['id' => 2, 'position_id' => 10, 'status' => 'closed', 'ended_at' => '2026-01-02 00:00:00', 'deleted_at' => null],
            ['id' => 3, 'position_id' => 10, 'status' => 'closed', 'ended_at' => '2025-12-31 23:59:59', 'deleted_at' => null],
            ['id' => 4, 'position_id' => 11, 'status' => 'closed', 'ended_at' => '2026-01-01 12:00:00', 'deleted_at' => null],
            ['id' => 5, 'position_id' => 10, 'status' => 'opened', 'ended_at' => '2026-01-01 12:00:00', 'deleted_at' => null],
            ['id' => 6, 'position_id' => 10, 'status' => 'closed', 'ended_at' => '2026-01-01 12:00:00', 'deleted_at' => '2026-01-01 12:00:00'],
            ['id' => 7, 'position_id' => 10, 'status' => 'closed', 'ended_at' => '2026-01-02 00:00:01', 'deleted_at' => null],
        ]);

        $repository = new CombatShiftsRepository();
        $this->assertSame([1, 2], $repository->getClosedShiftIdsForPosition(10, Carbon::parse('2026-01-01'), Carbon::parse('2026-01-02')));
        $this->assertSame([], $repository->getClosedShiftIdsForPosition(12, Carbon::parse('2026-01-01'), Carbon::parse('2026-01-02')));
    }
}