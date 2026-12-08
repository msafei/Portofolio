<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Jane Doe',
                'role' => 'Product Manager, Example Co.',
                'quote' => 'Delivered a clean, maintainable product on time and communicated clearly throughout.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'John Smith',
                'role' => 'Founder, Example Startup',
                'quote' => 'Great communication and solid engineering. Would work together again.',
                'rating' => 5,
                'is_featured' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                ['name' => $t['name'], 'role' => $t['role']],
                $t
            );
        }
    }
}