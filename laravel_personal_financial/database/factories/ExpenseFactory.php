<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Expense::class;

    public function definition(): array
    {
        $test = fake()->boolean(20);
        $isPaid = fake()->boolean(70);
        $dueDate = fake()->dateTimeBetween('-1 month', '+1 month');
        $isInstallmented = fake()->boolean(30);
        $installmentNumbers = $isInstallmented ? fake()->numberBetween(2, 12) : null;
        $installment = $isInstallmented ? fake()->numberBetween(1, $installmentNumbers) : null;

        return [
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'description' => fake()->words(3, true),
            'amount' => fake()->randomFloat(2, 15, 3500),
            'paid_date' => $isPaid ? fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d') : null,
            'due_date' => $dueDate->format('Y-m-d'),
            'is_paid' => $isPaid,
            'test' => $test,
            'notes' => fake()->optional(0.4)->sentence(),
            'installment_numbers' => $installmentNumbers,
            'installment' => $installment,
        ];
    }

    /**
     * Despesa já paga.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_paid' => true,
            'paid_date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
        ]);
    }

    /**
     * Despesa pendente (não paga).
     */
    public function unpaid(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_paid' => false,
            'paid_date' => null,
        ]);
    }

    /**
     * Despesa parcelada.
     */
    public function installmented(int $total = 6, int $current = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'installment_numbers' => $total,
            'installment' => min($current, $total),
        ]);
    }
}
