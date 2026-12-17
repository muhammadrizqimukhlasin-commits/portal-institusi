<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $siteLinks = SiteLink::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('label', "%{$search}%")
                        ->orWhereLike('url', "%{$search}%")
                        ->orWhereLike('section', "%{$search}%");
                });
            })
            ->orderBy('section')
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'siteLinks' => $siteLinks,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.site-links.form', [
            'siteLink' => new SiteLink(['section' => 'Sistem Informasi', 'sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        SiteLink::create($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return view('admin.site-links.form', [
            'siteLink' => $siteLink,
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $siteLink->update($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil dihapus.');
    }
}
