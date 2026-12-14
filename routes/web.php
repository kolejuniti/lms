<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/loginAdmin', function () {
    return view('auth.loginAdmin');
});



Auth::routes();

Route::get('/home', function () {
    return view('auth.login');
});

// Spotify Widget Routes
Route::get('/spotify-debug', function () {
    return view('spotify-debug');
})->middleware('auth');

Route::group(['prefix' => 'spotify'], function () {
    Route::get('/auth', [App\Http\Controllers\SpotifyController::class, 'authenticate'])->name('spotify.auth');
    Route::get('/callback', [App\Http\Controllers\SpotifyController::class, 'callback'])->name('spotify.callback');
    Route::post('/refresh', [App\Http\Controllers\SpotifyController::class, 'refreshToken'])->name('spotify.refresh');
    Route::get('/search', [App\Http\Controllers\SpotifyController::class, 'search'])->name('spotify.search');
    Route::get('/playlists', [App\Http\Controllers\SpotifyController::class, 'getPlaylists'])->name('spotify.playlists');
    Route::get('/current', [App\Http\Controllers\SpotifyController::class, 'getCurrentPlayback'])->name('spotify.current');
    Route::post('/disconnect', [App\Http\Controllers\SpotifyController::class, 'disconnect'])->name('spotify.disconnect');
    Route::get('/check-auth', [App\Http\Controllers\SpotifyController::class, 'checkAuth'])->name('spotify.check');
    Route::get('/token', [App\Http\Controllers\SpotifyController::class, 'getToken'])->name('spotify.token');
});

Route::get('/SA', [App\Http\Controllers\SuperAdminController::class, 'index']);
Route::post('/SA/import', [App\Http\Controllers\SuperAdminController::class, 'import']);

Route::get('/admin_dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/hep_dashboard', [App\Http\Controllers\HEPController::class, 'dashboard'])->name('hep.dashboard')->middleware('auth');

Route::group(['prefix' => 'hep', 'middleware' => 'auth'], function () {
    Route::get('/vehicle-sticker-records', [App\Http\Controllers\HEPController::class, 'vehicleStickerIndex'])->name('hep.vehicle_sticker.index');
    Route::match(['get', 'post'], '/vehicle-sticker/search', [App\Http\Controllers\HEPController::class, 'vehicleStickerSearch'])->name('hep.vehicle_sticker.search');
    Route::post('/vehicle-sticker/update', [App\Http\Controllers\HEPController::class, 'vehicleStickerUpdate'])->name('hep.vehicle_sticker.update');
    Route::post('/vehicle-sticker/cancel', [App\Http\Controllers\HEPController::class, 'vehicleStickerCancel'])->name('hep.vehicle_sticker.cancel');
});
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin');
Route::get('/admin/{id}/edit', [App\Http\Controllers\AdminController::class, 'edit'])->name('admin.edit');
Route::patch('/admin/{id}', [App\Http\Controllers\AdminController::class, 'update'])->name('admin.update');
Route::delete('/admin/{id}/document/delete', [App\Http\Controllers\AdminController::class, 'deleteStaffDocument'])->name('admin.document.delete');
Route::get('/admin/create', [App\Http\Controllers\AdminController::class, 'create'])->name('admin.create');
Route::post('/admin/store', [App\Http\Controllers\AdminController::class, 'store'])->name('admin.store');
Route::delete('/admin/delete', [App\Http\Controllers\AdminController::class, 'delete'])->name('admin.delete');
Route::post('/admin/getProgramoptions', [App\Http\Controllers\AdminController::class, 'getProgramoptions']);
Route::post('/admin/getProgramoptions2', [App\Http\Controllers\AdminController::class, 'getProgramoptions2']);

// Past Work Experiences (tbluser_experiences)
Route::post('/admin/experience/store', [App\Http\Controllers\AdminController::class, 'experienceStore'])->name('admin.experience.store');
Route::post('/admin/experience/update', [App\Http\Controllers\AdminController::class, 'experienceUpdate'])->name('admin.experience.update');
Route::post('/admin/experience/delete', [App\Http\Controllers\AdminController::class, 'experienceDelete'])->name('admin.experience.delete');
Route::get('/admin/report/lecturer', [App\Http\Controllers\AdminController::class, 'getReportLecturer'])->name('admin.report.lecturer');
Route::post('/admin/report/lecturer/getLecturer', [App\Http\Controllers\AdminController::class, 'getReportLecturerList']);
Route::post('/admin/report/lecturer/getSubject', [App\Http\Controllers\AdminController::class, 'getReportSubjectList']);
Route::post('/admin/report/lecturer/getFolder', [App\Http\Controllers\AdminController::class, 'getFolder']);
Route::post('/admin/report/lecturer/getSubfolder', [App\Http\Controllers\AdminController::class, 'getSubFolder']);
Route::post('/admin/report/lecturer/getSubfolder/getSubfolder2', [App\Http\Controllers\AdminController::class, 'getSubFolder2']);
Route::post('/admin/report/lecturer/getSubfolder/getSubfolder2/getMaterial', [App\Http\Controllers\AdminController::class, 'getMaterial']);
Route::get('/admin/attendance/report', [App\Http\Controllers\AdminController::class, 'listAttendance'])->name('admin.attendance');
//Route::post('/admin/report/lecturer/getAssessment', [App\Http\Controllers\AdminController::class, 'getAssessment']);
Route::get('/admin/report/assessment', [App\Http\Controllers\AdminController::class, 'assessment'])->name('admin.report.assessment');
Route::post('/admin/report/assessment/getAssessment', [App\Http\Controllers\AdminController::class, 'getAssessment']);
Route::post('/admin/report/lecturer/getUserLog', [App\Http\Controllers\AdminController::class, 'getUserLog']);
Route::get('/admin/report/student', [App\Http\Controllers\AdminController::class, 'assessmentreport'])->name('admin.report.student');
Route::get('/admin/report/lecturerProgram', [App\Http\Controllers\AdminController::class, 'lecturerProgram'])->name('admin.report.lecturerProgram');
Route::get('/admin/report/academicStaffProgram', [App\Http\Controllers\AdminController::class, 'academicStaffProgram'])->name('admin.report.academicStaffProgram');
Route::post('/admin/report/academicStaffProgram/get', [App\Http\Controllers\AdminController::class, 'getAcademicStaffProgram'])->name('admin.report.academicStaffProgram.get');
Route::get('/admin/report/academicStaffProgram/export', [App\Http\Controllers\AdminController::class, 'exportAcademicStaffProgram'])->name('admin.report.academicStaffProgram.export');
Route::post('/admin/report/lecturerProgram/getLecturerProgram', [App\Http\Controllers\AdminController::class, 'getLecturerProgram'])->name('admin.getLecturerProgram');
Route::get('/admin/report/wfh', [App\Http\Controllers\AdminController::class, 'wfhReport'])->middleware(['auth:web'])->name('admin.report.wfh');
Route::get('/admin/training', [App\Http\Controllers\AdminController::class, 'userTraining'])->name('admin.training');
Route::post('/admin/training/getUserList', [App\Http\Controllers\AdminController::class, 'getUserList']);
Route::post('/admin/training/getUserInfo', [App\Http\Controllers\AdminController::class, 'getUserInfo']);
Route::get('/admin/training/getTrainingData', [App\Http\Controllers\AdminController::class, 'getTrainingData']);
Route::patch('/admin/training/updateTrainingData', [App\Http\Controllers\AdminController::class, 'updateTrainingData']);
Route::post('/admin/training/storeUserTraining', [App\Http\Controllers\AdminController::class, 'storeUserTraining']);
Route::post('/admin/training/deleteUserTraining', [App\Http\Controllers\AdminController::class, 'deleteUserTraining']);
Route::get('/admin/training/{id}/print', [App\Http\Controllers\AdminController::class, 'printUserTraining'])->whereNumber('id')->name('admin.training.print');



