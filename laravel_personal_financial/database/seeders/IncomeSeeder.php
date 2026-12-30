<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Income;

class IncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Cria 10 receitas
        Income::factory()->count(10)->create();

        // Cria 6 receitas recebidas e 4 pendentes
        Income::factory()->count(6)->received()->create();
        Income::factory()->count(4)->pending()->create();

        // Cria uma receita parcelada em 3x (parcela 1 de 3)
        Income::factory()->installmented(3, 1)->create();
    }
}
