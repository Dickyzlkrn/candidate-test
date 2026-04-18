<?php

namespace Tests\Feature;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayupLayerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_manage_layups_and_layers(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();

        $this->actingAs($user)
            ->post(route('suppliers.layups.store', $supplier), [
                'name' => 'Standard 3-Ply Wall',
            ])
            ->assertRedirect();

        $layup = CltLayup::query()->first();

        $this->assertDatabaseHas('clt_layups', [
            'supplier_id' => $supplier->id,
            'name' => 'Standard 3-Ply Wall',
        ]);

        $this->actingAs($user)
            ->put(route('suppliers.layups.update', [$supplier, $layup]), [
                'name' => 'Heavy Floor Panel',
            ])
            ->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));

        $this->assertDatabaseHas('clt_layups', [
            'id' => $layup->id,
            'name' => 'Heavy Floor Panel',
        ]);

        $this->actingAs($user)
            ->post(route('suppliers.layups.layers.store', [$supplier, $layup]), [
                'layer_order' => 1,
                'thickness' => 40,
                'width' => 1200,
                'angle' => 0,
            ])
            ->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));

        $layer = CltLayer::query()->first();

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);

        $this->actingAs($user)
            ->put(route('suppliers.layups.layers.update', [$supplier, $layup, $layer]), [
                'layer_order' => 1,
                'thickness' => 45,
                'width' => 1400,
                'angle' => 90,
            ])
            ->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));

        $this->assertDatabaseHas('clt_layers', [
            'id' => $layer->id,
            'thickness' => 45,
            'width' => 1400,
            'angle' => 90,
        ]);

        $this->actingAs($user)
            ->delete(route('suppliers.layups.layers.destroy', [$supplier, $layup, $layer]))
            ->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));

        $this->assertDatabaseMissing('clt_layers', [
            'id' => $layer->id,
        ]);
    }
}
