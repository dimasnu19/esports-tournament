<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');

        $articles = Article::with('author')
            ->when($category && in_array($category, ['news', 'role', 'sponsor'], true), fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'category'));
    }

    public function show(Article $article): View
    {
        $article->load('author');

        return view('admin.articles.show', compact('article'));
    }

    public function create(): View
    {
        return view('admin.articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'in:news,role,sponsor'],
            'badge_label' => ['nullable', 'string', 'max:120'],
            'cta_text' => ['nullable', 'string', 'max:180'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'meta_key' => ['nullable', 'string', 'max:60'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = $this->generateUniqueSlug($validated['title']);
        $isPublished = $request->boolean('is_published');

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('articles', 'public');
        }

        Article::create([
            'author_id' => auth()->id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'] ?? 'news',
            'badge_label' => $validated['badge_label'] ?? null,
            'cta_text' => $validated['cta_text'] ?? null,
            'external_url' => $validated['external_url'] ?? null,
            'meta_key' => $validated['meta_key'] ?? null,
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'in:news,role,sponsor'],
            'badge_label' => ['nullable', 'string', 'max:120'],
            'cta_text' => ['nullable', 'string', 'max:180'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'meta_key' => ['nullable', 'string', 'max:60'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $isPublished = $request->boolean('is_published');

        if ($article->title !== $validated['title']) {
            $article->slug = $this->generateUniqueSlug($validated['title'], $article->id);
        }

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $article->thumbnail = $request->file('thumbnail')->store('articles', 'public');
        }

        if (auth()->id()) {
            $article->author_id = auth()->id();
        }
        $article->title = $validated['title'];
        $article->category = $validated['category'] ?? ($article->category ?? 'news');
        $article->badge_label = $validated['badge_label'] ?? null;
        $article->cta_text = $validated['cta_text'] ?? null;
        $article->external_url = $validated['external_url'] ?? null;
        if (array_key_exists('meta_key', $validated)) {
            $article->meta_key = $validated['meta_key'];
        }
        $article->content = $validated['content'];
        $article->is_published = $isPublished;
        if ($isPublished) {
            $article->published_at = now();
        }
        $article->save();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
