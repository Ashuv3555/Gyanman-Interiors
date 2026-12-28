<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Full Home Interiors',
                'category' => 'Residential',
                'short_description' => 'Complete interior design and execution for your entire home — living, dining, bedrooms, kitchen, and utility spaces, curated as one cohesive narrative.',
                'variants' => ['2BHK', '3BHK', '4BHK', 'Villas'],
                'deliverables' => ['3D renders for every room', 'Material & finish palette', 'Custom joinery drawings', 'Weekly site supervision'],
                'timeline_text' => '8–12 weeks',
                'starting_price_text' => '₹800/sq.ft.*',
                'is_featured' => true,
            ],
            [
                'title' => 'Modular Kitchens',
                'category' => 'Kitchens',
                'short_description' => 'Ergonomic, beautiful kitchens with premium hardware, smart storage, and finishes that endure daily cooking.',
                'variants' => ['L-Shape', 'U-Shape', 'Island', 'Parallel'],
                'deliverables' => ['Kitchen layout optimization', 'Shutter & countertop selection', 'Appliance integration plan', 'Hardware & accessory schedule'],
                'timeline_text' => '4–6 weeks',
                'starting_price_text' => '₹1,200/lin.ft.*',
                'is_featured' => true,
            ],
            [
                'title' => 'Wardrobes & Custom Furniture',
                'category' => 'Furniture',
                'short_description' => 'Tailor-made wardrobes, storage systems, and furniture pieces designed around your belongings and room proportions.',
                'variants' => ['Walk-in', 'Sliding', 'Loft', 'Bespoke'],
                'deliverables' => ['Interior organization layout', 'Finish & handle selection', '3D visualization', 'Factory-quality execution'],
                'timeline_text' => '3–5 weeks',
                'starting_price_text' => '₹950/sq.ft.*',
                'is_featured' => true,
            ],
            [
                'title' => 'Commercial & Office Spaces',
                'category' => 'Commercial',
                'short_description' => 'Workspaces and commercial interiors that reflect brand identity, support productivity, and welcome clients.',
                'variants' => ['Offices', 'Studios', 'Retail', 'Hospitality'],
                'deliverables' => ['Space planning & zoning', 'Brand-aligned material palette', 'Lighting design', 'Phased execution plan'],
                'timeline_text' => '6–10 weeks',
                'starting_price_text' => '₹1,000/sq.ft.*',
                'is_featured' => true,
            ],
            [
                'title' => 'Renovation & Remodeling',
                'category' => 'Renovation',
                'short_description' => 'Breathing new life into existing spaces — from layout changes to finish upgrades — without starting from scratch.',
                'variants' => ['Partial', 'Full', 'Heritage', 'Modernization'],
                'deliverables' => ['Existing condition audit', 'Phased renovation plan', 'Material restoration', 'Minimal-disruption execution'],
                'timeline_text' => '5–9 weeks',
                'starting_price_text' => 'On request',
                'is_featured' => false,
            ],
            [
                'title' => '3D Visualization, Vastu & Space Planning',
                'category' => 'Consulting',
                'short_description' => 'Photorealistic 3D renders, Vastu-compliant planning, and space optimization before a single nail is driven.',
                'variants' => ['Renders', 'Vastu', 'Layouts'],
                'deliverables' => ['Photorealistic 3D renders', 'Vastu compliance review', '2D layout plans', 'Walkthrough video'],
                'timeline_text' => '1–2 weeks',
                'starting_price_text' => '₹15/sq.ft.*',
                'is_featured' => false,
            ],
        ];

        foreach ($services as $index => $data) {
            Service::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'title' => $data['title'],
                    'category' => $data['category'],
                    'short_description' => $data['short_description'],
                    'full_description' => $data['short_description'],
                    'variants_json' => json_encode($data['variants']),
                    'deliverables_json' => json_encode($data['deliverables']),
                    'timeline_text' => $data['timeline_text'],
                    'starting_price_text' => $data['starting_price_text'],
                    'whatsapp_template' => 'Hi Gyanman Interiors, I am interested in your ' . $data['title'] . ' service. Please share details and pricing.',
                    'is_featured' => $data['is_featured'],
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
