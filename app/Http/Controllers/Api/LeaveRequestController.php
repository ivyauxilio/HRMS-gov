<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;

class LeaveRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_date'  => 'required|date|after_or_equal:today',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'reason'      => 'nullable|string|max:1000',
        ]);

        $leave = LeaveRequest::create([
            'user_id'     => $request->user()->id,
            'leave_type_id'  => $request->leave_type_id,
            'start_date'  => $validated['start_date'],
            'end_date'    => $validated['end_date'],
            'reason'      => $validated['reason'] ?? null,
            'status'      => 'pending',
        ]);

        return response()->json([
            'message' => 'Leave request summited successfully.',
            'data'    => $leave,
        ], 201);
    }
}