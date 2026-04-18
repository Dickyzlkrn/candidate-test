<?php

namespace Tests\Feature;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SupplierImportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_contains_supplier_with_nested_layups_and_layers(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create([
            'name' => 'Nordic Timber Co.',
        ]);
        $layup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Standard 3-Ply Wall',
        ]);
        CltLayer::factory()->for($layup, 'layup')->create([
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);

        $response = $this->actingAs($user)
            ->get(route('suppliers.export', $supplier));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/json');

        $content = $response->streamedContent();

        $this->assertStringContainsString('Nordic Timber Co.', $content);
        $this->assertStringContainsString('Standard 3-Ply Wall', $content);
    }

    public function test_csv_export_contains_flattened_supplier_hierarchy(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create([
            'name' => 'Nordic Timber Co.',
        ]);
        $layup = CltLayup::factory()->for($supplier, 'supplier')->create([
            'name' => 'Standard 3-Ply Wall',
        ]);
        CltLayer::factory()->for($layup, 'layup')->create([
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);

        $response = $this->actingAs($user)
            ->get(route('suppliers.export', [
                'supplier' => $supplier,
                'format' => 'csv',
            ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));

        $content = ltrim($response->streamedContent(), "\xEF\xBB\xBF");
        $lines = preg_split("/\r\n|\n|\r/", trim($content));

        $this->assertIsArray($lines);
        $this->assertCount(2, $lines);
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
        ], str_getcsv($lines[0]));
        $this->assertSame('Nordic Timber Co.', str_getcsv($lines[1])[2]);
        $this->assertSame('Standard 3-Ply Wall', str_getcsv($lines[1])[4]);
        $this->assertSame('1', str_getcsv($lines[1])[6]);
    }

    public function test_import_overwrite_updates_conflicting_layers_and_creates_new_ones(): void
    {
        $user = User::factory()->create();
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
            'supplier' => ['name' => $supplier->name],
            'layups' => [
                [
                    'name' => 'Standard 3-Ply Wall',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 45, 'width' => 1400, 'angle' => 90],
                        ['layer_order' => 2, 'thickness' => 35, 'width' => 1400, 'angle' => 0],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($payload, JSON_THROW_ON_ERROR));

        $this->actingAs($user)
            ->post(route('suppliers.import.preview', $supplier), [
                'strategy' => 'overwrite',
                'import_file' => $file,
            ])
            ->assertRedirect(route('suppliers.show', $supplier));

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 45,
            'width' => 1400,
            'angle' => 90,
        ]);

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 2,
            'thickness' => 35,
            'width' => 1400,
            'angle' => 0,
        ]);
    }

    public function test_import_reject_strategy_returns_conflict_report_without_changes(): void
    {
        $user = User::factory()->create();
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
            'supplier' => ['name' => $supplier->name],
            'layups' => [
                [
                    'name' => 'Standard 3-Ply Wall',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 45, 'width' => 1400, 'angle' => 90],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($payload, JSON_THROW_ON_ERROR));

        $this->actingAs($user)
            ->post(route('suppliers.import.preview', $supplier), [
                'strategy' => 'reject',
                'import_file' => $file,
            ])
            ->assertRedirect(route('suppliers.show', [
                'supplier' => $supplier,
                'modal' => 'import',
            ]));

        $this->actingAs($user)
            ->get(route('suppliers.show', [
                'supplier' => $supplier,
                'modal' => 'import',
            ]))
            ->assertOk()
            ->assertSee('Import rejected due to conflicts')
            ->assertSee('layups[0].layers[0]');

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);
    }

    public function test_import_manual_strategy_opens_conflict_popup_on_supplier_page(): void
    {
        $user = User::factory()->create();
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
            'supplier' => ['name' => $supplier->name],
            'layups' => [
                [
                    'name' => 'Standard 3-Ply Wall',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 45, 'width' => 1400, 'angle' => 90],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($payload, JSON_THROW_ON_ERROR));

        $response = $this->actingAs($user)
            ->post(route('suppliers.import.preview', $supplier), [
                'strategy' => 'manual',
                'import_file' => $file,
            ]);

        $redirectLocation = $response->headers->get('Location');

        $response->assertRedirect();
        $this->assertNotNull($redirectLocation);
        $this->assertStringContainsString('modal=import', $redirectLocation);
        $this->assertStringContainsString('preview=', $redirectLocation);

        $this->actingAs($user)
            ->get($redirectLocation)
            ->assertOk()
            ->assertSee('Resolve import conflicts')
            ->assertSee('layups[0].layers[0]')
            ->assertSee('layups[0].layers[0].thickness');
    }
}
