<?php

namespace Database\Seeders;

use App\Models\ScheduleDay;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScheduleDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $default = [
            ['id' => 1, 'name' => 'Mon - Fri'],
            ['id' => 2, 'name' => 'Mon - Sat'],
            ['id' => 3, 'name' => 'Sat - Sun'],
        ];

        foreach ($default as $day) {
            $scheduleDay = new ScheduleDay($day);
            $scheduleDay->save();
        }

    }
}
