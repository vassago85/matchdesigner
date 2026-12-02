<?php

namespace Database\Factories;

use App\Enums\TargetType;
use App\Models\Range;
use App\Models\Target;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Target>
 */
class TargetFactory extends Factory
{
    protected $model = Target::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'range_id' => Range::factory(),
            'target_group_id' => null,
            'reference' => (string) fake()->numberBetween(1, 99),
            'display_name' => 'KYL '.fake()->unique()->numberBetween(1, 1000),
            'size_mm' => fake()->randomElement([130, 180, 270, 360, 400, 440]),
            'type' => TargetType::Gong,
            'sort_order' => 0,
            'notes' => null,
            'created_by' => null,
        ];
    }
}
