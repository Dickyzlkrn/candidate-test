<?php

namespace App\Services;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Models\CltLayer;
use App\Models\CltLayup;

class LayerService
{
    public function __construct(
        private readonly LayerRepositoryInterface $layers,
    ) {}

    public function store(CltLayup $layup, array $attributes): CltLayer
    {
        return $this->layers->createForLayup($layup, $attributes);
    }

    public function update(CltLayer $layer, array $attributes): CltLayer
    {
        return $this->layers->update($layer, $attributes);
    }

    public function delete(CltLayer $layer): void
    {
        $this->layers->delete($layer);
    }
}
