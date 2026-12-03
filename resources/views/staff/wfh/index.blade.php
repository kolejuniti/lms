@php
    $layoutMap = [
        'ADM'  => 'layouts.admin',
        'RGS'  => 'layouts.pendaftar',
        'AR'   => 'layouts.pendaftar_akademik',
        'FN'   => 'layouts.finance',
        'TS'   => 'layouts.treasurer',
        'DN'   => 'layouts.ketua_program',
        'OTR'  => 'layouts.other_user',
        'COOP' => 'layouts.coop',
        'UR'   => 'layouts.ur',
        'AO'   => 'layouts.ketua_program',
        'PL'   => 'layouts.ketua_program',
        'LCT'  => 'layouts.ketua_program',
        'HEA'  => 'layouts.hea',
        'HEP'  => 'layouts.hep',
    ];
    $userType = Auth::user()->usrtype ?? '';
    $layout = $layoutMap[$userType] ?? 'layouts.ketua_program';

    $hasCheckedIn = $todayAttendance !== null;
    $hasCheckedOut = $hasCheckedIn && $todayAttendance->check_out_at !== null;
    $recordedCheckInTime = $hasCheckedIn && $todayAttendance->check_in_at
        ? $todayAttendance->check_in_at->copy()->timezone(\App\Models\WfhAttendance::TIMEZONE)->format('h:i A')
        : null;
    $recordedCheckOutTime = $hasCheckedOut
        ? $todayAttendance->check_out_at->copy()->timezone(\App\Models\WfhAttendance::TIMEZONE)->format('h:i A')
        : null;
    $todayStatus = $hasCheckedIn ? ($todayAttendance->status ?? \App\Models\WfhAttendance::STATUS_ON_TIME) : null;
    $isLateToday = $todayStatus === \App\Models\WfhAttendance::STATUS_LATE;
@endphp

@extends($layout)

@section('title', 'WFH Check-in')

