<?php

namespace App\Repositories\Contracts;

use App\Models\ReconDrone;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ReconDroneRepositoryInterface
{
    /**
     * @return Collection<ReconDrone>
     */
    public function all(): Collection;

    /**
     * @param  array{position_id?: int, serial_number?: string, name?: string, status?: string}  $filters
     */
    public function paginate(int $perPage = 10, array $filters = []): LengthAwarePaginator;

    /**
     * @return Collection<ReconDrone>
     */
    public function getActive(): Collection;

    /**
     * @param int $positionId
     * @return Collection<ReconDrone>
     */
    public function getByPosition(int $positionId, bool $activeOnly = false): Collection;

    public function create(array $data): ReconDrone;

    public function find(int $id): ?ReconDrone;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
