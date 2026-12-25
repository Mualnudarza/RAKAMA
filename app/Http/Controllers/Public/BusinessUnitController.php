<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Services\HtmlSanitizerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class BusinessUnitController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizerService $sanitizer,
    ) {}

    public function index(): View
    {
        $units = BusinessUnit::query()
            ->published()
            ->ordered()
            ->get(['id', 'slug', 'name_id', 'name_en', 'cover_image', 'logo_path', 'entity_type']);

        $showcaseUnits = $units->take(8)->values();
        $legalUnits = $units
            ->filter(static fn (BusinessUnit $unit): bool => $unit->entity_type === BusinessUnit::TYPE_LEGAL_ENTITY)
            ->values();
        $nonLegalUnits = $units
            ->filter(static fn (BusinessUnit $unit): bool => $unit->entity_type === BusinessUnit::TYPE_NON_LEGAL_ENTITY)
            ->values();
        $specialUnits = $units
            ->filter(static fn (BusinessUnit $unit): bool => $unit->entity_type === BusinessUnit::TYPE_SPECIAL_UNIT)
            ->values();

        return view('pages.units.index', [
            'showcaseUnits' => $showcaseUnits,
            'legalUnits' => $legalUnits,
            'nonLegalUnits' => $nonLegalUnits,
            'specialUnits' => $specialUnits,
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $unit = BusinessUnit::query()
            ->published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $request->attributes->set('viewable', $unit);

        $relatedUnits = BusinessUnit::query()
            ->published()
            ->with('category')
            ->whereKeyNot($unit->getKey())
            ->orderByDesc('is_featured')
            ->ordered()
            ->limit(3)
            ->get();

        return view('pages.units.show', [
            'unit' => $unit,
            'sanitizedDescription' => $this->sanitizer->clean($unit->localized('description')),
            'relatedUnits' => $relatedUnits,
        ]);
    }
}
