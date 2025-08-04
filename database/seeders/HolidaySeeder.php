<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $year = now()->year;

        $holidays = [
            ['name' => 'New Year\'s Day',         'date' => "$year-01-01"],
            ['name' => 'Independence Day',        'date' => "$year-06-12"],
            ['name' => 'National Heroes Day',     'date' => "$year-08-26"],
            ['name' => 'Bonifacio Day',           'date' => "$year-11-30"],
            ['name' => 'Christmas Day',           'date' => "$year-12-25"],
            ['name' => 'Rizal Day',               'date' => "$year-12-30"],
        ];
        
        foreach ($holidays as $holiday) {
            DB::table('holidays')->updateOrInsert(
                ['date' => $holiday['date']],
                ['name' => $holiday['name'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}