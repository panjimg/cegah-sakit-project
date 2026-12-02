<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\HtmlContentSanitizer;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function __construct(private HtmlContentSanitizer $sanitizer)
    {
    }

    public function index(): View
    {
        $articles = Article::query()
            ->where('status', 'published')
            ->latest()
            ->paginate(9);

        return view('public.articles.index', compact('articles'));
    }

    public function show(Article $article): View
    {
        abort_unless($article->status === 'published', 404);
        $article->content = $this->sanitizer->clean($article->content);
        $relatedArticles = Article::query()
            ->where('status', 'published')
            ->whereKeyNot($article->getKey())
            ->latest()
            ->limit(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }
}
