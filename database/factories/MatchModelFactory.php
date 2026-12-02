<?php

namespace Database\Factories;

use App\Enums\MatchVariant;
use App\Enums\SanctioningBody;
use App\Models\MatchModel;
use App\Models\Range;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MatchModel>
 */
class MatchModelFactory extends Factory
{
    protected $model = MatchModel::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true).' Match';

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 1_000_000),
            'name' => $name,
            'subtitle' => null,
            'match_date' => fake()->dateTimeBetween('-1 year', '+1 year')->format('Y-m-d'),
            'range_id' => Range::factory(),
            'host' => fake()->company(),
            'sanctioning_body' => SanctioningBody::PPRC,
            'sponsors' => [],
            'rules_fallback_text' => 'Anything not covered in this book falls back to the SAPRF rules.',
            'variant' => MatchVariant::Print,
            'accent_colour' => null,
            'output_file' => null,
            'notes' => null,
            'created_by' => User::factory(),
        ];
    }
}
