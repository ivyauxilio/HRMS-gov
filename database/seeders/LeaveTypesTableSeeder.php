<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('leave_types')->insert([
            ['name' => 'Vacation Leave', 'description' => 'Time off for rest or travel', 'default_days' => 15],
            ['name' => 'Sick Leave', 'description' => 'Time off for illness', 'default_days' => 15],
        ]);
    }
}