<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $pages = collect();
        $units = collect();
        $posts = collect();

        if (mb_strlen($query) >= 2) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query);
            $like = '%'.$escaped.'%';

            $pages = Page::query()
                ->published()
                ->where(function ($sub) use ($like): void {
                    $sub->where('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('excerpt_id', 'like', $like)
                        ->orWhere('excerpt_en', 'like', $like);
                })
                ->ordered()
                ->limit(12)
                ->get();

            $units = BusinessUnit::query()
                ->published()
                ->with('category')
                ->where(function ($sub) use ($like): void {
                    $sub->where('name_id', 'like', $like)
                        ->orWhere('name_en', 'like', $like)
                        ->orWhere('summary_id', 'like', $like)
                        ->orWhere('summary_en', 'like', $like);
                })
                ->ordered()
                ->limit(12)
                ->get();

            $posts = Post::query()
                ->published()
                ->with('category')
                ->where(function ($sub) use ($like): void {
                    $sub->where('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('excerpt_id', 'like', $like)
                        ->orWhere('excerpt_en', 'like', $like);
                })
                ->recent()
                ->limit(12)
                ->get();
        }

        return view('pages.search', [
            'query' => $query,
            'pages' => $pages,
            'units' => $units,
            'posts' => $posts,
            'totalFound' => $pages->count() + $units->count() + $posts->count(),
        ]);
    }
}
