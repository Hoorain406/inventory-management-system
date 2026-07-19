<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected array $productNames = [
        'Wireless Mouse', 'USB-C Cable', 'Steel Water Bottle', 'Cordless Drill',
        'Office Chair', 'LED Desk Lamp', 'Cotton T-Shirt', 'Yoga Mat',
        'Ballpoint Pen Pack', 'Bluetooth Speaker', 'Laptop Stand', 'Ceramic Mug',
        'Hammer', 'Notebook - A5', 'Running Shoes', 'Extension Cord',
        'Whiteboard Marker Set', 'Backpack', 'Safety Gloves', 'Shipping Boxes (Pack of 10)',
    ];

    protected array $descriptionTemplates = [
        'Standard stock item, sold individually.',
        'Popular with repeat customers, restocked regularly.',
        'Ships in original manufacturer packaging.',
        'Available in limited quantities per batch.',
        'Sourced from an approved supplier, checked on arrival.',
    ];

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->randomElement($this->productNames),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####??')),
            'description' => $this->faker->randomElement($this->descriptionTemplates),
            'price' => $this->faker->randomFloat(2, 5, 500),
            'quantity' => $this->faker->numberBetween(0, 100),
            'low_stock_threshold' => 10,
        ];
    }
}
