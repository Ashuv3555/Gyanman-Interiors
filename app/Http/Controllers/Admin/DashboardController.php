<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationLead;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'projects' => Project::count(),
            'packages' => Package::count(),
            'faqs' => Faq::count(),
            'testimonials' => Testimonial::count(),
            'leads' => ConsultationLead::count(),
            'new_leads' => ConsultationLead::where('status', 'new')->count(),
            'cache_status' => Cache::driver()->getStore() instanceof \Illuminate\Cache\ArrayStore ? 'array' : 'active',
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function clearCache()
    {
        Cache::flush();
        Artisan::call('optimize:clear');
        return back()->with('success', 'Cache cleared successfully.');
    }
}
