<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Models\semyr;

class Report extends Model
{
    public const TIME_IN_GRACE_MINUTES = 15;
    public const CHECKOUT_GRACE_MINUTES = 3;
    public const EARLY_CHECKOUT = 30;
    protected $table = 'attendance';

    protected $fillable = [
        'user_id',
        'college_id',
        'schedule_id',
        'room_id',
        'day',
        'time_in',
        'time_out',
        'attendance_date',
        'status',
    ];

    protected static function booted(): void
    {
        static::saved(function (self $attendance): void {
            if (!$attendance->room_id) {
                return;
            }

            $roomHasOpenAttendance = self::where('room_id', $attendance->room_id)
                ->whereDate('attendance_date', Carbon::today()->toDateString())
                ->whereNotNull('time_in')
                ->whereNull('time_out')
                ->whereIn('status', ['ongoing', 'on_leave'])
                ->exists();

            room::whereKey($attendance->room_id)->update([
                'status' => $roomHasOpenAttendance ? 'occupied' : 'vacant',
            ]);
        });
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(users::class, 'user_id');
    }

    public function college()
    {
        return $this->belongsTo(college::class, 'college_id');
    }

    public static function activeTerm(): ?semyr
    {
        // The latest saved term is active; schedules must match both fields so old-term classes cannot create or appear as current attendance.
        return semyr::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();
    }

    public static function accountStatusIsOnLeave(?string $status): bool
    {
        $normalizedStatus = strtolower(str_replace(['-', '_'], ' ', trim((string) $status)));

        return str_contains($normalizedStatus, 'leave') || str_contains($normalizedStatus, 'sick');
    }

    public static function syncForSchedule(Schedule $schedule, string $attendanceDate, Carbon $now): ?self
    {
        $attendanceDate = Carbon::parse($attendanceDate)->toDateString();
        if ($schedule->type === 'temporary') {
            if ($schedule->status !== 'approved'
                || !$schedule->temporary_date
                || Carbon::parse($schedule->temporary_date)->toDateString() !== $attendanceDate
            ) {
                return null;
            }

            $temporaryStart = Carbon::parse("{$attendanceDate} {$schedule->start_time}");
            if ($now->lt($temporaryStart->copy()->subMinutes(self::TIME_IN_GRACE_MINUTES))) {
                return null;
            }
        }

        $scheduledDays = preg_split('/[\s,\/|&-]+/', strtolower(trim((string) $schedule->day)), -1, PREG_SPLIT_NO_EMPTY);
        $attendanceDays = [
            strtolower(Carbon::parse($attendanceDate)->format('l')),
            strtolower(Carbon::parse($attendanceDate)->format('D')),
        ];

        if (!array_intersect($scheduledDays, $attendanceDays)) {
            return null;
        }

        $attendance = self::findOrCreateForSchedule($schedule, $attendanceDate);

        $isOnLeave = self::accountStatusIsOnLeave($schedule->User?->acc_status);
        $start = Carbon::parse("{$attendanceDate} {$schedule->start_time}");

        if ($isOnLeave && $attendance->status !== 'on_leave') {
            $attendance->update(['status' => 'on_leave', 'time_in' => null]);
        } elseif (!$isOnLeave && $attendance->time_in && $attendance->time_out) {
            if (!in_array($attendance->status, ['attended', 'early_ended', 'overtime'], true)) {
                $attendance->update(['status' => 'attended']);
            }
        } elseif (!$isOnLeave && (!$attendance->time_in || !$attendance->time_out)) {
            $end = Carbon::parse("{$attendanceDate} {$schedule->end_time}");

            if ($end->lt($start)) {
                $end->addDay();
            }

            $checkoutDeadline = $end->copy()->addMinutes(self::CHECKOUT_GRACE_MINUTES);

            if ($now->greaterThanOrEqualTo($checkoutDeadline) && $attendance->time_in && $attendance->status !== 'overtime') {
                $attendance->update(['status' => 'overtime']);
            } elseif ($now->greaterThanOrEqualTo($checkoutDeadline) && !$attendance->time_in && $attendance->status !== 'absent') {
                $attendance->update(['status' => 'absent']);
            } elseif (
                $attendance->time_in
                && $now->lessThan($checkoutDeadline)
                && !in_array($attendance->status, ['ongoing', 'overtime'], true)
            ) {
                $attendance->update(['status' => 'ongoing']);
            } elseif (
                !$attendance->time_in
                && !$attendance->time_out
                && $attendance->status !== 'waiting'
                && $attendance->status !== 'absent'
            ) {
                $attendance->update(['status' => 'waiting']);
            }
        }

        return $attendance->fresh();
    }

