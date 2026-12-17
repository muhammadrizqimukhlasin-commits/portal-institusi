<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModuleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function adminOnlyRoutes(): array
    {
        return [
            'admin.pages.index',
            'admin.study-programs.index',
            'admin.facilities.index',
            'admin.hero-slides.index',
            'admin.testimonials.index',
            'admin.site-links.index',
            'admin.achievements.index',
            'admin.users.index',
        ];
    }

    public function test_admin_can_access_all_admin_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.posts.index'))->assertOk();

        foreach ($this->adminOnlyRoutes() as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }
    }

    public function test_editor_can_access_post_module(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.create'))->assertOk();
    }

    public function test_editor_receives_forbidden_status_on_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        foreach ($this->adminOnlyRoutes() as $routeName) {
            $this->actingAs($editor)->get(route($routeName))->assertForbidden();
        }
    }

    public function test_admin_can_render_create_forms_for_all_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $routes = [
            'admin.posts.create',
            'admin.pages.create',
            'admin.study-programs.create',
            'admin.facilities.create',
            'admin.hero-slides.create',
            'admin.testimonials.create',
            'admin.site-links.create',
            'admin.achievements.create',
            'admin.users.create',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }
    }

    public function test_admin_can_render_edit_forms_for_all_modules(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $post = Post::factory()->create();
        $page = Page::factory()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $heroSlide = HeroSlide::factory()->create();
        $testimonial = Testimonial::factory()->create();
        $siteLink = SiteLink::factory()->create();
        $achievement = Achievement::factory()->create();

        $routes = [
            route('admin.posts.edit', $post),
            route('admin.pages.edit', $page),
            route('admin.study-programs.edit', $program),
            route('admin.facilities.edit', $facility),
            route('admin.hero-slides.edit', $heroSlide),
            route('admin.testimonials.edit', $testimonial),
            route('admin.site-links.edit', $siteLink),
            route('admin.achievements.edit', $achievement),
            route('admin.users.edit', $editor),
        ];

        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
