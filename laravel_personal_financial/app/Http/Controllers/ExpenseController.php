<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Expense;

class ExpenseController extends Controller
{
    //    
    
    public function expense(Request $request)    
    {
        
        $firstDate = $request->query('first_date') ?: now()->startOfMonth()->format('Y-m-d');
        $lastDate  = $request->query('last_date')  ?: now()->endOfMonth()->format('Y-m-d');

        $expenses = Expense::with('category')            
            ->when($firstDate, fn ($q) => $q->whereDate('due_date', '>=', $firstDate))
            ->when($lastDate, fn ($q) => $q->whereDate('due_date', '<=', $lastDate))
            ->where('test', false)
            ->orderBy('due_date')
            ->get();

        $categories =   Category::where('income', false)
                        ->orderBy('description')
                        ->get();
        
        return view('expense', [
            'title'=>env('EXPENSE_SCREEN_NAME'), 
            'categories'=> $categories, 
            'expenses'=>$expenses,
            'icon'=> 'components.icons.dollar',
            'first_date'=> $firstDate,
            'last_date'=> $lastDate,
            'bg'=> 'bg-danger'
        ]);
    }
}
