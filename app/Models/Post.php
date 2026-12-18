<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Feed\Feedable;
use Spatie\Feed\FeedItem;

class Post extends Model implements Feedable
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'tag',
        'reading_time',
        'published_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function toFeedItem(): FeedItem
    {
        return FeedItem::create()
            ->id(route('blog.show', $this->slug))
            ->title($this->title)
            ->summary($this->excerpt ?: Str::limit(strip_tags(Str::markdown($this->body)), 160))
            ->updated($this->published_at ?? $this->updated_at ?? now())
            ->link(route('blog.show', $this->slug))
            ->authorName('Willy Arif Avines');
    }

    public static function getFeedItems()
    {
        return static::published()
            ->orderByDesc('published_at')
            ->get();
    }
}
