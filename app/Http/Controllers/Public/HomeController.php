<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Models\HeroSlide;
use App\Models\Metric;
use App\Models\Partner;
use App\Models\Post;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function index(): View
    {
        $heroSlides = HeroSlide::query()
            ->active()
            ->ordered()
            ->get();

        $latestPosts = Post::query()
            ->published()
            ->with('category')
            ->recent()
            ->limit(10)
            ->get();

        $metrics = Metric::query()
            ->active()
            ->ordered()
            ->limit(4)
            ->get();

        $featuredUnits = BusinessUnit::query()
            ->published()
            ->featured()
            ->with('category')
            ->ordered()
            ->limit(6)
            ->get();

        $partners = Partner::query()
            ->active()
            ->ordered()
            ->get();

        return view('pages.home', [
            'heroSlides' => $heroSlides,
            'latestPosts' => $latestPosts,
            'metrics' => $metrics,
            'featuredUnits' => $featuredUnits,
            'partners' => $partners,
        ]);
    }
}
