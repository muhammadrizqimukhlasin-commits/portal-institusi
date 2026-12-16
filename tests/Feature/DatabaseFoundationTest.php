<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_create_users_with_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('editor', $editor->role);
    }

    public function test_post_belongs_to_author_and_author_has_many_posts(): void
    {
        $author = User::factory()->admin()->create();
        $post = Post::factory()->for($author, 'author')->create();

        $this->assertTrue($post->author->is($author));
        $this->assertTrue($author->posts->contains($post));
    }

    public function test_achievement_belongs_to_study_program_and_program_has_many_achievements(): void
    {
        $program = StudyProgram::factory()->create();
        $achievement = Achievement::factory()->for($program, 'studyProgram')->create();

        $this->assertTrue($achievement->studyProgram->is($program));
        $this->assertTrue($program->achievements->contains($achievement));
    }

    public function test_post_slug_must_be_unique(): void
    {
        Post::factory()->create(['slug' => 'slug-duplikat']);

        $this->expectException(QueryException::class);

        Post::factory()->create(['slug' => 'slug-duplikat']);
    }
}
