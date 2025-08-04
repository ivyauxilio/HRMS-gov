<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\LeaveRequestDate;
use App\Models\Holiday;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'leave_dates'   => 'required|array|min:1',
            'leave_dates.*' => 'date|after_or_equal:today',
            'reason'        => 'nullable|string|max:1000',
        ]);

        
        // Get all declared holidays
        $holidays = Holiday::pluck('date')->map(fn($d) => Carbon::parse($d)->toDateString());


        $uniqueDates = collect($validated['leave_dates'])
        ->unique()
        ->map(fn($date) => Carbon::parse($date))
        ->filter(function ($date) use ($holidays) {
            return !$date->isWeekend() && !$holidays->contains($date->toDateString());
        })
        ->values();

        // Total working leave days requested
        $totalDays = $uniqueDates->count();
        
        if ($totalDays === 0) {
            return response()->json([
                'message' => 'No valid working days found (weekends/holidays excluded).',
            ], 422);
        }

        // $totalDays = $start->diffInDaysFiltered(function ($date) {
        //     return !$date->isWeekend(); // excludes Saturday & Sunday
        // }, $end->copy()->addDay()); // include end date
    
        $credits = DB::table('leave_credits')
            ->where('user_id', $request->user()->id)
            ->where('leave_type_id', $validated['leave_type_id'])
            ->first();

        if (!$credits || $credits->balance < $totalDays) {
            return response()->json([
                'message' => 'Insufficient leave credits. You need ' . $totalDays . ' days but only have ' . ($credits->remaining_days ?? 0) . '.',
            ], 422);
        }

            // Store leave request
        $leave = LeaveRequest::create([
            'user_id'       => $request->user()->id,
            'leave_type_id' => $validated['leave_type_id'],
            'reason'        => $validated['reason'] ?? null,
            'status'        => 'pending', // no deduction yet
            'start_date'    => $uniqueDates->min(),
            'end_date'      => $uniqueDates->max(),
        ]);

            // Save individual leave dates
        foreach ($uniqueDates as $date) {
            LeaveRequestDate::create([
                'leave_request_id' => $leave->id,
                'date' => $date->toDateString(),
            ]);
        }

        return response()->json([
            'message' => 'Leave request submitted and is pending HR approval.',
            'total_days' => $totalDays,
            'leave_dates' => $uniqueDates->map->toDateString(),
            'data' => $leave,
        ], 201);
    }
}