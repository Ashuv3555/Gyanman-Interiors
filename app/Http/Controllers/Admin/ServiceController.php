<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(4);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = Service::max('sort_order') + 1;

        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'Service created.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validateData($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $service->update($data);
        return redirect()->route('admin.services.index')->with('success', 'Service updated.');
    }

    public function duplicate(Service $service)
    {
        $copy = $service->replicate();
        $copy->title = $service->title . ' (Copy)';
        $copy->slug = Str::slug($copy->title) . '-' . Str::random(4);
        $copy->save();
        return back()->with('success', 'Service duplicated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service deleted.');
    }

    public function toggleFeatured(Service $service)
    {
        $service->update(['is_featured' => !$service->is_featured]);
        return back()->with('success', 'Featured status updated.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer', 'exists:services,id'],
        ]);

        foreach ($request->input('order') as $index => $id) {
            Service::where('id', $id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:60'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'full_description' => ['nullable', 'string'],
            'timeline_text' => ['nullable', 'string', 'max:60'],
            'starting_price_text' => ['nullable', 'string', 'max:60'],
            'whatsapp_template' => ['nullable', 'string', 'max:500'],
            'variants' => ['nullable', 'string'],
            'deliverables' => ['nullable', 'string'],
        ]);

        $data['variants_json'] = json_encode(
            array_filter(array_map('trim', explode(',', $data['variants'] ?? '')))
        );
        $data['deliverables_json'] = json_encode(
            array_filter(array_map('trim', explode(',', $data['deliverables'] ?? '')))
        );
        unset($data['variants'], $data['deliverables']);

        return $data;
    }
}
