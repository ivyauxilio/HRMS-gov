<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\LeaveCredit;
use Illuminate\Support\Facades\Auth;

class LeaveApprovalController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'hr') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $requests = LeaveRequest::with('user.leaveCredits', 'leaveType')
            ->where('status', 'pending')
            ->get();

        return response()->json($requests);
    }

    public function approve($id)
    {
        $request = LeaveRequest::findOrFail($id);
        $user = $request->user;

        // Check leave credits
        $leaveCredit = LeaveCredit::where('user_id', $user->id)
            ->where('leave_type_id', $request->leave_type_id)
            ->first();

        if (!$leaveCredit || $leaveCredit->balance < $request->days_requested) {
            return response()->json(['message' => 'Insufficient leave balance'], 422);
        }

        // Update request
        $request->status = 'approved';
        $request->approved_by = Auth::id();
        $request->approved_at = now();
        $request->save();

        // Deduct leave balance
        $leaveCredit->used_credits += $request->days_requested;
        $leaveCredit->balance -= $request->days_requested;
        $leaveCredit->last_updated = now();
        $leaveCredit->save();

        return response()->json(['message' => 'Leave approved successfully']);
    }

    public function reject($id, Request $request)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->status = 'rejected';
        $leaveRequest->approved_by = Auth::id();
        $leaveRequest->approved_at = now();
        $leaveRequest->save();

        return response()->json(['message' => 'Leave rejected successfully']);
    }
}