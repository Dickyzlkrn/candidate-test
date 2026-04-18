<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class CltDemoSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Nordic Timber Co.',
                'layups' => [
                    [
                        'name' => 'Standard 3-Ply Wall',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0],
                            ['layer_order' => 2, 'thickness' => 20, 'width' => 1200, 'angle' => 90],
                            ['layer_order' => 3, 'thickness' => 40, 'width' => 1200, 'angle' => 0],
                        ],
                    ],
                    [
                        'name' => 'Heavy Floor Panel',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 45, 'width' => 1400, 'angle' => 0],
                            ['layer_order' => 2, 'thickness' => 35, 'width' => 1400, 'angle' => 90],
                            ['layer_order' => 3, 'thickness' => 45, 'width' => 1400, 'angle' => 0],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Alpine CLT Solutions',
                'layups' => [
                    [
                        'name' => 'Acoustic Ceiling Panel',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 30, 'width' => 1000, 'angle' => 0],
                            ['layer_order' => 2, 'thickness' => 20, 'width' => 1000, 'angle' => 90],
                            ['layer_order' => 3, 'thickness' => 30, 'width' => 1000, 'angle' => 0],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'MassivWood Ltd.',
                'layups' => [
                    [
                        'name' => 'Custom Span Beam',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 45, 'width' => 1600, 'angle' => 0],
                            ['layer_order' => 2, 'thickness' => 40, 'width' => 1600, 'angle' => 90],
                            ['layer_order' => 3, 'thickness' => 45, 'width' => 1600, 'angle' => 0],
                            ['layer_order' => 4, 'thickness' => 40, 'width' => 1600, 'angle' => 90],
                            ['layer_order' => 5, 'thickness' => 45, 'width' => 1600, 'angle' => 0],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($suppliers as $supplierData) {
            $supplier = Supplier::query()->firstOrCreate([
                'name' => $supplierData['name'],
            ]);

            foreach ($supplierData['layups'] as $layupData) {
                $layup = $supplier->layups()->firstOrCreate([
                    'name' => $layupData['name'],
                ]);

                foreach ($layupData['layers'] as $layerData) {
                    $layup->layers()->updateOrCreate(
                        ['layer_order' => $layerData['layer_order']],
                        $layerData,
                    );
                }
            }
        }
    }
}
