<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\PageBuilderController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ProcessPhaseController;
use App\Http\Controllers\Admin\ProjectCategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\ContactFormController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend (public) routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/process', [PageController::class, 'process'])->name('process');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Contact form -> WhatsApp redirect (AJAX)
Route::post('/contact/submit', [ContactFormController::class, 'store'])->name('contact.submit');

// Dynamic sitemap & robots
Route::get('/sitemap.xml', function () {
    $pages = \App\Models\Page::where('is_published', true)->get();
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($pages as $page) {
        $url = $page->slug === 'home' ? url('/') : url('/' . $page->slug);
        $xml .= '<url><loc>' . $url . '</loc><lastmod>' . $page->updated_at->toAtomString() . '</lastmod></url>';
    }
    $xml .= '</urlset>';
    return response($xml)->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: " . url('/sitemap.xml'))
        ->header('Content-Type', 'text/plain');
})->name('robots');

/*
|--------------------------------------------------------------------------
| Authentication routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin panel routes (auth + role protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'editor'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/cache/clear', [DashboardController::class, 'clearCache'])->name('cache.clear');

    // Services
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::post('services/{service}/duplicate', [ServiceController::class, 'duplicate'])->name('services.duplicate');
    Route::post('services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
    Route::post('services/reorder', [ServiceController::class, 'reorder'])->name('services.reorder');

    // Projects
    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::post('projects/{project}/duplicate', [ProjectController::class, 'duplicate'])->name('projects.duplicate');
    Route::post('projects/reorder', [ProjectController::class, 'reorder'])->name('projects.reorder');

    // Project categories
    Route::get('categories', [ProjectCategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [ProjectCategoryController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}', [ProjectCategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [ProjectCategoryController::class, 'destroy'])->name('categories.destroy');

    // Process phases
    Route::get('phases', [ProcessPhaseController::class, 'index'])->name('phases.index');
    Route::post('phases', [ProcessPhaseController::class, 'store'])->name('phases.store');
    Route::put('phases/{phase}', [ProcessPhaseController::class, 'update'])->name('phases.update');
    Route::delete('phases/{phase}', [ProcessPhaseController::class, 'destroy'])->name('phases.destroy');

    // Packages
    Route::get('packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('packages', [PackageController::class, 'store'])->name('packages.store');
    Route::put('packages/{package}', [PackageController::class, 'update'])->name('packages.update');
    Route::delete('packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');

    // FAQs
    Route::get('faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::post('faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::put('faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    // Testimonials
    Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::put('testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // Leads
    Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
    Route::put('leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
    Route::delete('leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    Route::get('leads/export', [LeadController::class, 'export'])->name('leads.export');

    // Design Studio — homepage / header / footer design picker
    Route::post('designs', [\App\Http\Controllers\Admin\SettingController::class, 'updateDesign'])->name('designs.save');

    // Settings (admin only)
    Route::middleware('admin')->group(function () {
        Route::get('settings/brand', [SettingController::class, 'editBrand'])->name('settings.brand');
        Route::put('settings/brand', [SettingController::class, 'updateBrand'])->name('settings.brand.update');
        Route::get('settings/theme', [SettingController::class, 'editTheme'])->name('settings.theme');
        Route::put('settings/theme', [SettingController::class, 'updateTheme'])->name('settings.theme.update');
        Route::get('settings/whatsapp', [SettingController::class, 'editWhatsapp'])->name('settings.whatsapp');
        Route::put('settings/whatsapp', [SettingController::class, 'updateWhatsapp'])->name('settings.whatsapp.update');
        Route::get('settings/navigation', [SettingController::class, 'editNavigation'])->name('settings.navigation');
        Route::put('settings/navigation', [SettingController::class, 'updateNavigation'])->name('settings.navigation.update');
        Route::get('settings/about', [SettingController::class, 'editAbout'])->name('settings.about');
        Route::put('settings/about', [SettingController::class, 'updateAbout'])->name('settings.about.update');

        // Page Builder — edit every page section (text, font, size, color)
        Route::get('pages', [PageBuilderController::class, 'index'])->name('pages.index');
        Route::get('pages/sections/create', [PageBuilderController::class, 'create'])->name('pages.sections.create');
        Route::post('pages/sections', [PageBuilderController::class, 'store'])->name('pages.sections.store');
        Route::get('pages/sections/{section}/edit', [PageBuilderController::class, 'edit'])->name('pages.sections.edit');
        Route::put('pages/sections/{section}', [PageBuilderController::class, 'update'])->name('pages.sections.update');
        Route::delete('pages/sections/{section}', [PageBuilderController::class, 'destroy'])->name('pages.sections.destroy');
    });
});
