<?php

namespace Tests\Feature;

use App\Enums\DroneStatusEnum;
use App\Enums\PositionTypesEnum;
use App\Models\CombatShift;
use App\Models\ReconDrone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReconCombatShiftEditDronesTest extends TestCase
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

    public function test_edit_page_requests_only_active_drones_for_selected_position(): void
    {
        $shift = $this->createShift($this->reconPositionId);

        $response = $this->actingAs($this->admin)->get(route('recon.combat_shifts.edit', $shift->id));

        $response->assertOk();
        $response->assertSee('/admin/recon/drones/by-position/${positionId}?active_only=1', false);
    }

    public function test_active_filter_returns_only_active_drones_for_the_requested_position(): void
    {
        $activeDrone = $this->createDrone($this->reconPositionId, DroneStatusEnum::ACTIVE->value);
        $this->createDrone($this->reconPositionId, DroneStatusEnum::REPAIR->value);
        $this->createDrone($this->reconPositionId, DroneStatusEnum::LOST->value);
        $this->createDrone($this->reconPositionId, DroneStatusEnum::NON_OPERATIONAL->value);

        $otherPositionId = $this->createPosition(PositionTypesEnum::RECON->value);
        $this->createDrone($otherPositionId, DroneStatusEnum::ACTIVE->value);

        $deletedDrone = $this->createDrone($this->reconPositionId, DroneStatusEnum::ACTIVE->value);
        $deletedDrone->delete();

        $response = $this->actingAs($this->admin)->get(route('recon.drones.by_position', [
            'positionId' => $this->reconPositionId,
            'active_only' => 1,
        ]));

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment([
            'id' => $activeDrone->id,
            'status' => DroneStatusEnum::ACTIVE->value,
        ]);
    }

    public function test_by_position_endpoint_keeps_all_statuses_by_default_and_returns_empty_active_results(): void
    {
        $activeDrone = $this->createDrone($this->reconPositionId, DroneStatusEnum::ACTIVE->value);
        $repairDrone = $this->createDrone($this->reconPositionId, DroneStatusEnum::REPAIR->value);
        $lostDrone = $this->createDrone($this->reconPositionId, DroneStatusEnum::LOST->value);
        $nonOperationalDrone = $this->createDrone($this->reconPositionId, DroneStatusEnum::NON_OPERATIONAL->value);

        $defaultResponse = $this->actingAs($this->admin)->get(route('recon.drones.by_position', [
            'positionId' => $this->reconPositionId,
        ]));

        $defaultResponse->assertOk();
        $defaultResponse->assertJsonCount(4);
        foreach ([$activeDrone, $repairDrone, $lostDrone, $nonOperationalDrone] as $drone) {
            $defaultResponse->assertJsonFragment(['id' => $drone->id]);
        }

        $otherPositionId = $this->createPosition(PositionTypesEnum::RECON->value);
        $emptyResponse = $this->actingAs($this->admin)->get(route('recon.drones.by_position', [
            'positionId' => $otherPositionId,
            'active_only' => 1,
        ]));

        $emptyResponse->assertOk();
        $emptyResponse->assertExactJson([]);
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

    private function createShift(int $positionId): CombatShift
    {
        return CombatShift::create([
            'position_id' => $positionId,
            'status' => 'closed',
            'started_at' => now(),
        ]);
    }

    private function createDrone(int $positionId, string $status): ReconDrone
    {
        return ReconDrone::create([
            'name' => 'Recon drone',
            'serial_number' => uniqid('serial-', true),
            'status' => $status,
            'position_id' => $positionId,
            'shift_type' => 'day',
        ]);
    }
}
