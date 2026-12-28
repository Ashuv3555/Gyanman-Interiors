<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('sort_order')->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);
        $data['is_popular'] = $request->boolean('is_popular');
        $data['is_active'] = true;
        $data['sort_order'] = Package::max('sort_order') + 1;
        Package::create($data);
        return back()->with('success', 'Package added.');
    }

    public function update(Request $request, Package $package)
    {
        $data = $this->validateData($request);
        $data['is_popular'] = $request->boolean('is_popular');
        $data['is_active'] = $request->boolean('is_active');
        $package->update($data);
        return back()->with('success', 'Package updated.');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return back()->with('success', 'Package deleted.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price_label' => ['nullable', 'string', 'max:60'],
            'audience_text' => ['nullable', 'string', 'max:120'],
            'badge_text' => ['nullable', 'string', 'max:40'],
            'features' => ['nullable', 'string'],
            'whatsapp_template' => ['nullable', 'string', 'max:500'],
        ]);
        $data['features_json'] = json_encode(
            array_filter(array_map('trim', explode(',', $data['features'] ?? '')))
        );
        unset($data['features']);
        return $data;
    }
}
