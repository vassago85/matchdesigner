<?php

namespace Database\Factories;

use App\Models\MatchModel;
use App\Models\Stage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stage>
 */
class StageFactory extends Factory
{
    protected $model = Stage::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 30_000);

        return [
            'match_id' => MatchModel::factory(),
            'number' => $number,
            'sort_order' => $number,
            'name' => fake()->words(3, true),
            'sponsor' => null,
            'rounds' => 10,
            'time_seconds' => 90,
            'start_position' => 'Standing behind barricade, rifle held at low ready.',
            'prop_id' => null,
            'tiebreak' => false,
            'callouts' => [],
            'position_rules' => null,
            'notes' => null,
        ];
    }

    public function tiebreak(): static
    {
        return $this->state(fn (array $attributes) => ['tiebreak' => true]);
    }
}
