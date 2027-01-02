<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function dashboard()
    {
        return view('dashboard', [
            'title'=>env('DASHBOARD_SCREEN_NAME'),
            'icon'=> 'components.icons.dashboard',
            'bg'=> 'bg-light'
            ]);
    }

}
