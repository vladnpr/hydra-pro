<?php

namespace Tests\Feature;

use App\Enums\PositionTypesEnum;
use App\Models\CombatShift;
use App\Models\ReconDrone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReconDronesPaginationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private int $reconPositionId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->reconPositionId = $this->createPosition(PositionTypesEnum::RECON->value);
    }

    public function test_drones_are_paginated_in_stable_order_and_keep_query_parameters(): void
    {
        $otherPositionId = $this->createPosition(PositionTypesEnum::RECON->value);
        $statuses = ['active', 'repair', 'lost', 'non_operational'];
        $drones = [];

        for ($droneNumber = 0; $droneNumber < 27; $droneNumber++) {
            $positionId = $droneNumber % 2 === 0 ? $this->reconPositionId : $otherPositionId;
            $drones[] = $this->createDrone($positionId, $statuses[$droneNumber % count($statuses)]);
        }

        $firstPage = $this->actingAs($this->admin)->get(route('recon.drones.index', ['filter' => 'recent']));

        $firstPage->assertOk();
        foreach (array_slice($drones, 0, 10) as $drone) {
            $firstPage->assertSee(route('recon.drones.show', $drone->id), false);
        }
        $firstPage->assertDontSee(route('recon.drones.show', $drones[10]->id).'"', false);
        $firstPage->assertSee('filter=recent');
        $firstPage->assertSee('page=2');
        $firstPage->assertSee(route('recon.drones.create'), false);
        $firstPage->assertSee(route('recon.drones.edit', $drones[0]->id), false);
        $firstPage->assertSee(route('recon.drones.destroy', $drones[0]->id), false);

        $secondPage = $this->actingAs($this->admin)->get(route('recon.drones.index', ['filter' => 'recent', 'page' => 2]));

        $secondPage->assertOk();
        foreach (array_slice($drones, 10, 10) as $drone) {
            $secondPage->assertSee(route('recon.drones.show', $drone->id), false);
        }
        $secondPage->assertDontSee(route('recon.drones.show', $drones[9]->id).'"', false);
        $secondPage->assertDontSee(route('recon.drones.show', $drones[20]->id).'"', false);
        $secondPage->assertSee('filter=recent');

        $lastPage = $this->actingAs($this->admin)->get(route('recon.drones.index', ['filter' => 'recent', 'page' => 3]));

        $lastPage->assertOk();
        foreach (array_slice($drones, 20, 7) as $drone) {
            $lastPage->assertSee(route('recon.drones.show', $drone->id), false);
        }
        $lastPage->assertDontSee(route('recon.drones.show', $drones[19]->id).'"', false);
        $lastPage->assertSee('filter=recent');
    }

    public function test_drone_list_keeps_all_statuses_and_positions_and_excludes_soft_deleted_records(): void
    {
        $keptDrone = $this->createDrone($this->reconPositionId, 'active');
        $otherPositionId = $this->createPosition(PositionTypesEnum::FPV->value, false);
        $otherPositionDrone = $this->createDrone($otherPositionId, 'repair');
        $deletedDrone = $this->createDrone($this->reconPositionId, 'lost');
        $deletedDrone->delete();

        $response = $this->actingAs($this->admin)->get(route('recon.drones.index'));

        $response->assertOk();
        $response->assertSee(route('recon.drones.show', $keptDrone->id), false);
        $response->assertSee(route('recon.drones.show', $otherPositionDrone->id), false);
        $response->assertSee('<td>fpv position</td>', false);
        $response->assertDontSee(route('recon.drones.show', $deletedDrone->id), false);
    }

    public function test_drones_can_be_filtered_by_position_serial_number_and_status(): void
    {
        $otherPositionId = $this->createPosition(PositionTypesEnum::FPV->value, false);
        $inactiveReconPositionId = $this->createPosition(PositionTypesEnum::RECON->value, false);
        $positionMatch = $this->createDrone($this->reconPositionId, 'active', 'alpha-serial-01', 'Recon Alpha One');
        $serialMatch = $this->createDrone($otherPositionId, 'repair', 'serial-alpha-02', 'Recon Alpha Two');
        $statusMatch = $this->createDrone($otherPositionId, 'active', 'other-serial-03', 'Recon Bravo');
        $combinedMatch = $this->createDrone($this->reconPositionId, 'repair', 'serial-alpha-04', 'Recon Alpha Four');

        $positionResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', ['position_id' => $this->reconPositionId]));
        $positionResponse->assertOk();
        $positionResponse->assertSee(route('recon.drones.show', $positionMatch->id), false);
        $positionResponse->assertSee(route('recon.drones.show', $combinedMatch->id), false);
        $positionResponse->assertDontSee(route('recon.drones.show', $serialMatch->id), false);
        $positionResponse->assertSee('value="'.$inactiveReconPositionId.'"', false);
        $positionResponse->assertDontSee('<option value="'.$otherPositionId.'"', false);

        $serialResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', ['serial_number' => 'alpha']));
        $serialResponse->assertOk();
        $serialResponse->assertSee(route('recon.drones.show', $positionMatch->id), false);
        $serialResponse->assertSee(route('recon.drones.show', $serialMatch->id), false);
        $serialResponse->assertSee(route('recon.drones.show', $combinedMatch->id), false);
        $serialResponse->assertDontSee(route('recon.drones.show', $statusMatch->id), false);

        $statusResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', ['status' => 'active']));
        $statusResponse->assertOk();
        $statusResponse->assertSee(route('recon.drones.show', $positionMatch->id), false);
        $statusResponse->assertSee(route('recon.drones.show', $statusMatch->id), false);
        $statusResponse->assertDontSee(route('recon.drones.show', $serialMatch->id), false);

        $nameResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', ['name' => 'alpha']));
        $nameResponse->assertOk();
        $nameResponse->assertSee(route('recon.drones.show', $positionMatch->id), false);
        $nameResponse->assertSee(route('recon.drones.show', $serialMatch->id), false);
        $nameResponse->assertSee(route('recon.drones.show', $combinedMatch->id), false);
        $nameResponse->assertDontSee(route('recon.drones.show', $statusMatch->id), false);

        $combinedResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', [
            'position_id' => $this->reconPositionId,
            'serial_number' => 'alpha',
            'status' => 'repair',
            'name' => 'Four',
        ]));
        $combinedResponse->assertOk();
        $combinedResponse->assertSee(route('recon.drones.show', $combinedMatch->id), false);
        $combinedResponse->assertDontSee(route('recon.drones.show', $positionMatch->id), false);
        $combinedResponse->assertDontSee(route('recon.drones.show', $serialMatch->id), false);
    }

    public function test_serial_number_filter_treats_sql_wildcards_as_literal_characters(): void
    {
        $literalMatch = $this->createDrone($this->reconPositionId, 'active', 'serial_%_literal');
        $percentMatch = $this->createDrone($this->reconPositionId, 'active', 'serial-abc-literal');
        $underscoreMatch = $this->createDrone($this->reconPositionId, 'active', 'serialX%X_literal');

        $response = $this->actingAs($this->admin)->get(route('recon.drones.index', ['serial_number' => 'serial_%_literal']));

        $response->assertOk();
        $response->assertSee(route('recon.drones.show', $literalMatch->id), false);
        $response->assertDontSee(route('recon.drones.show', $percentMatch->id), false);
        $response->assertDontSee(route('recon.drones.show', $underscoreMatch->id), false);
    }

    public function test_name_filter_treats_sql_wildcards_as_literal_characters(): void
    {
        $literalMatch = $this->createDrone($this->reconPositionId, 'active', 'serial-name-01', 'Recon_%_Scout');
        $percentMatch = $this->createDrone($this->reconPositionId, 'active', 'serial-name-02', 'Recon-abc-Scout');
        $underscoreMatch = $this->createDrone($this->reconPositionId, 'active', 'serial-name-03', 'ReconX%X_Scout');

        $response = $this->actingAs($this->admin)->get(route('recon.drones.index', ['name' => 'Recon_%_Scout']));

        $response->assertOk();
        $response->assertSee(route('recon.drones.show', $literalMatch->id), false);
        $response->assertDontSee(route('recon.drones.show', $percentMatch->id), false);
        $response->assertDontSee(route('recon.drones.show', $underscoreMatch->id), false);
    }

    public function test_filtered_pagination_keeps_filters_and_starts_new_search_on_first_page(): void
    {
        $matchingDrones = [];
        for ($droneNumber = 0; $droneNumber < 11; $droneNumber++) {
            $matchingDrones[] = $this->createDrone($this->reconPositionId, 'repair', "serial-filter-{$droneNumber}", "Recon Filter {$droneNumber}");
        }
        $nonMatchingDrone = $this->createDrone($this->reconPositionId, 'active', 'serial-other', 'Other drone');
        $filters = [
            'position_id' => $this->reconPositionId,
            'serial_number' => 'filter',
            'status' => 'repair',
            'name' => 'Filter',
        ];

        $firstPage = $this->actingAs($this->admin)->get(route('recon.drones.index', $filters));

        $firstPage->assertOk();
        foreach (array_slice($matchingDrones, 0, 10) as $drone) {
            $firstPage->assertSee(route('recon.drones.show', $drone->id), false);
        }
        $firstPage->assertDontSee(route('recon.drones.show', $matchingDrones[10]->id).'"', false);
        $firstPage->assertDontSee(route('recon.drones.show', $nonMatchingDrone->id), false);
        $firstPage->assertSee('position_id='.$this->reconPositionId);
        $firstPage->assertSee('serial_number=filter');
        $firstPage->assertSee('status=repair');
        $firstPage->assertSee('name=Filter');
        $firstPage->assertSee('page=2');
        $firstPage->assertSee(route('recon.drones.index'), false);
        $firstPage->assertSee('name="position_id"', false);
        $firstPage->assertSee('name="serial_number"', false);
        $firstPage->assertSee('name="name"', false);
        $firstPage->assertSee('name="status"', false);
        $firstPage->assertSee('value="'.$this->reconPositionId.'" selected', false);
        $firstPage->assertSee('value="filter"', false);
        $firstPage->assertSee('value="Filter"', false);
        $firstPage->assertSee('value="repair" selected', false);

        $secondPage = $this->actingAs($this->admin)->get(route('recon.drones.index', [...$filters, 'page' => 2]));

        $secondPage->assertOk();
        $secondPage->assertSee(route('recon.drones.show', $matchingDrones[10]->id), false);
        $secondPage->assertDontSee(route('recon.drones.show', $matchingDrones[9]->id).'"', false);
        $secondPage->assertSee('position_id='.$this->reconPositionId);
        $secondPage->assertSee('serial_number=filter');
        $secondPage->assertSee('status=repair');
        $secondPage->assertSee('name=Filter');
    }

    public function test_invalid_filter_values_are_rejected_and_empty_search_results_keep_the_empty_state(): void
    {
        $invalidResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', ['status' => 'unknown']));
        $invalidResponse->assertSessionHasErrors('status');

        $nonReconPositionId = $this->createPosition(PositionTypesEnum::FPV->value);
        $invalidPositionResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', ['position_id' => $nonReconPositionId]));
        $invalidPositionResponse->assertSessionHasErrors('position_id');

        $emptyResponse = $this->actingAs($this->admin)->get(route('recon.drones.index', ['serial_number' => 'no-such-serial']));
        $emptyResponse->assertOk();
        $emptyResponse->assertSee('Дронів не знайдено.');
        $emptyResponse->assertSee('name="serial_number"', false);
    }

    public function test_empty_drone_list_keeps_the_existing_empty_state(): void
    {
        $response = $this->actingAs($this->admin)->get(route('recon.drones.index'));

        $response->assertOk();
        $response->assertSee('Дронів не знайдено.');
        $response->assertSee(route('recon.drones.create'), false);
    }

    public function test_active_shift_badge_is_kept_without_unbounded_drone_or_flight_queries(): void
    {
        for ($droneNumber = 0; $droneNumber < 20; $droneNumber++) {
            $this->createDrone($this->reconPositionId, 'active');
        }

        $activeShift = CombatShift::create([
            'position_id' => $this->reconPositionId,
            'status' => 'opened',
            'started_at' => now(),
        ]);
        $activeShift->users()->attach($this->admin->id);

        $queries = [];
        DB::listen(function ($query) use (&$queries) {
            $queries[] = strtolower($query->sql);
        });

        $response = $this->actingAs($this->admin)->get(route('recon.drones.index'));

        $response->assertOk();
        $response->assertSee('Активна зміна: recon position');
        $droneQueries = array_values(array_filter($queries, fn (string $query) => str_contains($query, 'recon_drones')));
        $this->assertNotEmpty($droneQueries);
        foreach ($droneQueries as $query) {
            $this->assertTrue(str_contains($query, 'count(') || str_contains($query, 'limit 10'), $query);
        }
        foreach (['recon_flights', 'combat_shift_drone', 'combat_shift_ammunition', 'combat_shift_air_defence_drone', 'combat_shift_air_defence_ammunition', 'combat_shift_crew', 'combat_shift_flights'] as $unusedTable) {
            $this->assertStringNotContainsString($unusedTable, implode(' ', $queries));
        }
    }

    private function createPosition(string $type, bool $isActive = true): int
    {
        $now = now();

        return DB::table('positions')->insertGetId([
            'name' => "{$type} position",
            'status' => $isActive,
            'type' => $type,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function createDrone(int $positionId, string $status, ?string $serialNumber = null, string $name = 'Recon drone'): ReconDrone
    {
        return ReconDrone::create([
            'name' => $name,
            'serial_number' => $serialNumber ?? uniqid('serial-', true),
            'status' => $status,
            'position_id' => $positionId,
            'shift_type' => 'day',
        ]);
    }
}
