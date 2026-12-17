<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_post_with_image_and_it_appears_on_public_page(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Berita Baru Kampus',
            'slug' => 'berita-baru-kampus',
            'category' => 'Akademik',
            'type' => 'berita',
            'excerpt' => 'Ringkasan berita baru.',
            'body' => "Paragraf pertama berita.\n\nParagraf kedua berita.",
            'status' => 'terbit',
            'published_at' => now()->format('Y-m-d\TH:i'),
            'image' => UploadedFile::fake()->image('berita.jpg'),
        ]);

        $response->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'berita-baru-kampus')->firstOrFail();

        $this->assertSame($admin->id, $post->author_id);
        $this->assertNotNull($post->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($post->image_path);

        $this->get(route('news.show', $post->slug))
            ->assertOk()
            ->assertSee('Berita Baru Kampus');
    }

    public function test_editor_can_create_post(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->post(route('admin.posts.store'), [
            'title' => 'Pengumuman Editor',
            'category' => 'Kemahasiswaan',
            'type' => 'pengumuman',
            'body' => 'Isi pengumuman dari editor.',
            'status' => 'draf',
        ]);

        $response->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Pengumuman Editor',
            'slug' => 'pengumuman-editor',
            'author_id' => $editor->id,
            'status' => 'draf',
        ]);
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        Post::factory()->create(['slug' => 'slug-sama']);

        $response = $this->actingAs($admin)
            ->from(route('admin.posts.create'))
            ->post(route('admin.posts.store'), [
                'title' => 'Berita Lain',
                'slug' => 'slug-sama',
                'category' => 'Akademik',
                'type' => 'berita',
                'body' => 'Isi berita lain.',
                'status' => 'draf',
            ]);

        $response->assertRedirect(route('admin.posts.create'));
        $response->assertSessionHasErrors('slug');
        $this->assertSame(1, Post::query()->where('slug', 'slug-sama')->count());
    }

    public function test_duplicate_slug_with_different_case_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        Post::factory()->create(['slug' => 'slug-sama']);

        $response = $this->actingAs($admin)
            ->from(route('admin.posts.create'))
            ->post(route('admin.posts.store'), [
                'title' => 'Berita Kapital',
                'slug' => 'SLUG-SAMA',
                'category' => 'Akademik',
                'type' => 'berita',
                'body' => 'Isi berita kapital.',
                'status' => 'draf',
            ]);

        $response->assertRedirect(route('admin.posts.create'));
        $response->assertSessionHasErrors('slug');
        $this->assertSame(1, Post::query()->where('slug', 'slug-sama')->count());
    }

    public function test_post_index_search_and_pagination_work(): void
    {
        $admin = User::factory()->admin()->create();

        for ($index = 1; $index <= 11; $index++) {
            Post::factory()->create([
                'title' => 'Berita Umum '.$index,
                'slug' => 'berita-umum-'.$index,
                'category' => 'Akademik',
                'status' => 'draf',
                'published_at' => null,
            ]);
        }

        Post::factory()->create([
            'title' => 'Informasi Beasiswa Prestasi',
            'slug' => 'informasi-beasiswa-prestasi',
            'category' => 'Beasiswa',
            'status' => 'draf',
            'published_at' => null,
        ]);

        $firstPage = $this->actingAs($admin)->get(route('admin.posts.index'));
        $firstPage->assertOk();
        $this->assertCount(10, $firstPage->viewData('posts'));

        $secondPage = $this->actingAs($admin)->get(route('admin.posts.index', ['page' => 2]));
        $this->assertCount(2, $secondPage->viewData('posts'));

        $search = $this->actingAs($admin)->get(route('admin.posts.index', ['q' => 'Beasiswa']));
        $search->assertOk();
        $search->assertSee('Informasi Beasiswa Prestasi');
        $search->assertDontSee('Berita Umum');
    }

    public function test_admin_can_update_and_delete_post(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create([
            'title' => 'Judul Lama',
            'slug' => 'judul-lama',
            'status' => 'draf',
            'published_at' => null,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.posts.update', $post), [
                'title' => 'Judul Baru',
                'slug' => 'judul-lama',
                'category' => 'Prestasi',
                'type' => 'berita',
                'body' => 'Isi yang sudah diperbarui.',
                'status' => 'draf',
            ])
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Judul Baru',
            'category' => 'Prestasi',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_create_achievement(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.achievements.store'), [
                'student_name' => 'Nama Mahasiswa',
                'competition_name' => 'Kompetisi Nasional',
                'level' => 'Nasional',
                'award' => 'Juara 1',
                'year' => 2026,
            ])
            ->assertRedirect(route('admin.achievements.index'));

        $this->assertDatabaseHas('achievements', [
            'student_name' => 'Nama Mahasiswa',
            'competition_name' => 'Kompetisi Nasional',
            'award' => 'Juara 1',
        ]);
    }

    public function test_admin_can_manage_users_but_not_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Baru',
                'email' => 'editor.baru@example.com',
                'role' => 'editor',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $editor = User::query()->where('email', 'editor.baru@example.com')->firstOrFail();

        $this->assertTrue($editor->isEditor());

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_user_emails_are_normalized_to_lowercase(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Kapital',
                'email' => 'Editor.Kapital@Example.COM',
                'role' => 'editor',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'editor.kapital@example.com',
        ]);
    }

    public function test_admin_cannot_demote_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'editor',
            ])
            ->assertSessionHasErrors('role');

        $this->assertTrue($admin->fresh()->isAdmin());
    }
}
