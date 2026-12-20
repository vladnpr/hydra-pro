<?php

namespace Tests\Feature;

use App\Enums\PositionTypesEnum;
use App\Models\CombatShift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReconCombatShiftsPaginationTest extends TestCase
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

    public function test_shifts_are_paginated_in_stable_order_and_keep_query_parameters(): void
    {
        $createdAt = now()->startOfSecond();
        $shifts = [];

        for ($shiftNumber = 1; $shiftNumber <= 27; $shiftNumber++) {
            $shifts[] = $this->createShift($this->reconPositionId, 'closed', $createdAt);
        }

        $firstPage = $this->actingAs($this->admin)->get(route('recon.combat_shifts.index', ['filter' => 'recent']));

        $firstPage->assertOk();
        foreach (array_slice($shifts, 17, 10) as $shift) {
            $firstPage->assertSee(route('recon.combat_shifts.show', $shift->id), false);
        }
        $firstPage->assertDontSee(route('recon.combat_shifts.show', $shifts[16]->id).'"', false);
        $firstPage->assertDontSee(route('recon.combat_shifts.show', $shifts[0]->id).'"', false);
        $firstPage->assertSee('filter=recent');
        $firstPage->assertSee('page=2');

        $secondPage = $this->actingAs($this->admin)->get(route('recon.combat_shifts.index', ['filter' => 'recent', 'page' => 2]));

        $secondPage->assertOk();
        foreach (array_slice($shifts, 7, 10) as $shift) {
            $secondPage->assertSee(route('recon.combat_shifts.show', $shift->id), false);
        }
        $secondPage->assertDontSee(route('recon.combat_shifts.show', $shifts[17]->id).'"', false);
        $secondPage->assertDontSee(route('recon.combat_shifts.show', $shifts[6]->id).'"', false);
        $secondPage->assertSee('filter=recent');

        $lastPage = $this->actingAs($this->admin)->get(route('recon.combat_shifts.index', ['filter' => 'recent', 'page' => 3]));

        $lastPage->assertOk();
        foreach (array_slice($shifts, 0, 7) as $shift) {
            $lastPage->assertSee(route('recon.combat_shifts.show', $shift->id), false);
        }
        $lastPage->assertDontSee(route('recon.combat_shifts.show', $shifts[7]->id).'"', false);
        $lastPage->assertSee('filter=recent');
    }

    public function test_shift_list_is_scoped_to_recon_and_excludes_soft_deleted_shifts(): void
    {
        $reconShift = $this->createShift($this->reconPositionId);
        $otherPositionId = $this->createPosition(PositionTypesEnum::FPV->value);
        $otherShift = $this->createShift($otherPositionId);
        $deletedShift = $this->createShift($this->reconPositionId);
        $deletedShift->delete();

        $response = $this->actingAs($this->admin)->get(route('recon.combat_shifts.index'));

        $response->assertOk();
        $response->assertSee(route('recon.combat_shifts.show', $reconShift->id), false);
        $response->assertDontSee(route('recon.combat_shifts.show', $otherShift->id), false);
        $response->assertDontSee(route('recon.combat_shifts.show', $deletedShift->id), false);
    }

    public function test_empty_list_and_active_shift_controls_are_preserved(): void
    {
        $emptyResponse = $this->actingAs($this->admin)->get(route('recon.combat_shifts.index'));

        $emptyResponse->assertOk();
        $emptyResponse->assertSee('Чергувань не знайдено.');
        $emptyResponse->assertSee(route('recon.combat_shifts.create'), false);

        $activeShift = $this->createShift($this->reconPositionId, 'opened');
        $activeShift->users()->attach($this->admin->id);

        $activeResponse = $this->actingAs($this->admin)->get(route('recon.combat_shifts.index'));

        $activeResponse->assertOk();
        $activeResponse->assertSee('Ваша активна зміна (розвідка)');
        $activeResponse->assertSee(route('recon.combat_shifts.leave', $activeShift->id), false);
        $activeResponse->assertSee(route('recon.combat_shifts.finish', $activeShift->id), false);
        $activeResponse->assertDontSee(route('recon.combat_shifts.create'), false);
    }

    public function test_list_query_is_bounded_and_does_not_load_flight_history(): void
    {
        $createdAt = now()->startOfSecond();
        for ($shiftNumber = 0; $shiftNumber < 27; $shiftNumber++) {
            $this->createShift($this->reconPositionId, 'closed', $createdAt);
        }

        $queries = [];
        DB::listen(function ($query) use (&$queries) {
            $queries[] = strtolower($query->sql);
        });

        $response = $this->actingAs($this->admin)->get(route('recon.combat_shifts.index'));

        $response->assertOk();
        $shiftQueries = array_values(array_filter($queries, fn (string $query) => str_contains($query, 'combat_shifts')));
        $this->assertContains(true, array_map(fn (string $query) => str_contains($query, 'limit 10'), $shiftQueries));

        foreach (['recon_flights', 'vampire_flights', 'vampire_flight_plans', 'ugv_races', 'ugv_race_plans', 'combat_shift_flights'] as $historyTable) {
            $this->assertStringNotContainsString($historyTable, implode(' ', $queries));
        }
    }

    private function createPosition(string $type): int
    {
        $now = now();

        return DB::table('positions')->insertGetId([
            'name' => "{$type} position",
            'status' => true,
            'type' => $type,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function createShift(int $positionId, string $status = 'closed', ?Carbon $createdAt = null): CombatShift
    {
        $shift = CombatShift::create([
            'position_id' => $positionId,
            'status' => $status,
            'started_at' => $createdAt ?? now(),
        ]);

        if ($createdAt !== null) {
            DB::table('combat_shifts')->where('id', $shift->id)->update([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        return $shift;
    }
}
