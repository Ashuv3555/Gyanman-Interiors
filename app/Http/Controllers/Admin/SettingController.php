<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use App\Models\SiteSetting;
use App\Services\MediaService;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct(private SettingsService $settings) {}

    /** Brand & general settings */
    public function editBrand()
    {
        return view('admin.settings.brand');
    }

    public function updateBrand(Request $request, MediaService $media)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'copyright' => ['nullable', 'string', 'max:200'],
            'instagram_url' => ['nullable', 'url', 'max:200'],
            'instagram_handle' => ['nullable', 'string', 'max:60'],
            'logo_light' => ['nullable', 'file', 'mimes:svg,png,jpg,jpeg', 'max:2048'],
            'logo_dark' => ['nullable', 'file', 'mimes:svg,png,jpg,jpeg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:svg', 'max:512'],
        ]);

        foreach ($data as $key => $value) {
            if ($key === 'logo_light' || $key === 'logo_dark' || $key === 'favicon') {
                continue; // handle files separately
            }
            SiteSetting::set('brand', $key, $value);
        }

        // Upload logo files
        foreach (['logo_light', 'logo_dark', 'favicon'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $asset = $media->upload($file, 'branding');

                // Delete old file if exists
                $oldPath = SiteSetting::get('brand', $field);
                if ($oldPath) {
                    $oldAsset = \App\Models\MediaAsset::where('path', $oldPath)->first();
                    if ($oldAsset) {
                        $media->delete($oldAsset);
                    }
                }

                SiteSetting::set('brand', $field, $asset->path);
            }
        }

        return back()->with('success', 'Brand settings updated.');
    }

    /** Design Studio — apply a homepage / header / footer design */
    public function updateDesign(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:home,header,footer'],
            'id' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        SiteSetting::set('design', $data['type'], (int) $data['id']);

        $label = config("designs.{$data['type']}.{$data['id']}.name", '#' . $data['id']);

        return redirect()->route('home')->with('design_applied', ucfirst($data['type']) . ' design applied: ' . $label);
    }

    /** Theme colors */
    public function editTheme()
    {
        return view('admin.settings.theme', [
            'colors' => $this->settings->colors(),
            'defaults' => SettingsService::DEFAULT_COLORS,
        ]);
    }

    public function updateTheme(Request $request)
    {
        $palette = [];
        foreach (SettingsService::DEFAULT_COLORS as $key => $default) {
            $palette[$key] = $request->input('colors.' . $key, $default);
        }

        SiteSetting::set('colors', 'palette', $palette);

        $request->validate([
            'font_display' => ['nullable', 'string', 'max:80'],
            'font_body' => ['nullable', 'string', 'max:80'],
        ]);
        SiteSetting::set('typography', 'fonts', [
            'display' => $request->input('font_display', 'Playfair Display'),
            'body' => $request->input('font_body', 'Plus Jakarta Sans'),
        ]);

        return back()->with('success', 'Theme updated. Colors apply site-wide.');
    }

    /** WhatsApp settings */
    public function editWhatsapp()
    {
        return view('admin.settings.whatsapp');
    }

    public function updateWhatsapp(Request $request)
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:20'],
            'display_number' => ['required', 'string', 'max:30'],
            'floating_enabled' => ['nullable', 'boolean'],
            'floating_position' => ['nullable', 'in:bottom-right,bottom-left'],
            'floating_label' => ['nullable', 'string', 'max:30'],
            'pulse_animation' => ['nullable', 'boolean'],
            'log_leads' => ['nullable', 'boolean'],
            'default_template' => ['nullable', 'string', 'max:500'],
            'service_template' => ['nullable', 'string', 'max:500'],
            'project_template' => ['nullable', 'string', 'max:500'],
            'package_template' => ['nullable', 'string', 'max:500'],
            'consultation_template' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['floating_enabled'] = $request->boolean('floating_enabled') ? '1' : '0';
        $data['pulse_animation'] = $request->boolean('pulse_animation') ? '1' : '0';
        $data['log_leads'] = $request->boolean('log_leads') ? '1' : '0';

        foreach ($data as $key => $value) {
            SiteSetting::set('whatsapp', $key, $value);
        }

        return back()->with('success', 'WhatsApp settings updated.');
    }

    /** Footer & navigation */
    public function editNavigation()
    {
        return view('admin.settings.navigation', [
            'headerNav' => NavigationItem::location('header')->orderBy('sort_order')->get(),
            'footerCol1' => NavigationItem::location('footer_col_1')->orderBy('sort_order')->get(),
            'footerCol2' => NavigationItem::location('footer_col_2')->orderBy('sort_order')->get(),
            'footerCol3' => NavigationItem::location('footer_col_3')->orderBy('sort_order')->get(),
        ]);
    }

    public function updateNavigation(Request $request)
    {
        $locations = ['header', 'footer_col_1', 'footer_col_2', 'footer_col_3'];

        foreach ($locations as $location) {
            $items = $request->input('nav.' . $location, []);
            NavigationItem::where('location', $location)->delete();

            foreach ($items as $index => $item) {
                if (empty($item['label'])) {
                    continue;
                }
                NavigationItem::create([
                    'location' => $location,
                    'label' => $item['label'],
                    'url_or_route' => $item['url_or_route'] ?? '#',
                    'open_new_tab' => !empty($item['open_new_tab']),
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        // Footer config
        SiteSetting::set('footer', 'show_back_to_top', $request->boolean('show_back_to_top') ? '1' : '0');
        SiteSetting::set('footer', 'credit_line', $request->input('credit_line', ''));

        // Menu Design settings
        $menuSettings = $request->input('menu', []);
        foreach ($menuSettings as $key => $value) {
            if (!empty($value)) {
                SiteSetting::set('menu', $key, $value);
            }
        }

        return back()->with('success', 'Navigation & footer updated.');
    }

    /** About page content */
    public function editAbout()
    {
        $content = SiteSetting::get('about', 'content', '');
        return view('admin.settings.about', compact('content'));
    }

    public function updateAbout(Request $request)
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
        ]);

        SiteSetting::set('about', 'content', $data['content']);

        return back()->with('success', 'About page content updated.');
    }
}
