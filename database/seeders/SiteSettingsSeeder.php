<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Services\SettingsService;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'brand' => [
                'name' => 'Gyanman Interiors',
                'tagline' => 'Key to your Heaven Place',
                'copyright' => '© 2026 Gyanman Interiors. All rights reserved.',
                'instagram_url' => 'https://www.instagram.com/gyanman_interiors/',
                'instagram_handle' => '@gyanman_interiors',
            ],
            'colors' => [
                'palette' => SettingsService::DEFAULT_COLORS,
            ],
            'typography' => [
                'fonts' => SettingsService::DEFAULT_FONT,
            ],
            'whatsapp' => [
                'number' => '919670309308',
                'display_number' => '+91 96703 09308',
                'floating_enabled' => '1',
                'floating_position' => 'bottom-right',
                'floating_label' => 'WhatsApp',
                'pulse_animation' => '1',
                'default_template' => 'Hi Gyanman Interiors, I would like to book a consultation.',
                'service_template' => 'Hi Gyanman Interiors, I am interested in your {service_name} service. Please share details and pricing.',
                'project_template' => 'Hi Gyanman Interiors, I love the {project_title} project in {project_city}. I would like a similar design for my space.',
                'package_template' => 'Hi Gyanman Interiors, I would like to request a quote for the {package_name} interior design package.',
                'consultation_template' => "Hello {brand},\nI would like to book a free interior design consultation.\n\n*Name:* {name}\n*Phone:* {phone}\n*City:* {city}\n*Property Type:* {property_type}\n*Approx. Budget:* {budget}\n*Preferred Timeline:* {timeline}\n{notes}\n\nSource: {source_page}",
            ],
            'footer' => [
                'bio' => 'Key to your Heaven Place. We design residential, commercial, and turnkey interiors with 3D visualization, modular execution, and a 45-day delivery promise.',
                'show_back_to_top' => '1',
                'credit_line' => '',
            ],
            'seo_defaults' => [
                'title_suffix' => ' | Gyanman Interiors',
                'og_image' => 'https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1200&q=85&auto=format&fit=crop',
            ],
        ];

        foreach ($settings as $group => $pairs) {
            foreach ($pairs as $key => $value) {
                SiteSetting::updateOrCreate(
                    ['group' => $group, 'key' => $key],
                    ['value' => is_array($value) ? json_encode($value) : $value]
                );
            }
        }

        SiteSetting::flushCache();
    }
}
