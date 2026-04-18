<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Http\Requests\SupplierStoreRequest;
use App\Http\Requests\SupplierUpdateRequest;
use App\Models\CltLayer;
use App\Models\Supplier;
use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(
        private readonly SupplierRepositoryInterface $suppliers,
        private readonly LayupRepositoryInterface $layups,
        private readonly SupplierService $supplierService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Supplier::class);

        $search = trim((string) $request->string('search'));

        return view('suppliers.index', [
            'suppliers' => $this->suppliers->paginateForIndex($search),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Supplier::class);

        return view('suppliers.create');
    }

    public function store(SupplierStoreRequest $request): RedirectResponse
    {
        $this->authorize('create', Supplier::class);

        $supplier = $this->supplierService->store($request->validated());

        return redirect()
            ->route('suppliers.show', $supplier)
            ->with('status', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier, Request $request): View
    {
        $this->authorize('view', $supplier);

        $search = trim((string) $request->string('search'));
        $importPreviewKey = trim((string) $request->string('preview'));
        $storedImportPreview = $importPreviewKey !== ''
            ? session("supplier_import_preview.$importPreviewKey")
            : null;

        $isValidImportPreview = is_array($storedImportPreview)
            && ($storedImportPreview['supplier_id'] ?? null) === $supplier->id
            && isset($storedImportPreview['preview']);

        $supplier->loadCount('layups');

        return view('suppliers.show', [
            'supplier' => $supplier,
            'search' => $search,
            'isImportModalOpen' => $request->string('modal')->toString() === 'import',
            'importRejection' => session('supplier_import_rejection'),
            'importPreview' => $isValidImportPreview ? $storedImportPreview['preview'] : null,
            'importPreviewKey' => $isValidImportPreview ? $importPreviewKey : null,
            'layups' => $this->layups->paginateForSupplier($supplier, $search),
            'layerCount' => CltLayer::query()
                ->whereHas('layup', fn ($query) => $query->whereBelongsTo($supplier))
                ->count(),
            'latestLayupUpdate' => $supplier->layups()->latest('updated_at')->first()?->updated_at,
        ]);
    }

    public function edit(Supplier $supplier): View
    {
        $this->authorize('update', $supplier);

        return view('suppliers.edit', [
            'supplier' => $supplier,
        ]);
    }

    public function update(SupplierUpdateRequest $request, Supplier $supplier): RedirectResponse
    {
        $this->authorize('update', $supplier);

        $this->supplierService->update($supplier, $request->validated());

        return redirect()
            ->route('suppliers.show', $supplier)
            ->with('status', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $this->authorize('delete', $supplier);

        $this->supplierService->delete($supplier);

        return redirect()
            ->route('suppliers.index')
            ->with('status', 'Supplier deleted successfully.');
    }
}
