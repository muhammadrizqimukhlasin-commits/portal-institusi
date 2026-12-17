<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $heroSlides = HeroSlide::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('title', "%{$search}%")
                        ->orWhereLike('badge', "%{$search}%")
                        ->orWhereLike('description', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'heroSlides' => $heroSlides,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slides.form', [
            'heroSlide' => new HeroSlide(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = ImageStorage::store($request->file('image'), 'hero-slides');
        unset($data['image']);

        HeroSlide::create($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.form', [
            'heroSlide' => $heroSlide,
        ]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = ImageStorage::replace($request->file('image'), 'hero-slides', $heroSlide->image_path);
        unset($data['image']);

        $heroSlide->update($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        ImageStorage::delete($heroSlide->image_path);
        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil dihapus.');
    }
}
