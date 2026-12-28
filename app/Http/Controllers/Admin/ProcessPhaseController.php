<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessPhase;
use Illuminate\Http\Request;

class ProcessPhaseController extends Controller
{
    public function index()
    {
        $phases = ProcessPhase::orderBy('sort_order')->get();
        return view('admin.phases.index', compact('phases'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'step_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'duration_text' => ['nullable', 'string', 'max:60'],
        ]);
        $data['sort_order'] = ProcessPhase::max('sort_order') + 1;
        $data['is_active'] = true;
        ProcessPhase::create($data);
        return back()->with('success', 'Phase added.');
    }

    public function update(Request $request, ProcessPhase $phase)
    {
        $data = $request->validate([
            'step_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'duration_text' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $phase->update($data);
        return back()->with('success', 'Phase updated.');
    }

    public function destroy(ProcessPhase $phase)
    {
        $phase->delete();
        return back()->with('success', 'Phase deleted.');
    }
}
