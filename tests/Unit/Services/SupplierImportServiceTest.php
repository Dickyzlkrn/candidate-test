<?php

namespace Tests\Unit\Services;

use App\Enums\ImportStrategy;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\SupplierImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SupplierImportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_preview_detects_conflicts_for_same_layup_and_layer_order(): void
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Standard 3-Ply Wall',
        ]);
        CltLayer::factory()->for($layup, 'layup')->create([
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);

        $service = $this->app->make(SupplierImportService::class);
        $preview = $service->preview($supplier, [
            'layups' => [
                [
                    'name' => 'Standard 3-Ply Wall',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 45, 'width' => 1200, 'angle' => 0],
                    ],
                ],
            ],
        ]);

        $this->assertTrue($preview['has_conflicts']);
        $this->assertCount(1, $preview['conflicts']);
        $this->assertSame('layups[0].layers[0]', $preview['conflicts'][0]['json_path']);
        $this->assertSame('thickness', $preview['conflicts'][0]['differences'][0]['field']);
        $this->assertSame('layups[0].layers[0].thickness', $preview['conflicts'][0]['differences'][0]['json_path']);
    }

    public function test_manual_import_accepts_incoming_when_resolution_is_selected(): void
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Standard 3-Ply Wall',
        ]);
        CltLayer::factory()->for($layup, 'layup')->create([
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);

        $payload = [
            'layups' => [
                [
                    'name' => 'Standard 3-Ply Wall',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 50, 'width' => 1400, 'angle' => 90],
                    ],
                ],
            ],
        ];

        $service = $this->app->make(SupplierImportService::class);
        $preview = $service->preview($supplier, $payload);
        $conflictKey = $preview['conflicts'][0]['key'];

        $service->execute($supplier, $payload, ImportStrategy::Manual, [
            $conflictKey => 'accept_incoming',
        ]);

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 50,
            'width' => 1400,
            'angle' => 90,
        ]);
    }

    public function test_manual_import_keeps_existing_by_default_when_no_resolution_is_provided(): void
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Standard 3-Ply Wall',
        ]);
        CltLayer::factory()->for($layup, 'layup')->create([
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);

        $payload = [
            'layups' => [
                [
                    'name' => 'Standard 3-Ply Wall',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 50, 'width' => 1400, 'angle' => 90],
                    ],
                ],
            ],
        ];

        $service = $this->app->make(SupplierImportService::class);
        $result = $service->execute($supplier, $payload, ImportStrategy::Manual);

        $this->assertSame(1, $result['summary']['layers_skipped']);
        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);
    }

    public function test_preview_throws_validation_exception_when_layer_order_is_duplicated(): void
    {
        $supplier = Supplier::factory()->create();
        $service = $this->app->make(SupplierImportService::class);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('duplicate layer_order');

        $service->preview($supplier, [
            'layups' => [
                [
                    'name' => 'Heavy Floor Panel',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0],
                        ['layer_order' => 1, 'thickness' => 20, 'width' => 1200, 'angle' => 90],
                    ],
                ],
            ],
        ]);
    }

    public function test_preview_throws_validation_exception_when_layup_name_is_missing(): void
    {
        $supplier = Supplier::factory()->create();
        $service = $this->app->make(SupplierImportService::class);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('missing a valid name');

        $service->preview($supplier, [
            'layups' => [
                [
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0],
                    ],
                ],
            ],
        ]);
    }

    public function test_preview_throws_validation_exception_when_layer_values_are_not_numeric(): void
    {
        $supplier = Supplier::factory()->create();
        $service = $this->app->make(SupplierImportService::class);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('invalid numeric layer value');

        $service->preview($supplier, [
            'layups' => [
                [
                    'name' => 'Acoustic Ceiling Panel',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 'forty', 'width' => 1200, 'angle' => 0],
                    ],
                ],
            ],
        ]);
    }
}
