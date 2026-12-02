<?php

namespace Database\Factories;

use App\Models\Prop;
use App\Models\Range;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prop>
 */
class PropFactory extends Factory
{
    protected $model = Prop::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'range_id' => Range::factory(),
            'name' => fake()->words(2, true),
            'notes' => null,
            'created_by' => null,
        ];
    }
}
