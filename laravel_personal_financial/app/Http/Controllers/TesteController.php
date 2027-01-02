<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class TesteController extends Controller
{
    //
    public function teste(Request $request)
    {
        $firstDate = $request->query('first_date') ?: now()->startOfMonth()->format('Y-m-d');
        $lastDate  = $request->query('last_date')  ?: now()->endOfMonth()->format('Y-m-d');

        $incomeQuery =  Income::query()
                        ->leftJoin('categories', 'categories.id', '=', 'incomes.category_id')
                        ->when($firstDate, fn ($q) => $q->whereDate('incomes.due_date', '>=', $firstDate))
                        ->when($lastDate, fn ($q) => $q->whereDate('incomes.due_date', '<=', $lastDate))
                        ->select([
                            'incomes.id',
                            'incomes.description',
                            'incomes.amount',
                            'incomes.due_date',
                            'incomes.is_paid',
                            'incomes.paid_date',
                            'incomes.test',
                            'incomes.installment',
                            'incomes.installment_numbers',
                            'categories.description as category_name',
                            'categories.income',
                            DB::raw("'income' as type"),
                        ]);

        $financeiro =   Expense::query()
                        ->leftJoin('categories', 'categories.id', '=', 'expenses.category_id')
                        ->when($firstDate, fn ($q) => $q->whereDate('expenses.due_date', '>=', $firstDate))
                        ->when($lastDate, fn ($q) => $q->whereDate('expenses.due_date', '<=', $lastDate))
                        ->select([
                            'expenses.id',
                            'expenses.description',
                            'expenses.amount',
                            'expenses.due_date',
                            'expenses.is_paid',
                            'expenses.paid_date',
                            'expenses.test',
                            'expenses.installment',
                            'expenses.installment_numbers',
                            'categories.description as category_name',
                            'categories.income',
                            DB::raw("'expense' as type"),
                        ])
                        ->unionAll($incomeQuery)
                        ->orderBy('due_date')
                        ->get();

        $categories_income =    Category::where('income', true)
                                ->orderBy('description')
                                ->get();

        $categories_expense =   Category::where('income', false)
                                ->orderBy('description')
                                ->get();
        
        return view('teste', [
            'title'=>env('TESTE_SCREEN_NAME'),
            'icon'=> 'components.icons.clipboard_graph',
            'categories_income'=> $categories_income, 
            'categories_expense'=> $categories_expense,
            'financeiro'=>$financeiro,
            'first_date'=> $firstDate,
            'last_date'=> $lastDate,
            'bg'=> 'bg-warning',
            ]);
    }
}
