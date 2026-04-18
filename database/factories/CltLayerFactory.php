<?php

namespace Database\Factories;

use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CltLayer>
 */
class CltLayerFactory extends Factory
{
    protected $model = CltLayer::class;

    public function definition(): array
    {
        return [
            'layup_id' => CltLayup::factory(),
            'layer_order' => fake()->numberBetween(1, 12),
            'thickness' => fake()->randomElement([20, 30, 35, 40, 45]),
            'width' => fake()->randomElement([1000, 1200, 1400, 1600]),
            'angle' => fake()->randomElement([0, 90]),
        ];
    }
}
