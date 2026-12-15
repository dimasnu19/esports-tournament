<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use App\Support\MlbbRoleGuide;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan halaman daftar artikel & pengumuman E-Sports yang dipublikasikan.
     */
    public function index(Request $request)
    {
        $articles = collect();
        $recentArticles = collect();
        $openTournaments = collect();
        $roleGuides = MlbbRoleGuide::search($request->input('search'));

        if ($this->hasModelTable(\App\Models\Article::class, 'articles')) {
            $query = \App\Models\Article::with('author')
                ->where('is_published', true);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            }

            $articles = $query->orderByDesc('published_at')
                ->latest()
                ->paginate(6)
                ->withQueryString();

            $recentArticles = \App\Models\Article::with('author')
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->latest()
                ->take(3)
                ->get();
        }

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $openTournaments = \App\Models\Tournament::with('game')
                ->whereIn('status', ['open', 'ongoing'])
                ->orderBy('start_date')
                ->take(4)
                ->get();
        }

        return view('landing.articles', compact('articles', 'recentArticles', 'openTournaments', 'roleGuides'));
    }

    /**
     * Menampilkan halaman detail artikel berdasarkan slug atau ID.
     */
    public function show($slug)
    {
        $article = null;
        $relatedArticles = collect();
        $recentArticles = collect();
        $openTournaments = collect();
        $roleGuide = MlbbRoleGuide::findBySlug((string) $slug);
        $allRoleGuides = MlbbRoleGuide::all();

        if ($this->hasModelTable(\App\Models\Article::class, 'articles')) {
            $query = \App\Models\Article::with('author')
                ->where('is_published', true)
                ->where(function ($q) use ($slug) {
                    $q->where('slug', $slug)->orWhere('id', $slug);
                });

            $article = ($slug === 'detail' || $roleGuide !== null) ? $query->first() : $query->firstOrFail();

            if (!$roleGuide && $article && !empty($article->meta_key) && ($article->category ?? null) === 'role') {
                $roleGuide = collect($allRoleGuides)->firstWhere('key', $article->meta_key);
                if ($roleGuide) {
                    $roleGuide['title'] = $article->title;
                    $roleGuide['subtitle'] = $article->cta_text ?: $roleGuide['subtitle'];
                    $roleGuide['short_badge'] = $article->badge_label ?: $roleGuide['short_badge'];
                }
            }

            if ($article) {
                $relatedArticles = \App\Models\Article::with('author')
                    ->where('is_published', true)
                    ->where('id', '!=', $article->id)
                    ->orderByDesc('published_at')
                    ->latest()
                    ->take(2)
                    ->get();
            }

            $recentArticles = \App\Models\Article::with('author')
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->latest()
                ->take(3)
                ->get();
        } elseif ($slug !== 'detail' && $roleGuide === null) {
            abort(404);
        }

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $openTournaments = \App\Models\Tournament::with('game')
                ->whereIn('status', ['open', 'ongoing'])
                ->orderBy('start_date')
                ->take(4)
                ->get();
        }

        return view('landing.article-detail', compact(
            'article',
            'relatedArticles',
            'recentArticles',
            'openTournaments',
            'roleGuide',
            'allRoleGuides'
        ));
    }
}
