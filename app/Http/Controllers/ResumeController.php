<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function index(): View
    {
        $profile = Profile::first();
        $experiences = Experience::orderBy('sort_order')->orderByDesc('started_at')->get();
        $educations = Education::orderBy('sort_order')->get();
        $skillsByGroup = Skill::orderBy('sort_order')->get()->groupBy('group');
        $projects = Project::published()->orderBy('sort_order')->limit(4)->get();

        return view('pages.resume', compact('profile', 'experiences', 'educations', 'skillsByGroup', 'projects'));
    }
}