@section('main')
<div class="content-wrapper" style="min-height: 695.8px;">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">WFH Check-in</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">WFH Check-in</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fa fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa fa-times-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="fa fa-laptop me-2 text-primary"></i>Today's WFH Attendance
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                @if ($hasCheckedOut)
                                    <span class="badge bg-info fs-12 px-3 py-2">CHECKED OUT</span>
                                @elseif ($hasCheckedIn)
                                    <span class="badge bg-success fs-12 px-3 py-2">CHECKED IN</span>
                                @else
                                    <span class="badge bg-warning text-dark fs-12 px-3 py-2">NOT CHECKED IN</span>
                                @endif

                                @if ($hasCheckedIn)
                                    <span class="badge {{ $isLateToday ? 'bg-danger' : 'bg-success' }} fs-12 px-3 py-2">
                                        {{ strtoupper($todayStatus) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <div class="row align-items-center g-4">
                                <div class="col-lg-8">
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="p-3 bg-light rounded border h-p100">
                                                <small class="text-muted text-uppercase d-block mb-1">Today's Date</small>
                                                <div class="fw-bold fs-16">{{ $now->format('l, d/m/Y') }}</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 bg-light rounded border h-p100">
                                                <small class="text-muted text-uppercase d-block mb-1">Staff Name</small>
                                                <div class="fw-bold fs-16">{{ $user->name }}</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="p-3 bg-light rounded border h-p100">
                                                <small class="text-muted text-uppercase d-block mb-1">Attendance Status</small>
                                                @if ($hasCheckedIn)
                                                    <span class="badge {{ $isLateToday ? 'bg-danger' : 'bg-success' }} px-3 py-2">
                                                        {{ $todayStatus }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary px-3 py-2">NOT CHECKED IN</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="p-3 bg-light rounded border h-p100">
                                                <small class="text-muted text-uppercase d-block mb-1">Check-in Time</small>
                                                <div class="fw-bold fs-16">
                                                    {{ $recordedCheckInTime ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="p-3 bg-light rounded border h-p100">
                                                <small class="text-muted text-uppercase d-block mb-1">Check-out Time</small>
                                                <div class="fw-bold fs-16">
                                                    {{ $recordedCheckOutTime ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-muted fs-12">
                                        <i class="fa fa-info-circle me-1"></i>
                                        Check-in opens at <strong>08:00 AM</strong> (On Time: 08:00 AM – 08:30 AM; Late after 08:30 AM).
                                        Check-out is available from <strong>01:00 PM</strong> onwards.
                                    </div>
                                </div>

                                <div class="col-lg-4 text-center">
                                    <div class="p-4 rounded border bg-light d-flex flex-column gap-3">
                                        <div>
                                            <form action="{{ route('wfh.store') }}" method="POST" id="wfh-checkin-form">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    id="wfh-checkin-btn"
                                                    class="btn btn-lg w-p100 py-3 px-4 fw-bold d-inline-flex align-items-center justify-content-center gap-2 {{ $hasCheckedIn || !$canCheckInNow ? 'btn-secondary' : 'btn-primary' }}"
                                                    style="width: 100%; white-space: nowrap; letter-spacing: 0.04em;"
                                                    {{ ($hasCheckedIn || !$canCheckInNow) ? 'disabled aria-disabled=true' : '' }}
                                                >
                                                    <i class="fa {{ $hasCheckedIn ? 'fa-check-circle' : 'fa-sign-in' }}"></i>
                                                    <span>{{ $hasCheckedIn ? 'CHECKED IN' : 'CHECK IN' }}</span>
                                                </button>
                                            </form>
                                            <small class="text-muted d-block mt-2">
                                                @if ($hasCheckedIn)
                                                    Checked in today at {{ $recordedCheckInTime }} ({{ $todayStatus }}).
                                                @elseif (!$canCheckInNow)
                                                    Check-in opens at 08:00 AM.
                                                @else
                                                    Click CHECK IN to record today's WFH attendance.
                                                @endif
                                            </small>
                                        </div>

                                        <hr class="my-1">

                                        <div>
                                            <form action="{{ route('wfh.checkout') }}" method="POST" id="wfh-checkout-form">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    id="wfh-checkout-btn"
                                                    class="btn btn-lg w-p100 py-3 px-4 fw-bold d-inline-flex align-items-center justify-content-center gap-2 {{ ($hasCheckedIn && !$hasCheckedOut && $canCheckOutNow) ? 'btn-success' : 'btn-secondary' }}"
                                                    style="width: 100%; white-space: nowrap; letter-spacing: 0.04em;"
                                                    {{ (!$hasCheckedIn || $hasCheckedOut || !$canCheckOutNow) ? 'disabled aria-disabled=true' : '' }}
                                                >
                                                    <i class="fa {{ $hasCheckedOut ? 'fa-check-circle' : 'fa-sign-out' }}"></i>
                                                    <span>{{ $hasCheckedOut ? 'CHECKED OUT' : 'CHECK OUT' }}</span>
                                                </button>
                                            </form>
                                            <small class="text-muted d-block mt-2">
                                                @if ($hasCheckedOut)
                                                    Checked out today at {{ $recordedCheckOutTime }}.
                                                @elseif (!$hasCheckedIn)
                                                    Please check in first before checking out.
                                                @elseif (!$canCheckOutNow)
                                                    Check-out is available from 01:00 PM onwards.
                                                @else
                                                    Click CHECK OUT to record your WFH check-out.
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="fa fa-history me-2 text-primary"></i>My WFH Attendance History
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            <form action="{{ route('wfh.index') }}" method="GET" class="row g-3 align-items-end mb-4">
                                <div class="col-md-3 col-sm-6">
                                    <label for="filter_month" class="form-label fw-600">Filter by Month</label>
                                    <input
                                        type="month"
                                        id="filter_month"
                                        name="month"
                                        class="form-control"
                                        value="{{ $filters['month'] }}"
                                    >
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label for="filter_date_from" class="form-label fw-600">Date From</label>
                                    <input
                                        type="date"
                                        id="filter_date_from"
                                        name="date_from"
                                        class="form-control"
                                        value="{{ $filters['date_from'] }}"
                                    >
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label for="filter_date_to" class="form-label fw-600">Date To</label>
                                    <input
                                        type="date"
                                        id="filter_date_to"
                                        name="date_to"
                                        class="form-control"
                                        value="{{ $filters['date_to'] }}"
                                    >
                                </div>
                                <div class="col-md-3 col-sm-6 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fa fa-filter me-1"></i> Filter
                                    </button>
                                    <a href="{{ route('wfh.index') }}" class="btn btn-outline-secondary">
                                        Reset
                                    </a>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 70px;">No.</th>
                                            <th>Date</th>
                                            <th>Check-in Time</th>
                                            <th>Check-out Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($attendances as $index => $attendance)
                                            @php
                                                $rowStatus = $attendance->status ?? \App\Models\WfhAttendance::STATUS_ON_TIME;
                                                $isLateRow = $rowStatus === \App\Models\WfhAttendance::STATUS_LATE;
                                            @endphp
                                            <tr>
                                                <td>{{ $attendances->firstItem() + $index }}</td>
                                                <td>{{ $attendance->attendance_date->format('d/m/Y') }}</td>
                                                <td>{{ $attendance->check_in_at->copy()->timezone(\App\Models\WfhAttendance::TIMEZONE)->format('h:i A') }}</td>
                                                <td>
                                                    {{ $attendance->check_out_at
                                                        ? $attendance->check_out_at->copy()->timezone(\App\Models\WfhAttendance::TIMEZONE)->format('h:i A')
                                                        : '-' }}
                                                </td>
                                                <td>
                                                    <span class="badge {{ $isLateRow ? 'bg-danger' : 'bg-success' }}">
                                                        {{ $rowStatus }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    No WFH attendance records found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($attendances->hasPages())
                                <div class="mt-4 d-flex justify-content-end">
                                    {{ $attendances->links('vendor.pagination.bootstrap-5') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@section('content')
<script>
    (function () {
        var bindings = [
            { formId: 'wfh-checkin-form', btnId: 'wfh-checkin-btn', label: 'Checking in...' },
            { formId: 'wfh-checkout-form', btnId: 'wfh-checkout-btn', label: 'Checking out...' }
        ];

        bindings.forEach(function (item) {
            var form = document.getElementById(item.formId);
            var btn = document.getElementById(item.btnId);

            if (form && btn && !btn.disabled) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i><span>' + item.label + '</span>';
                });
            }
        });
    })();
</script>
@endsection
