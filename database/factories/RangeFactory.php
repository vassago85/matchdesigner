<?php

namespace Database\Factories;

use App\Models\Range;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Range>
 */
class RangeFactory extends Factory
{
    protected $model = Range::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Range',
            'location' => fake()->city(),
            'notes' => null,
            'safe_directions_marked' => false,
            'gazebos_standard' => true,
            'venue_runs_register' => true,
            'created_by' => null,
        ];
    }
}
