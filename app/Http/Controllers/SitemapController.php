<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Disease;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $diseases = Disease::query()->where('status', 'published')->get(['slug', 'updated_at']);
        $articles = Article::query()->where('status', 'published')->get(['slug', 'updated_at']);

        return response()
            ->view('public.sitemap', compact('diseases', 'articles'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
