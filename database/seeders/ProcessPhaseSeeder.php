<?php

namespace Database\Seeders;

use App\Models\ProcessPhase;
use Illuminate\Database\Seeder;

class ProcessPhaseSeeder extends Seeder
{
    public function run(): void
    {
        $phases = [
            ['step_number' => 1, 'title' => 'Consultation & Brief', 'description' => 'We meet you (virtually or on-site), discuss your lifestyle, needs, budget, and timeline.'],
            ['step_number' => 2, 'title' => 'Site Measurement', 'description' => 'Precise site measurements and photographs to create accurate as-built drawings.'],
            ['step_number' => 3, 'title' => 'Mood Boards', 'description' => 'Curated material, color, and texture boards to lock the design direction.'],
            ['step_number' => 4, 'title' => '3D Renders', 'description' => 'Photorealistic 3D visualizations of every room so you can see the space before execution.'],
            ['step_number' => 5, 'title' => 'BOQ Approval', 'description' => 'A transparent Bill of Quantities with itemized costs — no hidden charges.'],
            ['step_number' => 6, 'title' => 'Execution', 'description' => 'Factory fabrication and supervised on-site execution with weekly progress updates.'],
            ['step_number' => 7, 'title' => 'QA Checks', 'description' => 'Rigorous quality-assurance checks at every milestone before closing up walls and joinery.'],
            ['step_number' => 8, 'title' => 'Handover', 'description' => 'Final styling, snagging, and a seamless handover of your heaven place.'],
        ];

        foreach ($phases as $index => $phase) {
            ProcessPhase::updateOrCreate(
                ['step_number' => $phase['step_number']],
                [
                    'title' => $phase['title'],
                    'description' => $phase['description'],
                    'duration_text' => null,
                    'icon_key' => null,
                    'sort_order' => $index,
                    'is_active' => true,
                ]
            );
        }
    }
}
