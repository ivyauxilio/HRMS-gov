<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AccrueMonthlyLeave extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:accrue-monthly-leave';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */


    public function handle()
    {
    $leaveTypes = LeaveType::whereIn('name', ['Vacation Leave', 'Sick Leave'])->get();

    $users = User::all();
    
        foreach ($users as $user) {
            foreach ($leaveTypes as $type) {
                $credit = LeaveCredit::firstOrCreate([
                    'user_id' => $user->id,
                    'leave_type_id' => $type->id,
                ], [
                    'total_credits' => 0,
                    'used_credits' => 0,
                    'balance' => 0,
                ]);

                $credit->total_credits += 1.25;
                $credit->balance += 1.25;
                $credit->save();
            }
        }
        $this->info('Monthly leave credits accrued successfully.');
    }
}