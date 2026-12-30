<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            'description' => fake()->words(2, true),
            'income' => fake()->boolean(),
            'fixed' => fake()->boolean(),
            'installmented' => fake()->boolean(),
        ];
    }

    /**
     * Cria e persiste 10 categorias de uma vez.
     */
    public function createTen(array $attributes = []): Collection
    {
        return $this->count(10)->create($attributes);
    }

    /**
     * Cria N categorias (padrão: 10) e persiste no banco.
     */
    public function batch(int $count = 10, array $attributes = []): Collection
    {
        return $this->count($count)->create($attributes);
    }
}
