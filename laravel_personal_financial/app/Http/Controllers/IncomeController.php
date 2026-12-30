<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IncomeController extends Controller
{
    //
    
    public function income()
    {
        return view('income', ['title'=>env('INCOME_SCREEN_NAME')]);
    }
}
