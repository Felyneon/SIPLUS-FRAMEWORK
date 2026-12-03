<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $isPengelola = (int) $request->user()->roleId() === Role::PENGELOLA;

        $activities = ActivityLog::with('user')
    ->where('action', 'like', 'peminjaman.%')
    ->when(! $isPengelola, function ($query) use ($request) {
        $query->where('user_id', $request->user()->id);
    })
    ->latest()
    ->paginate(15);

        return view('aktivitas.index', compact('activities', 'isPengelola'));
    }
}
