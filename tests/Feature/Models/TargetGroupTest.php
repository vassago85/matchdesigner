<?php

use App\Models\TargetGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists a TargetGroup created by its factory', function (): void {
    $group = TargetGroup::factory()->create();

    expect($group->exists)->toBeTrue()
        ->and($group->range)->not->toBeNull();

    $this->assertDatabaseHas('target_groups', ['id' => $group->id]);
});
