<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UndertimeRequest;

class UndertimeRequestController extends Controller
{
    public function index()
    {
        // List undertime requests for current user
        $requests = UndertimeRequest::where('user_id', Auth::id())->latest()->get();

        return response()->json($requests);
    }
    public function store(Request $request)
    {
        $user = auth()->user();

        // Validation
        $request->validate([
            'employee_id' => 'sometimes|exists:users,id',
            'leave_type' => 'required|in:vacation,sick',
            'pay_type' => 'required|in:with_pay,without_pay',
            'undertime_duration' => 'required|date_format:H:i:s',
            'date_of_leave' => 'required|date',
        ]);

        // Determine which user the request is for
        $userId = ($user->role === 'hr' && $request->filled('employee_id'))
            ? $request->employee_id
            : $user->id;

        // Convert time to seconds
        $seconds = $this->convertToSeconds($request->undertime_duration);

        // Create undertime record
        $undertime = UndertimeRequest::create([
            'user_id' => $userId,
            'created_by' => $user->id,
            'leave_type' => $request->leave_type,
            'pay_type' => $request->pay_type,
            'undertime_duration' => $request->undertime_duration,
            'undertime_seconds' => $seconds,
            'date_of_leave' => $request->date_of_leave,
        ]);

        return response()->json([
            'message' => 'Undertime request recorded successfully.',
            'data' => $undertime,
        ]);
    }

    private function convertToSeconds($time)
    {
        [$h, $m, $s] = explode(':', $time);
        return ($h * 3600) + ($m * 60) + $s;
    }
}