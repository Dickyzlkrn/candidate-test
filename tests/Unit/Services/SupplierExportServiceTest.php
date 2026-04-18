<?php

namespace Tests\Unit\Services;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\SupplierExportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierExportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_contains_supplier_with_nested_layups_and_layers(): void
    {
        $supplier = Supplier::factory()->create([
            'name' => 'Nordic Timber Co.',
        ]);

        $alphaLayup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Alpha Panel',
        ]);
        $zetaLayup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Zeta Panel',
        ]);

        CltLayer::factory()->for($alphaLayup, 'layup')->create([
            'layer_order' => 2,
            'thickness' => 20,
            'width' => 1200,
            'angle' => 90,
        ]);
        CltLayer::factory()->for($alphaLayup, 'layup')->create([
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);
        CltLayer::factory()->for($zetaLayup, 'layup')->create([
            'layer_order' => 3,
            'thickness' => 35,
            'width' => 1400,
            'angle' => 0,
        ]);

        $service = $this->app->make(SupplierExportService::class);
        $export = $service->toArray($supplier);

        $this->assertSame($supplier->id, $export['supplier']['id']);
        $this->assertSame('Nordic Timber Co.', $export['supplier']['name']);
        $this->assertCount(2, $export['layups']);
        $this->assertSame(['Alpha Panel', 'Zeta Panel'], array_column($export['layups'], 'name'));
        $this->assertSame([1, 2], array_column($export['layups'][0]['layers'], 'layer_order'));
        $this->assertSame([3], array_column($export['layups'][1]['layers'], 'layer_order'));
        $this->assertSame([
            'id',
            'layer_order',
            'thickness',
            'width',
            'angle',
        ], array_keys($export['layups'][0]['layers'][0]));
    }

    public function test_csv_export_flattens_supplier_hierarchy_in_consistent_order(): void
    {
        $supplier = Supplier::factory()->create([
            'name' => 'Nordic Timber Co.',
        ]);

        $alphaLayup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Alpha Panel',
        ]);
        $zetaLayup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Zeta Panel',
        ]);

        $alphaSecondLayer = CltLayer::factory()->for($alphaLayup, 'layup')->create([
            'layer_order' => 2,
            'thickness' => 20,
            'width' => 1200,
            'angle' => 90,
        ]);
        $alphaFirstLayer = CltLayer::factory()->for($alphaLayup, 'layup')->create([
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);
        $zetaLayer = CltLayer::factory()->for($zetaLayup, 'layup')->create([
            'layer_order' => 3,
            'thickness' => 35,
            'width' => 1400,
            'angle' => 0,
        ]);

        $service = $this->app->make(SupplierExportService::class);
        $headers = $service->csvHeaders();
        $rows = $service->toCsvRows($supplier);

        $this->assertSame([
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
        ], $headers);
        $this->assertCount(3, $rows);
        $this->assertSame([
            [$alphaLayup->id, $alphaFirstLayer->id, 1],
            [$alphaLayup->id, $alphaSecondLayer->id, 2],
            [$zetaLayup->id, $zetaLayer->id, 3],
        ], array_map(
            fn (array $row) => [$row['layup_id'], $row['layer_id'], $row['layer_order']],
            $rows
        ));
        $this->assertSame('Nordic Timber Co.', $rows[0]['supplier_name']);
        $this->assertSame('Alpha Panel', $rows[0]['layup_name']);
        $this->assertSame(40.0, $rows[0]['thickness']);
        $this->assertSame(90.0, $rows[1]['angle']);
    }
}
