<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use App\Http\Resources\UnitResource;
use App\Models\Unit;
use App\Services\UnitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UnitController extends Controller
{
    public function __construct(
        protected UnitService $unitService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $units = $this->unitService->paginate();

        return UnitResource::collection($units);
    }

    public function store(StoreUnitRequest $request): UnitResource
    {
        $unit = $this->unitService->create( $request->validated() );

        return new UnitResource($unit);
    }

    public function show(Unit $unit): UnitResource
    {
        return new UnitResource($unit);
    }

    public function update(
        UpdateUnitRequest $request, Unit $unit  ): UnitResource {
        $this->unitService->update(   $unit,   $request->validated() );

        return new UnitResource($unit->fresh());
    }

    public function destroy(Unit $unit): JsonResponse
    {
        $this->unitService->delete($unit);

        return response()->json([
            'message' => 'Unit deleted successfully.',
        ]);
    }
}
