<?php

namespace App\Providers;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Repositories\EloquentLayerRepository;
use App\Repositories\EloquentLayupRepository;
use App\Repositories\EloquentSupplierRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SupplierRepositoryInterface::class, EloquentSupplierRepository::class);
        $this->app->bind(LayupRepositoryInterface::class, EloquentLayupRepository::class);
        $this->app->bind(LayerRepositoryInterface::class, EloquentLayerRepository::class);
    }
}
