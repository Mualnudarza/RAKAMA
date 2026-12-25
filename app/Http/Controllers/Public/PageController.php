<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Models\Executive;
use App\Models\Facility;
use App\Models\GovernanceItem;
use App\Models\Page;
use App\Models\Partner;
use App\Models\ProfileMilestone;
use App\Services\HtmlSanitizerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class PageController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizerService $sanitizer,
    ) {}

    public function show(Request $request, string $slug): View
    {
        $page = Page::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $request->attributes->set('viewable', $page);

        $relatedUnits = collect();
        $specialUnits = collect();
        $executives = collect();
        $milestones = collect();
        $partners = collect();
        $governanceItems = collect();
        $facilities = collect();

        if ($slug === 'profil') {
            $executives = Executive::query()->active()->ordered()->get();
            $milestones = ProfileMilestone::query()->active()->ordered()->get();
        } elseif ($slug === 'tata-kelola') {
            $governanceItems = GovernanceItem::query()->active()->ordered()->get()->groupBy('type');
        } elseif ($slug === 'sumber-daya-sarana-prasarana') {
            $facilities = Facility::query()->active()->ordered()->get();
        } elseif ($slug === 'kemitraan') {
            $partners = Partner::query()->active()->ordered()->get();
        } elseif ($slug === 'unit-usaha-berbadan-hukum') {
            $relatedUnits = BusinessUnit::query()
                ->published()
                ->ofEntityType(BusinessUnit::TYPE_LEGAL_ENTITY)
                ->with('category')
                ->ordered()
                ->get();
        } elseif ($slug === 'unit-usaha-non-badan-hukum') {
            $relatedUnits = BusinessUnit::query()
                ->published()
                ->ofEntityType(BusinessUnit::TYPE_NON_LEGAL_ENTITY)
                ->with('category')
                ->ordered()
                ->get();

            $specialUnits = BusinessUnit::query()
                ->published()
                ->ofEntityType(BusinessUnit::TYPE_SPECIAL_UNIT)
                ->with('category')
                ->ordered()
                ->get();
        }

        $view = match ($page->template) {
            'profile' => 'pages.profile',
            'facilities' => 'pages.facilities',
            'governance' => 'pages.governance',
            'accessibility' => 'pages.accessibility',
            'legal' => 'pages.legal',
            default => match ($slug) {
                'sumber-daya-sarana-prasarana' => 'pages.facilities',
                'tata-kelola' => 'pages.governance',
                'kemitraan' => 'pages.partnership',
                default => 'pages.standard',
            },
        };

        return view($view, [
            'page' => $page,
            'sanitizedBody' => $this->sanitizer->clean($page->localized('body')),
            'relatedUnits' => $relatedUnits,
            'specialUnits' => $specialUnits,
            'executives' => $executives,
            'milestones' => $milestones,
            'partners' => $partners,
            'governanceItems' => $governanceItems,
            'facilities' => $facilities,
        ]);
    }
}
