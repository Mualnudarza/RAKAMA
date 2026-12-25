<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Services\HtmlSanitizerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class PostController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizerService $sanitizer,
    ) {}

    public function index(): View
    {
        return view('pages.blog.index', [
            'activeCategory' => null,
        ]);
    }

    public function category(string $slug): View
    {
        $category = Category::query()
            ->ofType(Category::TYPE_POST)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.blog.index', [
            'activeCategory' => $category,
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with(['category', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $request->attributes->set('viewable', $post);

        $sanitizedBody = $this->sanitizer->clean($post->localized('body'));
        $plainWords = str_word_count(strip_tags($sanitizedBody));
        $readingMinutes = max(1, (int) ceil($plainWords / 200));

        $relatedPosts = Post::query()
            ->published()
            ->with('category')
            ->whereKeyNot($post->getKey())
            ->when(
                $post->category_id !== null,
                fn ($query) => $query->where('category_id', $post->category_id)
            )
            ->recent()
            ->limit(3)
            ->get();

        if ($relatedPosts->isEmpty()) {
            $relatedPosts = Post::query()
                ->published()
                ->with('category')
                ->whereKeyNot($post->getKey())
                ->recent()
                ->limit(3)
                ->get();
        }

        return view('pages.blog.show', [
            'post' => $post,
            'sanitizedBody' => $sanitizedBody,
            'readingMinutes' => $readingMinutes,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
