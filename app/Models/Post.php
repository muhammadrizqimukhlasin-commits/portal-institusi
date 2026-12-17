<?php

namespace App\Models;

use App\Support\ImageStorage;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'author_id',
    'title',
    'slug',
    'category',
    'type',
    'excerpt',
    'body',
    'image_path',
    'status',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'terbit')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getImageUrlAttribute(): ?string
    {
        return ImageStorage::url($this->image_path);
    }

    public function getBadgeVariantAttribute(): string
    {
        return match ($this->category) {
            'Beasiswa' => 'success',
            'Akademik' => 'warning',
            default => 'status',
        };
    }

    public function getDateFormattedAttribute(): ?string
    {
        return ($this->published_at ?? $this->created_at)?->locale('id')->translatedFormat('d F Y');
    }

    public function getDateShortAttribute(): ?string
    {
        return ($this->published_at ?? $this->created_at)?->locale('id')->translatedFormat('d M Y');
    }
}
