<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Expense;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Cria 10 despesas
        Expense::factory()->count(10)->create();

        // Cria 5 despesas pagas e 5 pendentes
        Expense::factory()->count(5)->paid()->create();
        Expense::factory()->count(5)->unpaid()->create();

        // Cria uma despesa parcelada em 10x (parcela 2 de 10)
        Expense::factory()->installmented(10, 2)->create();
    }
}
