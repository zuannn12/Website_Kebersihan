<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $reports = $user->reports()->latest()->get();
        $cleanups = $user->cleanups()->with('report')->latest()->get();
        $vouchers = $user->vouchers()->with('reward')->latest()->get();

        return view('history.index', compact('reports', 'cleanups', 'vouchers'));
    }
}
