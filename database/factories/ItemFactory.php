<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),
            'name' => $this->faker->word,
            'description' => $this->faker->sentence,
            'code' => $this->faker->unique()->lexify('CODE???'),
            'status' => 'active',
        ];
    }
}
