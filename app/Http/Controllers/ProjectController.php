<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::published()
            ->when($request->secteur, fn ($q, $s) => $q->where('sector', $s))
            ->orderByDesc('completed_on')->paginate(9)->withQueryString();
        $sectors = Project::published()->whereNotNull('sector')->distinct()->orderBy('sector')->pluck('sector');

        return view('projects.index', compact('projects', 'sectors'));
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);
        $others = Project::published()->whereKeyNot($project->id)->latest('completed_on')->limit(3)->get();

        return view('projects.show', compact('project', 'others'));
    }
}
