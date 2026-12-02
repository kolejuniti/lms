@extends('layouts.admin')

@section('title', 'WFH Report')

@section('main')
<div class="content-wrapper" style="min-height: 695.8px;">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">WFH Attendance Report</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">WFH</li>
                                <li class="breadcrumb-item active" aria-current="page">WFH Report</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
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
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="fa fa-filter me-2 text-primary"></i>Filter Options
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            <form action="{{ route('admin.report.wfh') }}" method="GET" class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label for="filter_user_ic" class="form-label fw-600">Staff Name</label>
                                    <select id="filter_user_ic" name="user_ic" class="form-select select2">
                                        <option value="">All Users</option>
                                        @foreach ($users as $staff)
                                            <option value="{{ $staff->ic }}" {{ $filters['user_ic'] === $staff->ic ? 'selected' : '' }}>
                                                {{ $staff->name }} ({{ $staff->ic }})
                                            </option>
                                        @endforeach
                                    </select>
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
                                <div class="col-md-2 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fa fa-search me-1"></i> Filter
                                    </button>
                                    <a href="{{ route('admin.report.wfh') }}" class="btn btn-outline-secondary">
                                        Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="fa fa-table me-2 text-primary"></i>WFH Attendance Records
                            </h5>
                            <span class="text-muted fs-13">
                                Total: <strong>{{ $attendances->total() }}</strong> {{ $attendances->total() === 1 ? 'record' : 'records' }}
                            </span>
                        </div>

                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 70px;">No.</th>
                                            <th>Name</th>
                                            <th>IC</th>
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
                                                <td>{{ $attendance->user_name ?? '-' }}</td>
                                                <td>{{ $attendance->user_ic }}</td>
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
                                                <td colspan="7" class="text-center text-muted py-4">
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
    $(document).ready(function () {
        if ($.fn && typeof $.fn.select2 === 'function') {
            $('#filter_user_ic').select2({
                width: '100%',
                placeholder: 'All Users',
                allowClear: true
            });
        }
    });
</script>
@endsection
