<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        return view('admin.projects.index', ['projects' => Project::orderByDesc('completed_on')->paginate(20)]);
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->withImage($request, $this->validated($request));
        Project::create($data + ['slug' => $this->uniqueSlug($data['title'])]);

        return redirect()->route('admin.projects.index')->with('success', 'Projet ajouté.');
    }

    public function show(Project $project)
    {
        return view('admin.projects.show', [
            'project' => $project,
            'quotes' => \App\Models\QuoteRequest::where('project_id', $project->id)->latest()->get(),
        ]);
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->withImage($request, $this->validated($request));
        if ($data['title'] !== $project->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $project->id);
        }
        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Projet modifié.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Projet supprimé.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'sector' => ['nullable', 'string', 'max:100'],
            'client' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'completed_on' => ['nullable', 'date'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'projet';
        $slug = $base;
        $i = 2;
        while (Project::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** Photo téléversée (prioritaire sur l'URL) ou suppression demandée. */
    private function withImage(Request $request, array $data): array
    {
        unset($data['image']);
        if ($request->hasFile('image')) {
            [$data['image_data'], $data['image_mime']] = ImageUpload::encode($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $data['image_data'] = null;
            $data['image_mime'] = null;
        }

        return $data;
    }
}
