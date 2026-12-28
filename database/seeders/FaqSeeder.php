<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['question' => 'How long does a full home interior project take?', 'answer' => 'A typical 3BHK takes about 8–12 weeks from design sign-off to handover, depending on scope and material lead times.', 'category' => 'Timelines'],
            ['question' => 'How is pricing structured?', 'answer' => 'We quote per square foot based on the package tier and material selection. All pricing is itemized in a transparent BOQ before execution begins.', 'category' => 'Pricing'],
            ['question' => 'Do you provide warranties?', 'answer' => 'Yes. Workmanship warranties range from 1 to 5 years depending on the package, and material warranties follow the brand/vendor terms.', 'category' => 'Warranty'],
            ['question' => 'Will you supervise the site?', 'answer' => "Yes — a dedicated site supervisor visits weekly and shares photo/video progress updates so you're always informed.", 'category' => 'Supervision'],
            ['question' => 'Can I customize the design?', 'answer' => 'Absolutely. Every layout, material, and finish is customized to your brief, lifestyle, and budget — nothing is off-the-shelf.', 'category' => 'Customization'],
            ['question' => 'Do you do Vastu-compliant planning?', 'answer' => 'Yes. We offer Vastu-compliant space planning alongside 3D visualization on request.', 'category' => 'Vastu'],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'category' => $faq['category'],
                    'sort_order' => $index,
                    'is_active' => true,
                ]
            );
        }
    }
}
