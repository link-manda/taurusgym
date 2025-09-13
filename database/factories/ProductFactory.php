<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected static $productNames = [
        'Teh Pucuk',
        'Aqua',
        'Pocari Sweat',
        'Buavita Jambu',
        'Extra Joss',
        'Good Day Coffee',
        'Tango Wafer',
        'Chitato',
        'Oreo',
        'Indomie Goreng',
        'Indomie Soto',
        'Silverqueen',
        'Kopiko',
        'Sprite',
        'Coca Cola',
        'Fanta Strawberry',
        'Mizone',
        'Sari Roti',
        'Yakult',
        'Milo',
        'Ultra Milk Coklat',
        'Ultra Milk Stroberi',
        'Fruit Tea Apel',
        'Fruit Tea Blackcurrant',
        'Teh Botol Sosro',
        'You C1000',
        'Vit C1000 Lemon',
        'Good Day Cappuccino',
        'Torabika Susu',
        'Energen Vanila',
        'Energen Coklat',
        'Top Coffee',
        'Big Cola',
        'Ichitan Thai Tea',
        'Lays',
        'Piattos',
        'Qtela Singkong',
        'Roma Malkist',
        'Roma Kelapa',
        'Nabati Wafer',
        'Nextar Brownies',
        'Astor Coklat',
        'Cheetos',
        'Taro Net',
        'Biskuat',
        'Good Time Cookies',
        'TimTam',
        'KitKat',
        'Tango Drink'
    ];

    public function definition(): array
    {
        // Ambil nama unik satu per satu dari array di atas
        $name = array_shift(static::$productNames);

        return [
            'sku' => $this->faker->unique()->numerify('SKU#####'),
            'name' => $name,
            'description' => $this->faker->sentence(8),
            'purchase_price' => $this->faker->numberBetween(1000, 10000),
            'selling_price' => $this->faker->numberBetween(2000, 15000),
            'quantity' => $this->faker->numberBetween(0, 100),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
