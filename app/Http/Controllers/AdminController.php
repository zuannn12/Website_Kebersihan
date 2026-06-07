<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Report;
use App\Models\Cleanup;
use App\Models\Voucher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = DB::table('users')->count();
        $totalReports = DB::table('reports')->count();
        $totalCleanups = DB::table('cleanups')->count();
        $totalRewards = DB::table('vouchers')->count();
        $reportApproved = DB::table('reports')->where('status', 'approved')->count();
        $reportPending = DB::table('reports')->where('status', 'pending')->count();
        $reportRejected = DB::table('reports')->where('status', 'rejected')->count();
        $cleanupApproved = DB::table('cleanups')->where('status', 'approved')->count();
        $cleanupPending = DB::table('cleanups')->where('status', 'pending')->count();
        $cleanupRejected = DB::table('cleanups')->where('status', 'rejected')->count();
        $voucherUnused = DB::table('vouchers')->where('status', 'unused')->count();
        $voucherUsed = DB::table('vouchers')->where('status', 'used')->count();

        $reportsPerMonth = [];
            for ($month = 1; $month <= 12; $month++) {
                $reportsPerMonth[] = DB::table('reports')
                    ->whereMonth('created_at', $month)
                    ->count();
            }

        $topContributors = User::orderByDesc('points')->take(5)->get();

        return view(
            'admin.dashboard',
            compact(
                'totalUsers',
                'totalReports',
                'totalCleanups',
                'totalRewards',
                'reportApproved',
                'reportPending',
                'reportRejected',
                'cleanupApproved',
                'cleanupPending',
                'cleanupRejected',
                'reportsPerMonth',
                'topContributors',
                'voucherUnused',
                'voucherUsed',
            )
        );
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return view(
            'admin.users',
            compact('users')
        );
    }

    public function editPoints(User $user)
    {
        return view(
            'admin.edit-points',
            compact('user')
        );
    }

    public function updatePoints(Request $request, User $user)
    {
        $request->validate([
            'points' => 'required|integer|min:0'
        ]);

        $user->points = $request->points;
        $user->save();

        return redirect()
            ->route('admin.users')
            ->with(
                'success',
                'Poin berhasil diperbarui.'
            );
    }

    public function history()
    {
        $reports = Report::with('user')
            ->latest()
            ->get();

        $cleanups = Cleanup::with([
            'user',
            'report'
        ])
            ->latest()
            ->get();

        $vouchers = Voucher::with([
            'user',
            'reward'
        ])
            ->latest()
            ->get();

        $activities = [];

        foreach ($reports as $report) {
            $activities[] = [
                'date' => $report->created_at,
                'user' => $report->user->name,
                'activity' => 'Membuat laporan: ' . $report->title,
            ];
        }

        foreach ($cleanups as $cleanup) {
            $activities[] = [
                'date' => $cleanup->created_at,
                'user' => $cleanup->user->name,
                'activity' => 'Melakukan aksi bersih: ' . $cleanup->report->title,
            ];
        }

        foreach ($vouchers as $voucher) {
            $activities[] = [
                'date' => $voucher->created_at,
                'user' => $voucher->user->name,
                'activity' => 'Menukar reward: ' . $voucher->reward->name,
            ];
        }

        usort($activities, function ($a, $b) {
            return $b['date']->timestamp <=> $a['date']->timestamp;
        });

        return view(
            'admin.history',
            compact('activities')
        );
    }

    public function generateReport()
    {
        $totalUsers = DB::table('users')->count();
        $totalReports = DB::table('reports')->count();
        $totalCleanups = DB::table('cleanups')->count();
        $totalRewards = DB::table('vouchers')->count();

        $pdf = Pdf::loadView(
            'admin.report-pdf',
            compact(
                'totalUsers',
                'totalReports',
                'totalCleanups',
                'totalRewards'
            )
        );

        return $pdf->download(
            'laporan-kebersihan.pdf'
        );
    }
}