Route::get('/KP', [App\Http\Controllers\KP_Controller::class, 'index'])->name('ketua_program');
Route::get('/staff/vehicle_register', [App\Http\Controllers\KP_Controller::class, 'vehicleSticker'])->name('kp.vehicle_sticker');
Route::get('/staff/vehicle_register/print/{id}', [App\Http\Controllers\KP_Controller::class, 'printVehicleSticker'])->name('kp.vehicle_sticker.print');
Route::prefix('staff/wfh-checkin')->middleware(['auth:web'])->name('wfh.')->group(function () {
    Route::get('/', [App\Http\Controllers\WfhAttendanceController::class, 'index'])->name('index');
    Route::post('/', [App\Http\Controllers\WfhAttendanceController::class, 'store'])->name('store');
    Route::post('/checkout', [App\Http\Controllers\WfhAttendanceController::class, 'checkOut'])->name('checkout');
});
Route::prefix('staff/training')->middleware(['auth:web'])->name('staff.training.')->group(function () {
    Route::get('/', [App\Http\Controllers\StaffTrainingController::class, 'index'])->name('index');
    Route::post('/', [App\Http\Controllers\StaffTrainingController::class, 'store'])->name('store');
    Route::get('/{id}', [App\Http\Controllers\StaffTrainingController::class, 'show'])->whereNumber('id')->name('show');
    Route::patch('/{id}', [App\Http\Controllers\StaffTrainingController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [App\Http\Controllers\StaffTrainingController::class, 'destroy'])->whereNumber('id')->name('destroy');
    Route::get('/{id}/survey', [App\Http\Controllers\StaffTrainingController::class, 'showSurvey'])->whereNumber('id')->name('survey.show');
    Route::post('/{id}/survey', [App\Http\Controllers\StaffTrainingController::class, 'storeSurvey'])->whereNumber('id')->name('survey.store');
    Route::get('/{id}/print', [App\Http\Controllers\StaffTrainingController::class, 'print'])->whereNumber('id')->name('print');
});
Route::post('/KP/vehicle_register/store', [App\Http\Controllers\KP_Controller::class, 'storeVehicleSticker'])->name('kp.vehicle_sticker.store');
Route::delete('/KP/vehicle_register/{id}', [App\Http\Controllers\KP_Controller::class, 'deleteVehicleSticker'])->name('kp.vehicle_sticker.delete');
Route::get('/KP/create', [App\Http\Controllers\KP_Controller::class, 'create'])->name('kp.create');
Route::post('/KP/store', [App\Http\Controllers\KP_Controller::class, 'store'])->name('kp.store');
Route::delete('/KP/delete', [App\Http\Controllers\KP_Controller::class, 'delete'])->name('kp.delete');
Route::any('/KP/students', [App\Http\Controllers\KP_Controller::class, 'student'])->name('kp.student');
Route::get('/KP/{course}/assessment', [App\Http\Controllers\KP_Controller::class, 'assessment'])->name('kp.assessment');
Route::get('/KP/{group}/edit', [App\Http\Controllers\KP_Controller::class, 'edit'])->name('kp.edit');
Route::get('/KP/{group}/editgroup', [App\Http\Controllers\KP_Controller::class, 'editgroup'])->name('kp.editgroup');
Route::patch('/KP/{group}/updategroup/{id}', [App\Http\Controllers\KP_Controller::class, 'updategroup'])->name('kp.updategroup');
Route::patch('/KP/{group}', [App\Http\Controllers\KP_Controller::class, 'update'])->name('kp.update');
Route::patch('/KP/{course}/update/marks', [App\Http\Controllers\KP_Controller::class, 'update_marks'])->name('kp.update.marks');
Route::post('/KP/{course}/insert/marks', [App\Http\Controllers\KP_Controller::class, 'insert_marks'])->name('kp.insert.marks');
Route::delete('/KP/{course}/delete/marks', [App\Http\Controllers\KP_Controller::class, 'delete_marks']);
Route::get('/KP/create/group', [App\Http\Controllers\KP_Controller::class, 'create_group'])->name('kp.group');
Route::post('/KP/group/getStudentTable', [App\Http\Controllers\KP_Controller::class, 'getStudentTable']);
Route::post('/KP/group/getStudentTable2', [App\Http\Controllers\KP_Controller::class, 'getStudentTable2']);
Route::post('KP/group/getcourseoptions', [App\Http\Controllers\KP_Controller::class, 'getCourse']);
Route::post('KP/group/getLecturerSubject', [App\Http\Controllers\KP_Controller::class, 'getLecturerSubject']);
Route::post('KP/group/deleteLecturerSubject', [App\Http\Controllers\KP_Controller::class, 'deleteLecturerSubject']);
Route::post('KP/group/getlectureroptions', [App\Http\Controllers\KP_Controller::class, 'getLecturer']);
Route::post('KP/group/updatelectureroptions', [App\Http\Controllers\KP_Controller::class, 'updateLecturer']);
Route::patch('KP/group/update', [App\Http\Controllers\KP_Controller::class, 'update_group'])->name('kp.group.update');
Route::get('/KP/lecturer', [App\Http\Controllers\KP_Controller::class, 'lecturerindex'])->name('kp.lecturer');
Route::post('/KP/lecturer/filter', [App\Http\Controllers\KP_Controller::class, 'getLecturerTable']);
Route::get('/KP/lecturer/report/{id}', [App\Http\Controllers\KP_Controller::class, 'lecturer_report'])->name('kp.lecturer.report');
Route::get('/KP/marks', [App\Http\Controllers\KP_Controller::class, 'courseMark'])->name('kp.coursemark');
Route::get('/KP/report/file', [App\Http\Controllers\KP_Controller::class, 'lecturerReportFile'])->name('kp.report.file');
Route::get('/KP/report/assessment2', [App\Http\Controllers\KP_Controller::class, 'assessment2'])->name('kp.report.assessment2');
Route::post('/KP/report/assessment/getAssessment', [App\Http\Controllers\KP_Controller::class, 'getAssessment']);
Route::get('/KP/assign/meetingHour', [App\Http\Controllers\KP_Controller::class, 'meetingHour'])->name('kp.assign.meetingHour');
Route::post('/KP/assign/getMeetingHour', [App\Http\Controllers\KP_Controller::class, 'getMeetingHour']);
Route::post('/KP/assign/submitMeetingHour', [App\Http\Controllers\KP_Controller::class, 'submitMeetingHour']);

// KP Replacement Class Routes
Route::get('/KP/replacement_class/pending', [App\Http\Controllers\KP_Controller::class, 'replacementClassPending'])->name('kp.replacement_class.pending');
Route::get('/KP/replacement_class/all', [App\Http\Controllers\KP_Controller::class, 'replacementClassAll'])->name('kp.replacement_class.all');
Route::get('/KP/replacement_class/count_pending', [App\Http\Controllers\KP_Controller::class, 'countPendingReplacementClasses'])->name('kp.replacement_class.count_pending');
Route::post('/KP/replacement_class/update_status', [App\Http\Controllers\KP_Controller::class, 'updateReplacementClassStatus'])->name('kp.replacement_class.update_status');
Route::post('/KP/replacement_class/update_revised_status', [App\Http\Controllers\KP_Controller::class, 'updateRevisedDateStatus'])->name('kp.replacement_class.update_revised_status');

Route::get('/AO', [App\Http\Controllers\AO_Controller::class, 'index'])->name('pegawai_takbir');

Route::get('/DN', [App\Http\Controllers\DN_Controller::class, 'index'])->name('dekan');

Route::get('/pendaftar_dashboard', [App\Http\Controllers\PendaftarController::class, 'dashboard'])->name('pendaftar.dashboard')->middleware('auth');
Route::post('/pendaftar_dashboard/getCircleData', [App\Http\Controllers\PendaftarController::class, 'getCircleData'])->middleware('auth');
Route::get('/pendaftar', [App\Http\Controllers\PendaftarController::class, 'index'])->name('pendaftar');
Route::get('/pendaftar/create', [App\Http\Controllers\PendaftarController::class, 'create'])->name('pendaftar.create');
Route::post('/pendaftar/create/search', [App\Http\Controllers\PendaftarController::class, 'createSearch'])->name('pendaftar.create.search');
Route::post('/pendaftar/store', [App\Http\Controllers\PendaftarController::class, 'store'])->name('pendaftar.store');
Route::get('/pendaftar/surat_tawaran', [App\Http\Controllers\PendaftarController::class, 'suratTawaran'])->name('pendaftar.surat_tawaran');
Route::get('/pendaftar/view/{ic}', [App\Http\Controllers\PendaftarController::class, 'view'])->name('pendaftar.view');
Route::get('/pendaftar/edit/{ic}', [App\Http\Controllers\PendaftarController::class, 'edit'])->name('pendaftar.edit');
Route::post('/pendaftar/edit/update', [App\Http\Controllers\PendaftarController::class, 'update'])->name('pendaftar.update');
Route::post('/pendaftar/getProgram', [App\Http\Controllers\PendaftarController::class, 'getProgram'])->name('pendaftar.getProgram');
Route::delete('/pendaftar/delete', [App\Http\Controllers\PendaftarController::class, 'delete'])->name('pendaftar.delete');
Route::post('/pendaftar/group/getSubject', [App\Http\Controllers\PendaftarController::class, 'getSubjectOption']);
Route::post('/pendaftar/group/getStudentTableIndex', [App\Http\Controllers\PendaftarController::class, 'getStudentTableIndex']);
Route::post('/pendaftar/group/getStudentTableIndex2', [App\Http\Controllers\PendaftarController::class, 'getStudentTableIndex2']);
Route::post('/pendaftar/group/getGroupOption', [App\Http\Controllers\PendaftarController::class, 'getGroupOption']);
Route::get('/pendaftar/spm/{ic}', [App\Http\Controllers\PendaftarController::class, 'spmIndex'])->name('pendaftar.spm');
Route::post('/pendaftar/spm/{ic}/store', [App\Http\Controllers\PendaftarController::class, 'spmStore'])->name('pendaftar.spm.store');
Route::post('/pendaftar/spm/{ic}/SPMVstore', [App\Http\Controllers\PendaftarController::class, 'SPMVStore'])->name('pendaftar.spmv.store');
Route::post('/pendaftar/spm/{ic}/SKMstore', [App\Http\Controllers\PendaftarController::class, 'SKMStore'])->name('pendaftar.skm.store');
Route::post('/pendaftar/spm/{ic}/SKKstore', [App\Http\Controllers\PendaftarController::class, 'SKKStore'])->name('pendaftar.skk.store');
Route::get('/pendaftar/student/edit', [App\Http\Controllers\PendaftarController::class, 'studentEdit'])->name('pendaftar.student.edit');
Route::get('/pendaftar/student/export', [App\Http\Controllers\PendaftarController::class, 'exportStudentEdit'])->name('pendaftar.student.export');
Route::get('/pendaftar/student/status', [App\Http\Controllers\PendaftarController::class, 'studentStatus'])->name('pendaftar.student.status');
Route::post('/pendaftar/student/status/listStudent', [App\Http\Controllers\PendaftarController::class, 'getStudentList']);
Route::post('/pendaftar/student/status/getStudent', [App\Http\Controllers\PendaftarController::class, 'getStudentInfo']);
Route::post('/pendaftar/student/status/storeStudent', [App\Http\Controllers\PendaftarController::class, 'storeStudentInfo']);
Route::post('/pendaftar/student/status/generateMatric', [App\Http\Controllers\PendaftarController::class, 'generateMatric']);
Route::get('/pendaftar/student/viewStatus', [App\Http\Controllers\PendaftarController::class, 'viewStatus'])->name('pendaftar.student.viewstatus');
Route::post('/pendaftar/student/status/getReportStd', [App\Http\Controllers\PendaftarController::class, 'getReportStd']);
Route::get('/pendaftar/student/status/statusUpdateBulk', [App\Http\Controllers\PendaftarController::class, 'statusUpdateBulk'])->name('pendaftar.student.statusUpdateBulk');
Route::get('/pendaftar/student/status/getStatusUpdateBulk', [App\Http\Controllers\PendaftarController::class, 'getStatusUpdateBulk']);
Route::post('/pendaftar/student/status/updateStatusUpdateBulk', [App\Http\Controllers\PendaftarController::class, 'updateStatusUpdateBulk']);
Route::get('/pendaftar/student/report', [App\Http\Controllers\PendaftarController::class, 'studentReport'])->name('pendaftar.student.studentreport');
Route::post('/pendaftar/student/report/getStudentReport', [App\Http\Controllers\PendaftarController::class, 'getStudentReport']);
Route::get('/pendaftar/student/transcript', [App\Http\Controllers\PendaftarController::class, 'studentTranscript'])->name('pendaftar.student.transcript');
Route::post('/pendaftar/student/transcript/getTranscript', [App\Http\Controllers\PendaftarController::class, 'getTranscript']);
Route::post('/pendaftar/student/transcript/addTranscript', [App\Http\Controllers\PendaftarController::class, 'addTranscript']);
Route::get('/pendaftar/student/transcript2', [App\Http\Controllers\PendaftarController::class, 'studentTranscript2'])->name('pendaftar.student.transcript2');
Route::post('/pendaftar/student/transcript/getTranscript2', [App\Http\Controllers\PendaftarController::class, 'getTranscript2']);
Route::post('/pendaftar/student/transcript/addTranscript2', [App\Http\Controllers\PendaftarController::class, 'addTranscript2']);
Route::get('/pendaftar/student/result', [App\Http\Controllers\PendaftarController::class, 'studentResult'])->name('pendaftar.student.result');
Route::post('/pendaftar/student/result/getStudentResult', [App\Http\Controllers\PendaftarController::class, 'getStudentResult']);
Route::post('/pendaftar/student/result/storeResultPeriod', [App\Http\Controllers\PendaftarController::class, 'storeResultPeriod']);
Route::get('/pendaftar/student/result/overallResult', [App\Http\Controllers\PendaftarController::class, 'overallResult']);
Route::get('/pendaftar/student/reportRs', [App\Http\Controllers\PendaftarController::class, 'studentReportRs'])->name('pendaftar.student.reportR');
Route::get('/pendaftar/student/reportRs/getStudentReportR', [App\Http\Controllers\PendaftarController::class, 'getStudentReportRs']);
Route::get('/pendaftar/student/reportR2', [App\Http\Controllers\PendaftarController::class, 'studentReportR2'])->name('pendaftar.student.reportR2');
Route::get('/pendaftar/student/reportR2/getStudentReportR2', [App\Http\Controllers\PendaftarController::class, 'getStudentReportR2']);
Route::get('/pendaftar/student/reportRA', [App\Http\Controllers\PendaftarController::class, 'studentReportRA'])->name('pendaftar.student.reportRA');
Route::get('/pendaftar/student/reportRA/getStudentReportRA', [App\Http\Controllers\PendaftarController::class, 'getStudentReportRA']);
Route::post('/pendaftar/student/reportRA/analyseData', [App\Http\Controllers\PendaftarController::class, 'analyseData']);
Route::post('/pendaftar/student/reportRA/getFilteredData', [App\Http\Controllers\PendaftarController::class, 'getFilteredData']);
Route::get('/pendaftar/student/incomeReport', [App\Http\Controllers\PendaftarController::class, 'incomeReport'])->name('pendaftar.student.incomeReport');
Route::post('/pendaftar/student/incomeReport/getIncomeReport', [App\Http\Controllers\PendaftarController::class, 'getIncomeReport']);
Route::get('/pendaftar/student/internationalReport', [App\Http\Controllers\PendaftarController::class, 'internationalReport'])->name('pendaftar.student.internationalReport');
Route::get('/pendaftar/student/annualStudentReport', [App\Http\Controllers\PendaftarController::class, 'annualStudentReport'])->name('pendaftar.student.annualStudentReport');
Route::post('/pendaftar/student/annualStudentReport/getAnnualStudentReport', [App\Http\Controllers\PendaftarController::class, 'getAnnualStudentReport']);

Route::get('/pendaftar/report/student-by-year', [App\Http\Controllers\ReportStudentController::class, 'index'])->name('pendaftar.report.student-by-year');


Route::get('/AR_dashboard', [App\Http\Controllers\AR_Controller::class, 'dashboard'])->name('pendaftar_akademik.dashboard');
Route::get('/AR', [App\Http\Controllers\AR_Controller::class, 'courseList'])->name('pendaftar_akademik');
Route::post('/AR/getCourse', [App\Http\Controllers\AR_Controller::class, 'getCourse']);
Route::post('/AR/course/create', [App\Http\Controllers\AR_Controller::class, 'createCourse']);
Route::delete('/AR/course/delete', [App\Http\Controllers\AR_Controller::class, 'deleteCourse'])->name('pendaftar_akademik.delete');
Route::post('/AR/course/update', [App\Http\Controllers\AR_Controller::class, 'updateCourse']);
Route::get('/AR/assignCourse', [App\Http\Controllers\AR_Controller::class, 'assignCourse'])->name('pendaftar_akademik.assignCourse');
Route::post('/AR/assignCourse/getCourse0', [App\Http\Controllers\AR_Controller::class, 'getCourse0']);
Route::post('/AR/assignCourse/getCourse2', [App\Http\Controllers\AR_Controller::class, 'getCourse2']);
Route::post('/AR/assignCourse/addCourse', [App\Http\Controllers\AR_Controller::class, 'addCourse']);
Route::delete('/AR/assignCourse/deleteCourse2', [App\Http\Controllers\AR_Controller::class, 'deleteCourse2']);
Route::post('/AR/assignCourse/copyStructure', [App\Http\Controllers\AR_Controller::class, 'copyStructure']);
Route::post('/AR/assignCourse/getStructurePreview', [App\Http\Controllers\AR_Controller::class, 'getStructurePreview']);
Route::post('/AR/assignCourse/addSubjectToStudents', [App\Http\Controllers\AR_Controller::class, 'addSubjectToStudents']);
Route::post('/AR/assignCourse/getStudentPreview', [App\Http\Controllers\AR_Controller::class, 'getStudentPreview']);
Route::post('/AR/assignCourse/getSubjectsByFilter', [App\Http\Controllers\AR_Controller::class, 'getSubjectsByFilter']);
Route::post('/AR/assignCourse/storeCourseToStructure', [App\Http\Controllers\AR_Controller::class, 'storeCourseToStructure']);
Route::post('/AR/assignCourse/getIntakesForCourse', [App\Http\Controllers\AR_Controller::class, 'getIntakesForCourse']);
Route::post('/AR/assignCourse/deleteByIntakes', [App\Http\Controllers\AR_Controller::class, 'deleteByIntakes']);
Route::get('/AR/structureReport', [App\Http\Controllers\AR_Controller::class, 'structureReport'])->name('pendaftar_akademik.structureReport');
Route::post('/AR/structureReport/getStructure', [App\Http\Controllers\AR_Controller::class, 'getStructure']);
Route::post('/AR/structureReport/getStructureReport', [App\Http\Controllers\AR_Controller::class, 'getStructureReport']);
Route::get('/AR/studentSubjectLecturerReport', [App\Http\Controllers\AR_Controller::class, 'studentSubjectLecturerReport'])->name('pendaftar_akademik.studentSubjectLecturerReport');
Route::post('/AR/studentSubjectLecturerReport/getReport', [App\Http\Controllers\AR_Controller::class, 'getStudentSubjectLecturerReport'])->name('pendaftar_akademik.getStudentSubjectLecturerReport');
Route::get('/AR/studentSubjectLecturerReport/export', [App\Http\Controllers\AR_Controller::class, 'exportStudentSubjectLecturerReport'])->name('pendaftar_akademik.exportStudentSubjectLecturerReport');
Route::get('/AR/student', [App\Http\Controllers\AR_Controller::class, 'studentCourse'])->name('pendaftar_akademik.student');
Route::get('/AR/student/getStudent', [App\Http\Controllers\AR_Controller::class, 'getStudents']);
Route::get('/AR/student/getCourse', [App\Http\Controllers\AR_Controller::class, 'getCourses']);
Route::post('/AR/student/register', [App\Http\Controllers\AR_Controller::class, 'registerCourse']);
Route::delete('/AR/student/unregister', [App\Http\Controllers\AR_Controller::class, 'unregisterCourse']);
Route::get('/AR/student/getSlipExam', [App\Http\Controllers\AR_Controller::class, 'getSlipExam'])->name('pendaftar_akademik.student.slipExam');
Route::get('/AR/student/subjekKhas', [App\Http\Controllers\AR_Controller::class, 'studentSubjekKhas'])->name('pendaftar_akademik.studentSubjekKhas');
Route::post('/AR/student/subjekKhas/getStudent', [App\Http\Controllers\AR_Controller::class, 'getStudentSubjekKhas'])->name('pendaftar_akademik.studentSubjekKhas.getStudent');
Route::post('/AR/student/subjekKhas/store', [App\Http\Controllers\AR_Controller::class, 'storeStudentSubjekKhas'])->name('pendaftar_akademik.studentSubjekKhas.store');
Route::delete('/AR/student/subjekKhas/delete/{id}', [App\Http\Controllers\AR_Controller::class, 'deleteStudentSubjekKhas'])->name('pendaftar_akademik.studentSubjekKhas.delete');

Route::get('/AR/session', [App\Http\Controllers\AR_Controller::class, 'sessionList'])->name('pendaftar_akademik.session');
Route::post('/AR/session/create', [App\Http\Controllers\AR_Controller::class, 'createSession']);
Route::post('/AR/session/update', [App\Http\Controllers\AR_Controller::class, 'updateSession']);
Route::delete('/AR/session/delete', [App\Http\Controllers\AR_Controller::class, 'deleteDelete'])->name('pendaftar_akademik.session.delete');
Route::get('/AR/batch', [App\Http\Controllers\AR_Controller::class, 'batchList'])->name('pendaftar_akademik.batch');
Route::post('/AR/batch/create', [App\Http\Controllers\AR_Controller::class, 'createBatch']);
Route::post('/AR/batch/update', [App\Http\Controllers\AR_Controller::class, 'updateBatch']);
Route::delete('/AR/batch/delete', [App\Http\Controllers\AR_Controller::class, 'deleteBatch'])->name('pendaftar_akademik.batch.delete');
Route::get('/AR/schedule/lecturer', [App\Http\Controllers\AR_Controller::class, 'scheduleIndex'])->name('pendaftar_akademik.schedule.lecturer');
Route::get('/AR/schedule/student', [App\Http\Controllers\AR_Controller::class, 'scheduleIndex'])->name('pendaftar_akademik.schedule.student');
Route::get('/AR/schedule/lecture', [App\Http\Controllers\AR_Controller::class, 'scheduleIndex'])->name('pendaftar_akademik.schedule.lecture');
Route::get('/AR/schedule/room', [App\Http\Controllers\AR_Controller::class, 'roomIndex'])->name('pendaftar_akademik.roomIndex');
Route::post('/AR/schedule/room/create', [App\Http\Controllers\AR_Controller::class, 'createRoomIndex']);
Route::post('/AR/schedule/room/update', [App\Http\Controllers\AR_Controller::class, 'updateRoomIndex']);
Route::post('/AR/schedule/room/delete', [App\Http\Controllers\AR_Controller::class, 'deleteRoomIndex']);
Route::post('/AR/schedule/getLectureRoom', [App\Http\Controllers\AR_Controller::class, 'getLectureRoom']);
Route::post('/AR/schedule/createLectureRoom', [App\Http\Controllers\AR_Controller::class, 'createLectureRoom']);
Route::get('/AR/schedule/scheduleTable/{id}', [App\Http\Controllers\AR_Controller::class, 'scheduleTable']);
Route::get('/AR/schedule/scheduleTable/{id}/getSubjectSchedule', [App\Http\Controllers\AR_Controller::class, 'getSubjectSchedule']);
Route::get('/AR/schedule/scheduleTable/{id}/getGroupSchedule', [App\Http\Controllers\AR_Controller::class, 'getGroupSchedule']);
Route::get('/AR/schedule/fetch/{id}', [App\Http\Controllers\AR_Controller::class, 'fetchEvents']);
Route::get('/AR/schedule/fetch/{id}/fetchExistEvent', [App\Http\Controllers\AR_Controller::class, 'fetchExistEvent']);
// Route::get('/AR/schedule/index/old', [App\Http\Controllers\AR_Controller::class, 'scheduleIndex'])->name('pendaftar_akademik.schedule.old');
// Route::post('/AR/schedule/store', [App\Http\Controllers\AR_Controller::class, 'dropzoneStore'])->name('pendaftar_akademik.schedule.store');
Route::post('/AR/schedule/create/{id}', [App\Http\Controllers\AR_Controller::class, 'createEvent']);
Route::post('/AR/schedule/publish/{id}', [App\Http\Controllers\AR_Controller::class, 'publishEvent']);
Route::post('/AR/schedule/reset/{id}', [App\Http\Controllers\AR_Controller::class, 'resetEvent']);
Route::post('/AR/schedule/log/{id}', [App\Http\Controllers\AR_Controller::class, 'logEvent']);
Route::get('/AR/schedule/log/{id}/getLoggedSchedule', [App\Http\Controllers\AR_Controller::class, 'getLoggedSchedule']);
Route::post('/AR/schedule/log/{id}/delete', [App\Http\Controllers\AR_Controller::class, 'deleteLogEvent']);
Route::get('/AR/schedule/log/{id}/view', [App\Http\Controllers\AR_Controller::class, 'viewLogEvent']);
Route::get('/AR/schedule/log/{id}/fetch', [App\Http\Controllers\AR_Controller::class, 'fetchLogEvent']);
Route::get('/AR/schedule/log/latest/lecturer', [App\Http\Controllers\AR_Controller::class, 'latestLecturerLogReport'])->name('pendaftar_akademik.schedule.log.latestLecturer');
Route::get('/AR/schedule/log/latest/lecturer/export/pdf', [App\Http\Controllers\AR_Controller::class, 'latestLecturerLogReportPdf'])->name('pendaftar_akademik.schedule.log.latestLecturer.pdf');
Route::put('/AR/schedule/update/{id}', [App\Http\Controllers\AR_Controller::class, 'updateEvent']);
Route::put('/AR/schedule/update2/{id}', [App\Http\Controllers\AR_Controller::class, 'updateEvent2']);
Route::delete('/AR/schedule/delete/{id}', [App\Http\Controllers\AR_Controller::class, 'deleteEvent']);
Route::get('/AR/schedule/scheduleReport', [App\Http\Controllers\AR_Controller::class, 'scheduleReport'])->name('pendaftar_akademik.schedule.report');
Route::get('/AR/schedule/scheduleReport2', [App\Http\Controllers\AR_Controller::class, 'scheduleReport2'])->name('pendaftar_akademik.schedule.report2');
Route::get('/AR/schedule/scheduleReport2/getEventDetails', [App\Http\Controllers\AR_Controller::class, 'getEventDetails']);
Route::get('/AR/leave', [App\Http\Controllers\AR_Controller::class, 'studentLeave'])->name('pendaftar_akademik.leave');
Route::get('/AR/leave/getStudentLeave', [App\Http\Controllers\AR_Controller::class, 'getStudentLeave']);
Route::post('/AR/leave/updateLeave', [App\Http\Controllers\AR_Controller::class, 'updateLeave']);
Route::post('/AR/campus/updatecampus', [App\Http\Controllers\AR_Controller::class, 'updateCampus']);
Route::get('/AR/semester', [App\Http\Controllers\AR_Controller::class, 'studentSemester'])->name('pendaftar_akademik.semester');
Route::get('/AR/semester/getStudentSemester', [App\Http\Controllers\AR_Controller::class, 'getStudentSemester']);
Route::post('/AR/semester/updatesemester', [App\Http\Controllers\AR_Controller::class, 'updateSemester']);
Route::get('/AR/reportR', [App\Http\Controllers\AR_Controller::class, 'studentReportR'])->name('pendaftar_akademik.reportR');
Route::get('/AR/reportR/getStudentReportR', [App\Http\Controllers\AR_Controller::class, 'getStudentReportR']);
Route::post('/AR/reportR/getAgingStudents', [App\Http\Controllers\AR_Controller::class, 'getAgingStudents']);
Route::get('/AR/student/warningLetter', [App\Http\Controllers\AR_Controller::class, 'warningLetter'])->name('pendaftar_akademik.warningLetter');
Route::post('/AR/student/getWarningLetter', [App\Http\Controllers\AR_Controller::class, 'getWarningLetter']);
Route::get('/AR/student/printWarningLetter', [App\Http\Controllers\AR_Controller::class, 'printWarningLetter']);
Route::get('/AR/student/senateReport', [App\Http\Controllers\AR_Controller::class, 'senateReport'])->name('pendaftar_akademik.senateReport');
Route::post('/AR/student/senateReport/getSenateReport', [App\Http\Controllers\AR_Controller::class, 'getSenateReport']);
Route::get('/AR/student/resultReport', [App\Http\Controllers\AR_Controller::class, 'resultReport'])->name('pendaftar_akademik.resultReport');
Route::post('/AR/student/resultReport/getResultReport', [App\Http\Controllers\AR_Controller::class, 'getResultReport']);
Route::get('/AR/student/studentAssessment', [App\Http\Controllers\AR_Controller::class, 'studentAssessment'])->name('pendaftar_akademik.student.studentAssessment');
Route::get('/AR/student/studentAssessment/getStudentAssessment', [App\Http\Controllers\AR_Controller::class, 'getStudentAssessment']);
Route::get('/AR/student/studentAssessment/assessmentStatus/{id}/{type}', [App\Http\Controllers\AR_Controller::class, 'assessmentStatus']);
Route::post('/AR/student/studentAssessment/assessmentStatus/{id}/{type}/update', [App\Http\Controllers\AR_Controller::class, 'updateAssessmentStatus']);
Route::get('/AR/student/studentAssessment/getSubjectLecturer', [App\Http\Controllers\AR_Controller::class, 'getSubjectLecturer']);
Route::get('/AR/student/studentAssessment/getGroupLecturer', [App\Http\Controllers\AR_Controller::class, 'getGroupLecturer']);
Route::get('/AR/student/transcript', [App\Http\Controllers\AR_Controller::class, 'transcript'])->name('pendaftar_akademik.transcript');
Route::post('/AR/student/transcript/getStudentTranscript', [App\Http\Controllers\AR_Controller::class, 'getStudentTranscript']);
Route::post('/AR/student/transcript/printStudentTranscript', [App\Http\Controllers\AR_Controller::class, 'printStudentTranscript']);
Route::get('/AR/student/miniTranscript', [App\Http\Controllers\AR_Controller::class, 'miniTranscript'])->name('pendaftar_akademik.miniTranscript');
Route::post('/AR/student/miniTranscript/printStudentMiniTranscript', [App\Http\Controllers\AR_Controller::class, 'printStudentMiniTranscript']);
// Route::get('/AR/student/groupTable', [App\Http\Controllers\AR_Controller::class, 'groupTable'])->name('pendaftar_akademik.groupTable');
Route::get('/AR/student/resultOverall', [App\Http\Controllers\AR_Controller::class, 'resultOverall'])->name('pendaftar_akademik.resultOverall');
Route::post('/AR/student/resultOverall/submit', [App\Http\Controllers\AR_Controller::class, 'resultOverallSubmit']);
Route::get('/AR/student/resultOverall/get/{id}', [App\Http\Controllers\AR_Controller::class, 'resultOverallGet']);
Route::post('/AR/student/resultOverall/edit/{id}', [App\Http\Controllers\AR_Controller::class, 'resultOverallEdit']);
Route::delete('/AR/student/resultOverall/delete/{id}', [App\Http\Controllers\AR_Controller::class, 'resultOverallDelete']);
Route::get('/AR/student/examResultByProgram', [App\Http\Controllers\AR_Controller::class, 'examResultByProgram'])->name('pendaftar_akademik.examResultByProgram');
Route::get('/AR/student/examResultByProgram/print', [App\Http\Controllers\AR_Controller::class, 'examResultByProgramPrint'])->name('pendaftar_akademik.examResultByProgram.print');
Route::get('/AR/student/slipFilter', [App\Http\Controllers\AR_Controller::class, 'slipFilter'])->name('pendaftar_akademik.slipFilter');
Route::post('/AR/student/slipFilter/submit', [App\Http\Controllers\AR_Controller::class, 'slipFilterSubmit']);
Route::get('/AR/student/slipFilter/get/{id}', [App\Http\Controllers\AR_Controller::class, 'slipFilterGet']);
Route::post('/AR/student/slipFilter/edit/{id}', [App\Http\Controllers\AR_Controller::class, 'slipFilterEdit']);
Route::delete('/AR/student/slipFilter/delete/{id}', [App\Http\Controllers\AR_Controller::class, 'slipFilterDelete']);
Route::get('/AR/student/assessmentFilter', [App\Http\Controllers\AR_Controller::class, 'assessmentFilter'])->name('pendaftar_akademik.assessmentFilter');
Route::post('/AR/student/assessmentFilter/submit', [App\Http\Controllers\AR_Controller::class, 'assessmentFilterSubmit']);
Route::get('/AR/student/assessmentFilter/get/{id}', [App\Http\Controllers\AR_Controller::class, 'assessmentFilterGet']);
Route::post('/AR/student/assessmentFilter/edit/{id}', [App\Http\Controllers\AR_Controller::class, 'assessmentFilterEdit']);
Route::delete('/AR/student/assessmentFilter/delete/{id}', [App\Http\Controllers\AR_Controller::class, 'assessmentFilterDelete']);
Route::get('/AR/student/barcodeGenerate', [App\Http\Controllers\AR_Controller::class, 'barcodeGenerate'])->name('pendaftar_akademik.barcodeGenerate');
Route::post('/AR/student/barcodeGenerate/generate', [App\Http\Controllers\AR_Controller::class, 'barcodeGenerateSubmit'])->name('pendaftar_akademik.barcodeGenerate.submit');
Route::get('/AR/student/certificate', [App\Http\Controllers\AR_Controller::class, 'studentCertificate'])->name('pendaftar_akademik.student.certificate');
Route::post('/AR/student/certificate/search', [App\Http\Controllers\AR_Controller::class, 'searchStudentForCertificate']);
Route::post('/AR/student/certificate/generate', [App\Http\Controllers\AR_Controller::class, 'generateCertificateNumber']);
Route::post('/AR/student/certificate/history', [App\Http\Controllers\AR_Controller::class, 'getCertificateHistory']);
Route::post('/AR/student/certificate/updateStatus', [App\Http\Controllers\AR_Controller::class, 'updateCertificateStatus']);
Route::post('/AR/student/certificate/updateDetails', [App\Http\Controllers\AR_Controller::class, 'updateCertificateDetails']);
Route::post('/AR/student/certificate/checkAvailability', [App\Http\Controllers\AR_Controller::class, 'checkSerialNumberAvailability']);
Route::post('/AR/student/certificate/bulkGenerate', [App\Http\Controllers\AR_Controller::class, 'bulkGenerateCertificates']);
Route::get('/AR/student/certificate/bulk', [App\Http\Controllers\AR_Controller::class, 'bulkStudentCertificate'])->name('pendaftar_akademik.student.certificate.bulk');
Route::post('/AR/student/certificate/bulk/getNewCertificates', [App\Http\Controllers\AR_Controller::class, 'getNewCertificates']);
Route::post('/AR/student/certificate/bulk/claimCertificates', [App\Http\Controllers\AR_Controller::class, 'bulkClaimCertificates']);

Route::get('/HEA', [App\Http\Controllers\HEA_Controller::class, 'index'])->name('HEA');

Route::get('/lecturer/getSuratAmaran', [App\Http\Controllers\LecturerController::class, 'getSuratAmaran'])->name('lecturer.suratamaran');

Route::get('/lecturer', [App\Http\Controllers\LecturerController::class, 'index'])->name('lecturer');
Route::get('/lecturer/setting', [App\Http\Controllers\LecturerController::class, 'setting'])->name('lecturer.setting');
Route::post('/lecturer/update', [App\Http\Controllers\LecturerController::class, 'updateSetting']);
Route::post('/lecturer/update/theme', [App\Http\Controllers\LecturerController::class, 'settingTheme']);
Route::post('/lecturer/course/filter', [App\Http\Controllers\LecturerController::class, 'getCourseList']);
Route::delete('/lecturer/content/delete', [App\Http\Controllers\LecturerController::class, 'deleteContent']);
Route::post('/lecturer/content/rename', [App\Http\Controllers\LecturerController::class, 'renameContent']);
Route::delete('/lecturer/content/folder/delete', [App\Http\Controllers\LecturerController::class, 'deleteFolder']);
Route::post('/lecturer/content/folder/rename', [App\Http\Controllers\LecturerController::class, 'renameFolder']);
Route::delete('/lecturer/content/folder/subfolder/delete', [App\Http\Controllers\LecturerController::class, 'deleteSubfolder']);
Route::delete('/lecturer/content/folder/subfolder/deletefile', [App\Http\Controllers\LecturerController::class, 'deleteSubfolderFile']);
Route::post('/lecturer/content/folder/subfolder/rename', [App\Http\Controllers\LecturerController::class, 'renameSubfolder']);
Route::post('/lecturer/content/folder/subfolder/renameFile', [App\Http\Controllers\LecturerController::class, 'renameFileSubfolder']);
Route::delete('/lecturer/content/folder/subfolder/material/delete', [App\Http\Controllers\LecturerController::class, 'deleteMaterial']);
Route::delete('/lecturer/content/folder/subfolder/material/url/delete', [App\Http\Controllers\LecturerController::class, 'deleteUrl']);
Route::post('/lecturer/content/folder/subfolder/material/renameFile', [App\Http\Controllers\LecturerController::class, 'renameMaterial']);
Route::get('/lecturer/content/{id}', [App\Http\Controllers\LecturerController::class, 'courseContent'])->name('lecturer.content');
Route::get('/lecturer/content/{id}/create', [App\Http\Controllers\LecturerController::class, 'createContent']);
Route::post('/lecturer/content/{id}/store', [App\Http\Controllers\LecturerController::class, 'storeContent']);
Route::get('/lecturer/content/material/{dir}', [App\Http\Controllers\LecturerController::class, 'courseDirectory'])->name('lecturer.directory');
Route::get('/lecturer/content/material/prev/{dir}', [App\Http\Controllers\LecturerController::class, 'prevcourseDirectory'])->name('lecturer.directory.prev');
Route::get('/lecturer/content/material/create/{dir}', [App\Http\Controllers\LecturerController::class, 'createDirectory']);
Route::post('/lecturer/content/material/store/{dir}', [App\Http\Controllers\LecturerController::class, 'storeDirectory']);
Route::post('/lecturer/content/material/password/{dir}', [App\Http\Controllers\LecturerController::class, 'passwordDirectory']);
Route::get('/lecturer/content/material/sub/{dir}', [App\Http\Controllers\LecturerController::class, 'courseSubDirectory'])->name('lecturer.subdirectory');
Route::get('/lecturer/content/material/sub/prev/{dir}', [App\Http\Controllers\LecturerController::class, 'prevcourseSubDirectory'])->name('lecturer.subdirectory.prev');
Route::get('/lecturer/content/material/sub/create/{dir}', [App\Http\Controllers\LecturerController::class, 'createSubDirectory']);
Route::post('/lecturer/content/material/sub/store/{dir}', [App\Http\Controllers\LecturerController::class, 'storeSubDirectory']);
Route::post('/lecturer/content/material/sub/storefile/{dir}', [App\Http\Controllers\LecturerController::class, 'storefileSubDirectory']);
Route::post('/lecturer/content/material/sub/password/{dir}', [App\Http\Controllers\LecturerController::class, 'passwordSubDirectory']);
Route::get('/lecturer/content/material/sub/content/{dir}', [App\Http\Controllers\LecturerController::class, 'DirectoryContent'])->name('lecturer.directory.content');
Route::get('/lecturer/content/material/sub/content/prev/{dir}', [App\Http\Controllers\LecturerController::class, 'prevDirectoryContent'])->name('lecturer.directory.content.prev');
Route::post('/lecturer/content/material/sub/content/upload/{id}', [App\Http\Controllers\LecturerController::class, 'uploadMaterial']);
Route::post('/lecturer/content/material/sub/content/password/{dir}', [App\Http\Controllers\LecturerController::class, 'passwordContent']);
Route::get('/lecturer/{id}', [App\Http\Controllers\LecturerController::class, 'courseSummary'])->name('lecturer.summary');
// Route::get('/lecturer/class/schedule', [App\Http\Controllers\LecturerController::class, 'classSchedule'])->name('lecturer.class.schedule');
Route::get('/lecturer/class/schedule/getGroup', [App\Http\Controllers\LecturerController::class, 'scheduleGetGroup']);
Route::post('/lecturer/class/schedule/getschedule', [App\Http\Controllers\LecturerController::class, 'getSchedule']);
Route::post('/lecturer/class/schedule/insertschedule', [App\Http\Controllers\LecturerController::class, 'scheduleInsertGroup']);
Route::get('/lecturer/class/attendance', [App\Http\Controllers\LecturerController::class, 'classAttendance'])->name('lecturer.class.attendance');
Route::get('/lecturer/class/attendance/getGroup', [App\Http\Controllers\LecturerController::class, 'attendanceGetGroup']);
Route::post('/lecturer/class/attendance/getStudentProgram', [App\Http\Controllers\LecturerController::class, 'getStudentProgram']);
Route::post('/lecturer/class/attendance/getStudents', [App\Http\Controllers\LecturerController::class, 'getStudents']);
Route::post('/lecturer/class/attendance/getDate', [App\Http\Controllers\LecturerController::class, 'getDate']);
Route::post('/lecturer/class/attendance/store', [App\Http\Controllers\LecturerController::class, 'storeAttendance'])->name('lecturer.attendance.store');
Route::get('/lecturer/class/attendance/edit', [App\Http\Controllers\LecturerController::class, 'classAttendanceEdit'])->name('lecturer.class.attendance.edit');
Route::post('/lecturer/class/attendance/edit/update', [App\Http\Controllers\LecturerController::class, 'updateAttendance'])->name('lecturer.attendance.update');
Route::get('/lecturer/class/attendance/report', [App\Http\Controllers\LecturerController::class, 'reportAttendance'])->name('lecturer.attendance.report');
Route::get('/lecturer/class/attendance/report/pdf', [App\Http\Controllers\LecturerController::class, 'exportAttendanceReportPdf'])->name('lecturer.attendance.report.pdf');
Route::get('/lecturer/class/attendance/print', [App\Http\Controllers\LecturerController::class, 'printAttendance'])->name('lecturer.attendance.print');
Route::get('/lecturer/class/examination/print', [App\Http\Controllers\LecturerController::class, 'printExamination'])->name('lecturer.examination.print');
//Route::get('/lecturer/class/attendance/report', [App\Http\Controllers\LecturerController::class, 'listAttendance'])->name('lecturer.attendance.report');
//Route::get('/lecturer/class/attendance/report/{date}/{group}', [App\Http\Controllers\LecturerController::class, 'reportAttendance']);
Route::post('/lecturer/class/attendance/deleteAttendance', [App\Http\Controllers\LecturerController::class, 'deleteAttendance']);
Route::get('/lecturer/class/onlineclass', [App\Http\Controllers\LecturerController::class, 'onlineClass'])->name('lecturer.class.onlineclass');
Route::post('lecturer/class/onlineclass/getChapters', [App\Http\Controllers\LecturerController::class, 'getChapters']);
Route::post('lecturer/class/onlineclass/getSubChapters', [App\Http\Controllers\LecturerController::class, 'getSubChapters']);
Route::post('/lecturer/class/onlineclass/store', [App\Http\Controllers\LecturerController::class, 'storeOnlineClass'])->name('lecturer.onlineclass.store');
Route::get('/lecturer/class/onlineclass/list', [App\Http\Controllers\LecturerController::class, 'OnlineClassList'])->name('lecturer.onlineclass.list');
Route::delete('/lecturer/class/onlineclass/list/delete', [App\Http\Controllers\LecturerController::class, 'OnlineClassListDelete'])->name('lecturer.onlineclass.list.delete');
Route::get('/lecturer/class/onlineclass/list/edit/{id}', [App\Http\Controllers\LecturerController::class, 'OnlineClassListEdit'])->name('lecturer.onlineclass.list.edit');
Route::patch('/lecturer/class/onlineclass/list/update/{id}', [App\Http\Controllers\LecturerController::class, 'OnlineClassListUpdate'])->name('lecturer.onlineclass.list.update');

Route::get('/lecturer/library/{id}', [App\Http\Controllers\LecturerController::class, 'libraryIndex'])->name('lecturer.library');
Route::post('/lecturer/library/getFolder', [App\Http\Controllers\LecturerController::class, 'getContent'])->name('lecturer.library.content');
Route::post('/lecturer/library/getSubfolder', [App\Http\Controllers\LecturerController::class, 'getSubFolder']);
Route::post('/lecturer/library/getSubfolder/getSubfolder2', [App\Http\Controllers\LecturerController::class, 'getSubFolder2']);
Route::post('/lecturer/library/getSubfolder/getSubfolder2/getMaterial', [App\Http\Controllers\LecturerController::class, 'getMaterial']);
Route::post('/lecturer/library/getQuiz', [App\Http\Controllers\LecturerController::class, 'getQuiz'])->name('lecturer.library.quiz');
Route::post('/lecturer/library/getTest', [App\Http\Controllers\LecturerController::class, 'getTest'])->name('lecturer.library.test');
Route::post('/lecturer/library/getAssignment', [App\Http\Controllers\LecturerController::class, 'getAssignment'])->name('lecturer.library.assignment');
Route::post('/lecturer/library/getOther', [App\Http\Controllers\LecturerController::class, 'getOther'])->name('lecturer.library.other');
Route::post('/lecturer/library/getExtra', [App\Http\Controllers\LecturerController::class, 'getExtra'])->name('lecturer.library.extra');
Route::post('/lecturer/library/getMidterm', [App\Http\Controllers\LecturerController::class, 'getMidterm'])->name('lecturer.library.midterm');
Route::post('/lecturer/library/getFinal', [App\Http\Controllers\LecturerController::class, 'getFinal'])->name('lecturer.library.final');

Route::get('/lecturer/class/announcement', [App\Http\Controllers\LecturerController::class, 'announcement'])->name('lecturer.class.announcement');
Route::get('/lecturer/class/announcement/getGroupList', [App\Http\Controllers\LecturerController::class, 'announcementGetGroupList']);
Route::post('/lecturer/class/announcement/store', [App\Http\Controllers\LecturerController::class, 'storeAnnouncement'])->name('lecturer.announcement.store');
Route::get('/lecturer/class/announcement/list', [App\Http\Controllers\LecturerController::class, 'announcementList'])->name('lecturer.announcement.list');
Route::delete('/lecturer/class/announcement/list/delete', [App\Http\Controllers\LecturerController::class, 'announcementListDelete'])->name('lecturer.announcement.list.delete');
Route::get('/lecturer/class/announcement/list/edit/{id}', [App\Http\Controllers\LecturerController::class, 'announcementListEdit'])->name('lecturer.announcement.list.edit');
Route::patch('/lecturer/class/announcement/list/update/{id}', [App\Http\Controllers\LecturerController::class, 'announcementListUpdate'])->name('lecturer.announcement.list.update');

Route::get('/lecturer/report/{id}', [App\Http\Controllers\LecturerController::class, 'assessmentreport'])->name('lecturer.report');
Route::get('/lecturer/report/{id}/{student}', [App\Http\Controllers\LecturerController::class, 'studentreport'])->name('lecturer.report.student');
Route::get('/lecturer/report/{id}/printRowscore/{groupName}', [App\Http\Controllers\LecturerController::class, 'printRowscore'])->name('lecturer.report.printRowscore');

// Lecturer Materials Routes
Route::get('/lecturer/materials/get', [App\Http\Controllers\LecturerController::class, 'getLecturerMaterials'])->name('lecturer.materials.get');
Route::post('/lecturer/materials/upload', [App\Http\Controllers\LecturerController::class, 'uploadLecturerMaterials'])->name('lecturer.materials.upload');
Route::delete('/lecturer/materials/delete', [App\Http\Controllers\LecturerController::class, 'deleteLecturerMaterial'])->name('lecturer.materials.delete');
Route::get('/lecturer/materials/download/{id}', [App\Http\Controllers\LecturerController::class, 'downloadLecturerMaterial'])->name('lecturer.materials.download');
Route::get('/lecturer/materials/debug/{id}', [App\Http\Controllers\LecturerController::class, 'debugMaterialStorage'])->name('lecturer.materials.debug');
Route::get('/lecturer/materials/fix-private', [App\Http\Controllers\LecturerController::class, 'fixPrivateFiles'])->name('lecturer.materials.fix');
Route::get('/lecturer/class/schedule', [App\Http\Controllers\LecturerController::class, 'classSchedule'])->name('lecturer.class.schedule');
Route::get('/lecturer/class/schedule/fetch', [App\Http\Controllers\LecturerController::class, 'fetchEvents']);
Route::get('/lecturer/class/schedule/getLoggedSchedule', [App\Http\Controllers\LecturerController::class, 'getLoggedSchedule']);
Route::get('/lecturer/class/schedule/log/view', [App\Http\Controllers\LecturerController::class, 'viewLogEvent'])->name('lecturer.schedule.log.view');
Route::get('/lecturer/class/schedule/log/fetch', [App\Http\Controllers\LecturerController::class, 'fetchLogEvent'])->name('lecturer.schedule.log.fetch');

// Replacement Class Routes
Route::get('/lecturer/class/replacement_class', [App\Http\Controllers\LecturerController::class, 'replacementClass'])->name('lecturer.class.replacement_class');
Route::get('/lecturer/class/replacement_class/list', [App\Http\Controllers\LecturerController::class, 'replacementClassList'])->name('lecturer.class.replacement_class.list');
Route::get('/lecturer/class/replacement_class/getGroup', [App\Http\Controllers\LecturerController::class, 'replacementClassGetGroup']);
Route::post('/lecturer/class/replacement_class/getStudentProgram', [App\Http\Controllers\LecturerController::class, 'replacementClassGetStudentProgram']);
Route::post('/lecturer/class/replacement_class/getWakilPelajar', [App\Http\Controllers\LecturerController::class, 'replacementClassGetWakilPelajar']);
Route::get('/lecturer/class/replacement_class/getLectureRooms', [App\Http\Controllers\LecturerController::class, 'replacementClassGetLectureRooms']);
Route::post('/lecturer/class/replacement_class/store', [App\Http\Controllers\LecturerController::class, 'storeReplacementClass'])->name('lecturer.replacement_class.store');
Route::get('/lecturer/class/replacement_class/getRooms', [App\Http\Controllers\LecturerController::class, 'getLectureRooms'])->name('lecturer.replacement_class.getLectureRooms');
Route::post('/lecturer/replacement_class/suggest_date', [App\Http\Controllers\LecturerController::class, 'suggestRevisedDate'])->name('lecturer.replacement_class.suggest_date');
Route::get('/lecturer/class/replacement_class/{id}/edit', [App\Http\Controllers\LecturerController::class, 'editReplacementClass'])->name('lecturer.replacement_class.edit');
Route::put('/lecturer/class/replacement_class/{id}', [App\Http\Controllers\LecturerController::class, 'updateReplacementClass'])->name('lecturer.replacement_class.update');
Route::delete('/lecturer/class/replacement_class/{id}', [App\Http\Controllers\LecturerController::class, 'deleteReplacementClass'])->name('lecturer.replacement_class.delete');

Route::post('/update-data', [App\Http\Controllers\LecturerController::class, 'autoudateData']);

Route::get('/lecturer/quiz/{id}', [App\Http\Controllers\QuizController::class, 'quizlist'])->name('lecturer.quiz');
Route::post('/lecturer/quiz/getextend', [App\Http\Controllers\QuizController::class, 'getExtendQuiz']);
Route::post('/lecturer/quiz/updateExtend', [App\Http\Controllers\QuizController::class, 'updateExtendQuiz']);
Route::get('/lecturer/quiz/{id}/create', [App\Http\Controllers\QuizController::class, 'quizcreate'])->name('lecturer.quiz.create');
Route::post('/lecturer/quiz/{id}/generate-ai-quiz', [App\Http\Controllers\QuizController::class, 'generateAIQuiz'])->name('lecturer.quiz.generate-ai-quiz');
Route::post('/lecturer/quiz/insert', [App\Http\Controllers\QuizController::class, 'insertquiz']);
Route::post('/lecturer/quiz/getStatus', [App\Http\Controllers\QuizController::class, 'getStatus']);
Route::post('/lecturer/quiz/updatequizresult', [App\Http\Controllers\QuizController::class, 'updatequizresult']);
Route::post('/lecturer/quiz/automark', [App\Http\Controllers\QuizController::class, 'autoMarkQuiz']);
Route::post('/lecturer/quiz/test-validation', [App\Http\Controllers\QuizController::class, 'testQuizValidation']);
Route::get('/lecturer/quiz/{id}/{quiz}', [App\Http\Controllers\QuizController::class, 'lecturerquizstatus'])->name('lecturer.quiz.status');
Route::post('/lecturer/quiz/{id}/{quiz}/getGroup', [App\Http\Controllers\QuizController::class, 'quizGetGroup']);
Route::delete('/lecturer/quiz/status/delete', [App\Http\Controllers\QuizController::class, 'deletequizstatus']);
Route::post('/lecturer/quiz/manual-mark', [App\Http\Controllers\QuizController::class, 'manualMarkQuiz']);
Route::get('/lecturer/quiz/{quizid}/{userid}/result', [App\Http\Controllers\QuizController::class, 'quizresult']);
Route::post('/lecturer/quiz/getChapters', [App\Http\Controllers\QuizController::class, 'getChapters']);
Route::post('/lecturer/quiz/deletequiz', [App\Http\Controllers\QuizController::class, 'deletequiz']);

Route::get('/lecturer/quiz2/{id}', [App\Http\Controllers\QuizController::class, 'quiz2list'])->name('lecturer.quiz2');
Route::get('/lecturer/quiz2/{id}/create', [App\Http\Controllers\QuizController::class, 'quiz2create'])->name('lecturer.quiz2.create');
Route::post('/lecturer/quiz2/insert', [App\Http\Controllers\QuizController::class, 'insertquiz2']);
Route::post('/lecturer/quiz2/update', [App\Http\Controllers\QuizController::class, 'updatequiz2']);
Route::post('/lecturer/quiz2/getStatus', [App\Http\Controllers\QuizController::class, 'getStatus']);
Route::post('/lecturer/quiz2/updatequiz2result', [App\Http\Controllers\QuizController::class, 'updatequiz2result']);
Route::get('/lecturer/quiz2/{id}/{quiz}', [App\Http\Controllers\QuizController::class, 'lecturerquiz2status'])->name('lecturer.quiz2.status');
Route::post('/lecturer/quiz2/{id}/{quiz}/getGroup', [App\Http\Controllers\QuizController::class, 'quiz2GetGroup']);
Route::get('/lecturer/quiz2/{quizid}/{userid}/result', [App\Http\Controllers\QuizController::class, 'quiz2result']);
Route::post('/lecturer/quiz2/getChapters', [App\Http\Controllers\QuizController::class, 'getChapters']);

//Route::get('/lecturer/quiz2/{id}', [App\Http\Controllers\QuizController::class, 'quiz2list'])->name('lecturer.quiz2');
//Route::get('/lecturer/quiz2/{id}/create', [App\Http\Controllers\QuizController::class, 'quiz2create'])->name('lecturer.quiz2.create');
//Route::post('/lecturer/quiz2/insert', [App\Http\Controllers\QuizController::class, 'insertquiz2']);

//Route::post('/lecturer/quiz2/updatequiz2result', [App\Http\Controllers\QuizController::class, 'updatequiz2result']);
//Route::get('/lecturer/quiz2/{id}/{quiz2}', [App\Http\Controllers\QuizController::class, 'lecturerquiz2status'])->name('lecturer.quiz2.status');
//Route::get('/lecturer/quiz2/{quizid}/{userid}/result', [App\Http\Controllers\QuizController::class, 'quiz2result']);


Route::get('/lecturer/test/{id}', [App\Http\Controllers\TestController::class, 'testlist'])->name('lecturer.test');
Route::post('/lecturer/test/getextend', [App\Http\Controllers\TestController::class, 'getExtendTest']);
Route::post('/lecturer/test/updateExtend', [App\Http\Controllers\TestController::class, 'updateExtendTest']);
Route::get('/lecturer/test/{id}/create', [App\Http\Controllers\TestController::class, 'testcreate'])->name('lecturer.test.create');
Route::post('/lecturer/test/insert', [App\Http\Controllers\TestController::class, 'inserttest']);
Route::post('/lecturer/test/getStatus', [App\Http\Controllers\TestController::class, 'getStatus']);
Route::post('/lecturer/test/updatetestresult', [App\Http\Controllers\TestController::class, 'updatetestresult']);
Route::post('/lecturer/test/manual-mark', [App\Http\Controllers\TestController::class, 'manualMarkTest']);
Route::get('/lecturer/test/{id}/{test}', [App\Http\Controllers\TestController::class, 'lecturerteststatus'])->name('lecturer.test.status');
Route::post('/lecturer/test/{id}/{test}/getGroup', [App\Http\Controllers\TestController::class, 'testGetGroup']);
Route::delete('/lecturer/test/status/delete', [App\Http\Controllers\TestController::class, 'deleteteststatus']);
Route::get('/lecturer/test/{testid}/{userid}/result', [App\Http\Controllers\TestController::class, 'testresult']);
Route::post('/lecturer/test/getChapters', [App\Http\Controllers\TestController::class, 'getChapters']);
Route::post('/lecturer/test/deletetest', [App\Http\Controllers\TestController::class, 'deletetest']);

Route::get('/lecturer/test2/{id}', [App\Http\Controllers\TestController::class, 'test2list'])->name('lecturer.test2');
Route::get('/lecturer/test2/{id}/create', [App\Http\Controllers\TestController::class, 'test2create'])->name('lecturer.test2.create');
Route::post('/lecturer/test2/insert', [App\Http\Controllers\TestController::class, 'inserttest2']);
Route::post('/lecturer/test2/update', [App\Http\Controllers\TestController::class, 'updatetest2']);
Route::post('/lecturer/test2/getStatus', [App\Http\Controllers\TestController::class, 'getStatus']);
Route::post('/lecturer/test2/updatetest2result', [App\Http\Controllers\TestController::class, 'updatetest2result']);
Route::get('/lecturer/test2/{id}/{test}', [App\Http\Controllers\TestController::class, 'lecturertest2status'])->name('lecturer.test2.status');
Route::post('/lecturer/test2/{id}/{test}/getGroup', [App\Http\Controllers\TestController::class, 'test2GetGroup']);
Route::get('/lecturer/test2/{testid}/{userid}/result', [App\Http\Controllers\TestController::class, 'test2result']);
Route::post('/lecturer/test2/getChapters', [App\Http\Controllers\TestController::class, 'getChapters']);

Route::get('/lecturer/test3/{id}', [App\Http\Controllers\Test2Controller::class, 'testlist'])->name('lecturer.test3');
Route::post('/lecturer/test3/getextend', [App\Http\Controllers\Test2Controller::class, 'getExtendTest']);
Route::post('/lecturer/test3/updateExtend', [App\Http\Controllers\Test2Controller::class, 'updateExtendTest']);
Route::get('/lecturer/test3/{id}/create', [App\Http\Controllers\Test2Controller::class, 'testcreate'])->name('lecturer.test3.create');
Route::post('/lecturer/test3/insert', [App\Http\Controllers\Test2Controller::class, 'inserttest']);
Route::post('/lecturer/test3/getStatus', [App\Http\Controllers\Test2Controller::class, 'getStatus']);
Route::post('/lecturer/test3/updatetestresult', [App\Http\Controllers\Test2Controller::class, 'updatetestresult']);
Route::post('/lecturer/test3/manual-mark', [App\Http\Controllers\Test2Controller::class, 'manualMarkTest']);
Route::get('/lecturer/test3/{id}/{test}', [App\Http\Controllers\Test2Controller::class, 'lecturerteststatus'])->name('lecturer.test3.status');
Route::post('/lecturer/test3/{id}/{test}/getGroup', [App\Http\Controllers\Test2Controller::class, 'testGetGroup']);
Route::delete('/lecturer/test3/status/delete', [App\Http\Controllers\Test2Controller::class, 'deleteteststatus']);
Route::get('/lecturer/test3/{testid}/{userid}/result', [App\Http\Controllers\Test2Controller::class, 'testresult']);
Route::post('/lecturer/test3/getChapters', [App\Http\Controllers\Test2Controller::class, 'getChapters']);
Route::post('/lecturer/test3/deletetest', [App\Http\Controllers\Test2Controller::class, 'deletetest']);

Route::get('/lecturer/test4/{id}', [App\Http\Controllers\Test2Controller::class, 'test2list'])->name('lecturer.test4');
Route::get('/lecturer/test4/{id}/create', [App\Http\Controllers\Test2Controller::class, 'test2create'])->name('lecturer.test4.create');
Route::post('/lecturer/test4/insert', [App\Http\Controllers\Test2Controller::class, 'inserttest2']);
Route::post('/lecturer/test4/update', [App\Http\Controllers\Test2Controller::class, 'updatetest2']);
Route::post('/lecturer/test4/getStatus', [App\Http\Controllers\Test2Controller::class, 'getStatus']);
Route::post('/lecturer/test4/updatetest2result', [App\Http\Controllers\Test2Controller::class, 'updatetest2result']);
Route::get('/lecturer/test4/{id}/{test}', [App\Http\Controllers\Test2Controller::class, 'lecturertest2status'])->name('lecturer.test4.status');
Route::post('/lecturer/test4/{id}/{test}/getGroup', [App\Http\Controllers\Test2Controller::class, 'test2GetGroup']);
Route::get('/lecturer/test4/{testid}/{userid}/result', [App\Http\Controllers\Test2Controller::class, 'test2result']);
Route::post('/lecturer/test4/getChapters', [App\Http\Controllers\Test2Controller::class, 'getChapters']);




Route::get('/lecturer/assign/{id}', [App\Http\Controllers\AssignmentController::class, 'assignlist'])->name('lecturer.assign');
Route::get('/lecturer/assign/{id}/create', [App\Http\Controllers\AssignmentController::class, 'assigncreate'])->name('lecturer.assign.create');
Route::post('/lecturer/assign/insert', [App\Http\Controllers\AssignmentController::class, 'insertassign']);
Route::post('/lecturer/assign/getStatus', [App\Http\Controllers\AssignmentController::class, 'getStatus']);
Route::post('/lecturer/assign/updateassignresult', [App\Http\Controllers\AssignmentController::class, 'updateassignresult']);
Route::get('/lecturer/assign/{id}/{assign}', [App\Http\Controllers\AssignmentController::class, 'lecturerassignstatus'])->name('lecturer.assign.status');
Route::post('/lecturer/assign/{id}/{assign}/getGroup', [App\Http\Controllers\AssignmentController::class, 'assignGetGroup']);
Route::delete('/lecturer/assign/status/delete', [App\Http\Controllers\AssignmentController::class, 'deleteassignstatus']);
Route::get('/lecturer/assign/{assignid}/{userid}/result', [App\Http\Controllers\AssignmentController::class, 'assignresult']);
Route::post('/lecturer/assign/getChapters', [App\Http\Controllers\AssignmentController::class, 'getChapters']);
Route::post('/lecturer/assign/deleteassign', [App\Http\Controllers\AssignmentController::class, 'deleteassign']);

Route::get('/lecturer/assign2/{id}', [App\Http\Controllers\AssignmentController::class, 'assign2list'])->name('lecturer.assign2');
Route::post('/lecturer/assign2/{id}/{assign}/getGroup', [App\Http\Controllers\AssignmentController::class, 'assign2GetGroup']);
Route::get('/lecturer/assign2/{id}/create', [App\Http\Controllers\AssignmentController::class, 'assign2create'])->name('lecturer.assign2.create');
Route::post('/lecturer/assign2/insert', [App\Http\Controllers\AssignmentController::class, 'insertassign2']);
Route::post('/lecturer/assign2/update', [App\Http\Controllers\AssignmentController::class, 'updateassign2']);

Route::post('/lecturer/assign2/updateassign2result', [App\Http\Controllers\AssignmentController::class, 'updateassign2result']);
Route::get('/lecturer/assign2/{id}/{assign}', [App\Http\Controllers\AssignmentController::class, 'lecturerassign2status'])->name('lecturer.assign2.status');
Route::post('/lecturer/assign2/getChapters', [App\Http\Controllers\AssignmentController::class, 'getChapters']);


Route::get('/lecturer/paperwork/{id}', [App\Http\Controllers\PaperworkController::class, 'paperworklist'])->name('lecturer.paperwork');
Route::get('/lecturer/paperwork/{id}/create', [App\Http\Controllers\PaperworkController::class, 'paperworkcreate'])->name('lecturer.paperwork.create');
Route::post('/lecturer/paperwork/insert', [App\Http\Controllers\PaperworkController::class, 'insertpaperwork']);

Route::post('/lecturer/paperwork/getStatus', [App\Http\Controllers\PaperworkController::class, 'getStatus']);
Route::post('/lecturer/paperwork/updatepaperworkresult', [App\Http\Controllers\PaperworkController::class, 'updatepaperworkresult']);
Route::get('/lecturer/paperwork/{id}/{paperwork}', [App\Http\Controllers\PaperworkController::class, 'lecturerpaperworkstatus'])->name('lecturer.paperwork.status');
Route::get('/lecturer/paperwork/{paperworkid}/{userid}/result', [App\Http\Controllers\PaperworkController::class, 'paperworkresult']);
Route::post('/lecturer/paperwork/getChapters', [App\Http\Controllers\PaperworkController::class, 'getChapters']);


Route::get('/lecturer/practical/{id}', [App\Http\Controllers\PracticalController::class, 'practicallist'])->name('lecturer.practical');
Route::get('/lecturer/practical/{id}/create', [App\Http\Controllers\PracticalController::class, 'practicalcreate'])->name('lecturer.practical.create');
Route::post('/lecturer/practical/insert', [App\Http\Controllers\PracticalController::class, 'insertpractical']);

Route::post('/lecturer/practical/getStatus', [App\Http\Controllers\PracticalController::class, 'getStatus']);
Route::post('/lecturer/practical/updatepracticalresult', [App\Http\Controllers\PracticalController::class, 'updatepracticalresult']);
Route::get('/lecturer/practical/{id}/{practical}', [App\Http\Controllers\PracticalController::class, 'lecturerpracticalstatus'])->name('lecturer.practical.status');
Route::delete('/lecturer/practical/status/delete', [App\Http\Controllers\PracticalController::class, 'deletepracticalstatus']);
Route::get('/lecturer/practical/{practicalid}/{userid}/result', [App\Http\Controllers\PracticalController::class, 'practicalresult']);
Route::post('/lecturer/practical/getChapters', [App\Http\Controllers\PracticalController::class, 'getChapters']);
Route::post('/lecturer/practical/deletepractical', [App\Http\Controllers\PracticalController::class, 'deletepractical']);

Route::get('/lecturer/practical2/{id}', [App\Http\Controllers\PracticalController::class, 'practical2list'])->name('lecturer.practical2');
Route::get('/lecturer/practical2/{id}/create', [App\Http\Controllers\PracticalController::class, 'practical2create'])->name('lecturer.practical2.create');
Route::post('/lecturer/practical2/insert', [App\Http\Controllers\PracticalController::class, 'insertpractical2']);
Route::post('/lecturer/practical2/update', [App\Http\Controllers\PracticalController::class, 'updatepractical2']);
Route::get('/lecturer/practical2/{id}/{practical}', [App\Http\Controllers\PracticalController::class, 'lecturerpractical2status'])->name('lecturer.practical2.status');
Route::post('/lecturer/practical2/{id}/{practical}/getGroup', [App\Http\Controllers\PracticalController::class, 'practical2GetGroup']);
Route::post('/lecturer/practical2/getChapters', [App\Http\Controllers\PracticalController::class, 'getChapters']);
Route::post('/lecturer/practical2/deletepractical', [App\Http\Controllers\PracticalController::class, 'deletepractical']);

Route::get('/lecturer/other/{id}', [App\Http\Controllers\OtherController::class, 'otherlist'])->name('lecturer.other');
Route::get('/lecturer/other/{id}/create', [App\Http\Controllers\OtherController::class, 'othercreate'])->name('lecturer.other.create');
Route::post('/lecturer/other/insert', [App\Http\Controllers\OtherController::class, 'insertother']);
Route::post('/lecturer/other/update', [App\Http\Controllers\OtherController::class, 'updateother']);
Route::post('/lecturer/other/deleteother', [App\Http\Controllers\OtherController::class, 'deleteother']);

Route::post('/lecturer/other/updateotherresult', [App\Http\Controllers\OtherController::class, 'updateotherresult']);
Route::get('/lecturer/other/{id}/{other}', [App\Http\Controllers\OtherController::class, 'lecturerotherstatus'])->name('lecturer.other.status');
Route::post('/lecturer/other/{id}/{other}/getGroup', [App\Http\Controllers\OtherController::class, 'otherGetGroup']);
Route::get('/lecturer/other/{otherid}/{userid}/result', [App\Http\Controllers\OtherController::class, 'otherresult']);
Route::post('/lecturer/other/getChapters', [App\Http\Controllers\OtherController::class, 'getChapters']);


Route::get('/lecturer/midterm/{id}', [App\Http\Controllers\MidtermController::class, 'midtermlist'])->name('lecturer.midterm');
Route::get('/lecturer/midterm/{id}/create', [App\Http\Controllers\MidtermController::class, 'midtermcreate'])->name('lecturer.midterm.create');
Route::post('/lecturer/midterm/insert', [App\Http\Controllers\MidtermController::class, 'insertmidterm']);
Route::post('/lecturer/midterm/update', [App\Http\Controllers\MidtermController::class, 'updatemidterm']);
Route::post('/lecturer/midterm/deletemidterm', [App\Http\Controllers\MidtermController::class, 'deletemidterm']);

Route::get('/lecturer/midterm/{id}/{midterm}', [App\Http\Controllers\MidtermController::class, 'lecturermidtermstatus'])->name('lecturer.midterm.status');
Route::post('/lecturer/midterm/{id}/{midterm}/getGroup', [App\Http\Controllers\MidtermController::class, 'midtermGetGroup']);
Route::post('/lecturer/midterm/getChapters', [App\Http\Controllers\MidtermController::class, 'getChapters']);


Route::get('/lecturer/final/{id}', [App\Http\Controllers\FinalController::class, 'finallist'])->name('lecturer.final');
Route::get('/lecturer/final/{id}/create', [App\Http\Controllers\FinalController::class, 'finalcreate'])->name('lecturer.final.create');
Route::post('/lecturer/final/insert', [App\Http\Controllers\FinalController::class, 'insertfinal']);
Route::post('/lecturer/final/update', [App\Http\Controllers\FinalController::class, 'updatefinal']);
Route::post('/lecturer/final/deletefinal', [App\Http\Controllers\FinalController::class, 'deletefinal']);

Route::get('/lecturer/final/{id}/{final}', [App\Http\Controllers\FinalController::class, 'lecturerfinalstatus'])->name('lecturer.final.status');
Route::post('/lecturer/final/{id}/{final}/getGroup', [App\Http\Controllers\FinalController::class, 'finalGetGroup']);
Route::post('/lecturer/final/getChapters', [App\Http\Controllers\FinalController::class, 'getChapters']);


Route::get('/lecturer/extra/{id}', [App\Http\Controllers\ExtraController::class, 'extralist'])->name('lecturer.extra');
Route::get('/lecturer/extra/{id}/create', [App\Http\Controllers\ExtraController::class, 'extracreate'])->name('lecturer.extra.create');
Route::post('/lecturer/extra/insert', [App\Http\Controllers\ExtraController::class, 'insertextra']);
Route::post('/lecturer/extra/update', [App\Http\Controllers\ExtraController::class, 'updateextra']);
Route::post('/lecturer/extra/deleteextra', [App\Http\Controllers\ExtraController::class, 'deleteextra']);

Route::post('/lecturer/extra/updateextraresult', [App\Http\Controllers\ExtraController::class, 'updateextraresult']);
Route::get('/lecturer/extra/{id}/{extra}', [App\Http\Controllers\ExtraController::class, 'lecturerextrastatus'])->name('lecturer.extra.status');
Route::post('/lecturer/extra/{id}/{extra}/getGroup', [App\Http\Controllers\ExtraController::class, 'extraGetGroup']);
Route::get('/lecturer/extra/{extraid}/{userid}/result', [App\Http\Controllers\ExtraController::class, 'extraresult']);
Route::post('/lecturer/extra/getChapters', [App\Http\Controllers\ExtraController::class, 'getChapters']);

Route::get('/lecturer/forum/{id}', [App\Http\Controllers\ForumController::class, 'lectForum'])->name('lecturer.forum');
Route::post('/lecturer/forum/{id}/insert', [App\Http\Controllers\ForumController::class, 'insertTopic']);
Route::post('/lecturer/forum/{id}/topic/insert', [App\Http\Controllers\ForumController::class, 'insertForum']);


Route::get('/studentDashboard', [App\Http\Controllers\StudentController::class, 'dashboard'])
    ->middleware('auth:student')
    ->name('studentDashboard');
Route::get('/student', [App\Http\Controllers\StudentController::class, 'index'])->name('student');
Route::get('/student/id-card', [App\Http\Controllers\StudentController::class, 'idCard'])->name('student.id_card');
Route::get('/student/setting', [App\Http\Controllers\StudentController::class, 'setting'])->name('student.setting');
Route::post('/student/update', [App\Http\Controllers\StudentController::class, 'updateSetting']);
Route::post('/student/course/filter', [App\Http\Controllers\StudentController::class, 'getCourseList']);
Route::get('/student/printStudentSlip/{student}', [App\Http\Controllers\StudentController::class, 'printStudentSlip'])->name('student.printSlip');
Route::get('/student/vehicle_register', [App\Http\Controllers\StudentController::class, 'vehicleSticker'])->name('student.vehicle_sticker');
Route::get('/student/vehicle_register/print/{id}', [App\Http\Controllers\StudentController::class, 'printVehicleSticker'])->name('student.vehicle_sticker.print');
Route::post('/student/vehicle_register/store', [App\Http\Controllers\StudentController::class, 'storeVehicleSticker'])->name('student.vehicle_sticker.store');
Route::delete('/student/vehicle_register/{id}', [App\Http\Controllers\StudentController::class, 'deleteVehicleSticker'])->name('student.vehicle_sticker.delete');
Route::get('/student/{id}', [App\Http\Controllers\StudentController::class, 'courseSummary'])->name('student.summary');
Route::get('/student/content/{id}', [App\Http\Controllers\StudentController::class, 'courseContent'])->name('student.content');
Route::get('/student/content/material/{dir}', [App\Http\Controllers\StudentController::class, 'courseDirectory'])->name('student.directory');
Route::post('/student/content/password/{dir}', [App\Http\Controllers\StudentController::class, 'passwordDirectory']);
Route::get('/student/content/material/prev/{dir}', [App\Http\Controllers\StudentController::class, 'prevcourseDirectory'])->name('student.directory.prev');
Route::get('/student/content/material/sub/{dir}', [App\Http\Controllers\StudentController::class, 'courseSubDirectory'])->name('student.subdirectory');
Route::get('/student/content/material/sub/prev/{dir}', [App\Http\Controllers\StudentController::class, 'prevcourseSubDirectory'])->name('student.subdirectory.prev');
Route::post('/student/content/material/sub/password/{dir}', [App\Http\Controllers\StudentController::class, 'passwordSubDirectory']);
Route::get('/student/content/material/sub/content/{dir}', [App\Http\Controllers\StudentController::class, 'DirectoryContent'])->name('student.directory.content');
Route::post('/student/content/material/sub/content/password/{dir}', [App\Http\Controllers\StudentController::class, 'passwordContent']);
Route::get('/student/class/schedule', [App\Http\Controllers\StudentController::class, 'classSchedule'])->name('student.class.schedule');
Route::get('/Student/class/schedule/getGroup', [App\Http\Controllers\StudentController::class, 'scheduleGetGroup']);
Route::post('/student/class/schedule/getschedule', [App\Http\Controllers\StudentController::class, 'getSchedule']);
Route::get('/student/class/onlineclass/list', [App\Http\Controllers\StudentController::class, 'OnlineClassList'])->name('student.onlineclass.list');
Route::get('/student/class/onlineclass/list/{id}', [App\Http\Controllers\StudentController::class, 'OnlineClassListView'])->name('student.onlineclass.list.view');
Route::get('/student/class/announcement/list', [App\Http\Controllers\StudentController::class, 'AnnouncementList'])->name('student.announcement.list');
Route::get('/student/announcements/getBanner', [App\Http\Controllers\AllController::class, 'getBannerAnnouncement'])->middleware('auth:student');
Route::get('/student/affair/statement', [App\Http\Controllers\StudentController::class, 'studentStatement'])->name('student.affair.statement');


Route::get('/student/affair/result', [App\Http\Controllers\StudentController::class, 'studentResult'])->name('student.affair.result');


Route::get('/student/report/{id}', [App\Http\Controllers\StudentController::class, 'studentreport'])->name('student.report.student');

Route::get('/student/quiz/{id}', [App\Http\Controllers\QuizController::class, 'studentquizlist'])->name('student.quiz');
Route::get('/student/quiz/{id}/{quiz}', [App\Http\Controllers\QuizController::class, 'studentquizstatus'])->name('student.quiz.status');
Route::get('/student/quiz/{id}/{quiz}/view', [App\Http\Controllers\QuizController::class, 'quizview']);
Route::get('/student/quiz/{quizid}/{userid}/result', [App\Http\Controllers\QuizController::class, 'quizresultstd']);
Route::post('/student/quiz/startquiz', [App\Http\Controllers\QuizController::class, 'startquiz']);
Route::post('/student/quiz/savequiz', [App\Http\Controllers\QuizController::class, 'savequiz']);
Route::post('/student/quiz/submitquiz', [App\Http\Controllers\QuizController::class, 'submitquiz']);

Route::get('/student/quiz2/{id}', [App\Http\Controllers\QuizController::class, 'studentquiz2list'])->name('student.quiz2');

Route::get('/student/test/{id}', [App\Http\Controllers\TestController::class, 'studenttestlist'])->name('student.test');
Route::get('/student/test/{id}/{test}', [App\Http\Controllers\TestController::class, 'studentteststatus'])->name('student.test.status');
Route::get('/student/test/{id}/{test}/view', [App\Http\Controllers\TestController::class, 'testview']);
Route::get('/student/test/{testid}/{userid}/result', [App\Http\Controllers\TestController::class, 'testresultstd']);
Route::post('/student/test/starttest', [App\Http\Controllers\TestController::class, 'starttest']);
Route::post('/student/test/savetest', [App\Http\Controllers\TestController::class, 'savetest']);
Route::post('/student/test/submittest', [App\Http\Controllers\TestController::class, 'submittest']);

Route::get('/student/test2/{id}', [App\Http\Controllers\TestController::class, 'studenttest2list'])->name('student.test2');

Route::get('/student/test3/{id}', [App\Http\Controllers\Test2Controller::class, 'studenttestlist'])->name('student.test3');
Route::get('/student/test3/{id}/{test}', [App\Http\Controllers\Test2Controller::class, 'studentteststatus'])->name('student.test.status3');
Route::get('/student/test3/{id}/{test}/view', [App\Http\Controllers\Test2Controller::class, 'testview']);
Route::get('/student/test3/{testid}/{userid}/result', [App\Http\Controllers\Test2Controller::class, 'testresultstd']);
Route::post('/student/test3/starttest', [App\Http\Controllers\Test2Controller::class, 'starttest']);
Route::post('/student/test3/savetest', [App\Http\Controllers\Test2Controller::class, 'savetest']);
Route::post('/student/test3/submittest', [App\Http\Controllers\Test2Controller::class, 'submittest']);

Route::get('/student/test4/{id}', [App\Http\Controllers\Test2Controller::class, 'studenttest2list'])->name('student.test4');



Route::get('/student/assign/{id}', [App\Http\Controllers\AssignmentController::class, 'studentassignlist'])->name('student.assign');
Route::get('/student/assign/{id}/{assign}', [App\Http\Controllers\AssignmentController::class, 'studentassignstatus'])->name('student.assign.status');
Route::get('/student/assign/{id}/{assign}/view', [App\Http\Controllers\AssignmentController::class, 'assignview']);
Route::get('/student/assign/{assignid}/{userid}/result', [App\Http\Controllers\AssignmentController::class, 'assignresultstd']);
Route::post('/student/assign/submitassign', [App\Http\Controllers\AssignmentController::class, 'submitassign']);

Route::get('/student/assign2/{id}', [App\Http\Controllers\AssignmentController::class, 'studentassign2list'])->name('student.assign2');

Route::get('/student/paperwork/{id}', [App\Http\Controllers\PaperworkController::class, 'studentpaperworklist'])->name('student.paperwork');
Route::get('/student/paperwork/{id}/{paperwork}', [App\Http\Controllers\PaperworkController::class, 'studentpaperworkstatus'])->name('student.paperwork.status');
Route::get('/student/paperwork/{id}/{paperwork}/view', [App\Http\Controllers\PaperworkController::class, 'paperworkview']);
Route::get('/student/paperwork/{paperworkid}/{userid}/result', [App\Http\Controllers\PaperworkController::class, 'paperworkresultstd']);
Route::post('/student/paperwork/submitpaperwork', [App\Http\Controllers\PaperworkController::class, 'submitpaperwork']);


Route::get('/student/practical/{id}', [App\Http\Controllers\PracticalController::class, 'studentpracticallist'])->name('student.practical');
Route::get('/student/practical/{id}/{practical}', [App\Http\Controllers\PracticalController::class, 'studentpracticalstatus'])->name('student.practical.status');
Route::get('/student/practical/{id}/{practical}/view', [App\Http\Controllers\PracticalController::class, 'practicalview']);
Route::get('/student/practical/{practicalid}/{userid}/result', [App\Http\Controllers\PracticalController::class, 'practicalresultstd']);
Route::post('/student/practical/submitpractical', [App\Http\Controllers\PracticalController::class, 'submitpractical']);
Route::get('/student/practical2/{id}', [App\Http\Controllers\PracticalController::class, 'studentpractical2list'])->name('student.practical2');


Route::get('/student/other/{id}', [App\Http\Controllers\OtherController::class, 'studentotherlist'])->name('student.other');
Route::get('/student/other/{id}/{other}', [App\Http\Controllers\OtherController::class, 'studentotherstatus'])->name('student.other.status');
Route::get('/student/other/{id}/{other}/view', [App\Http\Controllers\OtherController::class, 'otherview']);
Route::get('/student/other/{otherid}/{userid}/result', [App\Http\Controllers\OtherController::class, 'otherresultstd']);
Route::post('/student/other/submitother', [App\Http\Controllers\OtherController::class, 'submitother']);


Route::get('/student/midterm/{id}', [App\Http\Controllers\MidtermController::class, 'studentmidtermlist'])->name('student.midterm');
Route::get('/student/midterm/{id}/{midterm}', [App\Http\Controllers\MidtermController::class, 'studentmidtermstatus'])->name('student.midterm.status');
Route::get('/student/midterm/{id}/{midterm}/view', [App\Http\Controllers\MidtermController::class, 'midtermview']);
Route::get('/student/midterm/{midtermid}/{userid}/result', [App\Http\Controllers\MidtermController::class, 'midtermresultstd']);
Route::post('/student/midterm/startmidterm', [App\Http\Controllers\MidtermController::class, 'startmidterm']);
Route::post('/student/midterm/savemidterm', [App\Http\Controllers\MidtermController::class, 'savemidterm']);
Route::post('/student/midterm/submitmidterm', [App\Http\Controllers\MidtermController::class, 'submitmidterm']);

Route::get('/student/final/{id}', [App\Http\Controllers\FinalController::class, 'studentfinallist'])->name('student.final');
Route::get('/student/final/{id}/{final}', [App\Http\Controllers\FinalController::class, 'studentfinalstatus'])->name('student.final.status');
Route::get('/student/final/{id}/{final}/view', [App\Http\Controllers\FinalController::class, 'finalview']);
Route::get('/student/final/{finalid}/{userid}/result', [App\Http\Controllers\FinalController::class, 'finalresultstd']);
Route::post('/student/final/startfinal', [App\Http\Controllers\FinalController::class, 'startfinal']);
Route::post('/student/final/savefinal', [App\Http\Controllers\FinalController::class, 'savefinal']);
Route::post('/student/final/submitfinal', [App\Http\Controllers\FinalController::class, 'submitfinal']);

Route::get('/student/forum/{id}', [App\Http\Controllers\ForumController::class, 'studForum'])->name('student.forum');
Route::post('/student/forum/{id}/insert', [App\Http\Controllers\ForumController::class, 'studinsertTopic']);
Route::post('/student/forum/{id}/topic/insert', [App\Http\Controllers\ForumController::class, 'studinsertForum']);

Route::get('/student/warning/{id}', [App\Http\Controllers\StudentController::class, 'warningLetter'])->name('student.warning');
Route::get('/student/warning/{id}/getWarningLetter', [App\Http\Controllers\StudentController::class, 'getWarningLetter']);

// Mark all unread notifications as read for the authenticated student
Route::get('/notifications/clear', function () {
    if (auth()->guard('student')->check()) {
        auth()->guard('student')->user()->unreadNotifications->markAsRead();
    }
    return back();
})->name('notifications.clear');

// Retrieve all notifications (read and unread) for display
Route::get('/notifications', function () {
    if (auth()->guard('student')->check()) {
        $notifications = auth()->guard('student')->user()->notifications;
        return view('student.notificationsAll', compact('notifications'));
    }
    return redirect('/');
})->name('notifications.index');

// Mark a single notification as read via AJAX
Route::post('/notifications/mark-read/{id}', function ($id) {
    if (auth()->guard('student')->check()) {
        $notification = auth()->guard('student')->user()->unreadNotifications->find($id);
        if ($notification) {
            $notification->markAsRead();
            return response()->json(['success' => true]);
        }
    }
    return response()->json(['success' => false], 404);
})->name('notifications.markRead');

// Student Games Routes
Route::get('/student/games/lobby', [App\Http\Controllers\StudentController::class, 'gamesLobby'])->name('student.games.lobby');
Route::get('/student/games/tictactoe', [App\Http\Controllers\StudentController::class, 'ticTacToe'])->name('student.games.tictactoe');
Route::get('/student/games/connectfour', [App\Http\Controllers\StudentController::class, 'connectFour'])->name('student.games.connectfour');
Route::post('/student/games/create', [App\Http\Controllers\StudentController::class, 'createGame'])->name('student.games.create');
Route::post('/student/games/accept', [App\Http\Controllers\StudentController::class, 'acceptGameInvitation'])->name('student.games.accept');
Route::post('/student/games/decline', [App\Http\Controllers\StudentController::class, 'declineGameInvitation'])->name('student.games.decline');
Route::get('/student/games/{game_id}', [App\Http\Controllers\StudentController::class, 'getGame'])->name('student.games.get');
Route::post('/student/games/move', [App\Http\Controllers\StudentController::class, 'makeMove'])->name('student.games.move');
Route::post('/student/search', [App\Http\Controllers\StudentController::class, 'searchStudents'])->name('student.search');
Route::get('/test-student-search', function () {
    return response()->json(['test' => 'route works', 'students_count' => DB::table('students')->count()]);
});


Route::get('/finance_dashboard', [App\Http\Controllers\FinanceController::class, 'dashboard'])->name('finance.dashboard');
Route::get('/finance', [App\Http\Controllers\FinanceController::class, 'index'])->name('finance');
Route::get('/finance/vehicle-sticker-records', [App\Http\Controllers\FinanceController::class, 'vehicleStickerStaffIndex'])->name('finance.vehicle_sticker.staff.index');
Route::match(['get', 'post'], '/finance/vehicle-sticker-records/search', [App\Http\Controllers\FinanceController::class, 'vehicleStickerStaffSearch'])->name('finance.vehicle_sticker.staff.search');
Route::post('/finance/vehicle-sticker-records/update-sticker', [App\Http\Controllers\FinanceController::class, 'vehicleStickerStaffUpdate'])->name('finance.vehicle_sticker.staff.update');
Route::get('/non-staff/vehicle_register', [App\Http\Controllers\FinanceController::class, 'nonStaffVehicleRegister'])->name('non_staff.vehicle_register');
Route::post('/non-staff/vehicle_register/store', [App\Http\Controllers\FinanceController::class, 'storeNonStaffVehicleRegister'])->name('non_staff.vehicle_register.store');
Route::post('/finance/claim/create', [App\Http\Controllers\FinanceController::class, 'createClaim']);
Route::post('/finance/claim/update', [App\Http\Controllers\FinanceController::class, 'updateClaim']);
Route::post('/finance/claim/delete', [App\Http\Controllers\FinanceController::class, 'deleteClaim']);
Route::get('/finance/claimpackage', [App\Http\Controllers\FinanceController::class, 'claimPackage'])->name('claimpackage');
Route::post('/finance/claimpackage/getclaim', [App\Http\Controllers\FinanceController::class, 'getClaim']);
Route::post('/finance/claimpackage/addclaim', [App\Http\Controllers\FinanceController::class, 'addClaim']);
Route::post('/finance/claimpackage/copyclaim', [App\Http\Controllers\FinanceController::class, 'copyClaim']);
Route::post('/finance/claimpackage/update', [App\Http\Controllers\FinanceController::class, 'updatePackage']);
Route::post('/finance/claimpackage/delete', [App\Http\Controllers\FinanceController::class, 'deletePackage']);
Route::get('/finance/payment', [App\Http\Controllers\FinanceController::class, 'studentPayment'])->name('finance.payment');
Route::post('/finance/payment/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentPayment']);
Route::post('/finance/payment/storePayment', [App\Http\Controllers\FinanceController::class, 'storePayment']);
Route::post('/finance/payment/storePaymentDtl', [App\Http\Controllers\FinanceController::class, 'storePaymentDtl']);
Route::post('/finance/payment/deletePayment', [App\Http\Controllers\FinanceController::class, 'deletePayment']);
Route::post('/finance/payment/confirmPayment', [App\Http\Controllers\FinanceController::class, 'confirmPayment']);
Route::get('/finance/payment/claim', [App\Http\Controllers\FinanceController::class, 'studentClaim'])->name('finance.payment.claim');
Route::post('/finance/payment/claim/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentClaim']);
Route::post('/finance/payment/claim/registerClaim', [App\Http\Controllers\FinanceController::class, 'registerClaim']);
Route::post('/finance/payment/claim/addStudentClaim', [App\Http\Controllers\FinanceController::class, 'addStudentClaim']);
Route::post('/finance/payment/claim/deleteStudentClaim', [App\Http\Controllers\FinanceController::class, 'deleteStudentClaim']);
Route::post('/finance/payment/claim/confirmClaim', [App\Http\Controllers\FinanceController::class, 'confirmClaim']);
Route::get('/finance/payment/tuition', [App\Http\Controllers\FinanceController::class, 'studentTuition'])->name('finance.payment.tuition');
Route::post('/finance/payment/tuition/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentTuition']);
Route::post('/finance/payment/tuition/storeTuition', [App\Http\Controllers\FinanceController::class, 'storeTuition']);
Route::post('/finance/payment/tuition/storeTuitionDtl', [App\Http\Controllers\FinanceController::class, 'storeTuitionDtl']);
Route::post('/finance/payment/tuition/confirmTuition', [App\Http\Controllers\FinanceController::class, 'confirmTuition']);
Route::post('/finance/payment/tuition/deleteTuition', [App\Http\Controllers\FinanceController::class, 'deleteTuition']);
Route::get('/finance/payment/incentive', [App\Http\Controllers\FinanceController::class, 'studentIncentive'])->name('finance.payment.incentive');
Route::post('/finance/payment/incentive/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentIncentive']);
Route::post('/finance/payment/incentive/storeIncentive2', [App\Http\Controllers\FinanceController::class, 'storeIncentive2']);
Route::post('/finance/payment/incentive/storeIncentiveDtl', [App\Http\Controllers\FinanceController::class, 'storeIncentiveDtl']);
Route::post('/finance/payment/incentive/confirmIncentive', [App\Http\Controllers\FinanceController::class, 'confirmIncentive']);
Route::post('/finance/payment/incentive/deleteIncentive', [App\Http\Controllers\FinanceController::class, 'deleteIncentive']);
Route::get('/finance/payment/refund', [App\Http\Controllers\FinanceController::class, 'studentRefund'])->name('finance.payment.refund');
Route::post('/finance/payment/refund/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentRefund']);
Route::post('/finance/payment/refund/storeRefund', [App\Http\Controllers\FinanceController::class, 'storeRefund']);
Route::post('/finance/payment/refund/storeRefundDtl', [App\Http\Controllers\FinanceController::class, 'storeRefundDtl']);
Route::post('/finance/payment/refund/confirmRefund', [App\Http\Controllers\FinanceController::class, 'confirmRefund']);
Route::post('/finance/payment/refund/deleteRefund', [App\Http\Controllers\FinanceController::class, 'deleteRefund']);

