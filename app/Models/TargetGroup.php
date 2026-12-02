<?php

namespace App\Models;

use Database\Factories\TargetGroupFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TargetGroup extends Model
{
    /** @use HasFactory<TargetGroupFactory> */
    use HasFactory;

    protected $fillable = [
        'range_id',
        'name',
        'notes',
        'created_by',
    ];

    /** @return BelongsTo<Range, $this> */
    public function range(): BelongsTo
    {
        return $this->belongsTo(Range::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<Target, $this> */
    public function targets(): HasMany
    {
        return $this->hasMany(Target::class);
    }
}
