<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use Carbon\Carbon;

class SettingSeeder extends Seeder
{
    public function run()
    {
        Setting::create([
            'phase' => 'nomination', // could be 'nomination' or 'voting'
            'nomination_deadline' => Carbon::now()->addDays(7),
            'voting_deadline' => Carbon::now()->addDays(14),
        ]);
    }
}
