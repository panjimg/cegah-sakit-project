<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Disease;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Disease>
 */
class DiseaseFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'summary' => fake()->paragraph(),
            'causes' => fake()->paragraph(),
            'transmission' => fake()->paragraph(),
            'symptoms' => fake()->paragraph(),
            'risk_groups' => fake()->paragraph(),
            'when_to_see_doctor' => fake()->paragraph(),
            'urgency_level' => fake()->randomElement(['rendah', 'sedang', 'tinggi']),
            'image' => null,
            'views' => 0,
            'status' => 'draft',
            'references' => [],
        ];
    }
}
