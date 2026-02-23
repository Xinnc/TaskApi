<?php

namespace Database\Factories;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Sale::class;
    public function definition(): array
    {
        return [
            'sold_at' => $this->faker->dateTimeThisYear(),
            'amount' => $this->faker->randomFloat(2, 10, 10000),
            'product_name' => $this->faker->word() . ' ' . $this->faker->word(),
        ];
    }
}
