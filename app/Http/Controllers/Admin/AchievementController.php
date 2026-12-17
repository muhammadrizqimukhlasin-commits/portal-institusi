<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AchievementRequest;
use App\Models\Achievement;
use App\Models\StudyProgram;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $achievements = Achievement::query()
            ->with('studyProgram')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('student_name', "%{$search}%")
                        ->orWhereLike('competition_name', "%{$search}%")
                        ->orWhereLike('award', "%{$search}%")
                        ->orWhereLike('level', "%{$search}%");
                });
            })
            ->orderByDesc('year')
            ->orderBy('student_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.achievements.index', [
            'achievements' => $achievements,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.achievements.form', [
            'achievement' => new Achievement(['year' => now()->year, 'level' => 'Nasional']),
            'studyPrograms' => $this->studyProgramOptions(),
        ]);
    }

    public function store(AchievementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['certificate_path'] = ImageStorage::store($request->file('certificate'), 'achievements');
        unset($data['certificate']);

        Achievement::create($data);

        return redirect()
            ->route('admin.achievements.index')
            ->with('status', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievements.form', [
            'achievement' => $achievement,
            'studyPrograms' => $this->studyProgramOptions(),
        ]);
    }

    public function update(AchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        $data = $request->validated();
        $data['certificate_path'] = ImageStorage::replace($request->file('certificate'), 'achievements', $achievement->certificate_path);
        unset($data['certificate']);

        $achievement->update($data);

        return redirect()
            ->route('admin.achievements.index')
            ->with('status', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        ImageStorage::delete($achievement->certificate_path);
        $achievement->delete();

        return redirect()
            ->route('admin.achievements.index')
            ->with('status', 'Prestasi berhasil dihapus.');
    }

    private function studyProgramOptions(): Collection
    {
        return StudyProgram::query()->orderBy('name')->pluck('name', 'id');
    }
}
