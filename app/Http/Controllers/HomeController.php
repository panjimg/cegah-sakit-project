<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Disease;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->withCount(['diseases' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('name')
            ->get();

        $popularDiseases = Disease::query()
            ->with('category')
            ->where('status', 'published')
            ->orderByDesc('views')
            ->limit(6)
            ->get();

        $latestArticles = Article::query()
            ->where('status', 'published')
            ->latest()
            ->limit(3)
            ->get();

        return view('public.home', compact('categories', 'popularDiseases', 'latestArticles'));
    }
}
