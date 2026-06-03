<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Cleanup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CleanupController extends Controller
{
    public function create(Report $report)
    {
        return view(
            'cleanups.create',
            compact('report')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:reports,id',

            'before_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'after_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'latitude' => 'required',

            'longitude' => 'required',
        ]);

        $beforePhoto = $request
            ->file('before_photo')
            ->store('cleanups/before', 'public');

        $afterPhoto = $request
            ->file('after_photo')
            ->store('cleanups/after', 'public');

        Cleanup::create([

            'report_id' => $request->report_id,

            'user_id' => Auth::id(),

            'before_photo' => $beforePhoto,

            'after_photo' => $afterPhoto,

            'latitude' => $request->latitude,

            'longitude' => $request->longitude,

            'status' => 'pending',
        ]);

        return redirect('/reports')
            ->with(
                'success',
                'Bukti aksi berhasil dikirim.'
            );
    }

    public function adminIndex()
    {
        $cleanups = Cleanup::with([
            'user',
            'report'
        ])
        ->where('status', 'pending')
        ->latest()
        ->get();

        return view(
            'admin.cleanups.index',
            compact('cleanups')
        );
    }

    public function approve(Cleanup $cleanup)
    {
        $cleanup->update([
            'status' => 'approved'
        ]);

        $cleanup->user->increment(
            'points',
            50
        );

        return back()->with(
            'success',
            'Aksi berhasil disetujui.'
        );
    }

    public function reject(Cleanup $cleanup)
    {
        $cleanup->update([
            'status' => 'rejected'
        ]);

        return back()->with(
            'success',
            'Aksi ditolak.'
        );
    }
}
