<?php

namespace App\Services;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Contracts\Repositories\SupplierRepositoryInterface;

class DashboardService
{
    public function __construct(
        private readonly SupplierRepositoryInterface $suppliers,
        private readonly LayupRepositoryInterface $layups,
        private readonly LayerRepositoryInterface $layers,
    ) {}

    public function overview(): array
    {
        $supplierCount = $this->suppliers->count();
        $layupCount = $this->layups->count();
        $layerCount = $this->layers->count();

        return [
            'stats' => [
                [
                    'label' => 'Suppliers',
                    'value' => number_format($supplierCount),
                    'description' => 'Active CLT material partners',
                ],
                [
                    'label' => 'Layups',
                    'value' => number_format($layupCount),
                    'description' => 'Defined cross-laminated configurations',
                ],
                [
                    'label' => 'Layers',
                    'value' => number_format($layerCount),
                    'description' => 'Tracked structural layer records',
                ],
                [
                    'label' => 'Avg. Layers / Layup',
                    'value' => $layupCount > 0 ? number_format($layerCount / $layupCount, 1) : '0.0',
                    'description' => 'Average layer depth per layup',
                ],
            ],
            'recentSuppliers' => $this->suppliers->recent(),
            'recentLayups' => $this->layups->recent(),
        ];
    }
}
