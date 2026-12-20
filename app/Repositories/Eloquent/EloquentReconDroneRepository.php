<?php

namespace App\Repositories\Eloquent;

use App\Enums\DroneStatusEnum;
use App\Models\ReconDrone;
use App\Repositories\Contracts\ReconDroneRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentReconDroneRepository implements ReconDroneRepositoryInterface
{
    public function all(): Collection
    {
        return ReconDrone::with('position')->get();
    }

    public function paginate(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = ReconDrone::with('position')
            ->when(isset($filters['position_id']), fn ($query) => $query->where('position_id', $filters['position_id']))
            ->when(isset($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(isset($filters['serial_number']), function ($query) use ($filters) {
                $serialNumber = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters['serial_number']);
                $query->whereRaw("serial_number LIKE ? ESCAPE '!'", ["%{$serialNumber}%"]);
            })
            ->when(isset($filters['name']), function ($query) use ($filters) {
                $name = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters['name']);
                $query->whereRaw("name LIKE ? ESCAPE '!'", ["%{$name}%"]);
            });

        return $query
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getActive(): Collection
    {
        return ReconDrone::where('status', 'active')->with('position')->get();
    }

    public function getByPosition(int $positionId, bool $activeOnly = false): Collection
    {
        return ReconDrone::where('position_id', $positionId)
            ->when($activeOnly, fn ($query) => $query->where('status', DroneStatusEnum::ACTIVE->value))
            ->get();
    }

    public function create(array $data): ReconDrone
    {
        return ReconDrone::create($data);
    }

    public function find(int $id): ?ReconDrone
    {
        return ReconDrone::with('position')->find($id);
    }

    public function update(int $id, array $data): bool
    {
        $drone = ReconDrone::find($id);
        if (!$drone) {
            return false;
        }
        return $drone->update($data);
    }

    public function delete(int $id): bool
    {
        $drone = ReconDrone::find($id);
        if (!$drone) {
            return false;
        }
        return (bool) $drone->delete();
    }
}
