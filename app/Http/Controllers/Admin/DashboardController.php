<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'posts' => Post::query()->count(),
                'achievements' => Achievement::query()->count(),
                'studyPrograms' => StudyProgram::query()->count(),
                'users' => User::query()->count(),
            ],
        ]);
    }
}
