<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Income;

class IncomeController extends Controller
{
    //
    
    public function income(Request $request)    
    {
        
        $firstDate = $request->query('first_date') ?: now()->startOfMonth()->format('Y-m-d');
        $lastDate  = $request->query('last_date')  ?: now()->endOfMonth()->format('Y-m-d');

        $incomes = Income::with('category')            
            ->when($firstDate, fn ($q) => $q->whereDate('due_date', '>=', $firstDate))
            ->when($lastDate, fn ($q) => $q->whereDate('due_date', '<=', $lastDate))           
            //->where('test', false)
            ->orderBy('due_date')
            ->get();

        $categories =   Category::where('income', true)
                        ->orderBy('description')
                        ->get();
        
        return view('income', [
            'title'=>env('INCOME_SCREEN_NAME'), 
            'categories'=> $categories, 
            'incomes'=>$incomes,
            'icon'=> 'components.icons.pig',
            'first_date'=> $firstDate,
            'last_date'=> $lastDate,
            'bg'=> 'bg-success'
        ]);
    }

}