    public static function syncForToday(?Carbon $now = null): int
    {
        $now ??= Carbon::now();
        $activeTerm = self::activeTerm();
        if (!$activeTerm) {
            return 0;
        }

        $attendanceDate = $now->toDateString();
        $today = strtolower($now->format('l'));
        $shortToday = strtolower($now->format('D'));
        $schedules = Schedule::with('User')
            ->where('School_year', $activeTerm->school_year)
            ->where('Semester', $activeTerm->semester)
            ->where(function ($query) use ($today, $shortToday) {
                $query->whereRaw('LOWER(day) LIKE ?', ['%' . $today . '%'])
                    ->orWhereRaw('LOWER(day) LIKE ?', ['%' . $shortToday . '%']);
            })
            ->get();

        foreach ($schedules as $schedule) {
            self::syncForSchedule($schedule, $attendanceDate, $now);
        }

        return $schedules->count();
    }

    public static function findOrCreateForSchedule(
        Schedule $schedule,
        string $attendanceDate,
        ?int $userId = null
    ): self
    {
        $attendanceDate = Carbon::parse($attendanceDate)->toDateString();
        $userId ??= (int) $schedule->user_id;
        $attendance = self::query()
            ->where('user_id', $userId)
            ->where('schedule_id', $schedule->id)
            ->whereDate('attendance_date', $attendanceDate)
            ->orderByDesc('time_in')
            ->first();

        if ($attendance) {
            return $attendance;
        }

        return self::firstOrCreate(
            [
                'user_id' => $userId,
                'schedule_id' => $schedule->id,
                'attendance_date' => $attendanceDate,
            ],
            [
                'room_id' => $schedule->room_id,
                'college_id' => $schedule->User?->college_id,
                'day' => $schedule->day,
                'status' => 'waiting',
            ]
        );
    }

    public static function CreateAttendance($userId, $scheduleId, $timeIn, $timeOut, $attendanceDate, $status, $statusOut = null)
    {
        $schedule = Schedule::findOrFail($scheduleId);

        $attendanceDate = $attendanceDate
            ? Carbon::parse($attendanceDate)->toDateString()
            : Carbon::today()->toDateString();

        if ($schedule->type === 'temporary') {
            $now = Carbon::now();
            $temporaryDate = $schedule->temporary_date
                ? Carbon::parse($schedule->temporary_date)->toDateString()
                : null;
            $temporaryStart = Carbon::parse("{$attendanceDate} {$schedule->start_time}");
            $temporaryEnd = Carbon::parse("{$attendanceDate} {$schedule->end_time}");

            if ($temporaryEnd->lt($temporaryStart)) {
                $temporaryEnd->addDay();
            }

            if ($schedule->status !== 'approved'
                || $temporaryDate !== $attendanceDate
                || $now->toDateString() !== $temporaryDate
                || $now->lt($temporaryStart->copy()->subMinutes(self::TIME_IN_GRACE_MINUTES))
                || $now->gt($temporaryEnd->copy()->addMinutes(self::CHECKOUT_GRACE_MINUTES))
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'schedule_id' => 'Temporary attendance is only available after approval during its scheduled date and time.',
                ]);
            }
        }

        if (self::accountStatusIsOnLeave($schedule->User?->acc_status)) {
            $status = 'on_leave';
            $timeIn = null;
            $timeOut = null;
        } elseif ($status !== 'on_leave') {
            if ($timeIn && $timeOut && !in_array($status, ['early_ended', 'overtime'], true)) {
                $status = 'attended';
            } elseif ($timeIn && !$timeOut && $status !== 'overtime') {
                $status = 'ongoing';
            }
        }

        $attendance = self::findOrCreateForSchedule($schedule, $attendanceDate, (int) $userId);
        $attendance->update([
            'college_id' => $schedule->User?->college_id,
            'room_id' => $schedule->room_id,
            'day' => $schedule->day,
            'time_in' => $timeIn,
            'time_out' => $timeOut,
            'status' => $status,
        ]);

        return $attendance;
    }
}
