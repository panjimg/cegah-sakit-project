<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Services\ImageUploadService;
use App\Services\HtmlContentSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ArticleController extends Controller
{
    public function __construct(
        private ImageUploadService $images,
        private HtmlContentSanitizer $sanitizer
    ) {
        $this->authorizeResource(Article::class, 'article');
    }

    public function index(): View
    {
        $articles = Article::query()->latest('updated_at')->paginate(15);

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article()]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image'] = $this->images->store($image, 'articles');
        }

        Article::query()->create($data);

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article): View
    {
        $article->content = $this->sanitizer->clean($article->content);

        return view('admin.articles.form', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $oldImage = $article->image;

        if ($image) {
            $data['image'] = $this->images->store($image, 'articles');
        }

        $article->update($data);

        if ($image) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $image = $article->image;
        $article->delete();
        $this->images->delete($image);

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil dihapus.');
    }
}
