<?php

namespace Database\Factories;
use App\Models\Sessions;
use App\Models\Members;
use App\Models\Trainers;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class SessionFactory extends Factory
{
    use HasFactory;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'member_id' => MemberFactory::inRandomOrder()->first()->id??Members::factory(),
            'trainer_id' => TrainerFactory::inRandomOrder()->first()->id??Trainers::factory(),
            'session_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'duration' => $this->faker->numberBetween(30, 120), // Duration in minutes'
        ];
    }
}