// Bulk Refund Payment Routes
Route::get('/finance/payment/refund/bulk', [App\Http\Controllers\FinanceController::class, 'bulkRefundPayment'])->name('finance.payment.refund.bulk');
Route::get('/finance/payment/refund/bulk/input', [App\Http\Controllers\FinanceController::class, 'bulkRefundPaymentInput'])->name('finance.payment.refund.bulk.input');
Route::post('/finance/payment/refund/bulk/input/store', [App\Http\Controllers\FinanceController::class, 'bulkRefundPaymentStore']);
Route::post('/finance/payment/refund/bulk/input/store2', [App\Http\Controllers\FinanceController::class, 'bulkRefundPaymentStore2']);
Route::post('/finance/payment/refund/bulk/input/delete', [App\Http\Controllers\FinanceController::class, 'bulkRefundPaymentDelete']);
Route::post('/finance/payment/refund/bulk/input/confirm', [App\Http\Controllers\FinanceController::class, 'bulkRefundPaymentConfirm']);
Route::get('/finance/payment/refund/bulk/student', [App\Http\Controllers\FinanceController::class, 'bulkRefundPaymentStudent'])->name('finance.payment.refund.bulk.student');
Route::post('/finance/payment/refund/bulk/student/getStudent', [App\Http\Controllers\FinanceController::class, 'getBulkRefundStudent']);
Route::post('/finance/payment/refund/bulk/student/storeStudent', [App\Http\Controllers\FinanceController::class, 'storeBulkRefundStudent']);
Route::post('/finance/payment/refund/bulk/student/confirmStudent', [App\Http\Controllers\FinanceController::class, 'confirmBulkRefundStudent']);
Route::post('/finance/payment/refund/bulk/delete', [App\Http\Controllers\FinanceController::class, 'deleteBulkRefund']);
Route::get('/finance/payment/refund/bulk/getReceipt', [App\Http\Controllers\FinanceController::class, 'getBulkRefundReceipt'])->name('finance.payment.refund.bulk.receipt');

