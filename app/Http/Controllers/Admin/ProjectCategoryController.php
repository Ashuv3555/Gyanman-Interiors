<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectCategoryController extends Controller
{
    public function index()
    {
        $categories = ProjectCategory::withCount('projects')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80']]);
        ProjectCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'sort_order' => ProjectCategory::max('sort_order') + 1,
        ]);
        return back()->with('success', 'Category added.');
    }

    public function update(Request $request, ProjectCategory $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80']]);
        $category->update(['name' => $data['name'], 'slug' => Str::slug($data['name'])]);
        return back()->with('success', 'Category updated.');
    }

    public function destroy(ProjectCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
