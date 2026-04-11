<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;

class DashboardController extends Controller
{
    public function index()
    {
        $heroesCount = Hero::count();

        return view('admin.dashboard.index', compact('heroesCount'));
    }
}