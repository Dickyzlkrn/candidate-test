<?php

namespace App\Repositories;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Support\Collection;

class EloquentLayerRepository implements LayerRepositoryInterface
{
    public function count(): int
    {
        return CltLayer::query()->count();
    }

    public function createForLayup(CltLayup $layup, array $attributes): CltLayer
    {
        return $layup->layers()->create($attributes);
    }

    public function update(CltLayer $layer, array $attributes): CltLayer
    {
        $layer->update($attributes);

        return $layer->refresh();
    }

    public function delete(CltLayer $layer): void
    {
        $layer->delete();
    }

    public function sortedForLayup(CltLayup $layup): Collection
    {
        return $layup->layers()->orderBy('layer_order')->get();
    }

    public function findByOrderForLayup(CltLayup $layup, int $layerOrder): ?CltLayer
    {
        return $layup->layers()->where('layer_order', $layerOrder)->first();
    }
}
