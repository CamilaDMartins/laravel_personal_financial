<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    //

    public function incomeReport()
    {
        return view('reports.income', [
            'title'=>env('INCOME_REPORT_SCREEN_NAME'),
            'bg' => 'bg-warning',
            'icon'=> 'components.icons.graph_up',
            ]);
    }

    public function expenseReport()
    {
        return view('reports.expense', [
            'title'=>env('EXPENSE_REPORT_SCREEN_NAME'),
            'bg' => 'bg-warning',
            'icon'=> 'components.icons.graph_down',
            ]);
    }

    public function balanceReport()
    {
        return view('reports.balance', [
            'title'=>env('BALANCE_REPORT_SCREEN_NAME'),
            'bg' => 'bg-warning',
            'icon'=> 'components.icons.graph',
            ]);
    }
}
