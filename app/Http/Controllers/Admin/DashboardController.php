<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Disease;
use App\Models\Quiz;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $statistics = [
            'diseases' => Disease::query()->count(),
            'categories' => Category::query()->count(),
            'articles' => Article::query()->count(),
            'quizzes' => Quiz::query()->count(),
            'users' => User::query()->count(),
            'visitors_today' => SiteVisit::query()
                ->whereDate('visited_on', today())
                ->distinct()
                ->count('visitor_hash'),
        ];

        $popularDiseases = Disease::query()
            ->with('category')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('statistics', 'popularDiseases'));
    }
}
