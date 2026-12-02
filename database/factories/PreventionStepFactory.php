<?php

namespace Database\Factories;

use App\Models\Disease;
use App\Models\PreventionStep;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PreventionStep>
 */
class PreventionStepFactory extends Factory
{
    public function definition(): array
    {
        return [
            'disease_id' => Disease::factory(),
            'step_order' => 1,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
        ];
    }
}
