<?php

namespace App\Helpers;

use Carbon\Carbon;

class YearHelper
{
    /**
     * Get a dynamic range of years:
     * - 5 years back
     * - Current year
     * - 20 years forward
     * - Includes $selectedYear if outside the range.
     *
     * @param int|string|null $selectedYear
     * @param array $extraYears
     * @return array
     */
    public static function getYearRange($selectedYear = null, $extraYears = [])
    {
        $currentYear = Carbon::now()->year;
        $startYear = $currentYear - 5;
        $endYear = $currentYear + 20;

        $years = range($startYear, $endYear);

        if ($selectedYear !== null) {
            $selectedYearInt = (int) $selectedYear;
            if ($selectedYearInt > 0 && !in_array($selectedYearInt, $years)) {
                $years[] = $selectedYearInt;
            }
        }

        if (!empty($extraYears)) {
            foreach ($extraYears as $y) {
                $yInt = (int) $y;
                if ($yInt > 0 && !in_array($yInt, $years)) {
                    $years[] = $yInt;
                }
            }
        }

        sort($years);

        return $years;
    }
}
