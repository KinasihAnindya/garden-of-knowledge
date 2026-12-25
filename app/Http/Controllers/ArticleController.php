<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $selectedTopic = trim((string) $request->string('topik'));

        $topics = Article::query()
            ->where('is_published', true)
            ->distinct()
            ->orderBy('topic')
            ->pluck('topic')
            ->push('Ulasan Buku')
            ->unique()
            ->sort()
            ->values();

        $articles = Article::query()
            ->where('is_published', true)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($selectedTopic !== '', function ($query) use ($selectedTopic): void {
                $query->where('topic', $selectedTopic);
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('articles.index', [
            'articles' => $articles,
            'topics' => $topics,
            'search' => $search,
            'selectedTopic' => $selectedTopic,
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->is_published, 404);

        return view('articles.show', [
            'article' => $article,
        ]);
    }
}
