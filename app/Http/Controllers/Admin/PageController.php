<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $pages = Page::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('title', "%{$search}%")
                        ->orWhereLike('slug', "%{$search}%")
                        ->orWhereLike('subtitle', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['is_published' => true]),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = ImageStorage::store($request->file('image'), 'pages');
        unset($data['image']);

        Page::create($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', [
            'page' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = ImageStorage::replace($request->file('image'), 'pages', $page->image_path);
        unset($data['image']);

        $page->update($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        ImageStorage::delete($page->image_path);
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil dihapus.');
    }
}
