<?php

namespace App\Models;

use App\Enums\TargetType;
use Database\Factories\TargetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Target extends Model implements HasMedia
{
    /** @use HasFactory<TargetFactory> */
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'range_id',
        'target_group_id',
        'reference',
        'display_name',
        'size_mm',
        'type',
        'sort_order',
        'notes',
        'created_by',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'type' => TargetType::class,
            'size_mm' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<Range, $this> */
    public function range(): BelongsTo
    {
        return $this->belongsTo(Range::class);
    }

    /** @return BelongsTo<TargetGroup, $this> */
    public function targetGroup(): BelongsTo
    {
        return $this->belongsTo(TargetGroup::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('target_photo')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->nonQueued()->width(320);
        $this->addMediaConversion('web')->nonQueued()->width(1024);
    }
}
