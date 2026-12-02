<?php

use App\Enums\TargetType;
use App\Models\Target;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists a Target created by its factory', function (): void {
    $target = Target::factory()->create();

    expect($target->exists)->toBeTrue()
        ->and($target->type)->toBe(TargetType::Gong)
        ->and($target->range)->not->toBeNull();

    $this->assertDatabaseHas('targets', ['id' => $target->id]);
});

it('casts Target type to the TargetType enum and round-trips through persistence', function (): void {
    $target = Target::factory()->create(['type' => TargetType::Animal]);

    expect($target->type)->toBe(TargetType::Animal);

    $fresh = Target::query()->findOrFail($target->id);

    expect($fresh->type)->toBe(TargetType::Animal);

    $this->assertDatabaseHas('targets', [
        'id' => $target->id,
        'type' => 'animal',
    ]);
});
