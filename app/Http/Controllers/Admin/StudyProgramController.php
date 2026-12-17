<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $studyPrograms = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('slug', "%{$search}%")
                        ->orWhereLike('department', "%{$search}%")
                        ->orWhereLike('description', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'studyPrograms' => $studyPrograms,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'studyProgram' => new StudyProgram(['level' => 'D3', 'is_active' => true]),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::create($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', [
            'studyProgram' => $studyProgram,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
