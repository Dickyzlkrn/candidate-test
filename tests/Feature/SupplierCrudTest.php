<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_update_and_delete_supplier(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('suppliers.store'), [
                'name' => 'Nordic Timber Co.',
            ])
            ->assertRedirect();

        $supplier = Supplier::query()->first();

        $this->assertDatabaseHas('suppliers', [
            'name' => 'Nordic Timber Co.',
        ]);

        $this->actingAs($user)
            ->put(route('suppliers.update', $supplier), [
                'name' => 'Nordic Structures Inc.',
            ])
            ->assertRedirect(route('suppliers.show', $supplier));

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Nordic Structures Inc.',
        ]);

        $this->actingAs($user)
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseMissing('suppliers', [
            'id' => $supplier->id,
        ]);
    }

    public function test_supplier_name_must_be_unique(): void
    {
        $user = User::factory()->create();
        Supplier::factory()->create([
            'name' => 'Nordic Timber Co.',
        ]);

        $this->actingAs($user)
            ->post(route('suppliers.store'), [
                'name' => 'Nordic Timber Co.',
            ])
            ->assertSessionHasErrors('name');
    }
}
