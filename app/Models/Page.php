<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Page extends Model
{
    use HasLocalizedAttributes;

    public const TEMPLATES = [
        'standard',
        'profile',
        'governance',
        'accessibility',
        'legal',
        'contact',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'template',
        'title_id',
        'title_en',
        'subtitle_id',
        'subtitle_en',
        'excerpt_id',
        'excerpt_en',
        'body_id',
        'body_en',
        'content_sections',
        'hero_image',
        'meta_title_id',
        'meta_title_en',
        'meta_description_id',
        'meta_description_en',
        'is_published',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content_sections' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return MorphMany<PageView, $this>
     */
    public function pageViews(): MorphMany
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOfTemplate(Builder $query, string $template): Builder
    {
        return $query->where('template', $template);
    }
}
