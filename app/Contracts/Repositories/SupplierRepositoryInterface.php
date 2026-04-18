<?php

namespace App\Contracts\Repositories;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface SupplierRepositoryInterface
{
    public function paginateForIndex(?string $search = null, int $perPage = 10): LengthAwarePaginator;

    public function recent(int $limit = 5): Collection;

    public function count(): int;

    public function create(array $attributes): Supplier;

    public function update(Supplier $supplier, array $attributes): Supplier;

    public function delete(Supplier $supplier): void;
}
