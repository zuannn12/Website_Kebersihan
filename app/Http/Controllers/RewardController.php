<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::all();

        return view(
            'rewards.index',
            compact('rewards')
        );
    }

    public function redeem(Reward $reward)
    {
        $user = Auth::user();

        if (
            $user->points <
            $reward->required_points
        ) {
            return back()->with(
                'error',
                'Poin tidak mencukupi.'
            );
        }

        $user->decrement(
            'points',
            $reward->required_points
        );

        Voucher::create([

            'user_id' => $user->id,

            'reward_id' => $reward->id,

            'voucher_code' =>
                'GRN-' . strtoupper(Str::random(8)),

            'status' => 'unused',
        ]);

        return back()->with(
            'success',
            'Voucher berhasil ditukar.'
        );
    }
}
