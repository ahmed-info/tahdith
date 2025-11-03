<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Section>
 */
class SectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sections = ['سياسة', 'اقتصاد', 'فن', 'رياضة', 'تكنولوجيا','محلية','عربية'];

        return [
            'title' => $this->faker->randomElement($sections),
        ];
    }
}
