<?php

namespace Database\Factories;

use App\Models\Option;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Option>
 */
class OptionFactory extends Factory
{
    protected $model = Option::class;

    public function definition(): array
    {
        $isAttachment = fake()->boolean(50);

        return [
            'article_number' => $isAttachment
                ? 'ATT-' . fake()->unique()->numberBetween(1000, 9999)
                : 'OPT-' . fake()->unique()->numberBetween(1000, 9999),
            'name' => $isAttachment
                ? fake()->randomElement(['Schaufel', 'Palettengabel', 'Schneeschild', 'Greifer', 'Kehrmaschine']) . ' ' . fake()->numberBetween(120, 220) . ' cm'
                : fake()->randomElement(['LED Arbeitsscheinwerfer', 'DAB+ Radio', 'Kabinenheizung', 'Rundumleuchte', 'Luftgefederter Sitz']),
            'category' => $isAttachment
                ? fake()->randomElement(['Schaufeln', 'Gabeln', 'Winterdienst', 'Greifer'])
                : fake()->randomElement(['Beleuchtung', 'Komfort', 'Sicherheit']),
            'price' => fake()->randomFloat(2, 200, 3000),
            'is_attachment' => $isAttachment,
            'image_path' => null,
        ];
    }

    public function attachment(): static
    {
        return $this->state(fn() => [
            'article_number' => 'ATT-' . fake()->unique()->numberBetween(1000, 9999),
            'is_attachment' => true,
            'category' => fake()->randomElement(['Schaufeln', 'Gabeln', 'Winterdienst', 'Greifer']),
        ]);
    }

    public function extraOption(): static
    {
        return $this->state(fn() => [
            'article_number' => 'OPT-' . fake()->unique()->numberBetween(1000, 9999),
            'is_attachment' => false,
            'category' => fake()->randomElement(['Beleuchtung', 'Komfort', 'Sicherheit']),
        ]);
    }
}