<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'meta_title' => 'Gyanman Interiors | Key to your Heaven Place',
                'meta_description' => 'Boutique interior design studio — residential, commercial, modular kitchens, turnkey execution & 3D visualization. Book a free consultation on WhatsApp +91 96703 09308.',
                'sections' => [
                    ['section_key' => 'hero', 'title' => 'Design Spaces That Feel Like Home', 'subtitle' => 'From discovery to handover, we craft residential and commercial interiors with 3D visualization, modular execution, and a 45-day delivery promise.'],
                    ['section_key' => 'metrics', 'title' => 'Our Track Record'],
                    ['section_key' => 'featured_services', 'title' => 'Featured Services', 'subtitle' => 'End-to-end interior solutions for homes and workspaces — delivered with editorial precision.'],
                    ['section_key' => 'before_after', 'title' => 'Space Transformations', 'subtitle' => 'See the difference considered design makes — before and after.'],
                    ['section_key' => 'selected_projects', 'title' => 'Selected Projects', 'subtitle' => 'Curated residential & commercial spaces across India.'],
                    ['section_key' => 'timeline', 'title' => 'Our Design & Execution Process', 'subtitle' => 'Four phases, one seamless journey to your heaven place.'],
                    ['section_key' => 'testimonials', 'title' => 'Client Stories', 'subtitle' => 'What our homeowners say.'],
                    ['section_key' => 'instagram', 'title' => 'Instagram Preview', 'subtitle' => 'Follow @gyanman_interiors.'],
                ],
            ],
            [
                'slug' => 'about',
                'title' => 'About Us',
                'meta_title' => 'About Us | Gyanman Interiors',
                'meta_description' => 'Crafting spaces that feel like your heaven place. Studio philosophy, design principles, and material standards.',
                'sections' => [
                    ['section_key' => 'hero', 'title' => 'Crafting Spaces That Feel Like Your Heaven Place', 'subtitle' => 'We are a boutique interior design studio bringing editorial rigor, material honesty, and end-to-end execution to homes and workplaces across India.'],
                    ['section_key' => 'philosophy', 'title' => 'Our Philosophy', 'subtitle' => 'Interiors should not impress — they should belong to you.'],
                    ['section_key' => 'principles', 'title' => 'Core Design Principles', 'subtitle' => 'The standards that guide every space we create.'],
                    ['section_key' => 'vendors', 'title' => 'Material & Vendor Standards', 'subtitle' => 'We build with brands that last decades, not seasons.'],
                    ['section_key' => 'founder_note', 'title' => 'A Note from the Design Lead', 'subtitle' => 'In our own words.'],
                ],
            ],
            [
                'slug' => 'services',
                'title' => 'Services',
                'meta_title' => 'Our Services | Gyanman Interiors',
                'meta_description' => 'Full Home Interiors, Modular Kitchens, Wardrobes, Commercial & Office, Renovation, 3D Visualization. Enquire on WhatsApp +91 96703 09308.',
                'sections' => [
                    ['section_key' => 'hero', 'title' => 'Our Interior Services', 'subtitle' => 'From single rooms to turnkey homes. Each service below includes a direct WhatsApp enquiry pre-filled with that service.'],
                ],
            ],
            [
                'slug' => 'projects',
                'title' => 'Projects',
                'meta_title' => 'Projects | Gyanman Interiors',
                'meta_description' => 'Curated residential & commercial interiors. Filter by style and enquire on WhatsApp +91 96703 09308.',
                'sections' => [
                    ['section_key' => 'hero', 'title' => 'Our Projects', 'subtitle' => 'Curated residential and commercial interiors. Click any project to see the full story — and enquire about a similar look on WhatsApp.'],
                ],
            ],
            [
                'slug' => 'process',
                'title' => 'Process & Packages',
                'meta_title' => 'Design Process & Packages | Gyanman Interiors',
                'meta_description' => 'Transparent phases and three clear packages for your interior design project. Request quote on WhatsApp +91 96703 09308.',
                'sections' => [
                    ['section_key' => 'hero', 'title' => 'Design Process & Packages', 'subtitle' => 'Transparent phases, three clear packages, and a quote over WhatsApp — so you know exactly what to expect.'],
                    ['section_key' => 'phases', 'title' => 'Phase by Phase', 'subtitle' => 'Eight transparent steps from first conversation to handover.'],
                    ['section_key' => 'packages', 'title' => 'Indicative Packages', 'subtitle' => 'Transparent per-square-foot pricing. All figures are indicative; a firm quote follows your site visit.'],
                    ['section_key' => 'faq', 'title' => 'Frequently Asked Questions', 'subtitle' => 'Everything you need to know before we begin.'],
                ],
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact',
                'meta_title' => 'Contact & Consultation | Gyanman Interiors',
                'meta_description' => 'Book a free design consultation on WhatsApp +91 96703 09308. Fill the form and we will open WhatsApp with your details.',
                'sections' => [
                    ['section_key' => 'hero', 'title' => 'Get in Touch', 'subtitle' => 'Book a free design consultation. We respond on WhatsApp within a few hours.'],
                ],
            ],
        ];

        foreach ($pages as $index => $pageData) {
            $page = Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'title' => $pageData['title'],
                    'meta_title' => $pageData['meta_title'],
                    'meta_description' => $pageData['meta_description'],
                    'is_published' => true,
                    'sort_order' => $index,
                ]
            );

            foreach ($pageData['sections'] as $sIndex => $section) {
                PageSection::updateOrCreate(
                    ['page_id' => $page->id, 'section_key' => $section['section_key']],
                    [
                        'section_type' => 'block',
                        'title' => $section['title'] ?? null,
                        'subtitle' => $section['subtitle'] ?? null,
                        'badge_text' => $section['badge_text'] ?? 'Editorial Story',
                        'is_visible' => true,
                        'sort_order' => $sIndex,
                        'payload_json' => json_encode($section['payload'] ?? []),
                    ]
                );
            }
        }
    }
}
