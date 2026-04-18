<?php

namespace App\Repositories;

use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentLayupRepository implements LayupRepositoryInterface
{
    public function paginateForSupplier(Supplier $supplier, ?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        return $supplier->layups()
            ->withCount('layers')
            ->withSum('layers', 'thickness')
            ->when($search, fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function recent(int $limit = 5): Collection
    {
        return CltLayup::query()
            ->with(['supplier'])
            ->withCount('layers')
            ->withSum('layers', 'thickness')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function count(): int
    {
        return CltLayup::query()->count();
    }

    public function createForSupplier(Supplier $supplier, array $attributes): CltLayup
    {
        return $supplier->layups()->create($attributes);
    }

    public function update(CltLayup $layup, array $attributes): CltLayup
    {
        $layup->update($attributes);

        return $layup->refresh();
    }

    public function delete(CltLayup $layup): void
    {
        $layup->delete();
    }

    public function getDetail(CltLayup $layup): CltLayup
    {
        return $layup->load([
            'supplier',
            'layers' => fn ($query) => $query->orderBy('layer_order'),
        ]);
    }

    public function findByNameForSupplier(Supplier $supplier, string $name): ?CltLayup
    {
        return $supplier->layups()
            ->with(['layers' => fn ($query) => $query->orderBy('layer_order')])
            ->where('name', $name)
            ->first();
    }
}
