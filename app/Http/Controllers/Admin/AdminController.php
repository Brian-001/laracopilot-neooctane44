<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $totalUsers = User::count();
        $activeUsers = User::where('email_verified_at', '!=', null)->count();
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('admin.dashboard', compact('totalUsers', 'activeUsers', 'recentUsers'));
    }
}