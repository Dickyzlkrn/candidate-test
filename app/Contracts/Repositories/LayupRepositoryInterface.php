<?php

namespace App\Contracts\Repositories;

use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface LayupRepositoryInterface
{
    public function paginateForSupplier(Supplier $supplier, ?string $search = null, int $perPage = 10): LengthAwarePaginator;

    public function recent(int $limit = 5): Collection;

    public function count(): int;

    public function createForSupplier(Supplier $supplier, array $attributes): CltLayup;

    public function update(CltLayup $layup, array $attributes): CltLayup;

    public function delete(CltLayup $layup): void;

    public function getDetail(CltLayup $layup): CltLayup;

    public function findByNameForSupplier(Supplier $supplier, string $name): ?CltLayup;
}
