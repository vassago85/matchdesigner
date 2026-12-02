<?php

use App\Models\Engagement;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists an Engagement created by its factory', function (): void {
    $engagement = Engagement::factory()->create();

    expect($engagement->exists)->toBeTrue()
        ->and($engagement->stage)->not->toBeNull()
        ->and($engagement->target)->not->toBeNull();

    $this->assertDatabaseHas('engagements', ['id' => $engagement->id]);
});
