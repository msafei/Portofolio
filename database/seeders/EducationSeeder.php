<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Education;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $educations = [
            [
                'institution' => 'Example University',
                'degree' => 'Bachelor of Computer Science',
                'field_of_study' => 'Computer Science',
                'year_range' => '2018 - 2022',
                'description' => 'Focused on software engineering, algorithms, and modern web technologies.',
                'is_present' => false,
                'sort_order' => 1,
            ],
            [
                'institution' => 'Example Bootcamp',
                'degree' => 'Full-Stack Web Development',
                'field_of_study' => null,
                'year_range' => '2022 - 2023',
                'description' => 'Intensive hands-on program covering modern web stacks.',
                'is_present' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($educations as $edu) {
            Education::updateOrCreate(
                ['institution' => $edu['institution'], 'degree' => $edu['degree']],
                $edu
            );
        }
    }
}