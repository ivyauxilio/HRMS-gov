<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveCredit;
use Carbon\Carbon;

class LeaveCreditsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $credits = LeaveCredit::where('user_id', $user->id)->get()->keyBy('leave_type');

        $accrued = $this->calculateMonthlyCredits($user->regularized_at);

        return response()->json([
            'vacation_leave' => [
                'total'   => $accrued['vacation'],
                'used'    => $credits['vacation']->used_credits ?? 0,
                'balance' => max(0, $accrued['vacation'] - ($credits['vacation']->used_credits ?? 0)),
            ],
            'sick_leave' => [
                'total'   => $accrued['sick'],
                'used'    => $credits['sick']->used_credits ?? 0,
                'balance' => max(0, $accrued['sick'] - ($credits['sick']->used_credits ?? 0)),
            ]
        ]);
    }
    private function calculateMonthlyCredits($regularizedDate): array
    {
        if (!$regularizedDate) {
            return [
                'vacation' => 0,
                'sick' => 0,
            ];
        }

        $start = \Carbon\Carbon::parse($regularizedDate)->startOfMonth();
        $now = \Carbon\Carbon::now()->startOfMonth();

        if ($now < $start) {
            return [
                'vacation' => 0,
                'sick' => 0,
            ];
        }

        $months = $start->diffInMonths($now);

        return [
            'vacation' => $months * 1.25,
            'sick'     => $months * 1.25,
        ];
    }
    
    private function calculateAccruedCredits($regularizedDate): float
    {
        if (!$regularizedDate) return 0;

        $start = Carbon::parse($regularizedDate)->startOfMonth();
        $now = Carbon::now()->startOfMonth();

        if ($now < $start) return 0;

        return $start->diffInMonths($now) * 1.25;
    }

}