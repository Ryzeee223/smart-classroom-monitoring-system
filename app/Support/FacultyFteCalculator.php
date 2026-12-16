<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class FacultyFteCalculator
{
    private const LECTURE_WEIGHT = 1.0;
    private const LAB_WEIGHT = 0.75;

    public static function forSchedules(iterable $schedules): array
    {
        $lectureContactHours = 0.0;
        $labContactHours = 0.0;

        foreach ($schedules as $schedule) {
            if (!$schedule->start_time || !$schedule->end_time) {
                continue;
            }

            $start = Carbon::parse($schedule->start_time);
            $end = Carbon::parse($schedule->end_time);
            $startMinutes = ($start->hour * 60) + $start->minute;
            $endMinutes = ($end->hour * 60) + $end->minute;
            $contactHours = max(0, $endMinutes - $startMinutes) / 60;

            $instructionType = strtolower(trim((string) ($schedule->instruction_type ?? '')));
            $isLaboratory = $instructionType !== ''
                ? in_array($instructionType, ['lab', 'laboratory'], true)
                : strtolower(trim((string) $schedule->room?->room_type)) === 'lab';

            if ($isLaboratory) {
                $labContactHours += $contactHours;
            } else {
                $lectureContactHours += $contactHours;
            }
        }

        $lectureFte = round($lectureContactHours * self::LECTURE_WEIGHT, 2);
        $labFte = round($labContactHours * self::LAB_WEIGHT, 2);

        return [
            'lecture_fte' => $lectureFte,
            'lab_fte' => $labFte,
            'subject_fte' => round($lectureFte + $labFte, 2),
        ];
    }

    public static function markOverloadAssignments(Collection $assignments, float $startingFte): Collection
    {
        $runningFte = $startingFte;

        return $assignments->map(function (array $assignment) use (&$runningFte): array {
            $subjectFte = (float) ($assignment['units'] ?? 0);
            $assignment['is_overload'] = $runningFte <= 18 && $runningFte + $subjectFte > 18;
            $runningFte += $subjectFte;

            return $assignment;
        });
    }
}
