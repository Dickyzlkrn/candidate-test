<?php

namespace App\Services;

use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Models\CltLayup;
use App\Models\Supplier;

class LayupService
{
    public function __construct(
        private readonly LayupRepositoryInterface $layups,
    ) {}

    public function store(Supplier $supplier, array $attributes): CltLayup
    {
        return $this->layups->createForSupplier($supplier, $attributes);
    }

    public function update(CltLayup $layup, array $attributes): CltLayup
    {
        return $this->layups->update($layup, $attributes);
    }

    public function delete(CltLayup $layup): void
    {
        $this->layups->delete($layup);
    }
}
