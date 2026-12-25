<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BusinessUnit extends Model
{
    use HasLocalizedAttributes;

    public const TYPE_LEGAL_ENTITY = 'legal_entity';

    public const TYPE_NON_LEGAL_ENTITY = 'non_legal_entity';

    public const TYPE_SPECIAL_UNIT = 'special_unit';

    public const ENTITY_TYPES = [
        self::TYPE_LEGAL_ENTITY,
        self::TYPE_NON_LEGAL_ENTITY,
        self::TYPE_SPECIAL_UNIT,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'slug',
        'entity_type',
        'name_id',
        'name_en',
        'summary_id',
        'summary_en',
        'description_id',
        'description_en',
        'logo_path',
        'cover_image',
        'external_url',
        'email',
        'phone',
        'address',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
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
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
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
    public function scopeOfEntityType(Builder $query, string $entityType): Builder
    {
        return $query->where('entity_type', $entityType);
    }
}
