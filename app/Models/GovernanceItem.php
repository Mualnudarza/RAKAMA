<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GovernanceItem extends Model
{
    use HasLocalizedAttributes;

    public const TYPE_STRATEGIC_PLAN = 'strategic_plan';

    public const TYPE_SOP = 'sop';

    public const TYPE_FINANCIAL_REPORT = 'financial_report';

    public const TYPE_PNBP_METRIC = 'pnbp_metric';

    public const TYPES = [
        self::TYPE_STRATEGIC_PLAN,
        self::TYPE_SOP,
        self::TYPE_FINANCIAL_REPORT,
        self::TYPE_PNBP_METRIC,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'code',
        'period',
        'value_text',
        'title_id',
        'title_en',
        'subtitle_id',
        'subtitle_en',
        'description_id',
        'description_en',
        'image_path',
        'file_path',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
