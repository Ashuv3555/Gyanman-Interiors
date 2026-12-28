<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Residential', 'slug' => 'residential', 'sort_order' => 0],
            ['name' => 'Kitchens', 'slug' => 'kitchens', 'sort_order' => 1],
            ['name' => 'Living Rooms', 'slug' => 'living-rooms', 'sort_order' => 2],
            ['name' => 'Bedrooms', 'slug' => 'bedrooms', 'sort_order' => 3],
            ['name' => 'Commercial', 'slug' => 'commercial', 'sort_order' => 4],
            ['name' => 'Turnkey', 'slug' => 'turnkey', 'sort_order' => 5],
        ];

        $catIds = [];
        foreach ($categories as $cat) {
            $catIds[$cat['slug']] = ProjectCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            )->id;
        }

        $projects = [
            ['title' => 'Modern Villa, Bandra', 'category' => 'residential', 'city' => 'Mumbai', 'area_sqft' => '3,200 sq.ft.', 'style_tag' => 'Contemporary', 'completion_time' => '5 months', 'brief' => 'A sun-drenched contemporary villa with an open-plan living and dining area, floor-to-ceiling glazing, and a private terrace lounge.', 'materials' => ['Italian marble flooring', 'Teak veneer', 'Hettich hardware', 'Saint-Gobain glass', 'Asian Paints Royale finish'], 'is_featured' => true],
            ['title' => 'Sunlit 3BHK Apartment', 'category' => 'residential', 'city' => 'Bangalore', 'area_sqft' => '1,850 sq.ft.', 'style_tag' => 'Scandinavian', 'completion_time' => '4 months', 'brief' => 'A bright, airy 3BHK with neutral tones, natural wood, and clever storage that makes compact living feel spacious.', 'materials' => ['White oak', 'Light grey laminate', 'Woolen textiles', 'Indoor plants', 'LED cove lighting'], 'is_featured' => true],
            ['title' => 'Heritage Home Restoration', 'category' => 'residential', 'city' => 'Jaipur', 'area_sqft' => '2,900 sq.ft.', 'style_tag' => 'Heritage', 'completion_time' => '6 months', 'brief' => 'Restoring a heritage home with modern comforts while preserving original sandstone walls, jali screens, and courtyards.', 'materials' => ['Sandstone', 'Hand-carved wood', 'Lime plaster', 'Traditional jali work', 'Antique brass fixtures'], 'is_featured' => false],
            ['title' => 'Compact Studio Apartment', 'category' => 'residential', 'city' => 'Pune', 'area_sqft' => '950 sq.ft.', 'style_tag' => 'Minimal', 'completion_time' => '3 months', 'brief' => 'A smart studio where every inch works — a Murphy bed, hidden kitchenette, and zoned living without walls.', 'materials' => ['Matte laminate', 'Multifunctional joinery', 'Mirrors', 'Neutral fabric', 'Recessed lighting'], 'is_featured' => false],
            ['title' => "Chef's Modular Kitchen", 'category' => 'kitchens', 'city' => 'Delhi', 'area_sqft' => '220 sq.ft.', 'style_tag' => 'Modern', 'completion_time' => '6 weeks', 'brief' => 'An L-shaped modular kitchen with soft-close drawers, a breakfast counter, and integrated appliance garaging.', 'materials' => ['Acrylic shutters', 'Quartz countertop', 'Blum hinges', 'LED strip lighting', 'Glass backsplash'], 'is_featured' => true],
            ['title' => 'Island Kitchen', 'category' => 'kitchens', 'city' => 'Bangalore', 'area_sqft' => '260 sq.ft.', 'style_tag' => 'Luxury', 'completion_time' => '7 weeks', 'brief' => 'A luxury island kitchen with a waterfall countertop, wine storage, and a breakfast bar for casual dining.', 'materials' => ['Black granite', 'Waterfall island', 'Wine cooler', 'Matte lacquer', 'Under-cabinet lighting'], 'is_featured' => false],
            ['title' => 'Luxury Living Room', 'category' => 'living-rooms', 'city' => 'Delhi', 'area_sqft' => '650 sq.ft.', 'style_tag' => 'Luxury Modern', 'completion_time' => '6 weeks', 'brief' => 'A grand living room with a marble feature wall, bespoke seating, and layered lighting for entertaining.', 'materials' => ['Velvet upholstery', 'Marble cladding', 'Gold brass accents', 'Statement lighting', 'Silk drapes'], 'is_featured' => true],
            ['title' => 'Cozy Living Room', 'category' => 'living-rooms', 'city' => 'Pune', 'area_sqft' => '400 sq.ft.', 'style_tag' => 'Scandinavian', 'completion_time' => '4 weeks', 'brief' => 'A warm, inviting living room built around natural materials and a neutral palette.', 'materials' => ['Light wood', 'Wool rug', 'Linen sofa', 'Indoor plants', 'Warm LED lighting'], 'is_featured' => false],
            ['title' => 'Master Bedroom Suite', 'category' => 'bedrooms', 'city' => 'Mumbai', 'area_sqft' => '350 sq.ft.', 'style_tag' => 'Contemporary', 'completion_time' => '5 weeks', 'brief' => 'A restful master suite with a walk-in wardrobe, ensuite hints, and a calming neutral material palette.', 'materials' => ['Upholstered bed', 'Timber flooring', 'Blackout curtains', 'Bedside joinery', 'Mood lighting'], 'is_featured' => false],
            ['title' => 'Guest Bedroom', 'category' => 'bedrooms', 'city' => 'Bangalore', 'area_sqft' => '280 sq.ft.', 'style_tag' => 'Minimal', 'completion_time' => '3 weeks', 'brief' => 'A welcoming guest bedroom with built-in storage and a comfortable, hotel-like feel.', 'materials' => ['Plywood joinery', 'Cotton textiles', 'Wall-mounted lights', 'Neutral paint'], 'is_featured' => false],
            ['title' => 'Boutique Office Studio', 'category' => 'commercial', 'city' => 'Hyderabad', 'area_sqft' => '2,400 sq.ft.', 'style_tag' => 'Industrial', 'completion_time' => '8 weeks', 'brief' => 'A creative studio with exposed concrete, steel accents, and flexible work zones for a growing team.', 'materials' => ['Exposed concrete', 'Black steel', 'Reclaimed wood', 'Edison bulbs', 'Acoustic panels'], 'is_featured' => true],
            ['title' => 'Coastal Turnkey Villa', 'category' => 'turnkey', 'city' => 'Goa', 'area_sqft' => '4,500 sq.ft.', 'style_tag' => 'Coastal', 'completion_time' => '9 months', 'brief' => 'A complete turnkey coastal villa delivered end-to-end — from 3D design to furnishing — ready to move in.', 'materials' => ['Laterite stone', 'Teak', 'Mangalore tiles', 'Lime wash', 'Cane furniture', 'Cross-ventilation design'], 'is_featured' => true],
        ];

        $imageMap = [
            'residential' => 'photo-1600210492486-942843b778dc',
            'kitchens' => 'photo-1556912143-4be9e0a1c0b6',
            'living-rooms' => 'photo-1600585154340-be6161a56a0c',
            'bedrooms' => 'photo-1512918787808-63b2f91a9f35',
            'commercial' => 'photo-1497366216548-37526070297c',
            'turnkey' => 'photo-1600585154340-be6161a56a0c',
        ];

        foreach ($projects as $index => $data) {
            $cat = $data['category'];
            $imgId = $imageMap[$cat] ?? 'photo-1600210492486-942843b778dc';
            $coverUrl = "https://images.unsplash.com/{$imgId}?w=1000&q=85&auto=format&fit=crop";

            Project::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'category_id' => $catIds[$cat],
                    'title' => $data['title'],
                    'city' => $data['city'],
                    'area_sqft' => $data['area_sqft'],
                    'style_tag' => $data['style_tag'],
                    'completion_time' => $data['completion_time'],
                    'brief' => $data['brief'],
                    'materials_json' => json_encode($data['materials']),
                    'gallery_json' => json_encode([$coverUrl]),
                    'whatsapp_template' => 'Hi Gyanman Interiors, I love the ' . $data['title'] . ' project in ' . $data['city'] . ' (' . $data['area_sqft'] . ', ' . $data['style_tag'] . '). I would like a similar design for my space.',
                    'is_featured' => $data['is_featured'],
                    'is_published' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