Route::get('/finance/payment/KWSPrefund', [App\Http\Controllers\FinanceController::class, 'studentKWSPRefund'])->name('finance.payment.KWSPrefund');
Route::post('/finance/payment/KWSPrefund/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentKWSPrefund']);
Route::post('/finance/payment/KWSPrefund/storeKWSPrefund', [App\Http\Controllers\FinanceController::class, 'storeKWSPrefund']);
Route::post('/finance/payment/KWSPrefund/deleteKWSPrefund', [App\Http\Controllers\FinanceController::class, 'deleteKWSPrefund']);
Route::get('/finance/payment/allowance/payment', [App\Http\Controllers\FinanceController::class, 'paymentAllowance'])->name('allowance.payment');
Route::get('/finance/payment/allowance/payment/input', [App\Http\Controllers\FinanceController::class, 'paymentAllowanceInput'])->name('allowance.payment.input');
Route::post('/finance/payment/allowance/payment/delete', [App\Http\Controllers\FinanceController::class, 'deleteAllowance']);
Route::post('/finance/payment/allowance/payment/input/store', [App\Http\Controllers\FinanceController::class, 'paymentAllowanceStore']);
Route::post('/finance/payment/allowance/payment/input/store2', [App\Http\Controllers\FinanceController::class, 'paymentAllowanceStore2']);
Route::post('/finance/payment/allowance/payment/input/delete', [App\Http\Controllers\FinanceController::class, 'paymentAllowanceDelete']);
Route::post('/finance/payment/allowance/payment/input/confirm', [App\Http\Controllers\FinanceController::class, 'paymentAllowanceConfirm']);
Route::get('/finance/payment/allowance/student', [App\Http\Controllers\FinanceController::class, 'paymentStudentAllowance'])->name('allowance.payment.student');
Route::post('/finance/payment/allowance/student/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentAllowance']);
Route::post('/finance/payment/allowance/student/storeStudent', [App\Http\Controllers\FinanceController::class, 'storeStudentAllowance']);
Route::post('/finance/payment/allowance/student/confirmStudent', [App\Http\Controllers\FinanceController::class, 'confirmStudentAllowance']);
Route::get('/finance/sponsorship/library', [App\Http\Controllers\FinanceController::class, 'sponsorLibrary'])->name('sponsorship.library');
Route::post('/finance/sponsorship/library/create', [App\Http\Controllers\FinanceController::class, 'createSponsor']);
Route::post('/finance/sponsorship/library/update', [App\Http\Controllers\FinanceController::class, 'updateSponsor']);
Route::post('/finance/sponsorship/library/delete', [App\Http\Controllers\FinanceController::class, 'deleteSponsor']);
Route::get('/finance/sponsorship/library/payment', [App\Http\Controllers\FinanceController::class, 'paymentSponsor'])->name('sponsorship.payment');
Route::get('/finance/sponsorship/library/payment/input', [App\Http\Controllers\FinanceController::class, 'paymentSponsorInput'])->name('sponsorship.payment.input');
Route::post('/finance/sponsorship/library/payment/input/store', [App\Http\Controllers\FinanceController::class, 'paymentSponsorStore']);
Route::post('/finance/sponsorship/library/payment/input/store2', [App\Http\Controllers\FinanceController::class, 'paymentSponsorStore2']);
Route::post('/finance/sponsorship/library/payment/input/delete', [App\Http\Controllers\FinanceController::class, 'paymentSponsorDelete']);
Route::post('/finance/sponsorship/library/payment/input/confirm', [App\Http\Controllers\FinanceController::class, 'paymentSponsorConfirm']);
Route::get('/finance/sponsorship/payment/student', [App\Http\Controllers\FinanceController::class, 'paymentStudent'])->name('sponsorship.payment.student');
Route::post('/finance/sponsorship/payment/student/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentSponsor']);
Route::post('/finance/sponsorship/payment/student/storeStudent', [App\Http\Controllers\FinanceController::class, 'storeStudent']);
Route::post('/finance/sponsorship/payment/student/confirmStudent', [App\Http\Controllers\FinanceController::class, 'confirmStudent']);
Route::get('/finance/sponsorship/payment/getReceipt', [App\Http\Controllers\FinanceController::class, 'getReceipt'])->name('receipt');
Route::get('/finance/sponsorship/payment/getReceipt2', [App\Http\Controllers\FinanceController::class, 'getReceipt2'])->name('receipt2');
Route::get('/finance/sponsorship/payment/getReceipt3', [App\Http\Controllers\FinanceController::class, 'getReceipt3'])->name('receipt3');
Route::get('/finance/sponsorship/payment/report', [App\Http\Controllers\FinanceController::class, 'sponsorReport'])->name('finance.payment.report');
Route::post('/finance/sponsorship/payment/report/getReport', [App\Http\Controllers\FinanceController::class, 'sponsorGetReport']);
Route::get('/finance/sponsorship/payment/report/showReportStudent', [App\Http\Controllers\FinanceController::class, 'showReportStudent']);
Route::get('/finance/sponsorship/payment/PReport', [App\Http\Controllers\FinanceController::class, 'PTPTNReport'])->name('finance.payment.PReport');
Route::get('/finance/report/statement', [App\Http\Controllers\FinanceController::class, 'studentStatement'])->name('finance.statement');
Route::post('/finance/report/statement/getStudent', [App\Http\Controllers\FinanceController::class, 'statementGetStudent']);
Route::get('/finance/report/receiptlist', [App\Http\Controllers\FinanceController::class, 'receiptList'])->name('finance.receiptList');
Route::post('/finance/report/receiptlist/getReceiptList', [App\Http\Controllers\FinanceController::class, 'getReceiptList']);
Route::get('/finance/report/receiptlist/getReceiptProof', [App\Http\Controllers\FinanceController::class, 'getReceiptProof']);
Route::get('/finance/report/dailyreport', [App\Http\Controllers\FinanceController::class, 'dailyReport'])->name('finance.dailyReport');
Route::get('/finance/report/dailyreport/getDailyReport', [App\Http\Controllers\FinanceController::class, 'getDailyReport']);
Route::get('/finance/report/chargeReport', [App\Http\Controllers\FinanceController::class, 'chargeReport'])->name('finance.chargeReport');
Route::get('/finance/report/chargeReport/getChargeReport', [App\Http\Controllers\FinanceController::class, 'getChargeReport']);
Route::get('finance/report/arrearsReport', [App\Http\Controllers\FinanceController::class, 'arrearsReport'])->name('finance.arrearsReport');
Route::post('finance/report/arrearsReport/getArrearsReport', [App\Http\Controllers\FinanceController::class, 'getArrearsReport']);
Route::get('finance/report/urReport', [App\Http\Controllers\FinanceController::class, 'urReport'])->name('finance.urReport');
Route::post('finance/report/urReport/getUrReport', [App\Http\Controllers\FinanceController::class, 'getUrReport']);
Route::get('finance/report/agingReport', [App\Http\Controllers\FinanceController::class, 'agingReport'])->name('finance.agingReport');
Route::post('finance/report/agingReport/getAgingReport', [App\Http\Controllers\FinanceController::class, 'getAgingReport']);
Route::get('finance/report/programAgingReport', [App\Http\Controllers\FinanceController::class, 'programAgingReport'])->name('finance.programAgingReport');
Route::post('finance/report/programAgingReport/getProgramAgingReport', [App\Http\Controllers\FinanceController::class, 'getProgramAgingReport']);
Route::get('finance/report/statusAgingReport', [App\Http\Controllers\FinanceController::class, 'statusAgingReport'])->name('finance.statusAgingReport');
Route::post('finance/report/statusAgingReport/getStatusAgingReport', [App\Http\Controllers\FinanceController::class, 'getStatusAgingReport']);
Route::get('finance/report/studentArrearsReport', [App\Http\Controllers\FinanceController::class, 'studentArrearsReport'])->name('finance.studentArrearsReport');
Route::post('finance/report/studentArrearsReport/getStudentArrearsReport', [App\Http\Controllers\FinanceController::class, 'getStudentArrearsReport']);
Route::post('finance/report/studentArrearsReport/blockStudentArrears', [App\Http\Controllers\FinanceController::class, 'blockStudentArrears']);
Route::get('finance/report/gradReport', [App\Http\Controllers\FinanceController::class, 'gradReport'])->name('finance.gradReport');
Route::post('finance/report/gradReport/getGradReport', [App\Http\Controllers\FinanceController::class, 'getGradReport']);
Route::get('finance/report/graduatereport', [App\Http\Controllers\FinanceController::class, 'graduateReport'])->name('finance.graduateReport');
Route::get('finance/report/graduatereport/getGraduateReport', [App\Http\Controllers\FinanceController::class, 'getGraduateReport']);
Route::get('/finance/payment/other', [App\Http\Controllers\FinanceController::class, 'studentOtherPayment'])->name('finance.payment.other');
Route::post('/finance/payment/other/getStudent', [App\Http\Controllers\FinanceController::class, 'getOtherStudentPayment']);
Route::post('/finance/payment/other/storePayment', [App\Http\Controllers\FinanceController::class, 'storeOtherPayment']);
Route::post('/finance/payment/other/storePaymentDtl', [App\Http\Controllers\FinanceController::class, 'storeOtherPaymentDtl']);
Route::post('/finance/payment/other/deletePayment', [App\Http\Controllers\FinanceController::class, 'deleteOtherPayment']);
Route::post('/finance/payment/other/confirmPayment', [App\Http\Controllers\FinanceController::class, 'confirmOtherPayment']);
Route::get('/finance/payment/other/getVehicleStickers', [App\Http\Controllers\FinanceController::class, 'getVehicleStickersByIc']);
Route::get('/finance/payment/cancel', [App\Http\Controllers\FinanceController::class, 'cancelTransaction'])->name('finance.payment.cancel');
Route::post('/finance/payment/cancel/confirm', [App\Http\Controllers\FinanceController::class, 'cancelTransactionConfirm']);
Route::post('/finance/fpx/bulk-cancel', [App\Http\Controllers\FinanceController::class, 'bulkCancelFpxPayments'])->name('finance.fpx.bulk.cancel');
Route::post('/finance/fpx/bulk-confirm', [App\Http\Controllers\FinanceController::class, 'bulkConfirmFpxPayments'])->name('finance.fpx.bulk.confirm');
Route::get('/finance/package/incentive', [App\Http\Controllers\FinanceController::class, 'incentive'])->name('finance.package.incentive');
Route::get('/finance/package/incentive/getIncentive', [App\Http\Controllers\FinanceController::class, 'getIncentive']);
Route::post('/finance/package/incentive/storeIncentive', [App\Http\Controllers\FinanceController::class, 'storeIncentive']);
Route::post('/finance/package/incentive/getProgram', [App\Http\Controllers\FinanceController::class, 'getProgram']);
Route::post('/finance/package/incentive/registerPRG', [App\Http\Controllers\FinanceController::class, 'registerPRG']);
Route::post('/finance/package/incentive/unregisterPRG', [App\Http\Controllers\FinanceController::class, 'unregisterPRG']);
Route::post('/finance/package/incentive/updateStartAt', [App\Http\Controllers\FinanceController::class, 'updateStartAt']);
Route::get('/finance/package/tabungkhas', [App\Http\Controllers\FinanceController::class, 'tabungkhas'])->name('finance.package.tabungkhas');
Route::get('/finance/package/tabungkhas/getTabungkhas', [App\Http\Controllers\FinanceController::class, 'getTabungkhas']);
Route::post('/finance/package/tabungkhas/storeTabungkhas', [App\Http\Controllers\FinanceController::class, 'storeTabungkhas']);
Route::post('/finance/package/tabungkhas/getProgram2', [App\Http\Controllers\FinanceController::class, 'getProgram2']);
Route::post('/finance/package/tabungkhas/registerPRG2', [App\Http\Controllers\FinanceController::class, 'registerPRG2']);
Route::post('/finance/package/tabungkhas/unregisterPRG2', [App\Http\Controllers\FinanceController::class, 'unregisterPRG2']);
Route::post('/finance/package/tabungkhas/updateStartAt2', [App\Http\Controllers\FinanceController::class, 'updateStartAt2']);
Route::get('/finance/package/insentifkhas', [App\Http\Controllers\FinanceController::class, 'insentifkhas'])->name('finance.package.insentifkhas');
Route::get('/finance/package/insentifkhas/getInsentifkhas', [App\Http\Controllers\FinanceController::class, 'getInsentifkhas']);
Route::post('/finance/package/insentifkhas/storeInsentifkhas', [App\Http\Controllers\FinanceController::class, 'storeInsentifkhas']);
Route::post('/finance/package/insentifkhas/getProgram3', [App\Http\Controllers\FinanceController::class, 'getProgram3']);
Route::post('/finance/package/insentifkhas/registerPRG3', [App\Http\Controllers\FinanceController::class, 'registerPRG3']);
Route::post('/finance/package/insentifkhas/unregisterPRG3', [App\Http\Controllers\FinanceController::class, 'unregisterPRG3']);
Route::post('/finance/package/insentifkhas/updateStartAt3', [App\Http\Controllers\FinanceController::class, 'updateStartAt3']);
Route::get('/finance/package/voucher', [App\Http\Controllers\FinanceController::class, 'voucher'])->name('finance.package.voucher');
Route::get('/finance/package/voucher/getVoucher', [App\Http\Controllers\FinanceController::class, 'getVoucher']);
Route::post('/finance/package/voucher/storeVoucher', [App\Http\Controllers\FinanceController::class, 'storeVoucher']);
Route::post('/finance/package/voucher/getProgram4', [App\Http\Controllers\FinanceController::class, 'getProgram4']);
Route::post('/finance/package/voucher/registerPRG4', [App\Http\Controllers\FinanceController::class, 'registerPRG4']);
Route::post('/finance/package/voucher/unregisterPRG4', [App\Http\Controllers\FinanceController::class, 'unregisterPRG4']);
Route::post('/finance/package/voucher/updateStartAt4', [App\Http\Controllers\FinanceController::class, 'updateStartAt4']);
Route::get('/finance/package/sponsorPackage', [App\Http\Controllers\FinanceController::class, 'sponsorPackage'])->name('finance.package.sponsorPackage');
Route::get('/finance/package/sponsorPackage/getsponsorPackage', [App\Http\Controllers\FinanceController::class, 'getsponsorPackage']);
Route::post('/finance/package/sponsorPackage/storeSponsorPackage', [App\Http\Controllers\FinanceController::class, 'storeSponsorPackage']);
Route::post('/finance/package/sponsorPackage/getEditPackage', [App\Http\Controllers\FinanceController::class, 'getEditPackage']);
Route::post('/finance/package/sponsorPackage/updateSponsorPackage', [App\Http\Controllers\FinanceController::class, 'updateSponsorPackage']);
Route::delete('/finance/package/sponsorPackage/deleteSponsorPackage', [App\Http\Controllers\FinanceController::class, 'deleteSponsorPackage']);
Route::get('/finance/package/payment', [App\Http\Controllers\FinanceController::class, 'Payment'])->name('finance.package.payment');
Route::get('/finance/package/payment/getPayment', [App\Http\Controllers\FinanceController::class, 'getPayment']);
Route::post('/finance/package/payment/storePaymentPKG', [App\Http\Controllers\FinanceController::class, 'storePaymentPKG']);
Route::post('/finance/package/payment/getProgramPayment', [App\Http\Controllers\FinanceController::class, 'getProgramPayment']);
Route::post('/finance/package/payment/registerPRGPYM', [App\Http\Controllers\FinanceController::class, 'registerPRGPYM']);
Route::post('/finance/package/payment/deletePRGPYM', [App\Http\Controllers\FinanceController::class, 'deletePRGPYM']);
Route::get('/finance/voucher/student', [App\Http\Controllers\FinanceController::class, 'studentVoucher'])->name('finance.voucher.student');
Route::post('/finance/voucher/student/getStudent', [App\Http\Controllers\FinanceController::class, 'getStudentVoucher']);
Route::post('/finance/voucher/student/storeVoucherDtl', [App\Http\Controllers\FinanceController::class, 'storeVoucherDtl']);
Route::post('/finance/voucher/student/deleteVoucherDtl', [App\Http\Controllers\FinanceController::class, 'deleteVoucherDtl']);
Route::post('/finance/voucher/student/claimVoucherDtl', [App\Http\Controllers\FinanceController::class, 'claimVoucherDtl']);
Route::post('/finance/voucher/student/unclaimVoucherDtl', [App\Http\Controllers\FinanceController::class, 'unclaimVoucherDtl']);
Route::get('/finance/debt/claimLog', [App\Http\Controllers\FinanceController::class, 'claimLog'])->name('finance.claimLog');
Route::get('/finance/debt/claimLog/{ic}', [App\Http\Controllers\FinanceController::class, 'studentClaimLog'])->name('finance.studentClaimLog');
Route::post('/finance/debt/claimLog/getClaimLog', [App\Http\Controllers\FinanceController::class, 'getClaimLog']);
Route::post('/finance/debt/claimLog/storeNote', [App\Http\Controllers\FinanceController::class, 'storeNote']);
Route::post('/finance/debt/claimLog/storeStudentLog/{ic}', [App\Http\Controllers\FinanceController::class, 'storeStudentLog']);
Route::post('/finance/debt/claimLog/deleteStudentLog', [App\Http\Controllers\FinanceController::class, 'deleteStudentLog']);
Route::get('/finance/debt/collectionReport', [App\Http\Controllers\FinanceController::class, 'collectionReport'])->name('finance.collectionReport');
Route::post('/finance/debt/collectionReport/getCollectionReport', [App\Http\Controllers\FinanceController::class, 'getCollectionReport']);
Route::get('/finance/debt/collectionExpectReport', [App\Http\Controllers\FinanceController::class, 'collectionExpectReport'])->name('finance.collectionExpectReport');
Route::post('/finance/debt/collectionExpectReport/getCollectionExpectReport', [App\Http\Controllers\FinanceController::class, 'getCollectionExpectReport']);
Route::get('/finance/debt/monthlyPayment', [App\Http\Controllers\FinanceController::class, 'monthlyPayment'])->name('finance.monthlyPayment');
Route::post('/finance/debt/monthlyPayment/getMonthlyPayment', [App\Http\Controllers\FinanceController::class, 'getMonthlyPayment']);
Route::get('/finance/debt/ctosReport', [App\Http\Controllers\FinanceController::class, 'ctosReport'])->name('finance.ctosReport');
Route::post('/finance/debt/ctosReport/getCtosReport', [App\Http\Controllers\FinanceController::class, 'getCtosReport']);
Route::get('/finance/debt/arrearNotice', function () {
    return view('finance.debt.arrear_notice.index');
})->name('finance.arrearNotice');
Route::post('/finance/debt/arrearNotice/printArrearNotice', [App\Http\Controllers\FinanceController::class, 'printArrearNotice'])->name('finance.arrearNotice.store');
Route::get('/finance/debt/authorizeTranscript', function () {
    return view('finance.debt.authorize_transcript.index');
})->name('finance.authorizeTranscript');
Route::post('/finance/debt/authorizeTranscript/printAuthorizeTranscript', [App\Http\Controllers\FinanceController::class, 'printAuthorizeTranscript'])->name('finance.authorizeTranscript.store');
Route::get('/finance/debt/studentCtos', [App\Http\Controllers\FinanceController::class, 'studentCtos'])->name('finance.studentCtos');
Route::post('/finance/debt/studentCtos/importCtos', [App\Http\Controllers\FinanceController::class, 'importCtos'])->name('finance.studentCtos.importCtos');
Route::post('/finance/debt/studentCtos/releaseCTOS', [App\Http\Controllers\FinanceController::class, 'releaseCTOS'])->name('finance.studentCtos.releaseCTOS');
Route::post('/finance/debt/studentCtos/deleteCTOS', [App\Http\Controllers\FinanceController::class, 'deleteCTOS'])->name('finance.studentCtos.deleteCTOS');
Route::get('/finance/debt/studentRemarks', [App\Http\Controllers\FinanceController::class, 'studentRemarks'])->name('finance.studentRemarks');
Route::post('/finance/debt/studentRemarks/getStudentRemarks', [App\Http\Controllers\FinanceController::class, 'getStudentRemarks']);
Route::post('/finance/debt/studentRemarks/storeStudentRemarks', [App\Http\Controllers\FinanceController::class, 'storeStudentRemarks']);
Route::get('/finance/debt/discountReport', [App\Http\Controllers\FinanceController::class, 'discountReport'])->name('finance.discountReport');
Route::post('/finance/debt/discountReport/getDiscountReport', [App\Http\Controllers\FinanceController::class, 'getDiscountReport']);

