<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User;
use App\Models\LeaveCredit;
use App\Models\LeaveType;
use Carbon\Carbon;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstname'     => 'required|string|max:255',
            'middlename'     => 'required|string|max:255',
            'lastname'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required'],
            'department' => 'nullable|string|max:255',
            'regularized_at' => 'nullable|date',
        ]);

        $user = User::create([
            'firstname'     => $validated['firstname'],
            'middlename'     => $validated['middlename'],
            'lastname'     => $validated['lastname'],
            'suffix'      => $request->suffix,
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $request->role,
            'department' => $validated['department'] ?? null,
            'regularized_at' => $validated['regularized_at'] ?? null,
        ]);
        
        if ($user->regularized_at) {

           $earned = $this->calculateMonthlyCredits($user->regularized_at);

           $leaveTypes = LeaveType::all();

            foreach ($leaveTypes as $type) {
                LeaveCredit::create([
                    'user_id' => $user->id,
                    'leave_type_id' => $type->id,
                    'used_credits' => 0,
                    'balance' => $earned,
                    'total_credits' => $earned,
                    'last_updated' => now(),
                ]);
            }
        }
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Employee registered successfully',
            'user' => $user
        ], 201);
    }
    private function calculateMonthlyCredits($regularizedAt): float
    {
        $start = Carbon::parse($regularizedAt)->startOfMonth();
        $now = Carbon::now()->startOfMonth();

        $months = $start->diffInMonths($now);

        return round($months * 1.25, 2); // Round to 2 decimal places
    }
}