<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->with('author')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('title', "%{$search}%")
                        ->orWhereLike('slug', "%{$search}%")
                        ->orWhereLike('category', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post([
                'type' => 'berita',
                'status' => 'draf',
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;
        $data['image_path'] = ImageStorage::store($request->file('image'), 'posts');
        unset($data['image']);

        Post::create($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = ImageStorage::replace($request->file('image'), 'posts', $post->image_path);
        unset($data['image']);

        $post->update($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        ImageStorage::delete($post->image_path);
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil dihapus.');
    }
}
