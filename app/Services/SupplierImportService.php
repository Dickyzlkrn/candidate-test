<?php

namespace App\Services;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Enums\ConflictResolution;
use App\Enums\ImportStrategy;
use App\Models\Supplier;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplierImportService
{
    public function __construct(
        private readonly LayupRepositoryInterface $layups,
        private readonly LayerRepositoryInterface $layers,
    ) {}

    public function parseFile(UploadedFile $file): array
    {
        $decoded = json_decode((string) file_get_contents($file->getRealPath()), true);

        if (! is_array($decoded)) {
            throw ValidationException::withMessages([
                'import_file' => 'The uploaded file must contain valid JSON.',
            ]);
        }

        return $this->normalizePayload($decoded);
    }

    public function preview(Supplier $supplier, array $payload): array
    {
        $normalized = $this->normalizePayload($payload);
        $supplier->load([
            'layups' => fn ($query) => $query->orderBy('name'),
            'layups.layers' => fn ($query) => $query->orderBy('layer_order'),
        ]);

        $existingLayups = $supplier->layups->keyBy('name');
        $conflicts = [];
        $newLayups = 0;
        $newLayers = 0;
        $totalLayers = 0;

        foreach ($normalized['layups'] as $layupIndex => $layup) {
            $existingLayup = $existingLayups->get($layup['name']);

            if (! $existingLayup) {
                $newLayups++;
                $newLayers += count($layup['layers']);
                $totalLayers += count($layup['layers']);

                continue;
            }

            $existingLayers = $existingLayup->layers->keyBy('layer_order');

            foreach ($layup['layers'] as $layerIndex => $layer) {
                $totalLayers++;
                $existingLayer = $existingLayers->get($layer['layer_order']);

                if (! $existingLayer) {
                    $newLayers++;

                    continue;
                }

                if (! $this->layerMatches($existingLayer->toArray(), $layer)) {
                    $layerJsonPath = sprintf('layups[%d].layers[%d]', $layupIndex, $layerIndex);

                    $conflicts[] = [
                        'key' => $this->conflictKey($layup['name'], $layer['layer_order']),
                        'layup_name' => $layup['name'],
                        'layer_order' => $layer['layer_order'],
                        'json_path' => $layerJsonPath,
                        'existing' => [
                            'thickness' => (float) $existingLayer->thickness,
                            'width' => (float) $existingLayer->width,
                            'angle' => (float) $existingLayer->angle,
                        ],
                        'incoming' => [
                            'thickness' => $layer['thickness'],
                            'width' => $layer['width'],
                            'angle' => $layer['angle'],
                        ],
                        'differences' => $this->layerDifferences($existingLayer->toArray(), $layer, $layerJsonPath),
                    ];
                }
            }
        }

        return [
            'payload' => $normalized,
            'summary' => [
                'layups_in_payload' => count($normalized['layups']),
                'layers_in_payload' => $totalLayers,
                'new_layups' => $newLayups,
                'new_layers' => $newLayers,
                'conflicts' => count($conflicts),
            ],
            'has_conflicts' => count($conflicts) > 0,
            'conflicts' => $conflicts,
        ];
    }

    public function execute(
        Supplier $supplier,
        array $payload,
        ImportStrategy|string $strategy = ImportStrategy::Manual,
        array $resolutions = [],
    ): array {
        $strategy = $strategy instanceof ImportStrategy ? $strategy : ImportStrategy::from($strategy);
        $preview = $this->preview($supplier, $payload);

        if ($strategy === ImportStrategy::Reject && $preview['has_conflicts']) {
            return [
                'rejected' => true,
                'summary' => $preview['summary'],
                'conflicts' => $preview['conflicts'],
            ];
        }

        $result = [
            'layups_created' => 0,
            'layers_created' => 0,
            'layers_updated' => 0,
            'layers_skipped' => 0,
            'conflicts_detected' => count($preview['conflicts']),
        ];

        DB::transaction(function () use ($supplier, $preview, $strategy, $resolutions, &$result): void {
            foreach ($preview['payload']['layups'] as $layupData) {
                $layup = $this->layups->findByNameForSupplier($supplier, $layupData['name']);

                if (! $layup) {
                    $layup = $this->layups->createForSupplier($supplier, [
                        'name' => $layupData['name'],
                    ]);
                    $result['layups_created']++;
                }

                $layup = $this->layups->getDetail($layup);
                $existingLayers = $layup->layers->keyBy('layer_order');

                foreach ($layupData['layers'] as $layerData) {
                    $existingLayer = $existingLayers->get($layerData['layer_order']);

                    if (! $existingLayer) {
                        $this->layers->createForLayup($layup, $layerData);
                        $result['layers_created']++;

                        continue;
                    }

                    if ($this->layerMatches($existingLayer->toArray(), $layerData)) {
                        continue;
                    }

                    if ($this->shouldKeepExisting($strategy, $resolutions, $layupData['name'], $layerData['layer_order'])) {
                        $result['layers_skipped']++;

                        continue;
                    }

                    $this->layers->update($existingLayer, $layerData);
                    $result['layers_updated']++;
                }
            }
        });

        return [
            'rejected' => false,
            'summary' => array_merge($preview['summary'], $result),
            'conflicts' => $preview['conflicts'],
        ];
    }

    private function shouldKeepExisting(
        ImportStrategy $strategy,
        array $resolutions,
        string $layupName,
        int $layerOrder,
    ): bool {
        return match ($strategy) {
            ImportStrategy::Skip => true,
            ImportStrategy::Overwrite => false,
            ImportStrategy::Manual => ($resolutions[$this->conflictKey($layupName, $layerOrder)] ?? ConflictResolution::KeepExisting->value) === ConflictResolution::KeepExisting->value,
            default => true,
        };
    }

    private function normalizePayload(array $payload): array
    {
        $layups = $payload['layups'] ?? data_get($payload, 'supplier.layups');

        if (! is_array($layups)) {
            throw ValidationException::withMessages([
                'import_file' => 'The JSON payload must include a layups array.',
            ]);
        }

        $normalizedLayups = collect($layups)
            ->map(function ($layup, int $index): array {
                $name = trim((string) data_get($layup, 'name'));
                $layers = data_get($layup, 'layers', []);

                if ($name === '') {
                    throw ValidationException::withMessages([
                        'import_file' => 'Layup entry #'.($index + 1).' is missing a valid name.',
                    ]);
                }

                if (! is_array($layers)) {
                    throw ValidationException::withMessages([
                        'import_file' => "Layup {$name} must contain a layers array.",
                    ]);
                }

                $normalizedLayers = collect($layers)
                    ->map(function ($layer, int $layerIndex) use ($name): array {
                        $layerOrder = data_get($layer, 'layer_order');
                        $thickness = data_get($layer, 'thickness');
                        $width = data_get($layer, 'width');
                        $angle = data_get($layer, 'angle');

                        if (! is_numeric($layerOrder) || ! is_numeric($thickness) || ! is_numeric($width) || ! is_numeric($angle)) {
                            throw ValidationException::withMessages([
                                'import_file' => "Layup {$name} has an invalid numeric layer value at item #".($layerIndex + 1).'.',
                            ]);
                        }

                        return [
                            'layer_order' => (int) $layerOrder,
                            'thickness' => round((float) $thickness, 2),
                            'width' => round((float) $width, 2),
                            'angle' => round((float) $angle, 2),
                        ];
                    })
                    ->values();

                if ($normalizedLayers->pluck('layer_order')->duplicates()->isNotEmpty()) {
                    throw ValidationException::withMessages([
                        'import_file' => "Layup {$name} contains duplicate layer_order values.",
                    ]);
                }

                return [
                    'name' => $name,
                    'layers' => $normalizedLayers->all(),
                ];
            })
            ->values()
            ->all();

        return [
            'supplier' => [
                'name' => trim((string) data_get($payload, 'supplier.name', '')),
            ],
            'layups' => $normalizedLayups,
        ];
    }

    private function layerDifferences(array $existingLayer, array $incomingLayer, ?string $jsonPath = null): array
    {
        return collect(['thickness', 'width', 'angle'])
            ->filter(function (string $field) use ($existingLayer, $incomingLayer): bool {
                return (float) $existingLayer[$field] !== (float) $incomingLayer[$field];
            })
            ->map(fn (string $field) => [
                'field' => $field,
                'existing' => (float) $existingLayer[$field],
                'incoming' => (float) $incomingLayer[$field],
                'json_path' => $jsonPath ? "{$jsonPath}.{$field}" : $field,
            ])
            ->values()
            ->all();
    }

    private function layerMatches(array $existingLayer, array $incomingLayer): bool
    {
        return empty($this->layerDifferences($existingLayer, $incomingLayer));
    }

    private function conflictKey(string $layupName, int $layerOrder): string
    {
        return md5($layupName.'|'.$layerOrder);
    }
}