// New discount management routes
Route::post('/finance/debt/discountReport/saveDiscountData', [App\Http\Controllers\FinanceController::class, 'saveDiscountData']);
Route::post('/finance/debt/discountReport/getDiscountRecords', [App\Http\Controllers\FinanceController::class, 'getDiscountRecords']);
Route::get('/finance/debt/discountReport/getDiscountRecord/{id}', [App\Http\Controllers\FinanceController::class, 'getDiscountRecord']);
Route::post('/finance/debt/discountReport/updateDiscountRecord', [App\Http\Controllers\FinanceController::class, 'updateDiscountRecord']);
Route::delete('/finance/debt/discountReport/deleteDiscountRecord/{id}', [App\Http\Controllers\FinanceController::class, 'deleteDiscountRecord']);
Route::get('/finance/asset/vehicleRecord', [App\Http\Controllers\FinanceController::class, 'vehicleRecord'])->name('finance.vehicleRecord');
Route::post('/finance/asset/vehicleRecord/storeVehicle', [App\Http\Controllers\FinanceController::class, 'storeVehicle']);
Route::delete('/finance/asset/vehicleRecord/deleteVehicle', [App\Http\Controllers\FinanceController::class, 'deleteVehicle']);
Route::get('/finance/asset/vehicleRecord/updateVehicle', [App\Http\Controllers\FinanceController::class, 'updateVehicle']);
Route::get('/finance/asset/vehicleRecord/serviceRecord', [App\Http\Controllers\FinanceController::class, 'serviceRecord']);
Route::get('/finance/asset/vehicleRecord/getServiceList', [App\Http\Controllers\FinanceController::class, 'getServiceList']);
Route::post('/finance/asset/vehicleRecord/storeService', [App\Http\Controllers\FinanceController::class, 'storeService']);
Route::delete('/finance/asset/vehicleRecord/deleteRecord', [App\Http\Controllers\FinanceController::class, 'deleteRecord']);
Route::get('/finance/asset/vehicleRecord/odometerRecord', [App\Http\Controllers\FinanceController::class, 'odometerRecord']);
Route::get('/finance/asset/vehicleRecord/getOdometerRecord', [App\Http\Controllers\FinanceController::class, 'getOdometerRecord']);
Route::post('/finance/asset/vehicleRecord/storeOdometerRecord', [App\Http\Controllers\FinanceController::class, 'storeOdometerRecord']);
Route::delete('/finance/asset/vehicleRecord/deleteOdometerRecord', [App\Http\Controllers\FinanceController::class, 'deleteOdometerRecord']);
Route::get('/finance/asset/vehicleRecord/vehicleReport', [App\Http\Controllers\FinanceController::class, 'vehicleReport'])->name('finance.asset.vehicleRecord.vehicleReport');
Route::get('/finance/asset/vehicleRecord/getVehicleReport', [App\Http\Controllers\FinanceController::class, 'getVehicleReport']);
Route::get('/finance/student/blockList', [App\Http\Controllers\FinanceController::class, 'blockList'])->name('finance.student.blockList');

