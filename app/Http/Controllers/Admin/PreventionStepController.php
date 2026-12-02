<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PreventionStepRequest;
use App\Models\Disease;
use App\Models\PreventionStep;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PreventionStepController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(PreventionStep::class, 'prevention_step');
    }

    public function index(): View
    {
        $steps = PreventionStep::query()
            ->with('disease')
            ->orderBy('disease_id')
            ->orderBy('step_order')
            ->paginate(20);

        return view('admin.prevention-steps.index', compact('steps'));
    }

    public function create(): View
    {
        $diseases = Disease::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.prevention-steps.form', ['step' => new PreventionStep(), 'diseases' => $diseases]);
    }

    public function store(PreventionStepRequest $request): RedirectResponse
    {
        PreventionStep::query()->create($request->validated());

        return redirect()->route('admin.prevention-steps.index')->with('status', 'Langkah pencegahan berhasil dibuat.');
    }

    public function edit(PreventionStep $prevention_step): View
    {
        $diseases = Disease::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.prevention-steps.form', [
            'step' => $prevention_step,
            'diseases' => $diseases,
        ]);
    }

    public function update(PreventionStepRequest $request, PreventionStep $prevention_step): RedirectResponse
    {
        $prevention_step->update($request->validated());

        return redirect()->route('admin.prevention-steps.index')->with('status', 'Langkah pencegahan berhasil diperbarui.');
    }

    public function destroy(PreventionStep $prevention_step): RedirectResponse
    {
        $prevention_step->delete();

        return redirect()->route('admin.prevention-steps.index')->with('status', 'Langkah pencegahan berhasil dihapus.');
    }
}
