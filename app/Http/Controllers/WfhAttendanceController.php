<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WfhAttendance;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class WfhAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    /**
     * Display today's WFH check-in/check-out status and the staff member's own history.
     */
    public function index(Request $request)
    {
        $user = $this->authenticatedActiveStaff();

        if (empty($user->ic)) {
            abort(403, 'Staff IC number is not configured on your account.');
        }

        // Ensure session variable expected by existing staff layouts is populated.
        if (!Session::get('User')) {
            Session::put('User', $user);
        }

        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ]);

        $now = Carbon::now(WfhAttendance::TIMEZONE);
        $todayDate = $now->toDateString();

        $todayAttendance = WfhAttendance::where('user_ic', $user->ic)
            ->where('attendance_date', $todayDate)
            ->first();

        $historyQuery = WfhAttendance::where('user_ic', $user->ic);

        if (!empty($filters['month'])) {
            $monthCarbon = Carbon::createFromFormat('Y-m', $filters['month'], WfhAttendance::TIMEZONE);
            $historyQuery->whereBetween('attendance_date', [
                $monthCarbon->copy()->startOfMonth()->toDateString(),
                $monthCarbon->copy()->endOfMonth()->toDateString(),
            ]);
        }

        if (!empty($filters['date_from'])) {
            $historyQuery->where('attendance_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $historyQuery->where('attendance_date', '<=', $filters['date_to']);
        }

        $attendances = $historyQuery
            ->orderByDesc('attendance_date')
            ->orderByDesc('check_in_at')
            ->paginate(10)
            ->withQueryString();

        return view('staff.wfh.index', [
            'user' => $user,
            'now' => $now,
            'todayAttendance' => $todayAttendance,
            'canCheckInNow' => WfhAttendance::canCheckInAt($now),
            'canCheckOutNow' => WfhAttendance::canCheckOutAt($now),
            'attendances' => $attendances,
            'filters' => [
                'month' => $filters['month'] ?? '',
                'date_from' => $filters['date_from'] ?? '',
                'date_to' => $filters['date_to'] ?? '',
            ],
        ]);
    }

    /**
     * Record a single daily WFH check-in for the authenticated staff member.
     */
    public function store(Request $request)
    {
        $user = $this->authenticatedActiveStaff();

        if (empty($user->ic)) {
            return redirect()
                ->route('wfh.index')
                ->with('error', 'Staff IC number is not configured on your account. Please contact the administrator.');
        }

        $now = Carbon::now(WfhAttendance::TIMEZONE);

        if (!WfhAttendance::canCheckInAt($now)) {
            return redirect()
                ->route('wfh.index')
                ->with('warning', 'Check-in is only allowed starting from 08:00 AM.');
        }

        $todayDate = $now->toDateString();
        $status = WfhAttendance::resolveCheckInStatus($now);

        try {
            $result = DB::transaction(function () use ($user, $todayDate, $now, $status, $request) {
                $existing = WfhAttendance::where('user_ic', $user->ic)
                    ->where('attendance_date', $todayDate)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    return [
                        'created' => false,
                        'attendance' => $existing,
                    ];
                }

                $attendance = WfhAttendance::create([
                    'user_ic' => $user->ic,
                    'attendance_date' => $todayDate,
                    'check_in_at' => $now,
                    'status' => $status,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                return [
                    'created' => true,
                    'attendance' => $attendance,
                ];
            });
        } catch (QueryException $e) {
            if ($this->isDuplicateConstraintException($e)) {
                $existing = WfhAttendance::where('user_ic', $user->ic)
                    ->where('attendance_date', $todayDate)
                    ->first();

                $timeText = $existing && $existing->check_in_at
                    ? ' (' . $existing->check_in_at->copy()->timezone(WfhAttendance::TIMEZONE)->format('h:i A') . ')'
                    : '';

                return redirect()
                    ->route('wfh.index')
                    ->with('warning', 'You have already checked in for today' . $timeText . '.');
            }

            throw $e;
        }

        $formattedTime = $result['attendance']->check_in_at
            ->copy()
            ->timezone(WfhAttendance::TIMEZONE)
            ->format('h:i A');

        if ($result['created']) {
            $statusSuffix = $result['attendance']->status === WfhAttendance::STATUS_LATE
                ? ' (Marked as Late)'
                : '';

            return redirect()
                ->route('wfh.index')
                ->with('success', 'WFH check-in recorded successfully at ' . $formattedTime . $statusSuffix . '.');
        }

        return redirect()
            ->route('wfh.index')
            ->with('warning', 'You have already checked in for today (' . $formattedTime . ').');
    }

    /**
     * Record a single daily WFH check-out after 17:45 for the authenticated staff member.
     */
    public function checkOut(Request $request)
    {
        $user = $this->authenticatedActiveStaff();

        if (empty($user->ic)) {
            return redirect()
                ->route('wfh.index')
                ->with('error', 'Staff IC number is not configured on your account. Please contact the administrator.');
        }

        $now = Carbon::now(WfhAttendance::TIMEZONE);

        if (!WfhAttendance::canCheckOutAt($now)) {
            return redirect()
                ->route('wfh.index')
                ->with('warning', 'Check-out is only allowed from 05:45 PM onwards.');
        }

        $todayDate = $now->toDateString();

        $result = DB::transaction(function () use ($user, $todayDate, $now) {
            $attendance = WfhAttendance::where('user_ic', $user->ic)
                ->where('attendance_date', $todayDate)
                ->lockForUpdate()
                ->first();

            if (!$attendance) {
                return ['outcome' => 'no_checkin', 'attendance' => null];
            }

            if ($attendance->check_out_at !== null) {
                return ['outcome' => 'already_checked_out', 'attendance' => $attendance];
            }

            $attendance->check_out_at = $now;
            $attendance->save();

            return ['outcome' => 'checked_out', 'attendance' => $attendance];
        });

        if ($result['outcome'] === 'no_checkin') {
            return redirect()
                ->route('wfh.index')
                ->with('error', 'You must check in first before checking out.');
        }

        $formattedTime = $result['attendance']->check_out_at
            ->copy()
            ->timezone(WfhAttendance::TIMEZONE)
            ->format('h:i A');

        if ($result['outcome'] === 'already_checked_out') {
            return redirect()
                ->route('wfh.index')
                ->with('warning', 'You have already checked out for today (' . $formattedTime . ').');
        }

        return redirect()
            ->route('wfh.index')
            ->with('success', 'WFH check-out recorded successfully at ' . $formattedTime . '.');
    }

    /**
     * Retrieve the authenticated active staff user or abort.
     */
    private function authenticatedActiveStaff(): User
    {
        $user = Auth::guard('web')->user();

        if (!$user instanceof User || ($user->status ?? 'ACTIVE') === 'NOTACTIVE') {
            abort(403, 'Your account is not active.');
        }

        return $user;
    }

    /**
     * Determine whether a QueryException represents a unique constraint violation.
     */
    private function isDuplicateConstraintException(QueryException $e): bool
    {
        $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());
        $driverCode = (int) ($e->errorInfo[1] ?? 0);

        return $sqlState === '23000' || in_array($driverCode, [1062, 19], true);
    }
}
