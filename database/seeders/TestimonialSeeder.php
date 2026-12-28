<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['client_name' => 'Neha & Arjun Mehta', 'location' => 'Bandra, Mumbai', 'rating' => 5, 'quote' => 'Gyanman Interiors turned our 3BHK into exactly the heaven place we dreamed of. The 3D renders were spot-on and delivery was on time.', 'project_label' => '3BHK Apartment'],
            ['client_name' => 'Rohan Kapoor', 'location' => 'Koramangala, Bangalore', 'rating' => 5, 'quote' => 'The modular kitchen is stunning — every detail thought through. Highly recommend for anyone looking for a turnkey home.', 'project_label' => 'Modular Kitchen'],
            ['client_name' => 'Simran Singh', 'location' => 'Jubilee Hills, Hyderabad', 'rating' => 4, 'quote' => 'Professional, transparent pricing, and superb material quality. Our office space now feels premium and productive.', 'project_label' => 'Office Studio'],
        ];

        foreach ($testimonials as $index => $t) {
            Testimonial::updateOrCreate(
                ['client_name' => $t['client_name']],
                [
                    'location' => $t['location'],
                    'rating' => $t['rating'],
                    'quote' => $t['quote'],
                    'project_label' => $t['project_label'],
                    'is_featured' => true,
                    'sort_order' => $index,
                    'is_active' => true,
                ]
            );
        }
    }
}