// Route::get('/finance/payment/fixIncentive', function(){

//     $students = DB::table('students')
//     ->where(
//         [
//             ['program', 38],
//             ['intake', 110],
//             ['session', 118],
//             ['semester', 2],
//             ['status', 2],
//             ['campus_id', 1],
//             ['block_status', 0]
//         ]
//     )
//     ->get();

//     foreach($students as $student){

//         $insentif = DB::table('tblinsentifkhas')
//                                     ->join('tblprocess_type', 'tblinsentifkhas.process_type_id', 'tblprocess_type.id')
//                                     ->where([
//                                         ['tblinsentifkhas.intake_id', $student->intake],
//                                         ['tblinsentifkhas.process_type_id', 27]
//                                     ])->select('tblinsentifkhas.*', 'tblprocess_type.code');

//         if($insentif->exists())
//         {
//             $insentifs = $insentif->get();

//             foreach($insentifs as $icv)
//             {
//                 if(DB::table('tblinsentifkhas_program')->where([['insentifkhas_id', $icv->id],['program_id', $student->program]])->exists())
//                 {
//                     $ref_no = DB::table('tblref_no')->where('id', 8)->first();

//                     DB::table('tblref_no')->where('id', $ref_no->id)->update([
//                         'ref_no' => $ref_no->ref_no + 1
//                     ]);

