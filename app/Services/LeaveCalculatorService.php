<?php

namespace App\Services;

use App\Models\Holiday;
use Carbon\Carbon;

class LeaveCalculatorService
{
    public function calculateWorkingDays(string $startDate, string $endDate): int
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        if ($start->gt($end)) {
            return 0;
        }

        // Get all holidays in the period
        $holidays = $this->getHolidaysInPeriod($start, $end);

        $workingDays = 0;
        $current = $start->copy();

        while ($current->lte($end)) {
            // Exclude Friday (5) and Saturday (6)
            if (!in_array($current->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY])) {
                // Check if it's not a holiday
                $dateStr = $current->format('Y-m-d');
                if (!in_array($dateStr, $holidays)) {
                    $workingDays++;
                }
            }
            $current->addDay();
        }

        return $workingDays;
    }

    public function calculateReturnDate(string $endDate): Carbon
    {
        $end = Carbon::parse($endDate);
        $returnDate = $end->copy()->addDay();

        // Skip Friday and Saturday
        while (in_array($returnDate->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY])) {
            $returnDate->addDay();
        }

        // Skip holidays
        $holidays = $this->getHolidaysInPeriod($returnDate, $returnDate->copy()->addDays(7));
        while (in_array($returnDate->format('Y-m-d'), $holidays)) {
            $returnDate->addDay();
            // Also skip Friday/Saturday after holiday skip
            while (in_array($returnDate->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY])) {
                $returnDate->addDay();
            }
        }

        return $returnDate;
    }

    private function getHolidaysInPeriod(Carbon $start, Carbon $end): array
    {
        $year = $start->year;
        $holidays = Holiday::whereYear('date', $year)
            ->orWhere('recurring', true)
            ->get();

        $holidayDates = [];
        foreach ($holidays as $holiday) {
            if ($holiday->recurring) {
                // Use current year for recurring holidays
                $date = Carbon::parse($holiday->date)->setYear($year);
                if ($date->between($start, $end)) {
                    $holidayDates[] = $date->format('Y-m-d');
                }
                // Also check next year if period spans years
                if ($end->year > $year) {
                    $dateNextYear = Carbon::parse($holiday->date)->setYear($end->year);
                    if ($dateNextYear->between($start, $end)) {
                        $holidayDates[] = $dateNextYear->format('Y-m-d');
                    }
                }
            } else {
                $date = Carbon::parse($holiday->date);
                if ($date->between($start, $end)) {
                    $holidayDates[] = $date->format('Y-m-d');
                }
            }
        }

        return $holidayDates;
    }
}
