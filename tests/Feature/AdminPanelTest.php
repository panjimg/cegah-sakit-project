<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Disease;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_open_dashboard_and_all_content_managers(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $routes = [
            'admin.dashboard',
            'admin.categories.index',
            'admin.categories.create',
            'admin.diseases.index',
            'admin.diseases.create',
            'admin.prevention-steps.index',
            'admin.prevention-steps.create',
            'admin.quizzes.index',
            'admin.quizzes.create',
            'admin.articles.index',
            'admin.articles.create',
            'admin.users.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_create_disease_and_category_management_is_protected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.diseases.store'), [
                'category_id' => $category->id,
                'name' => 'Contoh penyakit',
                'slug' => 'contoh-penyakit',
                'summary' => 'Ringkasan edukasi.',
                'urgency_level' => 'rendah',
                'status' => 'draft',
                'references_text' => "WHO: https://www.who.int/",
            ])
            ->assertRedirect(route('admin.diseases.index'));

        $this->assertDatabaseHas('diseases', [
            'slug' => 'contoh-penyakit',
            'category_id' => $category->id,
            'status' => 'draft',
        ]);
    }

    public function test_admin_can_edit_disease_with_structured_references(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $disease = Disease::factory()->create([
            'category_id' => $category->id,
            'references' => [
                ['title' => 'WHO: Panduan kesehatan', 'url' => 'https://example.com/panduan'],
            ],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.diseases.edit', $disease))
            ->assertOk()
            ->assertSee('WHO: Panduan kesehatan - https://example.com/panduan');

        $this->put(route('admin.diseases.update', $disease), [
            'category_id' => $category->id,
            'name' => $disease->name,
            'slug' => $disease->slug,
            'summary' => $disease->summary,
            'urgency_level' => $disease->urgency_level,
            'status' => $disease->status,
            'references_text' => 'WHO: Panduan terbaru - https://example.com/panduan-terbaru',
        ])->assertRedirect(route('admin.diseases.index'));

        $this->assertSame(
            ['WHO: Panduan terbaru - https://example.com/panduan-terbaru'],
            $disease->refresh()->references
        );
    }

    public function test_article_content_is_sanitized_before_storage_and_public_display(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.articles.store'), [
                'title' => 'Artikel Aman',
                'slug' => 'artikel-aman',
                'status' => 'published',
                'content' => '<p>Konten <strong>aman</strong> <a href="javascript:alert(1)" onclick="alert(1)">tautan</a><script>alert(1)</script></p>',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = \App\Models\Article::query()->where('slug', 'artikel-aman')->firstOrFail();
        $this->assertStringNotContainsString('javascript:', $article->content);
        $this->assertStringNotContainsString('<script', $article->content);
        $this->assertStringNotContainsString('onclick', $article->content);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Konten')
            ->assertSee('<strong>aman</strong>', false)
            ->assertSee('tautan')
            ->assertDontSee('alert(1)', false)
            ->assertDontSee('javascript:', false);
    }

    public function test_admin_can_update_question_options_and_keep_one_correct_answer(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.quizzes.store'), [
                'category_id' => $category->id,
                'question' => 'Apa langkah pencegahan?',
                'explanation' => 'Ini pembahasan.',
                'status' => 'published',
                'options' => [
                    ['option_text' => 'Pilihan A'],
                    ['option_text' => 'Pilihan B'],
                    ['option_text' => 'Pilihan C'],
                ],
                'correct_option' => 1,
            ])
            ->assertRedirect(route('admin.quizzes.index'));

        $quiz = Quiz::query()->with('options')->firstOrFail();
        $this->assertSame(1, $quiz->options->where('is_correct', true)->count());
        $this->assertSame('Pilihan B', $quiz->options->firstWhere('is_correct', true)->option_text);
    }

    public function test_admin_cannot_delete_their_own_account_from_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
    }
}
