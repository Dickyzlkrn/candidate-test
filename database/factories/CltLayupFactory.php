<?php

namespace Database\Factories;

use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CltLayup>
 */
class CltLayupFactory extends Factory
{
    protected $model = CltLayup::class;

    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'name' => fake()->unique()->randomElement([
                'Standard 3-Ply Wall',
                'Residential Floor Panel',
                'Heavy Floor Panel',
                'Acoustic Ceiling Panel',
                'Custom Span Beam',
            ]).' '.fake()->numerify('##'),
        ];
    }
}
