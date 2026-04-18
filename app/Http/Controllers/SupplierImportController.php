<?php

namespace App\Http\Controllers;

use App\Enums\ImportStrategy;
use App\Http\Requests\SupplierImportPreviewRequest;
use App\Http\Requests\SupplierImportResolveRequest;
use App\Models\Supplier;
use App\Services\SupplierImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SupplierImportController extends Controller
{
    public function create(Supplier $supplier): RedirectResponse
    {
        $this->authorize('update', $supplier);

        return redirect()->route('suppliers.show', [
            'supplier' => $supplier,
            'modal' => 'import',
        ]);
    }

    public function preview(
        SupplierImportPreviewRequest $request,
        Supplier $supplier,
        SupplierImportService $importService,
    ): RedirectResponse {
        $this->authorize('update', $supplier);

        $payload = $importService->parseFile($request->file('import_file'));
        $strategy = ImportStrategy::from($request->string('strategy')->toString());
        $preview = $importService->preview($supplier, $payload);

        if ($strategy === ImportStrategy::Manual && $preview['has_conflicts']) {
            $previewKey = (string) Str::uuid();

            session([
                "supplier_import_preview.$previewKey" => [
                    'supplier_id' => $supplier->id,
                    'payload' => $payload,
                    'preview' => $preview,
                ],
            ]);

            return redirect()->route('suppliers.show', [
                'supplier' => $supplier,
                'modal' => 'import',
                'preview' => $previewKey,
            ]);
        }

        $result = $importService->execute($supplier, $payload, $strategy);

        if ($result['rejected']) {
            return redirect()
                ->route('suppliers.show', [
                    'supplier' => $supplier,
                    'modal' => 'import',
                ])
                ->withInput()
                ->with('supplier_import_rejection', $result);
        }

        return redirect()
            ->route('suppliers.show', $supplier)
            ->with('import_feedback', $this->buildImportFeedback($strategy, $result['summary']));
    }

    public function resolve(
        SupplierImportResolveRequest $request,
        Supplier $supplier,
        SupplierImportService $importService,
    ): RedirectResponse {
        $this->authorize('update', $supplier);

        $previewKey = $request->string('preview_key')->toString();
        $storedPreview = session("supplier_import_preview.$previewKey");

        if (! is_array($storedPreview) || ($storedPreview['supplier_id'] ?? null) !== $supplier->id) {
            throw ValidationException::withMessages([
                'preview_key' => 'The import preview session is no longer available. Please upload the file again.',
            ]);
        }

        $result = $importService->execute(
            $supplier,
            $storedPreview['payload'],
            ImportStrategy::Manual,
            $request->validated('resolutions'),
        );

        session()->forget("supplier_import_preview.$previewKey");

        return redirect()
            ->route('suppliers.show', $supplier)
            ->with('import_feedback', $this->buildImportFeedback(ImportStrategy::Manual, $result['summary']));
    }

    private function buildImportFeedback(ImportStrategy $strategy, array $summary): array
    {
        $layupsCreated = $summary['layups_created'] ?? 0;
        $layersCreated = $summary['layers_created'] ?? 0;
        $layersUpdated = $summary['layers_updated'] ?? 0;
        $layersSkipped = $summary['layers_skipped'] ?? 0;
        $conflictsDetected = $summary['conflicts_detected'] ?? $summary['conflicts'] ?? 0;

        return match ($strategy) {
            ImportStrategy::Manual => [
                'title' => 'Manual review import completed',
                'strategy' => 'Manual Review',
                'description' => $conflictsDetected > 0
                    ? sprintf(
                        '%d conflict(s) were reviewed. %d incoming change(s) were accepted and %d existing value(s) were kept.',
                        $conflictsDetected,
                        $layersUpdated,
                        $layersSkipped,
                    )
                    : 'No conflicts were detected, so the import finished without any manual decisions.',
                'stats' => [
                    ['label' => 'Layups Created', 'value' => $layupsCreated],
                    ['label' => 'Layers Created', 'value' => $layersCreated],
                    ['label' => 'Accepted Incoming', 'value' => $layersUpdated],
                    ['label' => 'Kept Existing', 'value' => $layersSkipped],
                ],
            ],
            ImportStrategy::Overwrite => [
                'title' => 'Overwrite import completed',
                'strategy' => 'Overwrite Existing',
                'description' => $conflictsDetected > 0
                    ? sprintf(
                        '%d conflict(s) were resolved automatically by replacing existing values with the incoming JSON data.',
                        $layersUpdated,
                    )
                    : 'No conflicts were detected. The import was applied directly.',
                'stats' => [
                    ['label' => 'Layups Created', 'value' => $layupsCreated],
                    ['label' => 'Layers Created', 'value' => $layersCreated],
                    ['label' => 'Overwritten Conflicts', 'value' => $layersUpdated],
                    ['label' => 'Conflicts Detected', 'value' => $conflictsDetected],
                ],
            ],
            ImportStrategy::Skip => [
                'title' => 'Skip-conflict import completed',
                'strategy' => 'Skip Conflicts',
                'description' => $conflictsDetected > 0
                    ? sprintf(
                        '%d conflict(s) were skipped, and the current database values were preserved for those records.',
                        $layersSkipped,
                    )
                    : 'No conflicts were detected. The import was applied directly.',
                'stats' => [
                    ['label' => 'Layups Created', 'value' => $layupsCreated],
                    ['label' => 'Layers Created', 'value' => $layersCreated],
                    ['label' => 'Skipped Conflicts', 'value' => $layersSkipped],
                    ['label' => 'Conflicts Detected', 'value' => $conflictsDetected],
                ],
            ],
            default => [
                'title' => 'Import completed',
                'strategy' => ucfirst($strategy->value),
                'description' => 'The import finished successfully.',
                'stats' => [
                    ['label' => 'Layups Created', 'value' => $layupsCreated],
                    ['label' => 'Layers Created', 'value' => $layersCreated],
                    ['label' => 'Layers Updated', 'value' => $layersUpdated],
                    ['label' => 'Conflicts Skipped', 'value' => $layersSkipped],
                ],
            ],
        };
    }
}
