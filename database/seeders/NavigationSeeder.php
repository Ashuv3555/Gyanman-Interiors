<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    public function run(): void
    {
        $header = [
            ['label' => 'Home', 'url_or_route' => '/', 'sort_order' => 0],
            ['label' => 'About', 'url_or_route' => '/about', 'sort_order' => 1],
            ['label' => 'Services', 'url_or_route' => '/services', 'sort_order' => 2],
            ['label' => 'Projects', 'url_or_route' => '/projects', 'sort_order' => 3],
            ['label' => 'Process & Packages', 'url_or_route' => '/process', 'sort_order' => 4],
            ['label' => 'Contact', 'url_or_route' => '/contact', 'sort_order' => 5],
        ];

        $footerCol1 = [
            ['label' => 'Home', 'url_or_route' => '/', 'sort_order' => 0],
            ['label' => 'About Us', 'url_or_route' => '/about', 'sort_order' => 1],
            ['label' => 'Services', 'url_or_route' => '/services', 'sort_order' => 2],
            ['label' => 'Projects', 'url_or_route' => '/projects', 'sort_order' => 3],
            ['label' => 'Process & Packages', 'url_or_route' => '/process', 'sort_order' => 4],
            ['label' => 'Contact', 'url_or_route' => '/contact', 'sort_order' => 5],
        ];

        $footerCol2 = [
            ['label' => 'Full Home Interiors', 'url_or_route' => '/services', 'sort_order' => 0],
            ['label' => 'Modular Kitchens', 'url_or_route' => '/services', 'sort_order' => 1],
            ['label' => 'Wardrobes & Furniture', 'url_or_route' => '/services', 'sort_order' => 2],
            ['label' => 'Commercial & Office', 'url_or_route' => '/services', 'sort_order' => 3],
        ];

        $footerCol3 = [
            ['label' => 'Privacy Policy', 'url_or_route' => '#', 'sort_order' => 0],
            ['label' => 'Terms of Service', 'url_or_route' => '#', 'sort_order' => 1],
            ['label' => 'Warranty Info', 'url_or_route' => '#', 'sort_order' => 2],
        ];

        $all = array_merge(
            $this->tag($header, 'header'),
            $this->tag($footerCol1, 'footer_col_1'),
            $this->tag($footerCol2, 'footer_col_2'),
            $this->tag($footerCol3, 'footer_col_3')
        );

        foreach ($all as $item) {
            NavigationItem::updateOrCreate(
                ['location' => $item['location'], 'label' => $item['label']],
                $item
            );
        }
    }

    private function tag(array $items, string $location): array
    {
        return array_map(function ($item) use ($location) {
            $item['location'] = $location;
            $item['is_active'] = true;
            $item['open_new_tab'] = false;
            return $item;
        }, $items);
    }
}
