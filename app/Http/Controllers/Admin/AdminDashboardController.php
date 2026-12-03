<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'profile' => Profile::current(),
            'stats' => [
                'projects' => Project::query()->count(),
                'featured_projects' => Project::query()->featured()->count(),
                'skills' => Skill::query()->count(),
                'educations' => Education::query()->count(),
                'experiences' => Experience::query()->count(),
                'messages' => ContactMessage::query()->count(),
                'unread_messages' => ContactMessage::query()->unread()->count(),
            ],
            'recentMessages' => ContactMessage::query()->latest()->limit(5)->get(),
            'projects' => Project::query()->ordered()->limit(5)->get(),
        ]);
    }
}
