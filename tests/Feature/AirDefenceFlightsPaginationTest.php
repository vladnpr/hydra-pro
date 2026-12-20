<?php

namespace Tests\Feature;

use App\Enums\PositionTypesEnum;
use App\Models\AirDefenceFlight;
use App\Models\CombatShift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AirDefenceFlightsPaginationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private int $positionId;

    private int $droneId;

    private int $ammunitionId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $now = now();
        $this->positionId = DB::table('positions')->insertGetId([
            'name' => 'Air defence position',
            'status' => true,
            'type' => PositionTypesEnum::AIR_DEFENCE->value,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->droneId = DB::table('air_defence_drones')->insertGetId([
            'name' => 'Test drone',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->ammunitionId = DB::table('air_defence_ammunition')->insertGetId([
            'name' => 'Test ammunition',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function test_flights_are_paginated_in_stable_order_and_keep_query_parameters(): void
    {
        $this->createActiveShift();

        for ($flightNumber = 1; $flightNumber <= 27; $flightNumber++) {
            $this->createFlight($this->positionId, '2026-03-30 12:00:00', "flight-{$flightNumber}");
        }

        $firstPage = $this->actingAs($this->admin)->get(route('air-defence.flights.index', ['filter' => 'recent']));

        $firstPage->assertOk();
        $firstPage->assertSee('flight-27</td>', false);
        $firstPage->assertSee('flight-3</td>', false);
        $firstPage->assertDontSee('flight-2</td>', false);
        $firstPage->assertSee('filter=recent');
        $firstPage->assertSee('page=2');
        $this->assertSame(1, substr_count($firstPage->getContent(), 'bg-light border-bottom'));

        $secondPage = $this->actingAs($this->admin)->get(route('air-defence.flights.index', ['filter' => 'recent', 'page' => 2]));

        $secondPage->assertOk();
        $secondPage->assertSee('flight-2</td>', false);
        $secondPage->assertSee('flight-1</td>', false);
        $secondPage->assertDontSee('flight-3</td>', false);
        $secondPage->assertSee('filter=recent');
        $this->assertSame(1, substr_count($secondPage->getContent(), 'bg-light border-bottom'));
    }

    public function test_flights_remain_grouped_by_date_and_filtered_by_position_and_soft_deletes(): void
    {
        $this->createActiveShift();

        $this->createFlight($this->positionId, '2026-03-27 12:00:00', 'flight-march-27');
        $this->createFlight($this->positionId, '2026-03-26 12:00:00', 'flight-march-26');
        $this->createFlight($this->positionId, '2026-03-25 08:00:00', 'flight-march-25');
        $this->createFlight($this->positionId, null, 'flight-null-start-time', '2026-03-25 12:00:00');
        $deletedFlight = $this->createFlight($this->positionId, '2026-03-29 12:00:00', 'deleted-flight');
        $deletedFlight->delete();

        $otherPositionId = DB::table('positions')->insertGetId([
            'name' => 'Other position',
            'status' => true,
            'type' => PositionTypesEnum::AIR_DEFENCE->value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->createFlight($otherPositionId, '2026-03-28 12:00:00', 'other-position-flight');

        $response = $this->actingAs($this->admin)->get(route('air-defence.flights.index'));

        $response->assertOk();
        $response->assertSee('flight-march-27');
        $response->assertSee('flight-march-26');
        $response->assertSee('flight-null-start-time');
        $response->assertDontSee('deleted-flight');
        $response->assertDontSee('other-position-flight');
        $this->assertSame(3, substr_count($response->getContent(), 'bg-light border-bottom'));
    }

    public function test_empty_flight_list_is_rendered(): void
    {
        $this->createActiveShift();

        $response = $this->actingAs($this->admin)->get(route('air-defence.flights.index'));

        $response->assertOk();
        $response->assertSee('Вильотів поки що немає');
        $this->assertSame(0, substr_count($response->getContent(), 'bg-light border-bottom'));
    }

    public function test_no_active_shift_keeps_existing_empty_state(): void
    {
        $response = $this->actingAs($this->admin)->get(route('air-defence.flights.index'));

        $response->assertOk();
        $response->assertSee('У вас немає активного чергування ППО');
    }

    private function createActiveShift(): CombatShift
    {
        $shift = CombatShift::create([
            'user_id' => $this->admin->id,
            'position_id' => $this->positionId,
            'status' => 'opened',
            'started_at' => now(),
        ]);
        $shift->users()->attach($this->admin->id);

        return $shift;
    }

    private function createFlight(int $positionId, ?string $startTime, string $comment, ?string $createdAt = null): AirDefenceFlight
    {
        $flight = new AirDefenceFlight([
            'position_id' => $positionId,
            'air_defence_drone_id' => $this->droneId,
            'air_defence_ammunition_id' => $this->ammunitionId,
            'start_time' => $startTime,
            'comment' => $comment,
        ]);
        $flight->created_at = $createdAt ?? now();
        $flight->updated_at = $createdAt ?? now();
        $flight->save();

        return $flight;
    }
}
