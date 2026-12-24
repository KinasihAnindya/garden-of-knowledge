<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $articles = Article::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('topic', 'like', "%{$search}%");
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.articles.index', [
            'articles' => $articles,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => new Article([
                'topic' => 'Literasi',
                'author_name' => 'Tim Garden of Knowledge',
                'reading_time_minutes' => 4,
                'cover_tone' => 'sage',
                'cover_label' => 'Artikel',
                'is_published' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('articles', 'public');
            $validated['cover_image_url'] = asset('storage/'.$path);
        }

        unset($validated['cover_image'], $validated['remove_cover_image']);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 2;

        while (Article::query()->where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $validated['slug'] = $slug;
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        Article::query()->create($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        if ($request->boolean('remove_cover_image')) {
            $this->deleteOldLocalCover($article->cover_image_url);
            $validated['cover_image_url'] = null;
        } elseif ($request->hasFile('cover_image')) {
            $this->deleteOldLocalCover($article->cover_image_url);
            $path = $request->file('cover_image')->store('articles', 'public');
            $validated['cover_image_url'] = asset('storage/'.$path);
        }

        unset($validated['cover_image'], $validated['remove_cover_image']);

        $validated['is_published'] = $request->boolean('is_published');

        if ($validated['is_published'] && $article->published_at === null) {
            $validated['published_at'] = now();
        }

        $article->update($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteOldLocalCover($article->cover_image_url);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:120'],
            'reading_time_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'cover_tone' => ['required', Rule::in(['sage', 'yellow', 'peach'])],
            'cover_label' => ['nullable', 'string', 'max:100'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'remove_cover_image' => ['nullable', 'boolean'],
        ]);
    }

    private function deleteOldLocalCover(?string $url): void
    {
        if (! $url) {
            return;
        }

        $prefix = '/storage/articles/';
        $urlPath = parse_url($url, PHP_URL_PATH);

        if (! is_string($urlPath) || ! str_starts_with($urlPath, $prefix)) {
            return;
        }

        $filename = basename($urlPath);

        if ($filename !== '' && $filename !== '.' && $filename !== '..') {
            Storage::disk('public')->delete('articles/'.$filename);
        }
    }
}
