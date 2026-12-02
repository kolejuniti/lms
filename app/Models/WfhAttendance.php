<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WfhAttendance extends Model
{
    use HasFactory;

    public const TIMEZONE = 'Asia/Kuala_Lumpur';
    public const STATUS_ON_TIME = 'On Time';
    public const STATUS_LATE = 'Late';

    protected $table = 'wfh_attendances';

    protected $fillable = [
        'user_ic',
        'attendance_date',
        'check_in_at',
        'status',
        'check_out_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
    ];

    /**
     * Determine attendance status based on check-in timestamp in Asia/Kuala_Lumpur.
     */
    public static function resolveCheckInStatus(Carbon $checkInTime): string
    {
        $localTime = $checkInTime->copy()->timezone(self::TIMEZONE);
        $onTimeCutoff = $localTime->copy()->setTime(8, 30, 59);

        return $localTime->lessThanOrEqualTo($onTimeCutoff)
            ? self::STATUS_ON_TIME
            : self::STATUS_LATE;
    }

    /**
     * Check whether check-in is allowed at the given timestamp (>= 08:00 Asia/Kuala_Lumpur).
     */
    public static function canCheckInAt(Carbon $time): bool
    {
        $localTime = $time->copy()->timezone(self::TIMEZONE);
        $checkInOpen = $localTime->copy()->setTime(8, 0, 0);

        return $localTime->greaterThanOrEqualTo($checkInOpen);
    }

    /**
     * Check whether check-out is allowed at the given timestamp (>= 17:45 Asia/Kuala_Lumpur).
     */
    public static function canCheckOutAt(Carbon $time): bool
    {
        $localTime = $time->copy()->timezone(self::TIMEZONE);
        $checkOutOpen = $localTime->copy()->setTime(17, 45, 0);

        return $localTime->greaterThanOrEqualTo($checkOutOpen);
    }

    /**
     * Normalize attendance_date to Y-m-d on storage and Carbon on retrieval.
     */
    protected function attendanceDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value, self::TIMEZONE)->startOfDay() : null,
            set: fn ($value) => $value instanceof \DateTimeInterface
                ? Carbon::instance($value)->timezone(self::TIMEZONE)->toDateString()
                : Carbon::parse($value, self::TIMEZONE)->toDateString(),
        );
    }

    /**
     * Staff user who recorded this WFH attendance.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_ic', 'ic');
    }
}
