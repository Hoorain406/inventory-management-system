<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected array $names = [
        'Electronics', 'Office Supplies', 'Kitchenware', 'Hardware & Tools',
        'Furniture', 'Apparel', 'Sporting Goods', 'Stationery',
        'Cleaning Supplies', 'Automotive Parts', 'Packaging Materials', 'Footwear',
    ];

    protected array $descriptions = [
        'Everyday items kept in stock for regular orders.',
        'Popular category with steady turnover.',
        'Restocked on a weekly delivery schedule.',
        'Includes both standard and premium product lines.',
        'Sourced from multiple approved suppliers.',
    ];

    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement($this->names);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->randomElement($this->descriptions),
        ];
    }
}
