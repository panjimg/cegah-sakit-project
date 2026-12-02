<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuizRequest;
use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Quiz::class, 'quiz');
    }

    public function index(): View
    {
        $quizzes = Quiz::query()
            ->with('category')
            ->withCount('options')
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.quizzes.form', [
            'quiz' => new Quiz(),
            'categories' => $categories,
            'correctOption' => 0,
            'optionValues' => ['', '', '', ''],
        ]);
    }

    public function store(QuizRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $quiz = Quiz::query()->create([
                'category_id' => $data['category_id'],
                'question' => $data['question'],
                'explanation' => $data['explanation'],
                'status' => $data['status'],
            ]);
            $this->saveOptions($quiz, $data['options'], (int) $data['correct_option']);
        });

        return redirect()->route('admin.quizzes.index')->with('status', 'Kuis berhasil dibuat.');
    }

    public function edit(Quiz $quiz): View
    {
        $quiz->load('options');
        $categories = Category::query()->orderBy('name')->get();
        $optionValues = $quiz->options->pluck('option_text')->all();
        $correctOption = $quiz->options->search(fn ($option) => $option->is_correct);

        return view('admin.quizzes.form', compact('quiz', 'categories', 'optionValues', 'correctOption'));
    }

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $quiz) {
            $quiz->update([
                'category_id' => $data['category_id'],
                'question' => $data['question'],
                'explanation' => $data['explanation'],
                'status' => $data['status'],
            ]);
            $this->saveOptions($quiz, $data['options'], (int) $data['correct_option']);
        });

        return redirect()->route('admin.quizzes.index')->with('status', 'Kuis berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()->route('admin.quizzes.index')->with('status', 'Kuis berhasil dihapus.');
    }

    private function saveOptions(Quiz $quiz, array $options, int $correctOption): void
    {
        $quiz->options()->delete();

        foreach ($options as $index => $option) {
            $quiz->options()->create([
                'option_text' => $option['option_text'],
                'is_correct' => (int) $index === $correctOption,
            ]);
        }
    }
}
