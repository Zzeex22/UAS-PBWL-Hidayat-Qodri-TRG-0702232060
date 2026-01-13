<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        $totalEvent = DB::table('events')->count();

        return view('dashboard', compact('totalEvent'));
    }
}
