<?php

use App\Models\Range;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists a Range created by its factory', function (): void {
    $range = Range::factory()->create();

    expect($range->exists)->toBeTrue()
        ->and($range->safe_directions_marked)->toBeFalse()
        ->and($range->gazebos_standard)->toBeTrue()
        ->and($range->venue_runs_register)->toBeTrue();

    $this->assertDatabaseHas('ranges', ['id' => $range->id]);
});
