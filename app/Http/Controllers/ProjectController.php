<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $ordered = Project::published()->orderBy('sort_order')->orderByDesc('started_at')->get();
        $index = $ordered->search(fn (Project $p) => $p->id === $project->id);

        $prevProject = ($index !== false && $index > 0) ? $ordered[$index - 1] : null;
        $nextProject = ($index !== false && $index < $ordered->count() - 1) ? $ordered[$index + 1] : null;

        return view('pages.projects.show', compact('project', 'prevProject', 'nextProject'));
    }
}
