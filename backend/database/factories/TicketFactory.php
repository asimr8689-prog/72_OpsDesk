<?php

namespace Database\Factories;

use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ticket_number' => 'TCK-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
            'subject' => fake()->sentence(6),
            'description' => fake()->paragraph(),
            'category_id' => TicketCategory::factory(),
            'created_by' => User::factory(),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'status' => fake()->randomElement(['open', 'in_progress', 'on_hold', 'resolved', 'closed']),
        ];
    }
}
