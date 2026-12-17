<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\AchievementSeeder;
use Database\Seeders\FacilitySeeder;
use Database\Seeders\HeroSlideSeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\PostSeeder;
use Database\Seeders\SiteLinkSeeder;
use Database\Seeders\StudyProgramSeeder;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.local',
        ]);

        config(['portal.admin.email' => $admin->email]);

        $this->seed([
            PageSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            HeroSlideSeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            PostSeeder::class,
            AchievementSeeder::class,
        ]);

        Post::query()->update(['published_at' => now()->subMinute()]);
    }

    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Politeknik Negeri Banjarmasin');
        $response->assertSee('Prestasi Mahasiswa');
        $response->assertSee('Tim Robotik Poliban Raih Juara 1');
    }

    public function test_public_pages_render_successfully(): void
    {
        foreach (['profile', 'study-programs', 'facilities', 'news.index'] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_news_detail_page_renders_successfully(): void
    {
        $response = $this->get(route('news.show', 'tim-robotik-poliban-raih-juara-1-kontes-robot-indonesia'));

        $response->assertOk();
        $response->assertSee('Tim Robotik Poliban Raih Juara 1 Kontes Robot Indonesia Regional Kalimantan');
        $response->assertSee('Berita Lainnya');
    }

    public function test_news_search_filters_posts(): void
    {
        $response = $this->get(route('news.index', ['q' => 'Robotik']));

        $response->assertOk();
        $response->assertSee('Tim Robotik Poliban Raih Juara 1');
        $response->assertDontSee('Peresmian Gedung Laboratorium Terpadu Energi Terbarukan');
    }

    public function test_news_search_empty_state_is_shown(): void
    {
        $response = $this->get(route('news.index', ['q' => 'kata-kunci-tidak-ada']));

        $response->assertOk();
        $response->assertSee('Berita tidak ditemukan');
    }

    public function test_unknown_news_slug_returns_not_found(): void
    {
        $this->get(route('news.show', 'slug-yang-tidak-ada'))->assertNotFound();
    }

    public function test_draft_posts_are_not_visible_on_public_pages(): void
    {
        $post = Post::query()->firstOrFail();
        $post->update(['status' => 'draf']);

        $this->get(route('news.show', $post->slug))->assertNotFound();
        $this->get(route('news.index'))->assertDontSee($post->title);
    }
}
