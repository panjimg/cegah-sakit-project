<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quiz>
 */
class QuizFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'question' => fake()->sentence(),
            'explanation' => fake()->paragraph(),
            'status' => 'draft',
        ];
    }
}
