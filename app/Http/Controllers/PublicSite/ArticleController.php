<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Support\Presenter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['q', 'category']);

        $articles = Article::query()->published()
            ->with(['category', 'author'])
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($q) => $q->where('slug', $slug)))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString()
            ->through(fn ($article) => Presenter::article($article));

        return Inertia::render('public/news/index', [
            'articles' => $articles,
            'categories' => Category::query()->where('type', 'article')->orderBy('id')->get()
                ->map(fn ($category) => ['slug' => $category->slug, 'name' => $category->t('name')]),
            'filters' => $filters,
            'meta' => [
                'title' => 'News & Articles',
                'description' => 'Environmental news, project updates, press releases and publications from GREEN BREATH.',
            ],
        ]);
    }

    public function show(Article $article): Response
    {
        abort_unless($article->isPublished(), 404);

        $article->increment('views');
        $article->load(['category', 'author']);

        $related = Article::query()->published()
            ->where('id', '!=', $article->id)
            ->when($article->category_id, fn ($query) => $query->where('category_id', $article->category_id))
            ->latest('published_at')->limit(3)->get()
            ->map(fn ($item) => Presenter::article($item));

        return Inertia::render('public/news/show', [
            'article' => Presenter::article($article),
            'related' => $related,
            'meta' => [
                'title' => $article->t('meta_title') ?: $article->t('title'),
                'description' => $article->t('meta_description') ?: $article->t('excerpt'),
                'image' => Presenter::image($article->image),
                'type' => 'article',
                'published_at' => $article->published_at?->toIso8601String(),
            ],
        ]);
    }
}
