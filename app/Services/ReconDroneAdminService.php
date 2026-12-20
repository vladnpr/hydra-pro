<?php

namespace App\Services;

use App\Models\ReconDrone;
use App\Repositories\Contracts\ReconDroneRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class ReconDroneAdminService
{
    public function __construct(private readonly ReconDroneRepositoryInterface $repository)
    {
    }

    /**
     * @return Collection<ReconDrone>
     */
    public function getAllDrones(): Collection
    {
        return $this->repository->all();
    }

    /**
     * @param  array{position_id?: int, serial_number?: string, name?: string, status?: string}  $filters
     */
    public function getPaginatedDrones(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function getDroneById(int $id): ReconDrone
    {
        $drone = $this->repository->find($id);

        if (!$drone) {
            throw new ModelNotFoundException("Recon Drone with ID {$id} not found");
        }

        return $drone;
    }

    /**
     * @param int $positionId
     * @return Collection<ReconDrone>
     */
    public function getDronesByPosition(int $positionId, bool $activeOnly = false): Collection
    {
        return $this->repository->getByPosition($positionId, $activeOnly);
    }

    public function createDrone(array $data): ReconDrone
    {
        return $this->repository->create($data);
    }

    public function updateDrone(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    public function deleteDrone(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
