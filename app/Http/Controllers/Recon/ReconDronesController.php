<?php

namespace App\Http\Controllers\Recon;

use App\Enums\DroneStatusEnum;
use App\Enums\PositionTypesEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReconDroneStoreRequest;
use App\Http\Requests\ReconDroneUpdateRequest;
use App\Repositories\Contracts\PositionRepositoryInterface;
use App\Services\ReconDroneAdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ReconDronesController extends Controller
{
    public function __construct(
        private readonly ReconDroneAdminService $service,
        private readonly PositionRepositoryInterface $positionRepository
    ) {
        $this->middleware(function ($request, $next) {
            if (Gate::denies('manage-recon')) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'position_id' => ['nullable', 'integer', Rule::exists('positions', 'id')->where('type', PositionTypesEnum::RECON->value)],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(array_column(DroneStatusEnum::cases(), 'value'))],
        ]);
        $filters = array_filter($filters, static fn ($value) => $value !== null && $value !== '');

        $drones = $this->service->getPaginatedDrones(10, $filters);
        $positions = $this->positionRepository->all()
            ->where('type', PositionTypesEnum::RECON->value)
            ->sortBy('name');
        $statusLabels = [
            DroneStatusEnum::ACTIVE->value => 'Активний',
            DroneStatusEnum::LOST->value => 'Втрачений',
            DroneStatusEnum::REPAIR->value => 'В ремонті',
            DroneStatusEnum::NON_OPERATIONAL->value => 'Не боєготовий',
        ];

        return view('recon.drones.index', compact('drones', 'filters', 'positions', 'statusLabels'));
    }

    public function create()
    {
        $positions = $this->positionRepository->getActive(PositionTypesEnum::RECON->value);
        return view('recon.drones.create', compact('positions'));
    }

    public function store(ReconDroneStoreRequest $request)
    {
        try {
            $this->service->createDrone($request->validated());
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            return redirect()->back()
                ->withErrors(['serial_number' => 'Дрон з таким серійним номером вже існує в базі.'])
                ->withInput();
        }

        return redirect()->route('recon.drones.index')
            ->with('success', 'Дрон успішно додано');
    }

    public function show(int $id)
    {
        $drone = $this->service->getDroneById($id);
        return view('recon.drones.show', compact('drone'));
    }

    public function edit(int $id)
    {
        $drone = $this->service->getDroneById($id);
        $positions = $this->positionRepository->getActive(PositionTypesEnum::RECON->value);
        return view('recon.drones.edit', compact('drone', 'positions'));
    }

    public function update(ReconDroneUpdateRequest $request, int $id)
    {
        try {
            $this->service->updateDrone($id, $request->validated());
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            return redirect()->back()
                ->withErrors(['serial_number' => 'Дрон з таким серійним номером вже існує в базі.'])
                ->withInput();
        }

        return redirect()->route('recon.drones.index')
            ->with('success', 'Дрон успішно оновлено');
    }

    public function destroy(int $id)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Тільки адміністратор може видаляти дрони.');
        }

        $this->service->deleteDrone($id);

        return redirect()->route('recon.drones.index')
            ->with('success', 'Дрон успішно видалено');
    }

    public function getByPosition(Request $request, int $positionId)
    {
        return response()->json($this->service->getDronesByPosition($positionId, $request->boolean('active_only')));
    }
}
