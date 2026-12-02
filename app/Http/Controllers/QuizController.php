<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuizAnswerRequest;
use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class QuizController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['quizzes' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('name')
            ->get();

        return view('public.quizzes.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        $quizzes = Quiz::query()
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->has('options', '>=', 2)
            ->whereHas('options', fn ($query) => $query->where('is_correct', true))
            ->with('options')
            ->inRandomOrder()
            ->limit(5)
            ->get();

        session()->put('quiz.question_ids.'.$category->id, $quizzes->modelKeys());

        return view('public.quizzes.show', compact('category', 'quizzes'));
    }

    public function submit(QuizAnswerRequest $request, Category $category): View|RedirectResponse
    {
        $questionIds = session()->get('quiz.question_ids.'.$category->id, []);

        if (count($questionIds) < 1) {
            return redirect()
                ->route('quizzes.show', $category)
                ->with('status', 'Kuis dimuat ulang. Silakan jawab soal yang tampil.');
        }

        $answers = $request->validated('answers');
        $submittedIds = array_map('intval', array_keys($answers));
        $expectedIds = array_map('intval', $questionIds);
        sort($submittedIds);
        sort($expectedIds);

        if ($submittedIds !== $expectedIds) {
            throw ValidationException::withMessages([
                'answers' => 'Pastikan semua soal yang tampil sudah dijawab.',
            ]);
        }

        $quizzes = Quiz::query()
            ->whereIn('id', $questionIds)
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->with('options')
            ->get()
            ->keyBy('id');

        if ($quizzes->count() !== count($questionIds)) {
            throw ValidationException::withMessages([
                'answers' => 'Soal kuis berubah. Silakan mulai kembali.',
            ]);
        }

        $results = [];
        $score = 0;

        foreach ($questionIds as $questionId) {
            $quiz = $quizzes->get($questionId);
            $selectedOption = $quiz->options->firstWhere('id', (int) $answers[$questionId]);

            if (! $selectedOption) {
                throw ValidationException::withMessages([
                    'answers' => 'Pilihan jawaban tidak sesuai dengan soal.',
                ]);
            }

            $correctOption = $quiz->options->firstWhere('is_correct', true);
            $isCorrect = $selectedOption->is_correct;
            $score += (int) $isCorrect;

            $results[] = [
                'quiz' => $quiz,
                'selected_option' => $selectedOption,
                'correct_option' => $correctOption,
                'is_correct' => $isCorrect,
            ];
        }

        session()->forget('quiz.question_ids.'.$category->id);

        return view('public.quizzes.result', [
            'category' => $category,
            'results' => $results,
            'score' => $score,
            'total' => count($results),
        ]);
    }
}
