<?php

namespace Database\Factories;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stock>
 */
class StockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Stock::class;

    public function definition(): array
    {
        return [
            'stock_date' => $this->faker->dateTimeBetween('-3 days', 'now')->format('Y-m-d'),
            'warehouse_code' => $this->faker->randomElement(['WH-MSK', 'WH-SPB', 'WH-EKB', 'WH-NOV']),
            'product_sku' => strtoupper($this->faker->bothify('???-#####')),
            'quantity' => $this->faker->numberBetween(0, 500),
        ];
    }
}
