<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'heroSlides' => $this->heroSlides(),
            'leader' => $this->leader(),
            'latestNews' => $this->postList('berita', 2),
            'announcements' => $this->postList('pengumuman', 4),
            'studyPrograms' => $this->studyProgramList(),
            'facilities' => $this->facilityList(),
            'achievements' => $this->achievements(),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile(): View
    {
        $vision = Page::query()->published()->where('slug', 'visi')->value('body');
        $missions = Page::query()->published()->where('slug', 'misi')->value('body');

        return view('pages.profile', [
            'leader' => $this->leader(),
            'vision' => $vision ?: 'Menjadi perguruan tinggi vokasi unggul, adaptif, dan berdaya saing global.',
            'missions' => $missions
                ? array_values(array_filter(array_map('trim', preg_split('/\R+/', $missions))))
                : [],
        ]);
    }

    public function studyPrograms(): View
    {
        return view('pages.study-programs', [
            'studyPrograms' => $this->studyProgramList(),
        ]);
    }

    public function facilities(): View
    {
        return view('pages.facilities', [
            'facilities' => $this->facilityList(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->published()
            ->when($query !== '', function ($builder) use ($query): void {
                $builder->where(function ($builder) use ($query): void {
                    $builder->whereLike('title', "%{$query}%")
                        ->orWhereLike('category', "%{$query}%")
                        ->orWhereLike('excerpt', "%{$query}%");
                });
            })
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Post $post): array => $this->formatPost($post));

        return view('pages.news.index', [
            'posts' => $posts,
            'query' => $query,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->with('author')
            ->whereKeyNot($post->getKey())
            ->where('category', $post->category)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $fallback = Post::query()
                ->published()
                ->with('author')
                ->whereKeyNot($post->getKey())
                ->whereNotIn('id', $related->modelKeys())
                ->orderByDesc('published_at')
                ->take(4 - $related->count())
                ->get();

            $related = $related->concat($fallback);
        }

        return view('pages.news.show', [
            'post' => $this->formatPost($post),
            'relatedPosts' => $related
                ->map(fn (Post $relatedPost): array => $this->formatPost($relatedPost))
                ->all(),
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function postList(string $type, int $limit): array
    {
        return Post::query()
            ->published()
            ->with('author')
            ->where('type', $type)
            ->orderByDesc('published_at')
            ->take($limit)
            ->get()
            ->map(fn (Post $post): array => $this->formatPost($post))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPost(Post $post): array
    {
        return [
            'slug' => $post->slug,
            'title' => $post->title,
            'category' => $post->category,
            'type' => $post->type,
            'badge_variant' => $post->badge_variant,
            'date' => $post->published_at?->toDateString(),
            'date_formatted' => $post->date_formatted,
            'date_short' => $post->date_short,
            'author' => $post->author?->name ?? 'Humas Poliban',
            'image' => $post->image_url ?? asset('images/hero_kampus.jpg'),
            'image_alt' => $post->title,
            'excerpt' => $post->excerpt,
            'content' => $this->contentBlocks($post->body),
        ];
    }

    /**
     * @return array<int, array{type: string, text: string}>
     */
    private function contentBlocks(?string $body): array
    {
        $blocks = [];

        foreach (preg_split('/\R{2,}/', trim((string) $body)) ?: [] as $chunk) {
            $text = trim($chunk);

            if ($text === '') {
                continue;
            }

            $isQuote = Str::startsWith($text, ['"', '“', '”', '&ldquo;']);

            $blocks[] = [
                'type' => $isQuote ? 'quote' : 'paragraph',
                'text' => trim($text, " \t\n\r\0\x0B\"“”"),
            ];
        }

        return $blocks;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function heroSlides(): array
    {
        $slides = HeroSlide::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $slides->map(fn (HeroSlide $slide): array => [
            'badge' => $slide->badge,
            'title' => $slide->title,
            'description' => $slide->description,
            'image' => $slide->image_url ?? asset('images/hero_kampus.jpg'),
            'image_alt' => $slide->title,
            'primary_label' => $slide->primary_label,
            'primary_url' => $slide->primary_url,
            'secondary_label' => $slide->secondary_label,
            'secondary_url' => $slide->secondary_url,
        ])->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function leader(): array
    {
        $page = Page::query()
            ->published()
            ->where('slug', 'sambutan-pimpinan')
            ->first();

        return [
            'name' => $page?->person_name ?? 'Direktur Politeknik Negeri Banjarmasin',
            'position' => $page?->person_position ?? 'Direktur Politeknik Negeri Banjarmasin',
            'image' => $page?->image_url ?? asset('images/sambutan_direktur.jpg'),
            'image_alt' => 'Direktur Politeknik Negeri Banjarmasin',
            'label' => 'Sambutan Direktur',
            'title' => $page?->title ?? 'Sambutan Direktur',
            'quote' => $page?->excerpt ?? '',
            'message' => $page?->body ?? '',
            'stats' => [
                ['value' => (string) StudyProgram::query()->active()->count(), 'label' => 'Program Studi'],
                ['value' => (string) Achievement::query()->count(), 'label' => 'Prestasi Mahasiswa'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function studyProgramList(): array
    {
        return StudyProgram::query()
            ->active()
            ->orderBy('name')
            ->get()
            ->map(fn (StudyProgram $program): array => [
                'slug' => $program->slug,
                'name' => $program->name,
                'department' => $program->department,
                'accreditation' => $program->accreditation,
                'badge_variant' => $program->badge_variant,
                'icon' => $program->icon ?? 'school',
                'description' => $program->description,
                'duration' => $program->duration,
                'degree' => $program->degree,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facilityList(): array
    {
        return Facility::query()
            ->active()
            ->orderBy('name')
            ->get()
            ->map(fn (Facility $facility): array => [
                'name' => $facility->name,
                'icon' => $facility->icon ?? 'science',
                'location' => $facility->location,
                'description' => $facility->description,
                'image' => $facility->image_url,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function achievements(): array
    {
        return Achievement::query()
            ->with('studyProgram')
            ->orderByDesc('year')
            ->orderBy('student_name')
            ->get()
            ->map(fn (Achievement $achievement): array => [
                'title' => $achievement->competition_name,
                'rank' => $achievement->award,
                'year' => (string) $achievement->year,
                'student' => $achievement->student_name,
                'program' => $achievement->studyProgram?->name ?? 'Politeknik Negeri Banjarmasin',
                'level' => $achievement->level,
                'badge_variant' => $achievement->badge_variant,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function testimonials(): array
    {
        return Testimonial::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Testimonial $testimonial): array => [
                'quote' => $testimonial->quote,
                'name' => $testimonial->name,
                'role' => $testimonial->role,
            ])
            ->all();
    }
}
