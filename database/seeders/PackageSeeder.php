<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Essential',
                'price_label' => '₹ 800 / sq.ft.*',
                'audience_text' => 'Best for: 2–3 BHK apartments',
                'is_popular' => false,
                'features' => ['3D renders for all rooms', 'Modular kitchen & wardrobes', 'Standard material palette', 'Site supervision', '1-year workmanship warranty'],
            ],
            [
                'name' => 'Signature',
                'price_label' => '₹ 1,500 / sq.ft.*',
                'audience_text' => 'Best for: 3–4 BHK homes & villas',
                'is_popular' => true,
                'badge_text' => 'Most Popular',
                'features' => ['Photorealistic 3D renders + walkthrough', 'Custom joinery & furniture', 'Premium material palette', 'Lighting & décor plan', 'Weekly site updates', '3-year workmanship warranty'],
            ],
            [
                'name' => 'Luxury Bespoke',
                'price_label' => '₹ 2,500 / sq.ft.*',
                'audience_text' => 'Best for: Luxury homes & turnkey',
                'is_popular' => false,
                'features' => ['3D renders + VR walkthrough', 'Bespoke furniture & joinery', 'Imported marble & stone', 'Lighting design & automation', 'Turnkey execution & styling', '5-year workmanship warranty'],
            ],
        ];

        foreach ($packages as $index => $data) {
            Package::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'badge_text' => $data['badge_text'] ?? null,
                    'price_label' => $data['price_label'],
                    'audience_text' => $data['audience_text'],
                    'is_popular' => $data['is_popular'],
                    'features_json' => json_encode($data['features']),
                    'whatsapp_template' => 'Hi Gyanman Interiors, I would like to request a quote for the ' . $data['name'] . ' interior design package.',
                    'sort_order' => $index,
                    'is_active' => true,
                ]
            );
        }
    }
}
