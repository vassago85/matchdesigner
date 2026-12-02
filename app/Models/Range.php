<?php

namespace App\Models;

use Database\Factories\RangeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Range extends Model
{
    /** @use HasFactory<RangeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'notes',
        'safe_directions_marked',
        'gazebos_standard',
        'venue_runs_register',
        'created_by',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'safe_directions_marked' => 'boolean',
            'gazebos_standard' => 'boolean',
            'venue_runs_register' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<Prop, $this> */
    public function props(): HasMany
    {
        return $this->hasMany(Prop::class);
    }

    /** @return HasMany<TargetGroup, $this> */
    public function targetGroups(): HasMany
    {
        return $this->hasMany(TargetGroup::class);
    }

    /** @return HasMany<Target, $this> */
    public function targets(): HasMany
    {
        return $this->hasMany(Target::class);
    }

    /** @return HasMany<MatchModel, $this> */
    public function matches(): HasMany
    {
        return $this->hasMany(MatchModel::class, 'range_id');
    }
}
