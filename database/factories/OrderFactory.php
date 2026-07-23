<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'customer_name' => $this->faker->name(),
            'customer_phone' => $this->faker->phoneNumber(),
            'delivery_address' => $this->faker->address(),
            'delivery_date' => $this->faker->date(),
            'delivery_time' => $this->faker->time('H:i'),
            'total_price' => $this->faker->randomFloat(2, 500, 5000),
            'status' => 'pending',
            'notes' => $this->faker->sentence(),
        ];
    }
}
