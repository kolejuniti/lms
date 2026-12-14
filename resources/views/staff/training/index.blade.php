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
    $isCreateOld = old('_form_type') === 'create';
    $isEditOld = old('_form_type') === 'edit';
    $isSurveyOld = old('_form_type') === 'survey';
    $formattedTotalCpd = rtrim(rtrim(number_format($totalCpdPoints, 2, '.', ''), '0'), '.');
@endphp

@extends($layout)

@section('title', 'Course And Training')

@section('main')
<div class="content-wrapper" style="min-height: 695.8px;">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Course And Training</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Staff</li>
                                <li class="breadcrumb-item active" aria-current="page">Course And Training</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa fa-times-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">Course And Training</h3>
                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    data-toggle="modal"
                                    data-target="#createTrainingModal"
                                    data-bs-toggle="modal"
                                    data-bs-target="#createTrainingModal"
                                    onclick="$('#createTrainingModal').modal('show');"
                                >
                                    <i class="fa fa-plus me-1"></i> Permohonan Kursus &amp; Latihan
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="card mb-0 border">
                                    <div class="card-header bg-light">
                                        <b>User Info</b>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <small class="text-muted text-uppercase d-block mb-1">Name</small>
                                                <div class="fw-bold">{{ $user->name }}</div>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted text-uppercase d-block mb-1">No. IC / No. Passport</small>
                                                <div class="fw-bold">{{ $user->ic }}</div>
                                            </div>
                                            <div class="col-md-2 col-6">
                                                <small class="text-muted text-uppercase d-block mb-1">Total Trainings</small>
                                                <div class="fw-bold">{{ $trainings->count() }}</div>
                                            </div>
                                            <div class="col-md-2 col-6">
                                                <small class="text-muted text-uppercase d-block mb-1">Total CPD Point</small>
                                                <div class="fw-bold">{{ $formattedTotalCpd }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <b>List Of Course And Training</b>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="staff_training_table" class="table table-striped projects display dataTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 1%">No.</th>
                                                <th>Course Name</th>
                                                <th>Organizer</th>
                                                <th>Training Mode</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Year</th>
                                                <th>CPD Point</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($trainings as $key => $tr)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $tr->training_name }}</td>
                                                    <td>{{ $tr->organizer }}</td>
                                                    <td>{{ $tr->training_type }}</td>
                                                    <td>{{ $tr->start_date }}</td>
                                                    <td>{{ $tr->end_date }}</td>
                                                    <td>{{ $tr->start_time }}</td>
                                                    <td>{{ $tr->end_time }}</td>
                                                    <td>{{ $tr->year }}</td>
                                                    <td>{{ $tr->cpd_point }}</td>
                                                    <td class="text-center text-nowrap">
                                                        <button
                                                            type="button"
                                                            class="btn {{ $tr->survey ? 'btn-success' : 'btn-warning' }} btn-sm mr-1 survey-training-btn"
                                                            data-id="{{ $tr->id }}"
                                                            data-training-name="{{ $tr->training_name }}"
                                                            data-organizer="{{ $tr->organizer }}"
                                                            data-start-date="{{ $tr->start_date }}"
                                                            data-end-date="{{ $tr->end_date }}"
                                                            data-survey='@json($tr->survey)'
                                                        >
                                                            <i class="ti-clipboard"></i> Penilaian
                                                        </button>

                                                        <a
                                                            href="{{ route('staff.training.print', $tr->id) }}"
                                                            target="_blank"
                                                            class="btn btn-secondary btn-sm mr-1"
                                                        >
                                                            <i class="ti-printer"></i> Cetak
                                                        </a>

                                                        <button
                                                            type="button"
                                                            class="btn btn-info btn-sm mr-1 edit-training-btn"
                                                            data-id="{{ $tr->id }}"
                                                            data-training-name="{{ $tr->training_name }}"
                                                            data-organizer="{{ $tr->organizer }}"
                                                            data-training-type="{{ $tr->training_type }}"
                                                            data-start-date="{{ $tr->start_date }}"
                                                            data-end-date="{{ $tr->end_date }}"
                                                            data-start-time="{{ substr((string) $tr->start_time, 0, 5) }}"
                                                            data-end-time="{{ substr((string) $tr->end_time, 0, 5) }}"
                                                            data-year="{{ $tr->year }}"
                                                            data-cpd-point="{{ $tr->cpd_point }}"
                                                        >
                                                            <i class="ti-pencil-alt"></i> Edit
                                                        </button>

                                                        <form
                                                            action="{{ route('staff.training.destroy', $tr->id) }}"
                                                            method="POST"
                                                            class="d-inline delete-training-form"
                                                        >
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="ti-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center text-muted py-4">
                                                        No training records found.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div id="createTrainingModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="createTrainingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('staff.training.store') }}" method="POST" id="staff-training-form">
                @csrf
                <input type="hidden" name="_form_type" value="create">

                <div class="modal-header">
                    <h5 class="modal-title" id="createTrainingModalLabel">Permohonan Kursus &amp; Latihan</h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-dismiss="modal"
                        data-bs-dismiss="modal"
                        onclick="$('#createTrainingModal').modal('hide');"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label" for="training_name">Course Name</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="training_name"
                                    name="training_name"
                                    value="{{ $isCreateOld ? old('training_name') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label" for="organizer">Organizer</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="organizer"
                                    name="organizer"
                                    value="{{ $isCreateOld ? old('organizer') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label" for="training_type">Training Mode</label>
                                <select class="form-select" id="training_type" name="training_type" required>
                                    <option value="" disabled {{ !($isCreateOld && old('training_type')) ? 'selected' : '' }}>-</option>
                                    @foreach ($trainingTypes as $typeOption)
                                        <option value="{{ $typeOption }}" {{ ($isCreateOld && old('training_type') === $typeOption) ? 'selected' : '' }}>
                                            {{ $typeOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="start_date">Start Date</label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="start_date"
                                    name="start_date"
                                    value="{{ $isCreateOld ? old('start_date') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="end_date">End Date</label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="end_date"
                                    name="end_date"
                                    value="{{ $isCreateOld ? old('end_date') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="start_time">Start Time</label>
                                <input
                                    type="time"
                                    class="form-control"
                                    id="start_time"
                                    name="start_time"
                                    value="{{ $isCreateOld ? old('start_time') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="end_time">End Time</label>
                                <input
                                    type="time"
                                    class="form-control"
                                    id="end_time"
                                    name="end_time"
                                    value="{{ $isCreateOld ? old('end_time') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="year">Year</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="year"
                                    name="year"
                                    min="1900"
                                    max="2100"
                                    value="{{ $isCreateOld ? old('year') : date('Y') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="cpd_point">CPD Point</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    class="form-control"
                                    id="cpd_point"
                                    name="cpd_point"
                                    value="{{ $isCreateOld ? old('cpd_point') : '' }}"
                                    required
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal"
                        data-bs-dismiss="modal"
                        onclick="$('#createTrainingModal').modal('hide');"
                    >
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary">Register</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editTrainingModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="editTrainingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form
                id="editTrainingForm"
                action="{{ $isEditOld && old('_edit_id') ? route('staff.training.update', old('_edit_id')) : '#' }}"
                method="POST"
            >
                @csrf
                @method('PATCH')
                <input type="hidden" name="_form_type" value="edit">
                <input type="hidden" name="_edit_id" id="edit_id" value="{{ $isEditOld ? old('_edit_id') : '' }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="editTrainingModalLabel">Edit Training</h5>
                    <button
                        type="button"
                        class="btn btn-danger btn-sm close"
                        data-dismiss="modal"
                        data-bs-dismiss="modal"
                        onclick="$('#editTrainingModal').modal('hide');"
                        aria-label="Close"
                    >
                        &times;
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_training_name">Course Name</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="edit_training_name"
                                    name="training_name"
                                    value="{{ $isEditOld ? old('training_name') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_organizer">Organizer</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="edit_organizer"
                                    name="organizer"
                                    value="{{ $isEditOld ? old('organizer') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_training_type">Training Mode</label>
                                <select class="form-select" id="edit_training_type" name="training_type" required>
                                    <option value="" disabled>-</option>
                                    @foreach ($trainingTypes as $typeOption)
                                        <option value="{{ $typeOption }}" {{ ($isEditOld && old('training_type') === $typeOption) ? 'selected' : '' }}>
                                            {{ $typeOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_start_date">Start Date</label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="edit_start_date"
                                    name="start_date"
                                    value="{{ $isEditOld ? old('start_date') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_end_date">End Date</label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="edit_end_date"
                                    name="end_date"
                                    value="{{ $isEditOld ? old('end_date') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_start_time">Start Time</label>
                                <input
                                    type="time"
                                    class="form-control"
                                    id="edit_start_time"
                                    name="start_time"
                                    value="{{ $isEditOld ? old('start_time') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_end_time">End Time</label>
                                <input
                                    type="time"
                                    class="form-control"
                                    id="edit_end_time"
                                    name="end_time"
                                    value="{{ $isEditOld ? old('end_time') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_year">Year</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="edit_year"
                                    name="year"
                                    min="1900"
                                    max="2100"
                                    value="{{ $isEditOld ? old('year') : '' }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="edit_cpd_point">CPD Point</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    class="form-control"
                                    id="edit_cpd_point"
                                    name="cpd_point"
                                    value="{{ $isEditOld ? old('cpd_point') : '' }}"
                                    required
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        data-dismiss="modal"
                        data-bs-dismiss="modal"
                        onclick="$('#editTrainingModal').modal('hide');"
                    >
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="surveyTrainingModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="surveyTrainingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form
                id="surveyTrainingForm"
                action="{{ $isSurveyOld && old('_survey_training_id') ? route('staff.training.survey.store', old('_survey_training_id')) : '#' }}"
                method="POST"
            >
                @csrf
                <input type="hidden" name="_form_type" value="survey">
                <input type="hidden" name="_survey_training_id" id="survey_training_id" value="{{ $isSurveyOld ? old('_survey_training_id') : '' }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="surveyTrainingModalLabel">BORANG PENILAIAN LATIHAN</h5>
                    <button
                        type="button"
                        class="btn btn-danger btn-sm close"
                        data-dismiss="modal"
                        data-bs-dismiss="modal"
                        onclick="$('#surveyTrainingModal').modal('hide');"
                        aria-label="Close"
                    >
                        &times;
                    </button>
                </div>

                <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                    <div class="alert alert-light border mb-4">
                        <div class="fw-bold" id="survey_course_title">{{ $isSurveyOld ? old('_survey_course_title') : '' }}</div>
                        <small class="text-muted" id="survey_course_meta">{{ $isSurveyOld ? old('_survey_course_meta') : '' }}</small>
                    </div>
                    <input type="hidden" name="_survey_course_title" id="survey_course_title_input" value="{{ $isSurveyOld ? old('_survey_course_title') : '' }}">
                    <input type="hidden" name="_survey_course_meta" id="survey_course_meta_input" value="{{ $isSurveyOld ? old('_survey_course_meta') : '' }}">

                    @foreach ($surveySections as $section)
                        <div class="card border mb-4">
                            <div class="card-header bg-light">
                                <b>{{ $section['title'] }}</b>
                            </div>
                            <div class="card-body">
                                @foreach ($section['questions'] as $question)
                                    @php
                                        $field = $question['field'];
                                        $oldValue = $isSurveyOld ? old($field) : null;
                                    @endphp

                                    @if (!empty($question['group_heading']))
                                        <p class="fw-bold mb-2">{{ $question['group_heading'] }}</p>
                                    @endif

                                    <div class="form-group mb-3">
                                        <label class="form-label d-block mb-2" @if ($question['type'] !== 'radio') for="survey_{{ $field }}" @endif>
                                            {{ $question['label'] }}
                                            @if ($question['required'])
                                                <span class="text-danger">*</span>
                                            @endif
                                        </label>

                                        @if ($question['type'] === 'radio')
                                            <div class="d-flex flex-wrap gap-3">
                                                @foreach ($question['options'] as $optIdx => $option)
                                                    @php
                                                        $inputId = 'survey_' . $field . '_' . $optIdx;
                                                    @endphp
                                                    <div class="form-check form-check-inline mr-3">
                                                        <input
                                                            class="form-check-input survey-radio"
                                                            type="radio"
                                                            name="{{ $field }}"
                                                            id="{{ $inputId }}"
                                                            value="{{ $option }}"
                                                            {{ $oldValue === $option ? 'checked' : '' }}
                                                            {{ $question['required'] ? 'required' : '' }}
                                                        >
                                                        <label class="form-check-label" for="{{ $inputId }}">
                                                            {{ $option }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif ($question['type'] === 'text')
                                            <input
                                                type="text"
                                                class="form-control survey-text"
                                                id="survey_{{ $field }}"
                                                name="{{ $field }}"
                                                value="{{ $oldValue ?? '' }}"
                                                {{ $question['required'] ? 'required' : '' }}
                                            >
                                        @else
                                            <textarea
                                                class="form-control survey-textarea"
                                                id="survey_{{ $field }}"
                                                name="{{ $field }}"
                                                rows="3"
                                                {{ $question['required'] ? 'required' : '' }}
                                            >{{ $oldValue ?? '' }}</textarea>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        data-dismiss="modal"
                        data-bs-dismiss="modal"
                        onclick="$('#surveyTrainingModal').modal('hide');"
                    >
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('content')
<script>
    $(document).ready(function () {
        var staffName = @json($user->name);
        var hasRows = {{ $trainings->count() > 0 ? 'true' : 'false' }};

        if (hasRows && $.fn.DataTable) {
            $('#staff_training_table').DataTable({
                dom: 'lBfrtip',
                buttons: [
                    {
                        extend: 'pdfHtml5',
                        title: 'Training - ' + staffName,
                        text: 'Report',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        },
                        customize: function (doc) {
                            if (doc.content && doc.content[1]) {
                                doc.content[1].alignment = 'center';
                            }

                            var currentDate = new Intl.DateTimeFormat('en-GB').format(new Date());
                            doc.content.unshift({
                                text: currentDate,
                                alignment: 'right',
                                margin: [0, 10, 10, 0],
                                style: 'header'
                            });
                        }
                    }
                ]
            });
        }

        function computeCpdPoint(startDateStr, endDateStr, startTimeStr, endTimeStr) {
            if (!startDateStr || !endDateStr || !startTimeStr || !endTimeStr) {
                return null;
            }

            var startParts = startDateStr.split('-').map(Number);
            var endParts = endDateStr.split('-').map(Number);
            if (startParts.length !== 3 || endParts.length !== 3) {
                return null;
            }

            var startUtc = Date.UTC(startParts[0], startParts[1] - 1, startParts[2]);
            var endUtc = Date.UTC(endParts[0], endParts[1] - 1, endParts[2]);
            if (isNaN(startUtc) || isNaN(endUtc) || endUtc < startUtc) {
                return null;
            }

            var days = Math.round((endUtc - startUtc) / 86400000) + 1;

            var startTimeParts = startTimeStr.split(':').map(Number);
            var endTimeParts = endTimeStr.split(':').map(Number);
            if (startTimeParts.length < 2 || endTimeParts.length < 2) {
                return null;
            }

            var startMinutes = startTimeParts[0] * 60 + startTimeParts[1];
            var endMinutes = endTimeParts[0] * 60 + endTimeParts[1];
            if (isNaN(startMinutes) || isNaN(endMinutes) || endMinutes < startMinutes) {
                return null;
            }

            var hoursPerDay = (endMinutes - startMinutes) / 60;
            return Math.round(hoursPerDay * days * 100) / 100;
        }

        function bindCpdAutoFill(startDateSel, endDateSel, startTimeSel, endTimeSel, cpdSel) {
            var recalculate = function () {
                var cpd = computeCpdPoint(
                    $(startDateSel).val(),
                    $(endDateSel).val(),
                    $(startTimeSel).val(),
                    $(endTimeSel).val()
                );

                if (cpd !== null) {
                    $(cpdSel).val(cpd);
                }
            };

            $(startDateSel + ', ' + endDateSel + ', ' + startTimeSel + ', ' + endTimeSel).on('input change', recalculate);
        }

        $('#start_date').on('change', function () {
            var val = $(this).val();
            if (val && val.length >= 4) {
                $('#year').val(val.substring(0, 4));
            }
            if (!$('#end_date').val()) {
                $('#end_date').val(val);
            }
        });

        $('#edit_start_date').on('change', function () {
            var val = $(this).val();
            if (val && val.length >= 4) {
                $('#edit_year').val(val.substring(0, 4));
            }
        });

        bindCpdAutoFill('#start_date', '#end_date', '#start_time', '#end_time', '#cpd_point');
        bindCpdAutoFill('#edit_start_date', '#edit_end_date', '#edit_start_time', '#edit_end_time', '#edit_cpd_point');

        $(document).on('click', '.edit-training-btn', function () {
            var btn = $(this);
            var id = btn.data('id');
            var updateUrl = @json(url('/staff/training')) + '/' + id;

            $('#editTrainingForm').attr('action', updateUrl);
            $('#edit_id').val(id);
            $('#edit_training_name').val(btn.data('training-name'));
            $('#edit_organizer').val(btn.data('organizer'));
            $('#edit_training_type').val(btn.data('training-type'));
            $('#edit_start_date').val(btn.data('start-date'));
            $('#edit_end_date').val(btn.data('end-date'));
            $('#edit_start_time').val(btn.data('start-time'));
            $('#edit_end_time').val(btn.data('end-time'));
            $('#edit_year').val(btn.data('year'));
            $('#edit_cpd_point').val(btn.data('cpd-point'));

            $('#editTrainingModal').modal('show');
        });

        $(document).on('click', '.survey-training-btn', function () {
            var btn = $(this);
            var id = btn.data('id');
            var surveyUrl = @json(url('/staff/training')) + '/' + id + '/survey';
            var surveyData = btn.data('survey') || {};
            var courseTitle = btn.data('training-name') || '';
            var courseMeta = (btn.data('organizer') || '') + ' (' + (btn.data('start-date') || '') + ' - ' + (btn.data('end-date') || '') + ')';

            $('#surveyTrainingForm').attr('action', surveyUrl);
            $('#survey_training_id').val(id);
            $('#survey_course_title').text(courseTitle);
            $('#survey_course_meta').text(courseMeta);
            $('#survey_course_title_input').val(courseTitle);
            $('#survey_course_meta_input').val(courseMeta);

            $('#surveyTrainingForm .survey-radio').prop('checked', false);
            $('#surveyTrainingForm .survey-text, #surveyTrainingForm .survey-textarea').val('');

            for (var i = 1; i <= 18; i++) {
                var field = 'q' + i;
                var val = surveyData[field];
                if (val !== undefined && val !== null && val !== '') {
                    var textInput = $('#survey_' + field);
                    if (textInput.length) {
                        textInput.val(val);
                    } else {
                        $('#surveyTrainingForm input[name="' + field + '"]').each(function () {
                            if ($(this).val() === String(val)) {
                                $(this).prop('checked', true);
                            }
                        });
                    }
                }
            }

            $('#surveyTrainingModal').modal('show');
        });

        $(document).on('submit', '.delete-training-form', function (e) {
            var form = this;
            if ($(form).data('confirmed')) {
                return true;
            }
            e.preventDefault();

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This will be permanent',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $(form).data('confirmed', true);
                        form.submit();
                    }
                });
            } else if (confirm('Are you sure you want to delete this training record?')) {
                $(form).data('confirmed', true);
                form.submit();
            }
        });

        @if ($isCreateOld)
            $('#createTrainingModal').modal('show');
        @endif

        @if ($isEditOld && old('_edit_id'))
            $('#editTrainingModal').modal('show');
        @endif

        @if ($isSurveyOld && old('_survey_training_id'))
            $('#surveyTrainingModal').modal('show');
        @endif
    });
</script>
@endsection
