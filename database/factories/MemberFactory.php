<?php

namespace Database\Factories;
use App\Models\Members;
use App\Models\Sessions;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class MemberFactory extends Factory
{
    use HasFactory;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Members::class;
    public function definition(): array
    {
        $types = ['Basic', 'Premium', 'VIP'];

        return [
            'name' => $this->faker->name(),
            'age' => $this->faker->unique()->numberBetween(18, 60),
            'contact_number' => $this->faker->phoneNumber(),
            'membership_type' => $this->faker->randomElement($types),

        ];
    }
}
