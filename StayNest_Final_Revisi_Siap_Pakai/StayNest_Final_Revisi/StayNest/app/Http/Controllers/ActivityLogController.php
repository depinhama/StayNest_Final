<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('created_at', [$request->input('dari'), $request->input('sampai')]);
        }

        $activityLogs = $query->paginate(20)->withQueryString();

        return view('dashboard-pemilik.aktivitas.index', compact('activityLogs'));
    }
}
