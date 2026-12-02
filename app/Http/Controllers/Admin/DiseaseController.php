<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DiseaseRequest;
use App\Models\Category;
use App\Models\Disease;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DiseaseController extends Controller
{
    public function __construct(private ImageUploadService $images)
    {
        $this->authorizeResource(Disease::class, 'disease');
    }

    public function index(): View
    {
        $diseases = Disease::query()
            ->with('category')
            ->withCount('preventionSteps')
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('admin.diseases.index', compact('diseases'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.diseases.form', ['disease' => new Disease(), 'categories' => $categories]);
    }

    public function store(DiseaseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image'] = $this->images->store($image, 'diseases');
        }

        Disease::query()->create($data);

        return redirect()->route('admin.diseases.index')->with('status', 'Informasi penyakit berhasil dibuat.');
    }

    public function edit(Disease $disease): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.diseases.form', compact('disease', 'categories'));
    }

    public function update(DiseaseRequest $request, Disease $disease): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $oldImage = $disease->image;

        if ($image) {
            $data['image'] = $this->images->store($image, 'diseases');
        }

        $disease->update($data);

        if ($image) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.diseases.index')->with('status', 'Informasi penyakit berhasil diperbarui.');
    }

    public function destroy(Disease $disease): RedirectResponse
    {
        $image = $disease->image;
        $disease->delete();
        $this->images->delete($image);

        return redirect()->route('admin.diseases.index')->with('status', 'Informasi penyakit berhasil dihapus.');
    }
}
