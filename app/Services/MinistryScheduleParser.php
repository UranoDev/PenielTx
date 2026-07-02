<?php

namespace App\Services;

use Carbon\Carbon;

class MinistryScheduleParser
{
    /**
     * Map Spanish day names and their common variations to English day names.
     *
     * @var array<string, string>
     */
    protected array $dayMap = [
        'lunes' => 'Monday',
        'martes' => 'Tuesday',
        'miércoles' => 'Wednesday',
        'miercoles' => 'Wednesday',
        'jueves' => 'Thursday',
        'viernes' => 'Friday',
        'sábado' => 'Saturday',
        'sabado' => 'Saturday',
        'domingo' => 'Sunday',
    ];

    /**
     * Parse a flexible Spanish schedule text.
     *
     * @param  string|null  $scheduleText  e.g. "martes y viernes de 10:00 a 12:00"
     * @return array{days: array<string>, start_time: string|null, end_time: string|null}
     */
    public function parse(?string $scheduleText): array
    {
        if (empty($scheduleText)) {
            return [
                'days' => [],
                'start_time' => null,
                'end_time' => null,
            ];
        }

        $lowerText = mb_strtolower($scheduleText, 'UTF-8');

        // Find days of week mentioned in the text
        $days = [];
        foreach ($this->dayMap as $spanish => $english) {
            if (str_contains($lowerText, $spanish)) {
                if (! in_array($english, $days)) {
                    $days[] = $english;
                }
            }
        }

        // Extract times (HH:MM)
        $startTime = null;
        $endTime = null;

        if (preg_match_all('/(\d{1,2}:\d{2})/', $scheduleText, $matches)) {
            if (isset($matches[1][0])) {
                $startTime = $this->normalizeTime($matches[1][0]);
            }
            if (isset($matches[1][1])) {
                $endTime = $this->normalizeTime($matches[1][1]);
            }
        }

        return [
            'days' => $days,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];
    }

    /**
     * Normalize a time string to HH:MM:SS format.
     *
     * @param  string  $time  e.g., "10:00" or "9:30"
     */
    protected function normalizeTime(string $time): string
    {
        $parts = explode(':', $time);
        $hours = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
        $minutes = str_pad($parts[1] ?? '00', 2, '0', STR_PAD_LEFT);

        return "{$hours}:{$minutes}:00";
    }

    /**
     * Calculate the next occurrence within 7 days based on parsed schedule.
     */
    public function getNextOccurrence(?string $scheduleText, ?Carbon $from = null): ?Carbon
    {
        $from = $from ? $from->copy() : Carbon::now();
        $parsed = $this->parse($scheduleText);

        if (empty($parsed['days']) || ! $parsed['start_time']) {
            return null;
        }

        for ($i = 0; $i <= 7; $i++) {
            $candidate = $from->copy()->addDays($i);
            $dayName = $candidate->format('l');

            if (in_array($dayName, $parsed['days'])) {
                $candidate->setTimeFromTimeString($parsed['start_time']);

                // If end time is defined, the event limits is end time. Otherwise start time.
                $limitTime = $parsed['end_time'] ?: $parsed['start_time'];
                $limitDateTime = $candidate->copy()->setTimeFromTimeString($limitTime);

                if ($limitDateTime->greaterThanOrEqualTo($from)) {
                    return $candidate;
                }
            }
        }

        return null;
    }
}
