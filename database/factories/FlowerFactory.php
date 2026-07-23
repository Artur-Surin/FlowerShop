<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Flower;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FlowerFactory extends Factory
{
    protected $model = Flower::class;

    public function definition(): array
    {
        $name = $this->faker->words(3, true);
        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'variety' => $this->faker->word(),
            'color' => $this->faker->safeColorName(),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 100, 2000),
            'old_price' => null,
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'image_path' => 'flowers/dummy.jpg',
            'is_active' => true,
        ];
    }
}
