<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiseaseSearchRequest;
use App\Models\Category;
use App\Models\Disease;
use Illuminate\Contracts\View\View;

class DiseaseController extends Controller
{
    public function index(DiseaseSearchRequest $request): View
    {
        $filters = $request->validated();

        $diseases = Disease::query()
            ->with('category')
            ->where('status', 'published')
            ->when($filters['q'] ?? null, function ($query, string $search) {
                $query->where(function ($matches) use ($search) {
                    foreach (['name', 'summary', 'causes', 'transmission', 'symptoms', 'risk_groups'] as $column) {
                        $matches->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($filters['category'] ?? null, function ($query, string $slug) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $slug));
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('public.diseases.index', compact('diseases', 'categories', 'filters'));
    }

    public function show(Disease $disease): View
    {
        abort_unless($disease->status === 'published', 404);

        $disease->increment('views');
        $disease->load(['category', 'preventionSteps']);

        $isFavorite = auth()->check()
            && auth()->user()->favorites()->whereKey($disease->id)->exists();

        return view('public.diseases.show', compact('disease', 'isFavorite'));
    }
}
