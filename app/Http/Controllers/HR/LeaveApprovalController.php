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
        // if (auth()->user()->role !== 'hr') {
        //     return response()->json(['message' => 'Forbidden'], 403);
        // }
        // $requests = LeaveRequest::with('user.leaveCredits', 'leaveType')
        //     ->where('status', 'pending')
        //     ->get();

        // return response()->json($requests);
        $user = auth()->user();
        if (!$user || $user->role !== 'hr') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $requests = LeaveRequest::with(['user.leaveCredits', 'leaveType'])
            ->where('status', 'pending')
            ->get();

        // Attach leave balance per request
        $requests->each(function ($request) {
            $credits = $request->user->leaveCredits;
            $leaveTypeId = $request->leave_type_id;

            $matchingCredit = $credits->firstWhere('leave_type_id', $leaveTypeId);

            $request->leave_balance = $matchingCredit ? $matchingCredit->balance : 0;
        });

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

    public function comment(Request $request, $id)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'hr') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $leaveRequest = LeaveRequest::findOrFail($id);

        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
            // 'status' => 'nullable|in:pending,approved,rejected',
            // 'approved_dates' => 'nullable|array',
            // 'approved_dates.*' => 'date'
        ]);

            // Update the leave request with HR remarks
        $leaveRequest->comment = $validated['comment'];
        $leaveRequest->status = 'pending'; // Ensure it stays pending
        $leaveRequest->save();

        return response()->json([
            'message' => 'HR comment saved. Leave request remains in pending status.',
            'leave_request' => $leaveRequest->load('leaveType', 'user'),
        ]);
        // Filter weekends and holidays
        // $approvedDates = $validated['approved_dates'] ?? [];
        // $filteredDates = [];

        // foreach ($approvedDates as $date) {
        //     $carbonDate = \Carbon\Carbon::parse($date);

        //     if ($carbonDate->isWeekend()) {
        //         continue;
        //     }

        //     // Optional: Add your holiday list here or pull from DB
        //     $holidays = [
        //         '2025-01-01',
        //         '2025-04-09',
        //         '2025-12-25',
        //         // Add more dates or load from database
        //     ];

        //     if (in_array($carbonDate->toDateString(), $holidays)) {
        //         continue;
        //     }

        //     $filteredDates[] = $carbonDate->toDateString();
        // }

        // $filteredDates = array_unique($filteredDates);
        // sort($filteredDates);
        // $daysToDeduct = count($filteredDates);

        // // Validate leave type logic
        // if (
        //     $leaveRequest->leaveType->name === 'vacation' &&
        //     collect($filteredDates)->contains(function ($date) {
        //         return \Carbon\Carbon::parse($date)->isPast();
        //     })
        // ) {
        //     return response()->json([
        //         'message' => 'Vacation leave can only be approved for future dates. Use sick leave for past dates.'
        //     ], 422);
        // }

        // // Update fields
        // $leaveRequest->comment = $validated['comment'];
        // if (!empty($filteredDates)) {
        //     $leaveRequest->approved_dates = $filteredDates;
        //     $leaveRequest->adjusted_days = $daysToDeduct;
        // }

        // // Status handling
        // if (isset($validated['status'])) {
        //     $status = $validated['status'];

        //     if ($status === 'approved') {
        //         $credit = LeaveCredit::where('user_id', $leaveRequest->user_id)
        //             ->where('leave_type_id', $leaveRequest->leave_type_id)
        //             ->first();

        //         if (!$credit || $credit->balance < $daysToDeduct) {
        //             return response()->json([
        //                 'message' => 'Insufficient leave balance.',
        //                 'available_balance' => $credit->balance ?? 0
        //             ], 422);
        //         }

        //         $leaveRequest->status = 'approved';
        //         $leaveRequest->approved_by = $user->id;
        //         $leaveRequest->approved_at = now();

        //         $credit->used_credits += $daysToDeduct;
        //         $credit->balance -= $daysToDeduct;
        //         $credit->last_updated = now();
        //         $credit->save();
        //     } elseif ($status === 'rejected') {
        //         $leaveRequest->status = 'rejected';
        //         $leaveRequest->approved_by = $user->id;
        //         $leaveRequest->approved_at = now();
        //     } else {
        //         $leaveRequest->status = 'pending';
        //     }
        // }

        // $leaveRequest->save();

        // return response()->json([
        //     'message' => 'Comment saved' . 
        //         ($leaveRequest->status === 'approved' ? ' and leave approved.' : 
        //         ($leaveRequest->status === 'rejected' ? ' and leave rejected.' : '.')),
        //     'leave_request' => $leaveRequest->load('leaveType', 'user')
        // ]);
    }

        
    // public function comment(Request $request, $id)
    // {
    //     $user = auth()->user();

    //     if (!$user || $user->role !== 'hr') {
    //         return response()->json(['message' => 'Unauthorized'], 403);
    //     }

    //     $leaveRequest = LeaveRequest::findOrFail($id);

    //     $validated = $request->validate([
    //         'comment' => 'required|string|max:1000',
    //         'status' => 'nullable|in:pending,approved,rejected',
    //         'approved_dates' => 'nullable|array',
    //         'approved_dates.*' => 'date'
    //     ]);

    //     // Always update comment and optional adjusted days
    //     $leaveRequest->comment = $validated['comment'];
    //     // $leaveRequest->adjusted_days = $validated['adjusted_days'] ?? null;

    //     // $daysToDeduct = $validated['adjusted_days'] ?? $leaveRequest->days_requested;

    //     if (isset($validated['approved_dates'])) {
    //         $approvedDates = array_unique($validated['approved_dates']); // Remove duplicates
    //         sort($approvedDates); // Optional: sort for consistency

    //         $daysToDeduct = count($approvedDates); // Calculate based on date count

    //         $leaveRequest->approved_dates = $approvedDates;
    //         $leaveRequest->adjusted_days = $daysToDeduct;
    //     }
    //     // Handle status updates
    //     if (isset($validated['status'])) {
    //         $status = $validated['status'];

    //         if ($status === 'approved') {
    //             $credit = LeaveCredit::where('user_id', $leaveRequest->user_id)
    //                 ->where('leave_type_id', $leaveRequest->leave_type_id)
    //                 ->first();

    //             if (!$credit || $credit->balance < $daysToDeduct) {
    //                 return response()->json([
    //                     'message' => 'Insufficient leave balance.',
    //                     'available_balance' => $credit->balance ?? 0
    //                 ], 422);
    //             }

    //             $leaveRequest->status = 'approved';
    //             $leaveRequest->approved_by = $user->id;
    //             $leaveRequest->approved_at = now();

    //             $credit->used_credits += $daysToDeduct;
    //             $credit->balance -= $daysToDeduct;
    //             $credit->last_updated = now();
    //             $credit->save();
                
    //         } elseif ($status === 'rejected') {
    //             $leaveRequest->status = 'rejected';
    //             $leaveRequest->approved_by = $user->id;
    //             $leaveRequest->approved_at = now();
    //         } else {
    //             // Optional: reset to pending
    //             $leaveRequest->status = 'pending';
    //         }
    //     }

    //     $leaveRequest->save();

    //     return response()->json([
    //         'message' => 'Comment saved' . 
    //             ($leaveRequest->status === 'approved' ? ' and leave approved.' : 
    //             ($leaveRequest->status === 'rejected' ? ' and leave rejected.' : '.')),
    //         'leave_request' => $leaveRequest->load('leaveType', 'user')
    //     ]);
    // }

    //need na magbago ang approved dates
    //dapat magbago ang adjusted_days, kapag naapprove ang request, set the number of days approved
    //filter out weekends and holidays from approved_dates
    //restrict to future dates only for VL , 

}