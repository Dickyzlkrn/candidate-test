<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Http\Requests\LayupStoreRequest;
use App\Http\Requests\LayupUpdateRequest;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\LayupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayupController extends Controller
{
    public function __construct(
        private readonly LayupRepositoryInterface $layups,
        private readonly LayupService $layupService,
    ) {}

    public function create(Supplier $supplier): View
    {
        $this->authorize('view', $supplier);
        $this->authorize('create', CltLayup::class);

        return view('layups.create', [
            'supplier' => $supplier,
        ]);
    }

    public function store(Supplier $supplier, LayupStoreRequest $request): RedirectResponse
    {
        $this->authorize('view', $supplier);
        $this->authorize('create', CltLayup::class);

        $layup = $this->layupService->store($supplier, $request->validated());

        return redirect()
            ->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layup created successfully.');
    }

    public function show(Supplier $supplier, CltLayup $layup): View
    {
        $this->authorize('view', $layup);

        $layup = $this->layups->getDetail($layup);

        return view('layups.show', [
            'supplier' => $supplier,
            'layup' => $layup,
            'editingLayer' => null,
            'totalThickness' => $layup->layers->sum(fn ($layer) => (float) $layer->thickness),
            'transverseCount' => $layup->layers->where('angle', '90.00')->count(),
            'longitudinalCount' => $layup->layers->where('angle', '0.00')->count(),
        ]);
    }

    public function edit(Supplier $supplier, CltLayup $layup): View
    {
        $this->authorize('update', $layup);

        return view('layups.edit', [
            'supplier' => $supplier,
            'layup' => $layup,
        ]);
    }

    public function update(Supplier $supplier, LayupUpdateRequest $request, CltLayup $layup): RedirectResponse
    {
        $this->authorize('update', $layup);

        $this->layupService->update($layup, $request->validated());

        return redirect()
            ->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layup updated successfully.');
    }

    public function destroy(Supplier $supplier, CltLayup $layup): RedirectResponse
    {
        $this->authorize('delete', $layup);

        $this->layupService->delete($layup);

        return redirect()
            ->route('suppliers.show', $supplier)
            ->with('status', 'Layup deleted successfully.');
    }
}
