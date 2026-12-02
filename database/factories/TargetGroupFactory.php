<?php

namespace Database\Factories;

use App\Models\Range;
use App\Models\TargetGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TargetGroup>
 */
class TargetGroupFactory extends Factory
{
    protected $model = TargetGroup::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'range_id' => Range::factory(),
            'name' => fake()->unique()->words(3, true),
            'notes' => null,
            'created_by' => null,
        ];
    }
}
