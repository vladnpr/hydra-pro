<?php

namespace Tests\Feature;

use App\DTOs\CombatShiftDTO;
use App\Enums\PositionTypesEnum;
use App\Models\CombatShift;
use App\Models\ReconFlight;
use App\Models\User;
use App\Services\CombatShiftsAdminService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReconFlightsPaginationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private int $positionId;

    private int $droneId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $now = now();
        $this->positionId = DB::table('positions')->insertGetId([
            'name' => 'Recon position',
            'status' => true,
            'type' => PositionTypesEnum::RECON->value,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->droneId = $this->createDrone($this->positionId);
    }

    public function test_flights_are_paginated_in_stable_order_and_keep_query_parameters(): void
    {
        $shift = $this->createActiveShift();

        for ($flightNumber = 1; $flightNumber <= 27; $flightNumber++) {
            $this->createFlight($shift, $this->droneId, '2026-03-30 12:00:00', sprintf('flight-%02d', $flightNumber));
        }

        $firstPage = $this->actingAs($this->admin)->get(route('recon.flights.index', ['filter' => 'recent']));

        $firstPage->assertOk();
        $firstPage->assertSee('flight-27');
        $firstPage->assertSee('flight-03');
        $firstPage->assertDontSee('flight-02');
        $firstPage->assertDontSee('flight-01');
        $firstPage->assertSee('filter=recent');
        $firstPage->assertSee('page=2');
        $this->assertSame(1, substr_count($firstPage->getContent(), 'bg-light border-bottom'));

        $secondPage = $this->actingAs($this->admin)->get(route('recon.flights.index', ['filter' => 'recent', 'page' => 2]));

        $secondPage->assertOk();
        $secondPage->assertSee('flight-02');
        $secondPage->assertSee('flight-01');
        $secondPage->assertDontSee('flight-03');
        $secondPage->assertSee('filter=recent');
        $this->assertSame(1, substr_count($secondPage->getContent(), 'bg-light border-bottom'));
    }

    public function test_flights_remain_grouped_by_date_and_scoped_to_active_position(): void
    {
        $shift = $this->createActiveShift();

        $this->createFlight($shift, $this->droneId, '2026-03-27 12:00:00', 'flight-march-27');
        $this->createFlight($shift, $this->droneId, '2026-03-26 12:00:00', 'flight-march-26');
        $this->createFlight($shift, $this->droneId, '2026-03-25 12:00:00', 'flight-march-25');
        $deletedFlight = $this->createFlight($shift, $this->droneId, '2026-03-29 12:00:00', 'deleted-flight');
        $deletedFlight->delete();

        $otherPositionId = DB::table('positions')->insertGetId([
            'name' => 'Other Recon position',
            'status' => true,
            'type' => PositionTypesEnum::RECON->value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otherDroneId = $this->createDrone($otherPositionId);
        $this->createFlight($shift, $otherDroneId, '2026-03-28 12:00:00', 'other-position-flight');

        $response = $this->actingAs($this->admin)->get(route('recon.flights.index'));

        $response->assertOk();
        $response->assertSee('flight-march-27');
        $response->assertSee('flight-march-26');
        $response->assertSee('flight-march-25');
        $response->assertDontSee('deleted-flight');
        $response->assertDontSee('other-position-flight');
        $this->assertSame(3, substr_count($response->getContent(), 'bg-light border-bottom'));
    }

    public function test_empty_flight_list_and_no_active_shift_keep_existing_states(): void
    {
        $shift = $this->createActiveShift();

        $emptyResponse = $this->actingAs($this->admin)->get(route('recon.flights.index'));

        $emptyResponse->assertOk();
        $emptyResponse->assertSee('Польотів ще не зафіксовано');
        $this->assertSame(0, substr_count($emptyResponse->getContent(), 'bg-light border-bottom'));

        $shift->users()->detach($this->admin->id);

        $noShiftResponse = $this->actingAs($this->admin)->get(route('recon.flights.index'));

        $noShiftResponse->assertOk();
        $noShiftResponse->assertSee('Потрібно розпочати чергування');
    }

    public function test_journal_only_loads_the_current_page_and_default_shift_dto_keeps_history(): void
    {
        $shift = $this->createActiveShift();

        for ($flightNumber = 1; $flightNumber <= 27; $flightNumber++) {
            $this->createFlight($shift, $this->droneId, '2026-03-30 12:00:00', sprintf('flight-%02d', $flightNumber));
        }

        $queries = [];
        DB::listen(function ($query) use (&$queries) {
            $queries[] = strtolower($query->sql);
        });

        $response = $this->actingAs($this->admin)->get(route('recon.flights.index'));

        $response->assertOk();
        $reconFlightQueries = array_values(array_filter($queries, fn (string $query) => str_contains($query, 'recon_flights')));
        $dataQueries = array_values(array_filter($reconFlightQueries, fn (string $query) => str_starts_with($query, 'select ')
            && ! str_contains($query, 'count(*)')));

        $this->assertCount(1, $dataQueries);
        $this->assertStringContainsString('limit 25', $dataQueries[0]);
        $this->assertStringNotContainsString('combat_shift_id', implode(' ', $reconFlightQueries));

        $activeShift = app(CombatShiftsAdminService::class)->getActiveShiftByUserId($this->admin->id);

        $this->assertInstanceOf(CombatShiftDTO::class, $activeShift);
        $this->assertCount(27, collect($activeShift->recon_flights)->flatten(1));
    }

    private function createActiveShift(): CombatShift
    {
        $shift = CombatShift::create([
            'position_id' => $this->positionId,
            'status' => 'opened',
            'started_at' => now(),
        ]);
        $shift->users()->attach($this->admin->id);

        return $shift;
    }

    private function createDrone(int $positionId): int
    {
        return DB::table('recon_drones')->insertGetId([
            'name' => 'Test recon drone',
            'status' => 'active',
            'position_id' => $positionId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createFlight(CombatShift $shift, int $droneId, string $flightTime, string $coordinates): ReconFlight
    {
        return ReconFlight::create([
            'combat_shift_id' => $shift->id,
            'recon_drone_id' => $droneId,
            'coordinates' => $coordinates,
            'flight_time' => $flightTime,
        ]);
    }
}
