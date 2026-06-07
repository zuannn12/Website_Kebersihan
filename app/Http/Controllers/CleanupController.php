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

            'before_photo' => 'required|string',

            'after_photo' => 'required|string',

            'description' => 'nullable|string|max:1000',

            'latitude' => 'required',

            'longitude' => 'required',
        ]);

        $beforeImage = $request->before_photo;

        $beforeImage = preg_replace(
            '#^data:image/\w+;base64,#i',
            '',
            $beforeImage
        );

        $beforeImage = base64_decode($beforeImage);

        $beforeFileName =
            'before_' .
            time() .
            '.jpg';

        file_put_contents(
            storage_path(
                'app/public/cleanups/before/' .
                $beforeFileName
            ),
            $beforeImage
        );

        $beforePhoto =
            'cleanups/before/' .
            $beforeFileName;

        $afterImage = $request->after_photo;

        $afterImage = preg_replace(
            '#^data:image/\w+;base64,#i',
            '',
            $afterImage
        );

        $afterImage = base64_decode($afterImage);

        $afterFileName =
            'after_' .
            time() .
            '.jpg';

        file_put_contents(
            storage_path(
                'app/public/cleanups/after/' .
                $afterFileName
            ),
            $afterImage
        );

        $afterPhoto =
            'cleanups/after/' .
            $afterFileName;

        Cleanup::create([

            'report_id' => $request->report_id,

            'user_id' => Auth::id(),

            'before_photo' => $beforePhoto,

            'after_photo' => $afterPhoto,

            'description' => $request->description,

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
