<?php

namespace Database\Factories;

use App\Models\Engagement;
use App\Models\Stage;
use App\Models\Target;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Engagement>
 */
class EngagementFactory extends Factory
{
    protected $model = Engagement::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $shot = fake()->unique()->numberBetween(1, 30_000);

        return [
            'stage_id' => Stage::factory(),
            'shot_number' => $shot,
            'sort_order' => $shot,
            'position_label' => 'Port '.fake()->numberBetween(1, 5),
            'target_id' => Target::factory(),
            'distance_m' => fake()->numberBetween(100, 900),
            'notes' => null,
        ];
    }
}
