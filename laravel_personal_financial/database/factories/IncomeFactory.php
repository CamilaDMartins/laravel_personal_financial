<?php

namespace Database\Factories;

use App\Models\Income;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * @extends Factory<Income>
 */
class IncomeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Income::class;

    public function definition(): array
    {
        $test = fake()->boolean(20);
        $isPaid = fake()->boolean(75);
        $dueDate = fake()->dateTimeBetween('-1 month', '+1 month');
        $isInstallmented = fake()->boolean(20);
        $installmentNumbers = $isInstallmented ? fake()->numberBetween(2, 6) : null;
        $installment = $isInstallmented ? fake()->numberBetween(1, $installmentNumbers) : null;

        return [
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'description' => fake()->words(3, true),
            'amount' => fake()->randomFloat(2, 100, 10000),
            'paid_date' => $isPaid ? fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d') : null,
            'due_date' => $dueDate->format('Y-m-d'),
            'is_paid' => $isPaid,
            'test' => $test,
            'notes' => fake()->optional(0.35)->sentence(),
            'installment_numbers' => $installmentNumbers,
            'installment' => $installment,
        ];
    }

    /**
     * Receita já recebida/compensada.
     */
    public function received(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_paid' => true,
            'paid_date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
        ]);
    }

    /**
     * Receita pendente/a receber.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_paid' => false,
            'paid_date' => null,
        ]);
    }

    /**
     * Receita parcelada.
     */
    public function installmented(int $total = 3, int $current = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'installment_numbers' => $total,
            'installment' => min($current, $total),
        ]);
    }
}
