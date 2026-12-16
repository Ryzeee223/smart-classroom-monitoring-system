<?php

namespace Tests\Unit;

use App\Support\FacultyFteCalculator;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class FacultyFteCalculatorTest extends TestCase
{
    public function test_contact_hours_use_the_lecture_and_laboratory_fte_weights(): void
    {
        $result = FacultyFteCalculator::forSchedules([
            $this->schedule('08:30:00', '09:30:00', 'Lec'),
            $this->schedule('08:30:00', '09:30:00', 'Lec'),
            $this->schedule('08:00:00', '11:00:00', 'Lab'),
        ]);

        self::assertSame(2.0, $result['lecture_fte']);
        self::assertSame(2.25, $result['lab_fte']);
        self::assertSame(4.25, $result['subject_fte']);
    }

    public function test_it_marks_the_assignment_that_first_crosses_the_overload_threshold(): void
    {
        $assignments = FacultyFteCalculator::markOverloadAssignments(
            new Collection([
                ['units' => 10.0],
                ['units' => 8.25],
                ['units' => 2.0],
            ]),
            0.0
        );

        self::assertFalse($assignments[0]['is_overload']);
        self::assertTrue($assignments[1]['is_overload']);
        self::assertFalse($assignments[2]['is_overload']);
    }

    public function test_explicit_instruction_type_overrides_the_room_type_for_fte(): void
    {
        $result = FacultyFteCalculator::forSchedules([
            $this->schedule('07:00:00', '08:00:00', 'Lab', 'lecture'),
            $this->schedule('07:00:00', '08:00:00', 'Lab', 'lecture'),
        ]);

        self::assertSame(2.0, $result['lecture_fte']);
        self::assertSame(0.0, $result['lab_fte']);
    }

    private function schedule(string $startTime, string $endTime, string $roomType, ?string $instructionType = null): object
    {
        return (object) [
            'start_time' => $startTime,
            'end_time' => $endTime,
            'instruction_type' => $instructionType,
            'room' => (object) ['room_type' => $roomType],
        ];
    }
}
