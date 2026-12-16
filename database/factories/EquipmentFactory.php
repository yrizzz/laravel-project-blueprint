<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'EQ-'.fake()->unique()->numerify('####'),
            'name' => fake()->words(2, true),
            'category_id' => Category::factory(),
            'status' => Equipment::STATUS_ACTIVE,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => Equipment::STATUS_INACTIVE]);
    }
}
