<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('category')->orderBy('sort_order')->get();
        $categories = ProjectCategory::orderBy('sort_order')->get();
        return view('admin.projects.index', compact('projects', 'categories'));
    }

    public function create()
    {
        $categories = ProjectCategory::orderBy('sort_order')->get();
        return view('admin.projects.form', ['project' => new Project(), 'categories' => $categories]);
    }

    public function store(Request $request, MediaService $media)
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(4);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = Project::max('sort_order') + 1;

        // Cover image upload
        if ($request->hasFile('cover_image')) {
            $asset = $media->upload($request->file('cover_image'), 'projects');
            $data['cover_image_id'] = $asset->id;
        }

        Project::create($data);
        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }

    public function edit(Project $project)
    {
        $categories = ProjectCategory::orderBy('sort_order')->get();
        return view('admin.projects.form', compact('project', 'categories'));
    }

    public function update(Request $request, Project $project, MediaService $media)
    {
        $data = $this->validateData($request);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        // Cover image upload — replace existing if new one uploaded
        if ($request->hasFile('cover_image')) {
            $asset = $media->upload($request->file('cover_image'), 'projects');
            $data['cover_image_id'] = $asset->id;

            // Delete old cover image asset if exists
            if ($project->cover_image_id) {
                $oldAsset = \App\Models\MediaAsset::find($project->cover_image_id);
                if ($oldAsset) {
                    $media->delete($oldAsset);
                }
            }
        }

        $project->update($data);
        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return back()->with('success', 'Project deleted.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer', 'exists:projects,id'],
        ]);

        foreach ($request->input('order') as $index => $id) {
            Project::where('id', $id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:project_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:80'],
            'area_sqft' => ['nullable', 'string', 'max:40'],
            'style_tag' => ['nullable', 'string', 'max:60'],
            'completion_time' => ['nullable', 'string', 'max:40'],
            'brief' => ['nullable', 'string'],
            'materials' => ['nullable', 'string'],
            'whatsapp_template' => ['nullable', 'string', 'max:500'],
            'gallery' => ['nullable', 'string'],
        ]);

        $data['materials_json'] = json_encode(
            array_filter(array_map('trim', explode(',', $data['materials'] ?? '')))
        );
        $gallery = array_filter(array_map('trim', explode(',', $data['gallery'] ?? '')));
        $data['gallery_json'] = json_encode($gallery);
        unset($data['materials'], $data['gallery']);

        return $data;
    }
}
