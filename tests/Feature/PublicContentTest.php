<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Disease;
use App\Models\PreventionStep;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_disease_search_filters_by_keyword_category_and_published_status(): void
    {
        $category = Category::factory()->create(['slug' => 'infeksi-virus']);
        $visible = Disease::factory()->create([
            'category_id' => $category->id,
            'name' => 'Demam Contoh',
            'slug' => 'demam-contoh',
            'summary' => 'Informasi edukasi.',
            'status' => 'published',
        ]);
        Disease::factory()->create([
            'category_id' => $category->id,
            'name' => 'Demam Draf',
            'slug' => 'demam-draf',
            'status' => 'draft',
        ]);

        $response = $this->get(route('diseases.index', [
            'q' => 'Demam',
            'category' => $category->slug,
        ]));

        $response->assertOk()
            ->assertSee($visible->name)
            ->assertDontSee('Demam Draf');
    }

    public function test_published_disease_page_increments_views_and_lists_prevention_steps(): void
    {
        $category = Category::factory()->create();
        $disease = Disease::factory()->create([
            'category_id' => $category->id,
            'name' => 'Informasi Publik',
            'slug' => 'informasi-publik',
            'status' => 'published',
            'views' => 0,
        ]);
        PreventionStep::factory()->create([
            'disease_id' => $disease->id,
            'title' => 'Jaga kebersihan',
        ]);

        $this->get(route('diseases.show', $disease))
            ->assertOk()
            ->assertSee('Jaga kebersihan');

        $this->assertSame(1, $disease->fresh()->views);
    }

    public function test_authenticated_user_can_save_a_published_disease(): void
    {
        $category = Category::factory()->create();
        $disease = Disease::factory()->create([
            'category_id' => $category->id,
            'status' => 'published',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('favorites.toggle', $disease))
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'disease_id' => $disease->id,
        ]);
    }

    public function test_quiz_submission_returns_score_and_explanation(): void
    {
        $category = Category::factory()->create(['slug' => 'kuis-sehat']);
        $quiz = Quiz::factory()->create([
            'category_id' => $category->id,
            'question' => 'Contoh pertanyaan?',
            'explanation' => 'Pembahasan contoh.',
            'status' => 'published',
        ]);
        $correctOption = QuizOption::factory()->create([
            'quiz_id' => $quiz->id,
            'option_text' => 'Jawaban benar',
            'is_correct' => true,
        ]);
        QuizOption::factory()->create([
            'quiz_id' => $quiz->id,
            'option_text' => 'Jawaban lain',
            'is_correct' => false,
        ]);

        $this->get(route('quizzes.show', $category))
            ->assertOk()
            ->assertSee($quiz->question);

        $this->post(route('quizzes.submit', $category), [
            'answers' => [$quiz->id => $correctOption->id],
        ])
            ->assertOk()
            ->assertSee('Skor Anda: 1 dari 1')
            ->assertSee('Pembahasan contoh.');
    }

    public function test_static_tools_and_sitemap_are_available(): void
    {
        $this->get(route('tools.bmi'))->assertOk()->assertSee('Kalkulator BMI');
        $this->get(route('tools.immunization'))->assertOk()->assertSee('Jadwal imunisasi anak');
        $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_authentication_page_uses_indonesian_translations(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk')
            ->assertSee('Alamat email')
            ->assertDontSee('Log in');
    }

    public function test_public_page_visits_are_recorded_as_hashed_identifiers(): void
    {
        $this->get(route('home'))->assertOk();

        $this->assertSame(1, SiteVisit::query()->count());
        $this->assertSame(64, strlen(SiteVisit::query()->firstOrFail()->visitor_hash));
    }
}
