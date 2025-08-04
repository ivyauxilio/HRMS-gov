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
            ['name' => 'Mandatory Fored Leave', 'description' => 'Sec. 51, Rule XVI, Omnibus Rules Implementation E.O. No. 292', 'default_days' => 0],
            ['name' => 'Maternity Leave', 'description' => 'R.A. No.11210/IRR issued by CSC,DOLE and SSS', 'default_days' => 0],
            ['name' => 'Paternity Leave', 'description' => 'R.A. No.8187 / CSC MC No. 71,s. 1998, as amended', 'default_days' => 0],
        ]);
    }
}