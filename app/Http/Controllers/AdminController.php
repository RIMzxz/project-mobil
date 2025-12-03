<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mobil;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalMobils = Mobil::count();
        $mobilsTersedia = Mobil::where('tersedia', true)->count();
        $totalUsers = User::count();
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMobils',
            'mobilsTersedia',
            'totalUsers',
            'recentUsers'
        ));
    }

    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        return view('admin.reports');
    }
}