//                     $id = DB::table('tblpayment')->insertGetId([
//                         'student_ic' => $student->ic,
//                         'date' => date('Y-m-d'),
//                         'ref_no' => $ref_no->code . $ref_no->ref_no + 1,
//                         'session_id' => $student->session,
//                         'semester_id' => $student->semester,
//                         'program_id' => $student->program,
//                         'amount' => $icv->amount,
//                         'process_status_id' => 2,
//                         'process_type_id' => $icv->process_type_id,
//                         'add_staffID' => 871010055018,
//                         'add_date' => date('Y-m-d'),
//                         'mod_staffID' => 871010055018,
//                         'mod_date' => date('Y-m-d')
//                     ]);

//                     DB::table('tblpaymentmethod')->insert([
//                         'payment_id' => $id,
//                         'claim_method_id' => 10,
//                         'bank_id' => 11,
//                         'no_document' => "{$icv->code}{$id}",
//                         'amount' => $icv->amount,
//                         'add_staffID' => 871010055018,
//                         'add_date' => date('Y-m-d'),
//                         'mod_staffID' => 871010055018,
//                         'mod_date' => date('Y-m-d')
//                     ]);

//                     DB::table('tblpaymentdtl')->insert([
//                         'payment_id' => $id,
//                         'claimDtl_id' => $icv->id,
//                         'claim_type_id' => 9,
//                         'amount' => $icv->amount,
//                         'add_staffID' => 871010055018,
//                         'add_date' => date('Y-m-d'),
//                         'mod_staffID' => 871010055018,
//                         'mod_date' => date('Y-m-d')
//                     ]);
//                 }
//             }
//         }

