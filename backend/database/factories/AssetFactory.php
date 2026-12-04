<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['hardware', 'software']);

        return [
            'asset_tag' => 'AST-'.fake()->unique()->numerify('#####'),
            'name' => $type === 'hardware'
                ? fake()->randomElement(['Dell Latitude 5440', 'HP EliteBook 840', 'Dell UltraSharp Monitor', 'Logitech MX Keys', 'iPhone 14'])
                : fake()->randomElement(['Microsoft 365 License', 'Adobe Creative Cloud', 'Windows 11 Pro License', 'Zoom Pro License']),
            'type' => $type,
            'category' => $type === 'hardware' ? fake()->randomElement(['laptop', 'monitor', 'peripheral', 'phone']) : 'license',
            'manufacturer' => $type === 'hardware' ? fake()->randomElement(['Dell', 'HP', 'Apple', 'Logitech']) : fake()->randomElement(['Microsoft', 'Adobe', 'Zoom']),
            'model' => fake()->bothify('Model-####'),
            'serial_number' => strtoupper(fake()->bothify('SN-????-####')),
            'purchase_date' => fake()->dateTimeBetween('-3 years', '-1 month'),
            'purchase_cost' => fake()->randomFloat(2, 50, 2500),
            'warranty_expires_at' => fake()->dateTimeBetween('now', '+2 years'),
            'status' => 'available',
        ];
    }
}
