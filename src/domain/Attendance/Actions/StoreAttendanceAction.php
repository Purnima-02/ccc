<?php

namespace Domain\Attendance\Actions;

use Domain\Attendance\Data\AttendanceData;
use Domain\Attendance\Models\Attendance;
use Illuminate\Support\Facades\Cache;
use JsonException;

class StoreAttendanceAction
{
    /**
     * @throws JsonException
     */
    public function execute(
        AttendanceData $attendanceData,
        Attendance $attendance
    ): Attendance
    {
        $user = auth()->user();

        if($attendanceData->isClockIn) {
            $attendance->forceFill([
                'clock_out_at' => now(),
                'clock_out_ip' => request()->ip(),
                'clock_out_coordinates' => json_encode($attendanceData->coordinates, JSON_THROW_ON_ERROR | true),
            ]);
        } else {
            $attendance->forceFill([
                'clock_in_at' => now(),
                'clock_in_ip' => request()->ip(),
                'clock_in_coordinates' => json_encode($attendanceData->coordinates, JSON_THROW_ON_ERROR | true),
            ]);
        }
        $attendance->forceFill([
            'user_id' => $user->id,
            'modified_by' => $user->id,
            'added_by' => $user->id,
        ]);

        $attendance->save();

        $attendance->refresh();

        Cache::forget("user_attendance_{$user->id}");

        return $attendance;
    }
}