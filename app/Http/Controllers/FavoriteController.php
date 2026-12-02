<?php

namespace App\Http\Controllers;

use App\Models\Disease;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $diseases = $request->user()
            ->favorites()
            ->with('category')
            ->where('status', 'published')
            ->orderBy('name')
            ->paginate(12);

        return view('public.favorites.index', compact('diseases'));
    }

    public function toggle(Request $request, Disease $disease): RedirectResponse
    {
        abort_unless($disease->status === 'published', 404);

        $request->user()->favorites()->toggle($disease->id);

        return back()->with('status', 'Favorit berhasil diperbarui.');
    }
}
