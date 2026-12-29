<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Package;
use App\Models\ProcessPhase;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Testimonial;
use App\Services\SettingsService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Cache;

class PageController extends Controller
{
    public function __construct(
        private SettingsService $settings,
        private WhatsAppService $whatsapp
    ) {}

    public function home()
    {
        $page = Page::where('slug', 'home')->firstOrFail();

        $data = [
            'page' => $page,
            'sections' => $page->visibleSections()->get()->keyBy('section_key'),
            'featuredServices' => Service::active()->featured()->orderBy('sort_order')->get(),
            'featuredProjects' => Project::published()->featured()->orderBy('sort_order')->take(6)->get(),
            'timelinePhases' => ProcessPhase::active()->take(4)->get(),
            'testimonials' => Testimonial::active()->get(),
            'allCategories' => ProjectCategory::orderBy('sort_order')->get(),
        ];

        return view('frontend.home', $data);
    }

    public function about()
    {
        $page = Page::where('slug', 'about')->firstOrFail();
        return view('frontend.about', [
            'page' => $page,
            'sections' => $page->visibleSections()->get()->keyBy('section_key'),
        ]);
    }

    public function services()
    {
        $page = Page::where('slug', 'services')->firstOrFail();
        return view('frontend.services', [
            'page' => $page,
            'sections' => $page->visibleSections()->get()->keyBy('section_key'),
            'services' => Service::active()->orderBy('sort_order')->get(),
        ]);
    }

    public function projects()
    {
        $page = Page::where('slug', 'projects')->firstOrFail();
        return view('frontend.projects', [
            'page' => $page,
            'sections' => $page->visibleSections()->get()->keyBy('section_key'),
            'categories' => ProjectCategory::orderBy('sort_order')->get(),
            'projects' => Project::published()->with('category')->orderBy('sort_order')->get(),
        ]);
    }

    public function process()
    {
        $page = Page::where('slug', 'process')->firstOrFail();
        return view('frontend.process', [
            'page' => $page,
            'sections' => $page->visibleSections()->get()->keyBy('section_key'),
            'phases' => ProcessPhase::active()->get(),
            'packages' => Package::active()->get(),
            'faqs' => Faq::active()->get(),
        ]);
    }

    public function contact()
    {
        $page = Page::where('slug', 'contact')->firstOrFail();
        return view('frontend.contact', [
            'page' => $page,
            'sections' => $page->visibleSections()->get()->keyBy('section_key'),
            'propertyTypes' => ['2BHK Apartment', '3BHK Apartment', '4BHK Apartment', 'Villa / Independent House', 'Office / Commercial', 'Not sure yet'],
            'budgets' => ['Under ₹10 lakhs', '₹10–20 lakhs', '₹20–40 lakhs', '₹40+ lakhs', 'Not decided'],
            'timelines' => ['Within 1 month', '1–3 months', '3–6 months', '6+ months', 'Just exploring'],
        ]);
    }
}
