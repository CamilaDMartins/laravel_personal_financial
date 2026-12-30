<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    //    
    public function expense()
    {
        return view('expense', ['title'=>env('EXPENSE_SCREEN_NAME')]);
    }
}
