<?php

namespace App\Services;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;

class SupplierService
{
    public function __construct(
        private readonly SupplierRepositoryInterface $suppliers,
    ) {}

    public function store(array $attributes): Supplier
    {
        return $this->suppliers->create($attributes);
    }

    public function update(Supplier $supplier, array $attributes): Supplier
    {
        return $this->suppliers->update($supplier, $attributes);
    }

    public function delete(Supplier $supplier): void
    {
        $this->suppliers->delete($supplier);
    }
}
