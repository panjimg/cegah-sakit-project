<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Disease;
use App\Models\PreventionStep;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\SiteVisit;
use App\Models\User;
use Database\Seeders\ArticleSeeder;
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

    public function test_article_pages_show_featured_content_reading_time_and_medical_references(): void
    {
        $this->seed(ArticleSeeder::class);
        $article = Article::query()->where('status', 'published')->firstOrFail();

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Artikel sorotan')
            ->assertSee('Ruang baca CegahSakit')
            ->assertSee('Fokus pada pencegahan praktis')
            ->assertSee('menit baca')
            ->assertSee('Terverifikasi Referensi Medis');

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Salin tautan')
            ->assertSee('Sumber &amp; Referensi Medis', false)
            ->assertSee('https://www.who.int/news-room/fact-sheets/detail')
            ->assertSee('Baca juga');
    }

    public function test_article_excerpts_separate_text_between_html_elements(): void
    {
        Article::query()->create([
            'title' => 'Artikel sorotan',
            'slug' => 'artikel-sorotan',
            'content' => '<p>Lingkungan.</p><h3>Tiga langkah utama</h3><ul><li>Menguras wadah</li></ul>',
            'status' => 'published',
        ]);
        Article::query()->create([
            'title' => 'Artikel lainnya',
            'slug' => 'artikel-lainnya',
            'content' => '<p>Pencegahan.</p><p>Cuci tangan sebelum makan.</p>',
            'status' => 'published',
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Lingkungan. Tiga langkah utama Menguras wadah')
            ->assertSee('Pencegahan. Cuci tangan sebelum makan.');
    }

    public function test_quiz_index_shows_question_count_and_empty_favorites_has_catalog_links(): void
    {
        $category = Category::factory()->create(['name' => 'Kesehatan contoh']);
        Quiz::factory()->create(['category_id' => $category->id, 'status' => 'published']);

        $this->get(route('quizzes.index'))
            ->assertOk()
            ->assertSee('1 pertanyaan tersedia')
            ->assertSee('Sekitar 1 menit')
            ->assertSee('Mulai kuis');

        $this->actingAs(User::factory()->create())
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('Belum ada panduan tersimpan')
            ->assertSee('Jelajahi katalog penyakit')
            ->assertSee('Baca artikel');
    }

    public function test_static_tools_and_sitemap_are_available(): void
    {
        $this->get(route('tools.bmi'))->assertOk()->assertSee('Kalkulator BMI');
        $this->get(route('tools.immunization'))->assertOk()->assertSee('Jadwal imunisasi anak');
        $this->get(route('pages.about'))->assertOk()->assertSee('Edukasi kesehatan yang lebih mudah dipahami');
        $this->get(route('pages.contact'))->assertOk()->assertSee('Hubungi pengelola');
        $this->get(route('pages.disclaimer'))->assertOk()->assertSee('Peringatan medis');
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
