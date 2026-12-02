<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\QuizOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizOption>
 */
class QuizOptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'option_text' => fake()->sentence(),
            'is_correct' => false,
        ];
    }
}
