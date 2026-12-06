<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $total     = User::pengurus()->count();
        $perRole   = User::where('role', '!=', 'admin')
                        ->selectRaw('role, COUNT(*) as total')
                        ->groupBy('role')->pluck('total', 'role');
        $terbaru   = User::where('role', '!=', 'admin')->latest()->take(5)->get();

        return view('admin.dashboard', compact('total', 'perRole', 'terbaru'));
    }
}