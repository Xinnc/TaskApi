<?php

namespace Database\Factories;

use App\Models\Income;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Income>
 */
class IncomeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Income::class;

    public function definition(): array
    {
        return [
            'received_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'amount' => $this->faker->randomFloat(2, 1000, 150000),
            'source' => $this->faker->randomElement([
                'card',
                'cash',
            ]),
        ];
    }
}
