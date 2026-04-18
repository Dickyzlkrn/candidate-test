<?php

namespace App\Repositories;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentSupplierRepository implements SupplierRepositoryInterface
{
    public function paginateForIndex(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        return Supplier::query()
            ->withCount('layups')
            ->when($search, fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function recent(int $limit = 5): Collection
    {
        return Supplier::query()
            ->withCount('layups')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function count(): int
    {
        return Supplier::query()->count();
    }

    public function create(array $attributes): Supplier
    {
        return Supplier::query()->create($attributes);
    }

    public function update(Supplier $supplier, array $attributes): Supplier
    {
        $supplier->update($attributes);

        return $supplier->refresh();
    }

    public function delete(Supplier $supplier): void
    {
        $supplier->delete();
    }
}
