<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Builds the dates of a recurring agenda series.
 */
final class AgendaRecurrence
{
    public const MAX_OCCURRENCES = 120;

    /**
     * @return array<int, Carbon>
     */
    public static function dates(
        Carbon $start,
        string $recurrence,
        int $interval = 1,
        string $unit = 'day',
        ?Carbon $until = null,
        int $limit = self::MAX_OCCURRENCES,
    ): array {
        if ($recurrence === 'none' || $until === null) {
            return [];
        }

        $start = $start->copy()->startOfDay();
        $until = $until->copy()->startOfDay();
        $interval = max(1, $interval);
        $limit = max(1, $limit);
        $dates = [];

        for ($i = 1; count($dates) < $limit; $i++) {
            $date = match ($recurrence) {
                'daily' => $start->copy()->addDays($i),
                'weekly' => $start->copy()->addWeeks($i),
                'biweekly' => $start->copy()->addWeeks(2 * $i),
                'monthly' => $start->copy()->addMonthsNoOverflow($i),
                'yearly' => $start->copy()->addYearsNoOverflow($i),
                'custom' => match ($unit) {
                    'week' => $start->copy()->addWeeks($interval * $i),
                    'month' => $start->copy()->addMonthsNoOverflow($interval * $i),
                    'year' => $start->copy()->addYearsNoOverflow($interval * $i),
                    default => $start->copy()->addDays($interval * $i),
                },
                default => null,
            };

            if ($date === null || $date->gt($until)) {
                break;
            }

            $dates[] = $date;
        }

        return $dates;
    }
}