//     }


//     return 'sucess';

// })->name('finance.arrearNotice');

Route::get('/treasurer_dashboard', [App\Http\Controllers\TreasurerController::class, 'dashboard'])->name('treasurer.dashboard');
Route::get('/treasurer/payment/credit', [App\Http\Controllers\TreasurerController::class, 'creditNote'])->name('treasurer.payment.credit');
Route::post('/treasurer/payment/credit/getStudent', [App\Http\Controllers\TreasurerController::class, 'getStudentCredit']);
Route::post('/treasurer/payment/credit/storeCredit', [App\Http\Controllers\TreasurerController::class, 'storeCredit']);
Route::post('/treasurer/payment/credit/confirmCredit', [App\Http\Controllers\TreasurerController::class, 'confirmCredit']);
Route::get('/treasurer/payment/debit', [App\Http\Controllers\TreasurerController::class, 'debitNote'])->name('treasurer.payment.debit');
Route::post('/treasurer/payment/debit/getStudent', [App\Http\Controllers\TreasurerController::class, 'getStudentDebit']);
Route::post('/treasurer/payment/debit/storeDebit', [App\Http\Controllers\TreasurerController::class, 'storeDebit']);
Route::post('/treasurer/payment/credit/getStatement', [App\Http\Controllers\TreasurerController::class, 'getStatement']);

Route::get('/Others_dashboard', [App\Http\Controllers\OtherUserController::class, 'dashboard'])->name('others.dashboard');

Route::get('/coop_dashboard', [App\Http\Controllers\CoopController::class, 'dashboard'])->name('coop.dashboard');
Route::get('/coop/voucher', [App\Http\Controllers\CoopController::class, 'voucher'])->name('coop.voucher');
Route::post('/coop/voucher/findVoucher', [App\Http\Controllers\CoopController::class, 'findVoucher']);
Route::post('/coop/voucher/redeemVoucher', [App\Http\Controllers\CoopController::class, 'redeemVoucher']);
Route::get('/coop/voucher/report/dailyreport', [App\Http\Controllers\CoopController::class, 'dailyReport'])->name('coop.voucher.dailyReport');
Route::get('/coop/voucher/report/dailyreport/getDailyReport', [App\Http\Controllers\CoopController::class, 'getDailyReport']);

Route::group(['prefix' => 'ur'], function () {
    Route::get('/dashboard', [App\Http\Controllers\CoopController::class, 'dashboard'])->name('ur.dashboard');
    Route::get('/educationAdvisor', [App\Http\Controllers\URController::class, 'educationAdvisor'])->name('ur.educationAdvisor');
    Route::post('/educationAdvisor/post', [App\Http\Controllers\URController::class, 'postEducationAdvisor']);
    Route::put('/educationAdvisor/update', [App\Http\Controllers\URController::class, 'updateEducationAdvisor'])->name('ur.educationAdvisor.update');
    Route::delete('/educationAdvisor/delete', [App\Http\Controllers\URController::class, 'deleteEducationAdvisor'])->name('ur.educationAdvisor.delete');
});

Route::get('/quality/report/attendance', [App\Http\Controllers\QualityController::class, 'attendanceReport'])->name('quality.report.attendance');
Route::post('/quality/report/attendance/getLecturer', [App\Http\Controllers\QualityController::class, 'getLectAttendance'])->name('quality.report.attendance.getLecturer');
Route::get('/quality/report/allreport', [App\Http\Controllers\QualityController::class, 'allReport'])->name('quality.report.allReport');
Route::get('/export-table', [App\Http\Controllers\QualityController::class, 'exportTableToExcel'])->name('export-table');

Route::get('/posting/staff', [App\Http\Controllers\AllController::class, 'staffPosting'])->name('posting.staff');
Route::post('/posting/staff/create', [App\Http\Controllers\AllController::class, 'postingCreate']);
Route::post('/posting/staff/delete', [App\Http\Controllers\AllController::class, 'postingDelete']);
Route::post('/posting/staff/update', [App\Http\Controllers\AllController::class, 'postingUpdate']);
Route::get('/posting/admin', [App\Http\Controllers\AllController::class, 'adminPosting'])->name('posting.admin');
Route::post('/posting/admin/listStaff', [App\Http\Controllers\AllController::class, 'getStaffList']);
Route::post('/posting/admin/getStaffPost', [App\Http\Controllers\AllController::class, 'getStaffPost']);
Route::get('/posting/admin/postingReport', [App\Http\Controllers\AllController::class, 'postingReport'])->name('posting.admin.postingReport');
Route::get('/posting/admin/report/getPostingReport', [App\Http\Controllers\AllController::class, 'getPostingReport'])->name('posting.admin.report.getPostingReport');
Route::get('/all/student/spm/report', [App\Http\Controllers\AllController::class, 'studentSPM'])->name('all.student.spm.report');
Route::post('/all/student/spm/report/getStudentSPM', [App\Http\Controllers\AllController::class, 'getStudentSPM']);

Route::get('/all/massage/user', [App\Http\Controllers\AllController::class, 'studentMassage']);
Route::post('/all/massage/user/getStudentMassage', [App\Http\Controllers\AllController::class, 'getStudentMassage']);
Route::get('/all/massage/user/getStudentNewMassage', [App\Http\Controllers\AllController::class, 'getStudentNewMassage']);
Route::get('/all/massage/user/getStudentOldMassage', [App\Http\Controllers\AllController::class, 'getStudentOldMassage']);
Route::post('/all/massage/user/sendMassage', [App\Http\Controllers\AllController::class, 'sendMassage']);
Route::post('/all/massage/user/getMassage', [App\Http\Controllers\AllController::class, 'getMassage']);
Route::post('/all/massage/user/deleteMassage', [App\Http\Controllers\AllController::class, 'deleteMassage']);
Route::post('/all/massage/user/reassignConversation', [App\Http\Controllers\AllController::class, 'reassignConversation']);
Route::get('/all/massage/student/countMessage', [App\Http\Controllers\AllController::class, 'countMessage']);
Route::get('/all/massage/student/countMassageAdmin', [App\Http\Controllers\AllController::class, 'countMassageAdmin'])->name('all.massage.student.countMassageAdmin');

// Student-to-student messaging routes
Route::post('/all/student/search', [App\Http\Controllers\AllController::class, 'searchStudents']);
Route::post('/all/student/sendMessage', [App\Http\Controllers\AllController::class, 'sendStudentMessage']);
Route::post('/all/student/getMessages', [App\Http\Controllers\AllController::class, 'getStudentMessages']);
Route::get('/all/student/countMessages', [App\Http\Controllers\AllController::class, 'countStudentMessages']);
Route::get('/all/student/conversations', [App\Http\Controllers\AllController::class, 'getStudentConversations']);

// Test page for student messaging
Route::get('/student/test-messaging', function () {
    return view('student.test_messaging');
})->middleware('auth:student')->name('student.test.messaging');

Route::prefix('all')->middleware('auth')->group(function () {
    Route::get('/student/announcements/getannoucement', [App\Http\Controllers\AllController::class, 'indexAnnouncements']);
    Route::post('/student/announcements/post', [App\Http\Controllers\AllController::class, 'storeAnnouncements']);
    Route::get('/student/announcements/get/{id}', [App\Http\Controllers\AllController::class, 'showAnnouncements']);
    Route::put('/student/announcements/put/{id}', [App\Http\Controllers\AllController::class, 'updateAnnouncements']);
    Route::delete('/student/announcements/delete/{id}', [App\Http\Controllers\AllController::class, 'destroyAnnouncements']);
    Route::get('/student/announcements/getBannerAnnouncement', [App\Http\Controllers\AllController::class, 'getBannerAnnouncement']);
});

// PDF Export Routes
Route::get('/all/pdf-export', [App\Http\Controllers\AllController::class, 'pdfExportIndex'])->name('all.pdf.export.index');
Route::post('/all/pdf-export/upload', [App\Http\Controllers\AllController::class, 'pdfExportUpload'])->name('all.pdf.export.upload');
Route::get('/all/pdf-export/download/{filename}', [App\Http\Controllers\AllController::class, 'pdfExportDownload'])->name('all.pdf.export.download');
Route::get('/all/pdf-export/template/download', [App\Http\Controllers\AllController::class, 'downloadTemplate'])->name('all.pdf.export.template.download');
Route::get('/all/pdf-export/sample/download', [App\Http\Controllers\AllController::class, 'downloadSample'])->name('all.pdf.export.sample.download');

Route::get('/all/student/announcements', function () {
    return view('alluser.student.announcements.index');
})->middleware('auth')->name('all.student.announcements');

Route::get('/yuran-pengajian', [App\Http\Controllers\PaymentController::class, 'showPaymentForm'])->name('yuran-pengajian');
Route::post('/yuran-pengajian/submitPayment', [App\Http\Controllers\PaymentController::class, 'submitPayment'])->name('yuran-pengajian.submitpayment');
Route::get('/yuran-pengajian/showQuotation', [App\Http\Controllers\PaymentController::class, 'showQuotation'])->name('yuran-pengajian.showQuotation');

Route::post('/checkout', [App\Http\Controllers\PaymentController::class, 'createCheckoutSession'])->name('checkout');
Route::get('/checkout/success', [App\Http\Controllers\PaymentController::class, 'handlePaymentSuccess'])->name('checkout.success');
Route::get('/checkout/cancel', function () {
    return "Payment canceled!";
})->name('checkout.cancel');
Route::get('/checkout/receipt/{session_id}', [App\Http\Controllers\PaymentController::class, 'showReceipt'])->name('checkout.receipt');

Route::post('/securepay-checkout', [App\Http\Controllers\PaymentController::class, 'securePayCheckout'])->name('securepay.checkout');
Route::post('/checkout/securePay/receipt', [App\Http\Controllers\PaymentController::class, 'showReceiptSecurePay'])->name('checkout.receipt2');
Route::get('/checkout/securePay/cancel', [App\Http\Controllers\PaymentController::class, 'handleSecurePayCancel'])->name('checkout.securepay.cancel');
Route::get('/checkout/receipt/success/{id}', [App\Http\Controllers\PaymentController::class, 'showReceiptSuccess'])->name('checkout.receipt.success');


Route::middleware(['preventBackHistory'])->group(function () {
    Route::post('/login/custom', [App\Http\Controllers\LoginController::class, 'login'])->name('login.custom');
    Route::post('/loginAdmin/custom', [App\Http\Controllers\LoginController::class, 'loginAdmin'])->name('loginAdmin.custom');
    Route::post('/login/student/custom', [App\Http\Controllers\LoginStudentController::class, 'login'])->name('login.student.custom');
});

Route::get('/send-announcement', [App\Http\Controllers\AnnouncementStudentController::class, 'sendAnnouncement']);

Route::post("/logout/custom", [App\Http\Controllers\LogoutController::class, "store"])->name('custom_logout');

Route::get('/weather/current', 'App\Http\Controllers\WeatherController@getCurrentWeather');
