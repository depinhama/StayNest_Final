<?php

namespace App\Http\Controllers;

use App\Models\Unit;

class HomeController extends Controller
{
    public function index()
    {
        $units = Unit::with(['properti', 'photos'])
            ->where('status', 'tersedia')
            ->latest()
            ->take(12)
            ->get();

        return view('beranda', compact('units'));
    }
}
