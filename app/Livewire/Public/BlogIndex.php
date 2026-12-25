<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

final class BlogIndex extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'kategori', except: '')]
    public string $categorySlug = '';

    public bool $lockedCategory = false;

    public function mount(?string $initialCategorySlug = null): void
    {
        if ($initialCategorySlug !== null && $initialCategorySlug !== '') {
            $this->categorySlug = $initialCategorySlug;
            $this->lockedCategory = true;
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setCategory(string $slug): void
    {
        $this->categorySlug = $slug;
        $this->lockedCategory = false;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->categorySlug = '';
        $this->lockedCategory = false;
        $this->resetPage();
    }

    public function render(): View
    {
        $categories = Category::query()
            ->ofType(Category::TYPE_POST)
            ->ordered()
            ->get();

        $trimmed = trim($this->search);

        $posts = Post::query()
            ->published()
            ->with('category')
            ->when(
                $this->categorySlug !== '',
                fn ($query) => $query->ofCategory($this->categorySlug)
            )
            ->when($trimmed !== '', function ($query) use ($trimmed): void {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $trimmed);
                $like = '%'.$escaped.'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->where('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('excerpt_id', 'like', $like)
                        ->orWhere('excerpt_en', 'like', $like);
                });
            })
            ->recent()
            ->paginate(9);

        return view('livewire.public.blog-index', [
            'posts' => $posts,
            'categories' => $categories,
        ]);
    }
}
