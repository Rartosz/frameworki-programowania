<?php

namespace Database\Factories;

use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Generuje losowe oferty – używane w testach.
 *
 * @extends Factory<Offer>
 */
class OfferFactory extends Factory
{
    public function definition(): array
    {
        $min = fake()->numberBetween(5, 12) * 1000;

        return [
            'title' => fake()->randomElement([
                'Analityk laboratoryjny', 'Młodszy biotechnolog', 'Specjalista ds. kontroli jakości',
                'Diagnosta laboratoryjny', 'Bioinformatyk', 'Technik laboratorium mikrobiologicznego',
            ]),
            'company' => fake()->company(),
            'city' => fake()->randomElement(Offer::CITIES),
            'category' => fake()->randomElement(Offer::CATEGORIES),
            'contract_type' => fake()->randomElement(Offer::CONTRACT_TYPES),
            'salary_min' => $min,
            'salary_max' => $min + 2000,
            'description' => fake()->paragraphs(2, true),
        ];
    }
}
