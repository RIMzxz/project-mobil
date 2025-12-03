<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $totalMobils = Mobil::count();
        $mobilsTersedia = Mobil::where('tersedia', true)->count();
        $totalUsers = User::count();
        $recentMobils = Mobil::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalMobils',
            'mobilsTersedia',
            'totalUsers',
            'recentMobils'
        ));
    }
}