<?php

namespace Database\Factories;

use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class TrainerFactory extends Factory
{
    use HasFactory;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Trainer::class;
    public function definition(): array
    {
        $specs = ['Yoga', 'Cardio', 'Strength Training', 'Pilates'];
        return [
            'name' => $this->faker->name(),
            'specialization' => $this->faker->randomElement($specs),
            'experience_years' => $this->faker->numberBetween(1, 20),
        ];
    }
}
