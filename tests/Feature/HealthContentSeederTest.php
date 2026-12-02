<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Disease;
use App\Models\PreventionStep;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HealthContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_loads_complete_health_content_and_secure_admin_account(): void
    {
        config(['app.admin_default_password' => 'TestAdminPassword123!']);

        $this->seed();
        $this->seed();

        $this->assertSame(13, Category::query()->count());
        $this->assertSame(60, Disease::query()->count());
        $this->assertSame(11, Article::query()->where('status', 'published')->count());
        $this->assertSame(60, Disease::query()->where('status', 'published')->count());
        $this->assertSame(300, PreventionStep::query()->count());

        foreach (Article::query()->where('status', 'published')->get() as $article) {
            $this->assertStringContainsString('<h3>Sumber &amp; Referensi Medis</h3>', $article->content);
            $this->assertStringContainsString('<ul>', $article->content);
            $this->assertStringContainsString('<li><a href="https://', $article->content);
        }

        foreach (Disease::query()->withCount('preventionSteps')->get() as $disease) {
            $this->assertGreaterThanOrEqual(5, $disease->prevention_steps_count, $disease->name);
            $this->assertCount(2, $disease->references);
        }

        foreach (Category::query()->withCount('quizzes')->get() as $category) {
            $this->assertGreaterThanOrEqual(5, $category->quizzes_count, $category->name);
            $this->assertSame(
                5,
                Quiz::query()->where('category_id', $category->id)->where('status', 'published')->count(),
                $category->name
            );
        }

        foreach (Quiz::query()->withCount('options')->with('options')->get() as $quiz) {
            $this->assertSame(4, $quiz->options_count, $quiz->question);
            $this->assertSame(1, $quiz->options->where('is_correct', true)->count(), $quiz->question);
        }

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('TestAdminPassword123!', $admin->password));
    }

    public function test_admin_seeder_requires_a_configured_strong_password(): void
    {
        config(['app.admin_default_password' => null]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Atur ADMIN_DEFAULT_PASSWORD');

        $this->seed(\Database\Seeders\AdminUserSeeder::class);
    }
}
