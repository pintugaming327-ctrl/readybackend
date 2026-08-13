<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FinancialYear;
use Carbon\Carbon;

class GenerateFinancialYear extends Command
{
    protected $signature = 'financial-year:generate';
    protected $description = 'Generate the next financial year if it does not exist';
    public function handle()
    {
        $today = Carbon::today();
        $year = $today->month < 4 ? $today->year - 1 : $today->year;
        $currentFy = FinancialYear::where('start_date', "{$year}-04-01")->first();
        if (!$currentFy) {
            $newFyName = "{$year}-" . ($year + 1);
            FinancialYear::create([
                'name' => $newFyName,
                'start_date' => Carbon::create($year, 4, 1),
                'end_date' => Carbon::create($year + 1, 3, 31),
                'is_current' => true,
            ]);
            // Optionally set previous years to is_current = false
            FinancialYear::where('name', '!=', $newFyName)->update(['is_current' => false]);

            $this->info("Financial Year $newFyName created successfully.");
        } else {
            $this->info("Financial Year already exists.");
        }
    }
}
