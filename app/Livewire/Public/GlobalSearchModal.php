<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Models\BusinessUnit;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

final class GlobalSearchModal extends Component
{
    public string $query = '';

    public bool $rateLimited = false;

    public function updatedQuery(): void
    {
        $this->rateLimited = false;
        $trimmed = trim($this->query);

        if (mb_strlen($trimmed) < 2) {
            return;
        }

        $key = 'global-search:'.(request()->ip() ?? 'unknown');
        if (RateLimiter::tooManyAttempts($key, 60)) {
            $this->rateLimited = true;

            return;
        }

        RateLimiter::hit($key, 60);
    }

    public function clear(): void
    {
        $this->query = '';
        $this->rateLimited = false;
    }

    public function render(): View
    {
        $trimmed = trim($this->query);
        $pages = collect();
        $units = collect();
        $posts = collect();

        if (! $this->rateLimited && mb_strlen($trimmed) >= 2) {
            $like = '%'.$trimmed.'%';

            $pages = Page::query()
                ->published()
                ->where(function ($sub) use ($like): void {
                    $sub->where('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('excerpt_id', 'like', $like)
                        ->orWhere('excerpt_en', 'like', $like);
                })
                ->ordered()
                ->limit(4)
                ->get(['id', 'slug', 'title_id', 'title_en', 'excerpt_id', 'excerpt_en']);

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
                ->limit(4)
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
                ->limit(4)
                ->get();
        }

        return view('livewire.public.global-search-modal', [
            'trimmed' => $trimmed,
            'pages' => $pages,
            'units' => $units,
            'posts' => $posts,
            'hasResults' => $pages->isNotEmpty() || $units->isNotEmpty() || $posts->isNotEmpty(),
        ]);
    }
}
