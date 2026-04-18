<?php

namespace App\Contracts\Repositories;

use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Support\Collection;

interface LayerRepositoryInterface
{
    public function count(): int;

    public function createForLayup(CltLayup $layup, array $attributes): CltLayer;

    public function update(CltLayer $layer, array $attributes): CltLayer;

    public function delete(CltLayer $layer): void;

    public function sortedForLayup(CltLayup $layup): Collection;

    public function findByOrderForLayup(CltLayup $layup, int $layerOrder): ?CltLayer;
}
