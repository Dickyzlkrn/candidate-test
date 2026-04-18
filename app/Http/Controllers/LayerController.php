<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Http\Requests\LayerStoreRequest;
use App\Http\Requests\LayerUpdateRequest;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\LayerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayerController extends Controller
{
    public function __construct(
        private readonly LayerService $layerService,
        private readonly LayupRepositoryInterface $layups,
    ) {}

    public function store(Supplier $supplier, CltLayup $layup, LayerStoreRequest $request): RedirectResponse
    {
        $this->authorize('view', $layup);
        $this->authorize('create', CltLayer::class);

        $this->layerService->store($layup, $request->validated());

        return redirect()
            ->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layer created successfully.');
    }

    public function edit(Supplier $supplier, CltLayup $layup, CltLayer $layer): View
    {
        $this->authorize('update', $layer);

        $layup = $this->layups->getDetail($layup);

        return view('layups.show', [
            'supplier' => $supplier,
            'layup' => $layup,
            'editingLayer' => $layer,
            'totalThickness' => $layup->layers->sum(fn ($currentLayer) => (float) $currentLayer->thickness),
            'transverseCount' => $layup->layers->where('angle', '90.00')->count(),
            'longitudinalCount' => $layup->layers->where('angle', '0.00')->count(),
        ]);
    }

    public function update(Supplier $supplier, CltLayup $layup, LayerUpdateRequest $request, CltLayer $layer): RedirectResponse
    {
        $this->authorize('update', $layer);

        $this->layerService->update($layer, $request->validated());

        return redirect()
            ->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layer updated successfully.');
    }

    public function destroy(Supplier $supplier, CltLayup $layup, CltLayer $layer): RedirectResponse
    {
        $this->authorize('delete', $layer);

        $this->layerService->delete($layer);

        return redirect()
            ->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layer deleted successfully.');
    }
}
