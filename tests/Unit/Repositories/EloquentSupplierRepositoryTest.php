<?php

namespace Tests\Unit\Repositories;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Repositories\EloquentSupplierRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EloquentSupplierRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_paginate_for_index_filters_by_search_and_includes_layup_count(): void
    {
        $matchingSupplier = Supplier::factory()->create([
            'name' => 'Nordic Timber Co.',
        ]);
        Supplier::factory()->create([
            'name' => 'Alpine CLT Solutions',
        ]);
        CltLayup::factory()->for($matchingSupplier, 'supplier')->create();

        $repository = new EloquentSupplierRepository;
        $results = $repository->paginateForIndex('Nordic');

        $this->assertCount(1, $results->items());
        $this->assertSame('Nordic Timber Co.', $results->items()[0]->name);
        $this->assertSame(1, $results->items()[0]->layups_count);
    }
}
