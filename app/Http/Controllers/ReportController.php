<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'waste_type' => 'required',
            'estimated_amount' => 'required',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        $photoPath = $request
            ->file('photo')
            ->store('reports', 'public');

        Report::create([
            'user_id' => Auth::id(),

            'title' => $request->title,
            'description' => $request->description,
            'waste_type' => $request->waste_type,
            'estimated_amount' => $request->estimated_amount,

            'photo' => $photoPath,

            'latitude' => $request->latitude,
            'longitude' => $request->longitude,

            'status' => 'pending',
        ]);

        return redirect()
            ->route('reports.create')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function adminIndex()
    {
        $reports = Report::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view(
            'admin.reports.index',
            compact('reports')
        );
    }

    public function approve(Report $report)
    {
        $report->update([
            'status' => 'approved'
        ]);

        return back()
            ->with(
                'success',
                'Laporan berhasil disetujui.'
            );
    }

    public function reject(Report $report)
    {
        $report->update([
            'status' => 'rejected'
        ]);

        return back()
            ->with(
                'success',
                'Laporan ditolak.'
            );
    }

    public function publicIndex()
    {
        $reports = Report::with('user')
            ->with(['cleanups' => function ($query) {
                $query->where('status', 'pending')
                    ->whereNotNull('description')
                    ->where('description', '!=', '')
                    ->with('user')
                    ->latest();
            }])
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view(
            'reports.index',
            compact('reports')
        );
    }
}
