<?php

namespace App\Services;

use App\Models\Supplier;

class SupplierExportService
{
    public function toArray(Supplier $supplier): array
    {
        $supplier = $this->loadHierarchy($supplier);

        return [
            'supplier' => [
                'id' => $supplier->id,
                'name' => $supplier->name,
            ],
            'exported_at' => now()->toIso8601String(),
            'layups' => $supplier->layups->map(fn ($layup) => [
                'id' => $layup->id,
                'name' => $layup->name,
                'layers' => $layup->layers->map(fn ($layer) => [
                    'id' => $layer->id,
                    'layer_order' => $layer->layer_order,
                    'thickness' => (float) $layer->thickness,
                    'width' => (float) $layer->width,
                    'angle' => (float) $layer->angle,
                ])->values()->all(),
            ])->values()->all(),
        ];
    }

    public function csvHeaders(): array
    {
        return [
            'exported_at',
            'supplier_id',
            'supplier_name',
            'layup_id',
            'layup_name',
            'layer_id',
            'layer_order',
            'thickness',
            'width',
            'angle',
        ];
    }

    public function toCsvRows(Supplier $supplier): array
    {
        $supplier = $this->loadHierarchy($supplier);
        $exportedAt = now()->toIso8601String();

        return $supplier->layups
            ->flatMap(function ($layup) use ($supplier, $exportedAt) {
                if ($layup->layers->isEmpty()) {
                    return [[
                        'exported_at' => $exportedAt,
                        'supplier_id' => $supplier->id,
                        'supplier_name' => $supplier->name,
                        'layup_id' => $layup->id,
                        'layup_name' => $layup->name,
                        'layer_id' => null,
                        'layer_order' => null,
                        'thickness' => null,
                        'width' => null,
                        'angle' => null,
                    ]];
                }

                return $layup->layers->map(fn ($layer) => [
                    'exported_at' => $exportedAt,
                    'supplier_id' => $supplier->id,
                    'supplier_name' => $supplier->name,
                    'layup_id' => $layup->id,
                    'layup_name' => $layup->name,
                    'layer_id' => $layer->id,
                    'layer_order' => $layer->layer_order,
                    'thickness' => (float) $layer->thickness,
                    'width' => (float) $layer->width,
                    'angle' => (float) $layer->angle,
                ])->all();
            })
            ->values()
            ->all();
    }

    private function loadHierarchy(Supplier $supplier): Supplier
    {
        $supplier->load([
            'layups' => fn ($query) => $query->orderBy('name'),
            'layups.layers' => fn ($query) => $query->orderBy('layer_order'),
        ]);

        return $supplier;
    }
}
