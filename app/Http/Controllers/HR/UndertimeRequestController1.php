<?php

namespace App\Http\Controllers\HR;

use App\Models\UndertimeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $userId = auth()->user()->hasRole('hr') && $request->filled('employee_id')
        ? $request->employee_id
        : auth()->id();

        $request->validate([
            // HR submitting for others: optional if employee files, required for HR
            'employee_id' => 'sometimes|exists:users,id',
            'leave_type' => 'required|in:vacation,sick',
            'pay_type' => 'required|in:with_pay,without_pay',
            'undertime_duration' => 'required|date_format:H:i:s', // Must be in HH:MM:SS format
            'date_of_leave' => 'required|date',// Date the undertime occurred
        ]);

        $seconds = $this->convertToSeconds($request->undertime_duration);

        $userId = auth()->user()->hasRole('hr') && $request->filled('employee_id')
            ? $request->employee_id
            : auth()->id();

        $undertime = UndertimeRequest::create([
            'user_id' => $userId,
            'created_by' => auth()->id(), // 👈 save the creator here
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