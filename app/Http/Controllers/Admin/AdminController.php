<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalUsers'   => User::count(),
            'blockedUsers' => User::where('is_blocked', true)->count(),
            'users'        => User::latest()->get(),
        ]);
    }
}