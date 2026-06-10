<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;
use Carbon\Carbon;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        $currentYear = Carbon::now()->year;

        AcademicYear::create([
            'name' => $currentYear . '-' . ($currentYear + 1),
            'start_date' => Carbon::create($currentYear, 9, 1),
            'end_date' => Carbon::create($currentYear + 1, 8, 31),
            'is_current' => true,
            'is_active' => true,
        ]);
    }
}
