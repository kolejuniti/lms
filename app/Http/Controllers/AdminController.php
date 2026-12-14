<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WfhAttendance;
use App\Models\subject;
use App\Models\student;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use League\Flysystem\AwsS3V3\PortableVisibilityConverter;
use Mail;
use Intervention\Image\Facades\Image;
use Rap2hpoutre\FastExcel\FastExcel;

class AdminController extends Controller
{
    public function dashboard()
    {
        Session::put('User', Auth::user());

        return view('dashboard');
    }

    public function index() 
    {

        //dd(Session::get('User'));

        $users = User::all()->sortBy('usrtype');

        //dd($users);

        return view('admin',['users'=>$users]);
    }

    public function create()
    {
        $faculty = DB::table('tblfaculty')->get();

        return view('admin.create', compact('faculty'));
    }

    public function store()
    {
        //this will validate the requested data
        $data = request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'nostaf' => ['required', 'string', 'max:45'],
            'ic' => ['required', 'string', 'max:12'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'no_tel' => ['required', 'string', 'max:15'],
            'usrtype' => ['required'],
            'faculty' => ['required'],
        ]);

        //dd(array_values(array_filter(request()->prg,function($v){return !is_null($v);})));

        //this will create data in table [Please be noted that model need to be fillable with the same data]
        User::create([
            'name' => $data['name'],
            'no_staf' => $data['nostaf'],
            'ic' => $data['ic'],
            'email' => $data['email'],
            'no_tel' => $data['no_tel'],
            'password' => Hash::make('12345678'),
            'usrtype' => $data['usrtype'],
            'faculty' => $data['faculty'],
            'start' => request()->from,
            'end' => request()->to
        ]);

        if(isset(request()->program))
        {
            foreach(request()->program as $prg)
            {
                DB::table('user_program')->insert([
                    'user_ic' => $data['ic'],
                    'program_id' => $prg
                ]);
            }
        }

        if(isset(request()->academic))
        {
            $pgname = array_values(array_filter(request()->prg,function($v){return !is_null($v);}));

            $uniname = array_values(array_filter(request()->uni,function($v){return !is_null($v);}));
            $yearAward = array_values(array_filter(request()->year_award, function($v){return !is_null($v) && $v !== ''; }));

            foreach(request()->academic as $key => $ac)
            {
                DB::table('tbluser_academic')->insert([
                    'user_ic' => $data['ic'],
                    'academic_id' => $ac,
                    'academic_name' => $pgname[$key],
                    'university_name' => $uniname[$key],
                    'year_award' => $yearAward[$key] ?? null
                ]);
            }
        }

        return redirect('admin');
    }

    public function delete(Request $request)
    {

        User::where('ic', $request->ic)->delete();

        return true;
        
    }

    public function edit(User $id)
    {
        $faculty = DB::table('tblfaculty')->get();

        //dd($id);

        $academics = array("DP|DIPLOMA", 'DG|DEGREE', 'MS|MASTER', 'PHD|PHD');

        foreach($academics as $ac)
        {
            $ace = explode('|', $ac);

            $academic[] = DB::table('tbluser_academic')->where('user_ic', $id->ic)->where('academic_id', $ace[0])->first();
        }

        //dd($academic);

        $experiences = DB::table('tbluser_experiences')
            ->where('user_ic', $id->ic)
            ->orderByRaw($this->monthYearOrderExpression() . ' DESC')
            ->orderBy('id', 'desc')
            ->get();

        $staffDocuments = $this->getStaffDocuments($id->ic);

        return view('admin.edit' , compact('id', 'faculty', 'academic', 'academics', 'experiences', 'staffDocuments'));
    }

    //a function with (Modal $variable) is to make sql query *example = select * from User where id = $id
    public function update(User $id)
    {
        $data = request()->validate([
            'name' => 'required',
            'ic' => 'required',
            'usrtype' => 'required',
            'email' => 'required',
            'no_tel' => 'required',
            'teaching_permit' => 'nullable|string|max:255',
        ]);

        request()->validate([
            'document_type' => 'nullable|array',
            'document_type.*' => 'nullable|in:' . implode(',', array_keys($this->staffDocumentFolders())),
            'document_file' => 'nullable|array',
            'document_file.*' => 'nullable|file',
        ]);

        $data2 = [
                    'no_staf' => request()->nostaf,
                    'faculty' => request()->faculty,
                    'start' => request()->from,
                    'end' => request()->to,
                    'status' => request()->status,
                    'comment' => request()->comments
                 ];

        //this is to check if image is not empty
        if(request('image'))
        {
            $imageName = request('image')->getClientOriginalName(); 

            $filepath = "storage/";

            //this is to store file/image in specific folder
            //$imagePath = request('image')->storeAs('storage', $imageName, 'linode', 'public');

            Storage::disk('linode')->putFileAs(
                $filepath,
                request('image'),
                $imageName,
                'public'
              );

              $imagePath = $filepath . $imageName;

            //dd($imagePath);

            //this is to resize image  Image need to be declared with 'use Intervention\Image\Facades\Image;'
            $image = Image::make(Storage::disk('linode')->url($imagePath))->fit(1000, 1000);
            //dd($image);
            $image->save($imagePath);

            //store path in image parameter and store in $imageArray variable
            $imageArray = ['image' => $imagePath];
        }

        $hasUploadedDocument = false;

        $documentTypes = request()->input('document_type', []);
        $documentFiles = request()->file('document_file', []);

        foreach ($documentFiles as $key => $document)
        {
            if (!$document) {
                continue;
            }

            $documentType = $documentTypes[$key] ?? null;

            if (!array_key_exists($documentType, $this->staffDocumentFolders())) {
                return redirect()
                    ->back()
                    ->withErrors(['document_type' => 'Please select a valid document type for each uploaded file.'])
                    ->withInput();
            }

            $documentName = request()->ic . '.' . $document->getClientOriginalExtension();
            $documentPath = $this->staffDocumentFolders()[$documentType];

            $this->deleteStaffDocumentsByType(request()->ic, $documentType);

            Storage::disk('linode')->putFileAs(
                $documentPath,
                $document,
                $documentName,
                'public'
            );

            $hasUploadedDocument = true;
        }

        //array_merge is a function to merge two variable together
        User::where('id', $id->id)->update(array_merge(
            $data,
            $data2,
            $imageArray ?? []
        ));

        //dd(request()->program);

        if(request()->program != null)
        {
            DB::table('user_program')->where('user_ic', $data['ic'])->delete();
            
            foreach(request()->program as $prg)
            {

                DB::table('user_program')->insert([
                    'user_ic' => $data['ic'],
                    'program_id' => $prg
                ]);
            }
        }

        if(request()->academic != null)
        {
            $pgname = $pgname = array_values(array_filter(request()->prg,function($v){return !is_null($v);}));

            $uniname = array_values(array_filter(request()->uni,function($v){return !is_null($v);}));
            $yearAward = array_values(array_filter(request()->year_award, function($v){return !is_null($v) && $v !== ''; }));

            DB::table('tbluser_academic')->where('user_ic', $data['ic'])->delete();

            foreach(request()->academic as $key => $ac)
            {
                DB::table('tbluser_academic')->insert([
                    'user_ic' => $data['ic'],
                    'academic_id' => $ac,
                    'academic_name' => $pgname[$key],
                    'university_name' => $uniname[$key],
                    'year_award' => $yearAward[$key] ?? null
                ]);
            }
        }

        if ($hasUploadedDocument) {
            return redirect()->route('admin.edit', $id->id);
        }

        return redirect("/admin");
    }

    public function deleteStaffDocument(User $id, Request $request)
    {
        $data = $request->validate([
            'document_type' => ['required', 'in:' . implode(',', array_keys($this->staffDocumentFolders()))],
        ]);

        $this->deleteStaffDocumentsByType($id->ic, $data['document_type']);

        return redirect()->route('admin.edit', $id->id);
    }

    private function getStaffDocuments(string $ic): array
    {
        $documents = [];

        foreach ($this->staffDocumentFolders() as $type => $folder) {
            $files = collect(Storage::disk('linode')->files($folder))
                ->filter(function ($file) use ($ic) {
                    return pathinfo($file, PATHINFO_FILENAME) === $ic;
                })
                ->values();

            foreach ($files as $file) {
                $documents[] = [
                    'type' => $type,
                    'name' => basename($file),
                    'path' => $file,
                    'url' => Storage::disk('linode')->url($file),
                ];
            }
        }

        return $documents;
    }

    private function deleteStaffDocumentsByType(string $ic, string $documentType): void
    {
        $folders = $this->staffDocumentFolders();

        if (!array_key_exists($documentType, $folders)) {
            return;
        }

        $files = collect(Storage::disk('linode')->files($folders[$documentType]))
            ->filter(function ($file) use ($ic) {
                return pathinfo($file, PATHINFO_FILENAME) === $ic;
            })
            ->values()
            ->all();

        if (count($files) > 0) {
            Storage::disk('linode')->delete($files);
        }
    }

    private function staffDocumentFolders(): array
    {
        return [
            'IC' => 'staff_documents/ic/',
            'Teaching Permit' => 'staff_documents/teaching_permit/',
            'Diploma' => 'staff_documents/diploma/',
            'Degree' => 'staff_documents/degree/',
            'Master' => 'staff_documents/master/',
            'CV' => 'staff_documents/cv/',
            'Transkrip Degree' => 'staff_documents/transkrip_degree/',
            'Transkrip Master' => 'staff_documents/transkrip_master/',
        ];
    }

    public function getProgramoptions(Request $request)
    {
        $program = DB::table('tblprogramme')->where('facultyid', $request->faculty)->get();

        $content = "";
        $content .= '
        <div class="table-responsive" style="width:99.7%">
        <table id="table_registerstudent" class="w-100 table text-fade table-bordered table-hover display nowrap margin-top-10 w-p100">
            <thead class="thead-themed">
            <th>Sub Chapter</th>
            <th>Name</th>
            <th></th>
            </thead>
            <tbody>
        ';
        foreach($program as $key => $prg){
            //$registered = ($student->status == 'ACTIVE') ? 'checked' : '';
            $content .= '
            <tr>
                <td >
                    <label>'.$key+1 .'</label>
                </td>
                <td >
                    <label>'.$prg->progname.'</label>
                </td>
                <td >
                    <div class="pull-right" >
                        <input type="checkbox" id="program_checkbox_'.$prg->id.'"
                            class="filled-in" name="program[]" value="'.$prg->id.'" 
                        >
                        <label for="program_checkbox_'.$prg->id.'"> </label>
                    </div>
                </td>
            </tr>
            ';
            }
            $content .= '</tbody></table>';

            return $content;
    }


    public function getProgramoptions2(Request $request)
    {

        $program = DB::table('tblprogramme')->where('facultyid', $request->faculty)->get();

        foreach($program as $prg)
        {

            $programs[] = DB::table('user_program')->where('user_ic', $request->ic)->where('program_id', $prg->id)->get();

        }

        $content = "";
        $content .= '
        <div class="table-responsive" style="width:99.7%">
        <table id="table_registerstudent" class="w-100 table text-fade table-bordered table-hover display nowrap margin-top-10 w-p100">
            <thead class="thead-themed">
            <th>#</th>
            <th>Name</th>
            <th></th>
            </thead>
            <tbody>
        ';
        foreach($program as $key => $prg){
            //$registered = ($student->status == 'ACTIVE') ? 'checked' : '';
            $content .= '
            <tr>
                <td >
                    <label>'.$key+1 .'</label>
                </td>
                <td >
                    <label>'.$prg->progname.'</label>
                </td>
                <td >
                    <div class="pull-right" >
                        <input type="checkbox" id="program_checkbox_'.$prg->id.'"
                            class="filled-in" name="program[]" value="'.$prg->id.'"
                        ';
                        if(count($programs[$key]) > 0)
                        {
                            $content .= 'checked'; 
                        }
                        
                        $content .= '
                        >
                        <label for="program_checkbox_'.$prg->id.'"> </label>
                    </div>
                </td>
            </tr>
            ';
            }
            $content .= '</tbody></table>';

            return $content;
    }

    public function experienceStore(Request $request)
    {
        $data = $request->validate([
            'user_ic' => ['required', 'string', 'max:12'],
            'position' => ['required', 'string', 'max:255'],
            'employer' => ['required', 'string', 'max:255'],
            'year_start' => ['required', 'regex:/^(0[1-9]|1[0-2])-[0-9]{4}$/'],
            'year_end' => ['nullable', 'regex:/^(0[1-9]|1[0-2])-[0-9]{4}$/'],
        ]);

        $userExists = User::where('ic', $data['user_ic'])->exists();
        if (!$userExists) {
            abort(404);
        }

        if (!empty($data['year_end']) && $this->monthYearValue($data['year_end']) < $this->monthYearValue($data['year_start'])) {
            return response()->json([
                'ok' => false,
                'message' => 'Year End must be greater than or equal to Year Start.',
            ], 422);
        }

        DB::table('tbluser_experiences')->insert([
            'user_ic' => $data['user_ic'],
            'position' => $data['position'],
            'employer' => $data['employer'],
            'year_start' => $data['year_start'],
            'year_end' => $data['year_end'] ?? null,
            'created_at' => Carbon::now(),
        ]);

        $experiences = DB::table('tbluser_experiences')
            ->where('user_ic', $data['user_ic'])
            ->orderByRaw($this->monthYearOrderExpression() . ' DESC')
            ->orderBy('id', 'desc')
            ->get();

        $html = view('admin.partials.experiences_table', compact('experiences'))->render();

        return response()->json([
            'ok' => true,
            'html' => $html,
        ]);
    }

    public function experienceUpdate(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'integer'],
            'user_ic' => ['required', 'string', 'max:12'],
            'position' => ['required', 'string', 'max:255'],
            'employer' => ['required', 'string', 'max:255'],
            'year_start' => ['required', 'regex:/^(0[1-9]|1[0-2])-[0-9]{4}$/'],
            'year_end' => ['nullable', 'regex:/^(0[1-9]|1[0-2])-[0-9]{4}$/'],
        ]);

        $userExists = User::where('ic', $data['user_ic'])->exists();
        if (!$userExists) {
            abort(404);
        }

        if (!empty($data['year_end']) && $this->monthYearValue($data['year_end']) < $this->monthYearValue($data['year_start'])) {
            return response()->json([
                'ok' => false,
                'message' => 'Year End must be greater than or equal to Year Start.',
            ], 422);
        }

        $experienceExists = DB::table('tbluser_experiences')
            ->where('id', $data['id'])
            ->where('user_ic', $data['user_ic'])
            ->exists();

        if (!$experienceExists) {
            abort(404);
        }

        DB::table('tbluser_experiences')
            ->where('id', $data['id'])
            ->where('user_ic', $data['user_ic'])
            ->update([
                'position' => $data['position'],
                'employer' => $data['employer'],
                'year_start' => $data['year_start'],
                'year_end' => $data['year_end'] ?? null,
            ]);

        $experiences = DB::table('tbluser_experiences')
            ->where('user_ic', $data['user_ic'])
            ->orderByRaw($this->monthYearOrderExpression() . ' DESC')
            ->orderBy('id', 'desc')
            ->get();

        $html = view('admin.partials.experiences_table', compact('experiences'))->render();

        return response()->json([
            'ok' => true,
            'html' => $html,
        ]);
    }

    public function experienceDelete(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'integer'],
            'user_ic' => ['required', 'string', 'max:12'],
        ]);

        $userExists = User::where('ic', $data['user_ic'])->exists();
        if (!$userExists) {
            abort(404);
        }

        $experienceExists = DB::table('tbluser_experiences')
            ->where('id', $data['id'])
            ->where('user_ic', $data['user_ic'])
            ->exists();

        if (!$experienceExists) {
            abort(404);
        }

        DB::table('tbluser_experiences')
            ->where('id', $data['id'])
            ->where('user_ic', $data['user_ic'])
            ->delete();

        $experiences = DB::table('tbluser_experiences')
            ->where('user_ic', $data['user_ic'])
            ->orderByRaw($this->monthYearOrderExpression() . ' DESC')
            ->orderBy('id', 'desc')
            ->get();

        $html = view('admin.partials.experiences_table', compact('experiences'))->render();

        return response()->json([
            'ok' => true,
            'html' => $html,
        ]);
    }

    private function monthYearValue(string $monthYear): int
    {
        [$month, $year] = explode('-', $monthYear);

        return ((int) $year * 12) + (int) $month;
    }

    private function monthYearOrderExpression(): string
    {
        return "COALESCE(STR_TO_DATE(year_start, '%m-%Y'), STR_TO_DATE(CONCAT('01-', year_start), '%m-%Y'))";
    }

    
    public function getReportLecturer()
    {
        $session = DB::table('sessions')->orderBy('SessionID', 'desc')->get();

        $faculty = DB::table('tblfaculty')->get();
        
        foreach($faculty as $key => $fcl)
        {
            $lecturer[] = DB::table('users')
                ->where('status', 'ACTIVE')
                ->where('faculty', $fcl->id)
                ->whereIn('usrtype', ['LCT','PL'])
                ->select('ic', 'name', 'lastLogin')
                ->get();
            
            foreach($lecturer[$key] as $key1 => $lct)
            {
                $course[$key][$key1] = DB::table('user_subjek')
                    ->join('subjek', 'user_subjek.course_id','=','subjek.sub_id')
                    ->join('sessions', 'user_subjek.session_id','sessions.SessionID')
                    ->where('user_subjek.user_ic', $lct->ic)
                    ->select(
                        'user_subjek.id AS ids', 
                        'subjek.id AS subject_id',
                        'sessions.SessionID',
                        'subjek.course_name', // Add this to select course name
                        'subjek.course_code', // Add this to select course code
                        'sessions.SessionName'        // Add this to select session name
                    )
                    ->groupBy('subjek.sub_id', 'user_subjek.session_id')
                    ->get();
            }
        }
        
        return view('admin.lecturerReport', compact('faculty', 'lecturer', 'course', 'session'));
    }

    public function getReportLecturerList()
    {

        $lecturer = DB::table('users')
                    ->where('status', 'ACTIVE')
                    ->where('faculty', request()->id)
                    ->whereIn('usrtype', ['LCT','PL'])
                    ->get();

        return response()->json($lecturer);

    }

    public function getReportSubjectList()
    {

        $course = DB::table('user_subjek')
                    ->join('subjek', 'user_subjek.course_id','=','subjek.sub_id')
                    ->join('sessions', 'user_subjek.session_id','sessions.SessionID')
                    ->where('user_subjek.user_ic', request()->ic)
                    ->select('user_subjek.id AS ids', 'subjek.*','sessions.SessionID','sessions.SessionName')
                    ->groupBy('subjek.sub_id', 'user_subjek.session_id')
                    ->get();

        return response()->json($course);

    }

    public function getFolder(Request $request)
    {
        Session::put('CourseID', $request->id);

        Session::put('SessionID', $request->ses);

        Session::put('LectIC', $request->ic);

        $folder = DB::table('lecturer_dir')->where('Addby', $request->ic)->where('CourseID', $request->id)->get();

        return view('admin.getSubfolder', compact('folder'));
    }

    public function getSubFolder(Request $request)
    {

        $subfolder = DB::table('material_dir')->where('LecturerDirID', $request->id)->get();

        $prev0 = $folder = DB::table('lecturer_dir')->where('DrID', $request->id)->first();

        return view('admin.getSubfolder', compact('subfolder','prev0'));

    }

    public function getSubFolder2(Request $request)
    {

        $directory = DB::table('lecturer_dir')
        ->join('material_dir', 'lecturer_dir.DrID', 'material_dir.LecturerDirID')
        ->select('lecturer_dir.DrName as A', 'material_dir.DrName as B', 'material_dir.*', 'lecturer_dir.CourseID')
        ->where('material_dir.DrID', $request->id)->first();

        $subfolder2 = DB::table('materialsub_dir')->where('MaterialDirID', $request->id)->get();

        $dir = "classmaterial/" . $directory->CourseID . "/" . $directory->A . "/" . $directory->B;

        //this is to get file in the specific folder, unlike AllFiles to get everything from all folder
        $classmaterial  = Storage::disk('linode')->files($dir);

        $prev = $directory->LecturerDirID;

        return view('admin.getSubfolder', compact('subfolder2', 'classmaterial','prev'));

    }

    public function getMaterial(Request $request)
    {

        $directory = DB::table('lecturer_dir')
        ->join('material_dir', 'lecturer_dir.DrID', 'material_dir.LecturerDirID')
        ->join('materialsub_dir', 'material_dir.DrID', 'materialsub_dir.MaterialDirID')
        ->select('lecturer_dir.DrName as A', 'material_dir.DrName as B', 'materialsub_dir.DrName as C', 'materialsub_dir.Password', 'materialsub_dir.MaterialDirID', 'materialsub_dir.DrID', 'lecturer_dir.CourseID')
        ->where('materialsub_dir.DrID', $request->id)->first();

        $dir = "classmaterial/" . $directory->CourseID . "/" . $directory->A . "/" . $directory->B . "/" . $directory->C;

        $classmaterial  = Storage::disk('linode')->allFiles($dir);

        $prev2 = $directory->MaterialDirID;

        return view('admin.getSubfolder', compact('classmaterial','prev2'));
    }

    public function listAttendance(Request $request)
    {
        $guess = 1;
        
        $user = Session::get('LectIC');

        $courseid = Session::get('CourseID');

        $sessionid = Session::get('SessionID');

        $students = [];
        $list = [];
        $status = [];

        $details = DB::table('user_subjek')
        ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
        ->join('users', 'user_subjek.user_ic', 'users.ic')
        ->join('sessions', 'user_subjek.session_id', 'sessions.SessionID')
        ->where([
            ['user_subjek.user_ic', $user],
            ['user_subjek.session_id', Session::get('SessionID')],
            ['subjek.id', $courseid]
        ])
        ->select('users.name as lecturer_name', 'subjek.course_name', 'subjek.course_code', 'sessions.SessionName')
        ->first();

        $groups = DB::table('user_subjek')
                  ->join('users', 'user_subjek.user_ic', 'users.ic')
                  ->join('student_subjek', 'user_subjek.id', 'student_subjek.group_id')
                  ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
                  ->select('user_subjek.*','student_subjek.group_name','student_subjek.group_id', 'users.name', 'subjek.course_name', 'subjek.course_code')
                  ->where([
                    ['user_subjek.user_ic', $user],
                     ['user_subjek.session_id', Session::get('SessionID')],
                     ['subjek.id', $courseid]
                  ])->groupBy('student_subjek.group_name')->get();

        foreach($groups as $ky => $grp)
        {

                $students[] = $data = DB::table('user_subjek')
                ->join('student_subjek', 'user_subjek.id', 'student_subjek.group_id')
                ->join('students', 'student_subjek.student_ic', 'students.ic')
                ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
                ->select('user_subjek.*','student_subjek.group_name','student_subjek.group_id','students.*')
                ->where([
                ['user_subjek.user_ic', $user],
                ['user_subjek.session_id', $sessionid],
                ['subjek.id', $courseid]
                ])
                ->whereNotIn('students.status', [4,5,6,7,16])
                ->where('student_subjek.group_name', $grp->group_name)
                ->orderBy('students.name')->get();

                $collection = collect($students[$ky]);

                $list[] = DB::table('tblclassattendance')
                ->join('user_subjek', 'tblclassattendance.groupid', 'user_subjek.id')
                ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
                ->where([
                    ['subjek.id', $courseid],
                    ['user_subjek.session_id', $sessionid],
                    ['user_subjek.user_ic', $user],
                    ['tblclassattendance.groupname', $grp->group_name]
                ])->groupBy('tblclassattendance.classdate')
                ->orderBy('tblclassattendance.classdate', 'ASC')
                ->select('tblclassattendance.*')->get();

                //dd($list);

                foreach($students[$ky] as $key => $std)
                {

                    foreach($list[$ky] as $keys => $ls)
                    {
                        $atten = DB::table('tblclassattendance')
                        ->where([
                            ['tblclassattendance.groupid', $ls->groupid],
                            ['tblclassattendance.groupname', $grp->group_name],
                            ['tblclassattendance.student_ic', $std->ic],
                            ['tblclassattendance.classdate', $ls->classdate]
                        ])->select('tblclassattendance.*');
                        
                        $attendance = $atten->first();

                        if($atten->exists())
                        {

                            if($attendance->excuse == null && $attendance->mc == null)
                            {

                                $status[$ky][$key][$keys] = 'Present';

                            }elseif($attendance->excuse != null){

                                $status[$ky][$key][$keys] = 'THB';

                            }elseif($attendance->mc != null){

                                $status[$ky][$key][$keys] = 'MC';

                            }


                        }else{

                            $status[$ky][$key][$keys] = 'Absent';

                        }
                        

                    }


                }

        }

        //dd($status[$ky][$key]);

        return view('lecturer.class.attendancereport', compact('groups', 'students', 'list', 'status', 'guess', 'details'));

    }

    /*public function getAssessment(Request $request)
    {

        if($request->from != '' && $request->to != '')
        {
            $course = Session::get('CourseID', $request->id);

            $session = Session::get('SessionID', $request->ses);

            $ic = Session::get('LectIC', $request->ic);

            $assessment = DB::table('tblclassquiz')
            ->where([
                      ['classid', $course],
                      ['sessionid', $session],
                      ['addby', $ic]
                      ])->whereBetween('created_at', [$request->from, $request->to])->get();

            $assessment2 = DB::table('tblclasstest')
            ->where([
                    ['classid', $course],
                    ['sessionid', $session],
                    ['addby', $ic]
                    ])->whereBetween('created_at', [$request->from, $request->to])->get();

            $assessment3 = DB::table('tblclassassign')
                ->where([
                        ['classid', $course],
                        ['sessionid', $session],
                        ['addby', $ic]
                        ])->whereBetween('created_at', [$request->from, $request->to])->get();

            $content = "";
            $content .= '
            <div class="table-responsive" style="width:99.7%">
            <table id="table_registerstudent" class="w-100 table table-bordered table-hover display nowrap margin-top-10 w-p100">
                <thead class="thead-themed">
                <th>No</th>
                <th>Title</th>
                <th>Date</th>
                <th></th>
                </thead>
                <tbody>
            ';
            foreach($assessment as $key => $as){
                //$registered = ($student->status == 'ACTIVE') ? 'checked' : '';
                $content .= '
                <tr>
                    <td >
                        <label>'.$key+1 .'</label>
                    </td>
                    <td >
                        <label>'.$as->title.'</label>
                    </td>
                    <td >
                        <label>'.$as->created_at.'</label>
                    </td>
                </tr>
                ';
            }

            foreach($assessment2 as $key => $as){
                //$registered = ($student->status == 'ACTIVE') ? 'checked' : '';
                $content .= '
                <tr>
                    <td >
                        <label>'.$key+1 .'</label>
                    </td>
                    <td >
                        <label>'.$as->title.'</label>
                    </td>
                    <td >
                        <label>'.$as->created_at.'</label>
                    </td>
                </tr>
                ';
            }

            foreach($assessment3 as $key => $as){
                //$registered = ($student->status == 'ACTIVE') ? 'checked' : '';
                $content .= '
                <tr>
                    <td >
                        <label>'.$key+1 .'</label>
                    </td>
                    <td >
                        <label>'.$as->title.'</label>
                    </td>
                    <td >
                        <label>'.$as->created_at.'</label>
                    </td>
                </tr>
                ';
            }
                $content .= '</tbody></table>
                
                <script>
                $(\'#table_registerstudent\').DataTable({
                    dom: \'lBfrtip\', // if you remove this line you will see the show entries dropdown
                    
                    buttons: [
                        \'copy\', \'csv\', \'excel\', \'pdf\', \'print\'
                    ],
                  });
                </script>';

            return $content;

        }

    }*/

    public function assessment()
    {

        return view('admin.report.assessment');

    }

    public function getAssessment(Request $request)
    {

        $data['quiz'] = DB::table('tblclassquiz')
        ->join('users', 'tblclassquiz.addby', 'users.ic')
        ->whereBetween('tblclassquiz.created_at', [$request->from, $request->to])
        ->select('tblclassquiz.*', 'users.name')->get();

        $data['test'] = DB::table('tblclasstest')
        ->join('users', 'tblclasstest.addby', 'users.ic')
        ->whereBetween('tblclasstest.created_at', [$request->from, $request->to])
        ->select('tblclasstest.*', 'users.name')->get();

        $data['assign'] = DB::table('tblclassassign')
        ->join('users', 'tblclassassign.addby', 'users.ic')
        ->whereBetween('tblclassassign.created_at', [$request->from, $request->to])
        ->select('tblclassassign.*', 'users.name')->get();

        $data['other'] = DB::table('tblclassother')
        ->join('users', 'tblclassother.addby', 'users.ic')
        ->whereBetween('tblclassother.created_at', [$request->from, $request->to])
        ->select('tblclassother.*', 'users.name')->get();

        $data['extra'] = DB::table('tblclassextra')
        ->join('users', 'tblclassextra.addby', 'users.ic')
        ->whereBetween('tblclassextra.created_at', [$request->from, $request->to])
        ->select('tblclassextra.*', 'users.name')->get();

        $data['midterm'] = DB::table('tblclassmidterm')
        ->join('users', 'tblclassmidterm.addby', 'users.ic')
        ->whereBetween('tblclassmidterm.created_at', [$request->from, $request->to])
        ->select('tblclassmidterm.*', 'users.name')->get();

        $data['final'] = DB::table('tblclassfinal')
        ->join('users', 'tblclassfinal.addby', 'users.ic')
        ->whereBetween('tblclassfinal.created_at', [$request->from, $request->to])
        ->select('tblclassfinal.*', 'users.name')->get();

        return view('admin.report.getAssessment', compact('data'));

    }


    public function getUserLog(Request $request)
    {

        if($request->from != '' && $request->to != '')
        {

            $log = DB::table('tbluser_log')
            ->where([
                      ['ic', $request->user]
                      ])->whereBetween('date', [$request->from, $request->to])->get();

            $content = "";
            $content .= '
            <div class="table-responsive" style="width:99.7%">
            <table id="table_registerstudent" class="w-100 table table-bordered table-hover display nowrap margin-top-10 w-p100">
                <thead class="thead-themed">
                <th>No</th>
                <th>Remark</th>
                <th>Date</th>
                <th></th>
                </thead>
                <tbody>
            ';
            foreach($log as $key => $lg){
                //$registered = ($student->status == 'ACTIVE') ? 'checked' : '';
                $content .= '
                <tr>
                    <td >
                        <label>'.$key+1 .'</label>
                    </td>
                    <td >
                        <label>'.$lg->remark.'</label>
                    </td>
                    <td >
                        <label>'.$lg->date.'</label>
                    </td>
                </tr>
                ';
            }

                $content .= '</tbody></table>
                
                <script>
                $(\'#table_registerstudent\').DataTable({
                    dom: \'lBfrtip\', // if you remove this line you will see the show entries dropdown
                    
                    buttons: [
                        \'copy\', \'csv\', \'excel\', \'pdf\', \'print\'
                    ],
                  });
                </script>';

            return $content;

        }

    }

    public function assessmentreport()
    {
        $students = [];

        $quiz = [];
        $quizcollection = [];
        $overallquiz = [];
        $quizanswer = [];
        $quizavg = [];
        $quizmax = [];
        $quizmin = [];
        $quizavgoverall = [];

        $test = [];
        $testcollection = [];
        $overalltest = [];
        $testanswer = [];
        $testavg = [];
        $testmax = [];
        $testmin = [];
        $testavgoverall = [];

        $test2 = [];
        $test2collection = [];
        $overalltest2 = [];
        $test2answer = [];
        $test2avg = [];
        $test2max = [];
        $test2min = [];
        $test2avgoverall = [];

        $assign = [];
        $assigncollection = [];
        $overallassign = [];
        $assignanswer = [];
        $assignavg = [];
        $assignmax = [];
        $assignmin = [];
        $assignavgoverall = [];

        $midterm = [];
        $midtermcollection = [];
        $overallmidterm = [];
        $midtermanswer = [];
        $midtermavg = [];
        $midtermmax = [];
        $midtermmin = [];
        $midtermavgoverall = [];

        $final = [];
        $finalcollection = [];
        $overallfinal = [];
        $finalanswer = [];
        $finalavg = [];
        $finalmax = [];
        $finalmin = [];
        $finalavgoverall = [];

        $paperwork = [];
        $paperworkcollection = [];
        $overallpaperwork = [];
        $paperworkanswer = [];
        $paperworkavg = [];
        $paperworkmax = [];
        $paperworkmin = [];
        $paperworkavgoverall = [];

        $practical = [];
        $practicalcollection = [];
        $overallpractical = [];
        $practicalanswer = [];
        $practicalavg = [];
        $practicalmax = [];
        $practicalmin = [];
        $practicalavgoverall = [];

        $other = [];
        $othercollection = [];
        $overallother = [];
        $otheranswer = [];
        $otheravg = [];
        $othermax = [];
        $othermin = [];
        $otheravgoverall = [];

        $extra = [];
        $extracollection = [];
        $overallextra = [];
        $extraanswer = [];
        $extraavg = [];
        $extramax = [];
        $extramin = [];
        $extraavgoverall = [];

        $overallall = [];
        $avgoverall = [];
        $valGrade = [];
        $user = User::where('ic', Session::get('LectIC'))->first();

        $id = Session::get('CourseID');

        $data['lectInfo'] = DB::table('user_subjek')
                            ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
                            ->join('sessions', 'user_subjek.session_id', 'sessions.SessionID')
                            ->where([
                                ['user_subjek.user_ic', $user->ic],
                                ['user_subjek.session_id', Session::get('SessionID')],
                                ['subjek.id', $id]
                             ])
                            ->select('subjek.*', 'sessions.SessionName AS session')
                            ->first();

        // Grade scale selection:
        // - Default: use all rows in `tblsubject_grade`
        // - Special case: for course `subjek.sub_id = 14` AND `subjek.course_level_id = 16`,
        //   use only `tblsubject_grade.id` 15 and 16
        $gradeScaleQuery = DB::table('tblsubject_grade');
        if (
            $data['lectInfo'] !== null
            && (int) $data['lectInfo']->course_level_id === 16
        ) {
            $gradeScaleQuery->whereIn('id', [14, 15]);
        }
        $gradeScale = $gradeScaleQuery->get();

        $groups = DB::table('user_subjek')
                  ->join('student_subjek', 'user_subjek.id', 'student_subjek.group_id')
                  ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
                  ->select('user_subjek.*','student_subjek.group_name','student_subjek.group_id')
                  ->where([
                     ['user_subjek.user_ic', $user->ic],
                     ['user_subjek.session_id', Session::get('SessionID')],
                     ['subjek.id',$id]
                  ])->groupBy('student_subjek.group_name')->get();

        foreach($groups as $ky => $grp)
        {


                $students[] = DB::table('user_subjek')
                ->join('student_subjek', 'user_subjek.id', 'student_subjek.group_id')
                ->join('students', 'student_subjek.student_ic', 'students.ic')
                ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
                ->select('user_subjek.*','student_subjek.group_name','student_subjek.group_id','students.*')
                ->where([
                ['user_subjek.user_ic', $user->ic],
                ['user_subjek.session_id', Session::get('SessionID')],
                ['subjek.id',$id]
                ])->where('student_subjek.group_name', $grp->group_name)
                ->orderBy('students.name')->get();

                $collection = collect($students[$ky]);

                //QUIZ

                $quizs = DB::table('tblclassquiz')
                        ->join('tblclassquiz_group', 'tblclassquiz.id', 'tblclassquiz_group.quizid')
                        ->where([
                            ['tblclassquiz.classid',$id],
                            ['tblclassquiz.sessionid', Session::get('SessionID')],
                            ['tblclassquiz_group.groupname', $grp->group_name],
                            ['tblclassquiz.status', '!=', 3]
                        ]);

                $quiz[] = $quizs->get();

                $quizid = $quizs->pluck('tblclassquiz.id');

                $totalquiz = $quizs->sum('tblclassquiz.total_mark');

                foreach($quiz[$ky] as $key => $qz)
                {

                    $quizarray = DB::table('tblclassstudentquiz')
                                            ->join('tblclassquiz', 'tblclassstudentquiz.quizid', 'tblclassquiz.id')
                                            ->where('quizid', $qz->quizid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $quizavg[$ky][$key] = number_format((float)$quizarray->sum('final_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $quizmax[$ky][$key] = $quizarray->max('final_mark');
                    
                    $quizmin[$ky][$key] = $quizarray->min('final_mark');

                }


                //TEST

                $tests = DB::table('tblclasstest')
                        ->join('tblclasstest_group', 'tblclasstest.id', 'tblclasstest_group.testid')
                        ->where([
                            ['tblclasstest.classid',$id],
                            ['tblclasstest.sessionid', Session::get('SessionID')],
                            ['tblclasstest_group.groupname', $grp->group_name],
                            ['tblclasstest.status', '!=', 3]
                        ]);

                $test[] = $tests->get();

                $testid = $tests->pluck('tblclasstest.id');

                $totaltest = $tests->sum('tblclasstest.total_mark');

                foreach($test[$ky] as $key => $qz)
                {

                    $testarray = DB::table('tblclassstudenttest')
                                            ->join('tblclasstest', 'tblclassstudenttest.testid', 'tblclasstest.id')
                                            ->where('testid', $qz->testid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $testavg[$ky][$key] = number_format((float)$testarray->sum('final_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $testmax[$ky][$key] = $testarray->max('final_mark');
                    
                    $testmin[$ky][$key] = $testarray->min('final_mark');

                }

                //TEST2

                $tests2 = DB::table('tblclasstest2')
                        ->join('tblclasstest2_group', 'tblclasstest2.id', 'tblclasstest2_group.testid')
                        ->where([
                            ['tblclasstest2.classid',$id],
                            ['tblclasstest2.sessionid', Session::get('SessionID')],
                            ['tblclasstest2_group.groupname', $grp->group_name],
                            ['tblclasstest2.status', '!=', 3]
                        ]);

                $test2[] = $tests2->get();

                $test2id = $tests2->pluck('tblclasstest2.id');

                $totaltest2 = $tests2->sum('tblclasstest2.total_mark');

                foreach($test2[$ky] as $key => $qz)
                {

                    $test2array = DB::table('tblclassstudenttest')
                                            ->join('tblclasstest2', 'tblclassstudenttest.testid', 'tblclasstest2.id')
                                            ->where('testid', $qz->testid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $test2avg[$ky][$key] = number_format((float)$test2array->sum('final_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $test2max[$ky][$key] = $test2array->max('final_mark');
                    
                    $test2min[$ky][$key] = $test2array->min('final_mark');

                }

                //ASSIGNMENT

                $assigns = DB::table('tblclassassign')
                        ->join('tblclassassign_group', 'tblclassassign.id', 'tblclassassign_group.assignid')
                        ->where([
                            ['tblclassassign.classid',$id],
                            ['tblclassassign.sessionid', Session::get('SessionID')],
                            ['tblclassassign_group.groupname', $grp->group_name],
                            ['tblclassassign.status', '!=', 3]
                        ]);

                $assign[] = $assigns->get();

                $assignid = $assigns->pluck('tblclassassign.id');

                $totalassign = $assigns->sum('tblclassassign.total_mark');

                foreach($assign[$ky] as $key => $qz)
                {

                    $assignarray = DB::table('tblclassstudentassign')
                                            ->join('tblclassassign', 'tblclassstudentassign.assignid', 'tblclassassign.id')
                                            ->where('assignid', $qz->assignid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $assignavg[$ky][$key] = number_format((float)$assignarray->sum('final_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $assignmax[$ky][$key] = $assignarray->max('final_mark');
                    
                    $assignmin[$ky][$key] = $assignarray->min('final_mark');

                }

                //EXTRA

                $extras = DB::table('tblclassextra')
                        ->join('tblclassextra_group', 'tblclassextra.id', 'tblclassextra_group.extraid')
                        ->where([
                            ['tblclassextra.classid',$id],
                            ['tblclassextra.sessionid', Session::get('SessionID')],
                            ['tblclassextra_group.groupname', $grp->group_name],
                            ['tblclassextra.status', '!=', 3]
                        ]);

                $extra[] = $extras->get();

                $extraid = $extras->pluck('tblclassextra.id');

                $totalextra = $extras->sum('tblclassextra.total_mark');

                foreach($extra[$ky] as $key => $qz)
                {

                    $extraarray = DB::table('tblclassstudentextra')
                                            ->join('tblclassextra', 'tblclassstudentextra.extraid', 'tblclassextra.id')
                                            ->where('extraid', $qz->extraid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $extraavg[$ky][$key] = number_format((float)$extraarray->sum('tblclassstudentextra.total_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $extramax[$ky][$key] = $extraarray->max('tblclassstudentextra.total_mark');
                    
                    $extramin[$ky][$key] = $extraarray->min('tblclassstudentextra.total_mark');

                }

                //PRACTICAL

                $practicals = DB::table('tblclasspractical')
                        ->join('tblclasspractical_group', 'tblclasspractical.id', 'tblclasspractical_group.practicalid')
                        ->where([
                            ['tblclasspractical.classid',$id],
                            ['tblclasspractical.sessionid', Session::get('SessionID')],
                            ['tblclasspractical_group.groupname', $grp->group_name],
                            ['tblclasspractical.status', '!=', 3],
                        ]);

                $practical[] = $practicals->get();

                $practicalid = $practicals->pluck('tblclasspractical.id');

                $totalpractical = $practicals->sum('tblclasspractical.total_mark');

                foreach($practical[$ky] as $key => $qz)
                {

                    $practicalarray = DB::table('tblclassstudentpractical')
                                            ->join('tblclasspractical', 'tblclassstudentpractical.practicalid', 'tblclasspractical.id')
                                            ->where('practicalid', $qz->practicalid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $practicalavg[$ky][$key] = number_format((float)$practicalarray->sum('tblclassstudentpractical.total_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $practicalmax[$ky][$key] = $practicalarray->max('tblclassstudentpractical.total_mark');

                    $practicalmin[$ky][$key] = $practicalarray->min('tblclassstudentpractical.total_mark');

                }

                //OTHER

                $others = DB::table('tblclassother')
                        ->join('tblclassother_group', 'tblclassother.id', 'tblclassother_group.otherid')
                        ->where([
                            ['tblclassother.classid',$id],
                            ['tblclassother.sessionid', Session::get('SessionID')],
                            ['tblclassother_group.groupname', $grp->group_name],
                            ['tblclassother.status', '!=', 3]
                        ]);

                $other[] = $others->get();

                $otherid = $others->pluck('tblclassother.id');

                $totalother = $others->sum('tblclassother.total_mark');

                foreach($other[$ky] as $key => $qz)
                {

                    $otherarray = DB::table('tblclassstudentother')
                                            ->join('tblclassother', 'tblclassstudentother.otherid', 'tblclassother.id')
                                            ->where('otherid', $qz->otherid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $otheravg[$ky][$key] = number_format((float)$otherarray->sum('tblclassstudentother.total_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $othermax[$ky][$key] = $otherarray->max('tblclassstudentother.total_mark');
                    
                    $othermin[$ky][$key] = $otherarray->min('tblclassstudentother.total_mark');

                }

                //MIDTERM

                $midterms = DB::table('tblclassmidterm')
                        ->join('tblclassmidterm_group', 'tblclassmidterm.id', 'tblclassmidterm_group.midtermid')
                        ->where([
                            ['tblclassmidterm.classid',$id],
                            ['tblclassmidterm.sessionid', Session::get('SessionID')],
                            ['tblclassmidterm_group.groupname', $grp->group_name],
                            ['tblclassmidterm.status', '!=', 3]
                        ]);

                $midterm[] = $midterms->get();

                $midtermid = $midterms->pluck('tblclassmidterm.id');

                $totalmidterm = $midterms->sum('tblclassmidterm.total_mark');

                foreach($midterm[$ky] as $key => $qz)
                {

                    $midtermarray = DB::table('tblclassstudentmidterm')
                                            ->join('tblclassmidterm', 'tblclassstudentmidterm.midtermid', 'tblclassmidterm.id')
                                            ->where('midtermid', $qz->midtermid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $midtermavg[$ky][$key] = number_format((float)$midtermarray->sum('final_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $midtermmax[$ky][$key] = $midtermarray->max('final_mark');
                    
                    $midtermmin[$ky][$key] = $midtermarray->min('final_mark');

                }

                //FINAL

                $finals = DB::table('tblclassfinal')
                        ->join('tblclassfinal_group', 'tblclassfinal.id', 'tblclassfinal_group.finalid')
                        ->where([
                            ['tblclassfinal.classid',$id],
                            ['tblclassfinal.sessionid', Session::get('SessionID')],
                            ['tblclassfinal_group.groupname', $grp->group_name],
                            ['tblclassfinal.status', '!=', 3]
                        ]);

                $final[] = $finals->get();

                $finalid = $finals->pluck('tblclassfinal.id');

                $totalfinal = $finals->sum('tblclassfinal.total_mark');

                foreach($final[$ky] as $key => $qz)
                {

                    $finalarray = DB::table('tblclassstudentfinal')
                                            ->join('tblclassfinal', 'tblclassstudentfinal.finalid', 'tblclassfinal.id')
                                            ->where('finalid', $qz->finalid)
                                            ->whereIn('userid', $collection->pluck('ic'));

                    $finalavg[$ky][$key] = number_format((float)$finalarray->sum('final_mark') / count($collection->pluck('ic')), 2, '.', '');

                    $finalmax[$ky][$key] = $finalarray->max('final_mark');
                    
                    $finalmin[$ky][$key] = $finalarray->min('final_mark');

                }

                //////////////////////////////////////////////////////////////////////////////////////////
            
                foreach($students[$ky] as $keys => $std)
                {
    
                    // QUIZ

                    foreach($quiz[$ky] as $key =>$qz)
                    {
                    
                    $quizanswer[$ky][$keys][$key] = DB::table('tblclassstudentquiz')->where('userid', $std->ic)->where('quizid', $qz->quizid)->first();

                    }

                    $sumquiz[$ky][$keys] = DB::table('tblclassstudentquiz')->where('userid', $std->ic)->whereIn('quizid', $quizid)->sum('final_mark');

                    $percentquiz = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'quiz']
                                ])->first();

                    if($quizs = DB::table('tblclassquiz')
                    ->join('tblclassquiz_group', 'tblclassquiz.id', 'tblclassquiz_group.quizid')
                    ->where([
                        ['tblclassquiz.classid',$id],
                        ['tblclassquiz.sessionid', Session::get('SessionID')],
                        ['tblclassquiz_group.groupname', $grp->group_name],
                        ['tblclassquiz.status', '!=', 3]
                    ])->exists()){
                        if($percentquiz != null)
                        {
                            if(DB::table('tblclassquiz')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totalquiz);
                                $overallquiz[$ky][$keys] = number_format((float)$sumquiz[$ky][$keys] / $totalquiz * $percentquiz->mark_percentage, 2, '.', '');

                                $quizcollection = collect($overallquiz[$ky]);
                            }else{
                                $overallquiz[$ky][$keys] = 0;

                                $quizcollection = collect($overallquiz[$ky]);
                            }
            
                        }else{
                            $overallquiz[$ky][$keys] = 0;

                            $quizcollection = collect($overallquiz[$ky]);
                        }
                    }else{
                        $overallquiz[$ky][$keys] = 0;

                        $quizcollection = collect($overallquiz[$ky]);
                    }


                    // TEST
                    
                    foreach($test[$ky] as $key =>$qz)
                    {
                    
                    $testanswer[$ky][$keys][$key] = DB::table('tblclassstudenttest')->where('userid', $std->ic)->where('testid', $qz->testid)->first();

                    }

                    $sumtest[$ky][$keys] = DB::table('tblclassstudenttest')->where('userid', $std->ic)->whereIn('testid', $testid)->sum('final_mark');

                    $percenttest = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'test']
                                ])->first();

                    if($tests = DB::table('tblclasstest')
                    ->join('tblclasstest_group', 'tblclasstest.id', 'tblclasstest_group.testid')
                    ->where([
                        ['tblclasstest.classid',$id],
                        ['tblclasstest.sessionid', Session::get('SessionID')],
                        ['tblclasstest_group.groupname', $grp->group_name],
                        ['tblclasstest.status', '!=', 3]
                    ])->exists()){
                        if($percenttest != null)
                        {
                            if(DB::table('tblclasstest')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totaltest);
                                $overalltest[$ky][$keys] = number_format((float)$sumtest[$ky][$keys] / $totaltest * $percenttest->mark_percentage, 2, '.', '');

                                $testcollection = collect($overalltest[$ky]);
                            }else{
                                $overalltest[$ky][$keys] = 0;

                                $testcollection = collect($overalltest[$ky]);
                            }
            
                        }else{
                            $overalltest[$ky][$keys] = 0;

                            $testcollection = collect($overalltest[$ky]);
                        }
                    }else{
                        $overalltest[$ky][$keys] = 0;

                        $testcollection = collect($overalltest[$ky]);
                    }

                    // TEST2
                    
                    foreach($test2[$ky] as $key =>$qz)
                    {
                    
                    $test2answer[$ky][$keys][$key] = DB::table('tblclassstudenttest')->where('userid', $std->ic)->where('testid', $qz->testid)->first();

                    }

                    $sumtest2[$ky][$keys] = DB::table('tblclassstudenttest')->where('userid', $std->ic)->whereIn('testid', $test2id)->sum('final_mark');

                    $percenttest2 = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'test2']
                                ])->first();

                    if($tests2 = DB::table('tblclasstest2')
                    ->join('tblclasstest2_group', 'tblclasstest2.id', 'tblclasstest2_group.testid')
                    ->where([
                        ['tblclasstest2.classid',$id],
                        ['tblclasstest2.sessionid', Session::get('SessionID')],
                        ['tblclasstest2_group.groupname', $grp->group_name],
                        ['tblclasstest2.status', '!=', 3]
                    ])->exists()){
                        if($percenttest2 != null)
                        {
                            if(DB::table('tblclasstest2')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totaltest2);
                                $overalltest2[$ky][$keys] = number_format((float)$sumtest2[$ky][$keys] / $totaltest2 * $percenttest2->mark_percentage, 2, '.', '');

                                $test2collection = collect($overalltest2[$ky]);
                            }else{
                                $overalltest2[$ky][$keys] = 0;

                                $test2collection = collect($overalltest2[$ky]);
                            }
            
                        }else{
                            $overalltest2[$ky][$keys] = 0;

                            $test2collection = collect($overalltest2[$ky]);
                        }
                    }else{
                        $overalltest2[$ky][$keys] = 0;

                        $test2collection = collect($overalltest2[$ky]);
                    }


                    // ASSIGNMENT
                    
                    foreach($assign[$ky] as $key =>$qz)
                    {
                    
                    $assignanswer[$ky][$keys][$key] = DB::table('tblclassstudentassign')->where('userid', $std->ic)->where('assignid', $qz->assignid)->first();

                    }

                    $sumassign[$ky][$keys] = DB::table('tblclassstudentassign')->where('userid', $std->ic)->whereIn('assignid', $assignid)->sum('final_mark');

                    $percentassign = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'assignment']
                                ])->first();

                    if($assigns = DB::table('tblclassassign')
                    ->join('tblclassassign_group', 'tblclassassign.id', 'tblclassassign_group.assignid')
                    ->where([
                        ['tblclassassign.classid',$id],
                        ['tblclassassign.sessionid', Session::get('SessionID')],
                        ['tblclassassign_group.groupname', $grp->group_name],
                        ['tblclassassign.status', '!=', 3]
                    ])->exists()){
                        if($percentassign != null)
                        {
                            if(DB::table('tblclassassign')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totalassign);
                                $overallassign[$ky][$keys] = number_format((float)$sumassign[$ky][$keys] / $totalassign * $percentassign->mark_percentage, 2, '.', '');

                                $assigncollection = collect($overallassign[$ky]);
                            }else{
                               $overallassign[$ky][$keys] = 0;

                               $assigncollection = collect($overallassign[$ky]);
                            }
            
                        }else{
                            $overallassign[$ky][$keys] = 0;

                            $assigncollection = collect($overallassign[$ky]);
                        }
                    }else{
                        $overallassign[$ky][$keys] = 0;

                        $assigncollection = collect($overallassign[$ky]);
                    }

                    // EXTRA
                    
                    foreach($extra[$ky] as $key =>$qz)
                    {
                    
                    $extraanswer[$ky][$keys][$key] = DB::table('tblclassstudentextra')->where('userid', $std->ic)->where('extraid', $qz->extraid)->first();

                    }

                    $sumextra[$ky][$keys] = DB::table('tblclassstudentextra')->where('userid', $std->ic)->whereIn('extraid', $extraid)->sum('total_mark');

                    $percentextra = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'extra']
                                ])->first();

                    if($extras = DB::table('tblclassextra')
                    ->join('tblclassextra_group', 'tblclassextra.id', 'tblclassextra_group.extraid')
                    ->where([
                        ['tblclassextra.classid',$id],
                        ['tblclassextra.sessionid', Session::get('SessionID')],
                        ['tblclassextra_group.groupname', $grp->group_name],
                        ['tblclassextra.status', '!=', 3]
                    ])->exists()){
                        if($percentextra != null)
                        {
                            if(DB::table('tblclassextra')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totalextra);
                                $overallextra[$ky][$keys] = number_format((float)$sumextra[$ky][$keys] / $totalextra * $percentextra->mark_percentage, 2, '.', '');

                                $extracollection = collect($overallextra[$ky]);
                            }else{
                                $overallextra[$ky][$keys] = 0;

                                $extracollection = collect($overallextra[$ky]);
                            }
            
                        }else{
                            $overallextra[$ky][$keys] = 0;

                            $extracollection = collect($overallextra[$ky]);
                        }
                    }else{
                        $overallextra[$ky][$keys] = 0;

                        $extracollection = collect($overallextra[$ky]);
                    }

                    // PRACTICAL

                    foreach($practical[$ky] as $key =>$qz)
                    {

                    $practicalanswer[$ky][$keys][$key] = DB::table('tblclassstudentpractical')->where('userid', $std->ic)->where('practicalid', $qz->practicalid)->first();

                    }

                    $sumpractical[$ky][$keys] = DB::table('tblclassstudentpractical')->where('userid', $std->ic)->whereIn('practicalid', $practicalid)->sum('total_mark');

                    $percentpractical = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'practical']
                                ])
                                ->orderBy('tblclassmarks.id', 'desc')
                                ->first();

                    if($practicals = DB::table('tblclasspractical')
                    ->join('tblclasspractical_group', 'tblclasspractical.id', 'tblclasspractical_group.practicalid')
                    ->where([
                        ['tblclasspractical.classid',$id],
                        ['tblclasspractical.sessionid', Session::get('SessionID')],
                        ['tblclasspractical_group.groupname', $grp->group_name],
                        ['tblclasspractical.status', '!=', 3]
                    ])->exists()){
                        if($percentpractical != null)
                        {
                            if(DB::table('tblclasspractical')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totalpractical);
                                if ($totalpractical > 0) {
                                    $overallpractical[$ky][$keys] = round(number_format((float)$sumpractical[$ky][$keys] / $totalpractical * $percentpractical->mark_percentage, 2, '.', ''), 1);
                                } else {
                                    $overallpractical[$ky][$keys] = 0;
                                }

                                $practicalcollection = collect($overallpractical[$ky]);
                            }else{
                                $overallpractical[$ky][$keys] = 0;

                                $practicalcollection = collect($overallpractical[$ky]);
                            }

                        }else{
                            $overallpractical[$ky][$keys] = 0;

                            $practicalcollection = collect($overallpractical[$ky]);
                        }
                    }else{
                        $overallpractical[$ky][$keys] = 0;

                        $practicalcollection = collect($overallpractical[$ky]);
                    }

                    // OTHER
                    
                    foreach($other[$ky] as $key =>$qz)
                    {
                    
                    $otheranswer[$ky][$keys][$key] = DB::table('tblclassstudentother')->where('userid', $std->ic)->where('otherid', $qz->otherid)->first();

                    }

                    $sumother[$ky][$keys] = DB::table('tblclassstudentother')->where('userid', $std->ic)->whereIn('otherid', $otherid)->sum('total_mark');

                    $percentother = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'lain-lain']
                                ])->first();

                    if($others = DB::table('tblclassother')
                    ->join('tblclassother_group', 'tblclassother.id', 'tblclassother_group.otherid')
                    ->where([
                        ['tblclassother.classid',$id],
                        ['tblclassother.sessionid', Session::get('SessionID')],
                        ['tblclassother_group.groupname', $grp->group_name],
                        ['tblclassother.status', '!=', 3]
                    ])->exists()){
                        if($percentother != null)
                        {
                            if(DB::table('tblclassother')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totalother);
                                $overallother[$ky][$keys] = number_format((float)$sumother[$ky][$keys], 2, '.', '');

                                $othercollection = collect($overallother[$ky]);
                            }else{
                                $overallother[$ky][$keys] = 0;

                                $othercollection = collect($overallother[$ky]);
                            }
            
                        }else{
                            $overallother[$ky][$keys] = 0;

                            $othercollection = collect($overallother[$ky]);
                        }
                    }else{
                        $overallother[$ky][$keys] = 0;

                        $othercollection = collect($overallother[$ky]);
                    }

                    // MIDTERM
                    
                    foreach($midterm[$ky] as $key =>$qz)
                    {
                    
                    $midtermanswer[$ky][$keys][$key] = DB::table('tblclassstudentmidterm')->where('userid', $std->ic)->where('midtermid', $qz->midtermid)->first();

                    }

                    $summidterm[$ky][$keys] = DB::table('tblclassstudentmidterm')->where('userid', $std->ic)->whereIn('midtermid', $midtermid)->sum('final_mark');

                    $percentmidterm = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'midterm']
                                ])->first();

                    if($midterms = DB::table('tblclassmidterm')
                    ->join('tblclassmidterm_group', 'tblclassmidterm.id', 'tblclassmidterm_group.midtermid')
                    ->where([
                        ['tblclassmidterm.classid',$id],
                        ['tblclassmidterm.sessionid', Session::get('SessionID')],
                        ['tblclassmidterm_group.groupname', $grp->group_name],
                        ['tblclassmidterm.status', '!=', 3]
                    ])->exists()){
                        if($percentmidterm != null)
                        {
                            if(DB::table('tblclassmidterm')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totalmidterm);
                                $overallmidterm[$ky][$keys] = number_format((float)$summidterm[$ky][$keys] / $totalmidterm * $percentmidterm->mark_percentage, 2, '.', '');

                                $midtermcollection = collect($overallmidterm[$ky]);
                            }else{
                                $overallmidterm[$ky][$keys] = 0;

                                $midtermcollection = collect($overallmidterm[$ky]);
                            }
            
                        }else{
                            $overallmidterm[$ky][$keys] = 0;

                            $midtermcollection = collect($overallmidterm[$ky]);
                        }
                    }else{
                        $overallmidterm[$ky][$keys] = 0;

                        $midtermcollection = collect($overallmidterm[$ky]);
                    }

                    // FINAL
                    
                    foreach($final[$ky] as $key =>$qz)
                    {
                    
                    $finalanswer[$ky][$keys][$key] = DB::table('tblclassstudentfinal')->where('userid', $std->ic)->where('finalid', $qz->finalid)->first();

                    }

                    $sumfinal[$ky][$keys] = DB::table('tblclassstudentfinal')->where('userid', $std->ic)->whereIn('finalid', $finalid)->sum('final_mark');

                    $percentfinal = DB::table('tblclassmarks')
                                ->join('subjek', 'tblclassmarks.course_id', 'subjek.sub_id')->where([
                                ['subjek.id',$id],
                                ['assessment', 'final']
                                ])->first();

                    if($finals = DB::table('tblclassfinal')
                    ->join('tblclassfinal_group', 'tblclassfinal.id', 'tblclassfinal_group.finalid')
                    ->where([
                        ['tblclassfinal.classid',$id],
                        ['tblclassfinal.sessionid', Session::get('SessionID')],
                        ['tblclassfinal_group.groupname', $grp->group_name],
                        ['tblclassfinal.status', '!=', 3]
                    ])->exists()){
                        if($percentfinal != null)
                        {
                            if(DB::table('tblclassfinal')
                            ->where([
                                ['classid',$id],
                                ['sessionid', Session::get('SessionID')]
                            ])->exists()){
                                //dd($totalfinal);
                                $overallfinal[$ky][$keys] = number_format((float)$sumfinal[$ky][$keys] / $totalfinal * $percentfinal->mark_percentage, 2, '.', '');

                                $finalcollection = collect($overallfinal[$ky]);
                            }else{
                                $overallfinal[$ky][$keys] = 0;

                                $finalcollection = collect($overallfinal[$ky]);
                            }
            
                        }else{
                            $overallfinal[$ky][$keys] = 0;

                            $finalcollection = collect($overallfinal[$ky]);
                        }
                    }else{
                        $overallfinal[$ky][$keys] = 0;

                        $finalcollection = collect($overallfinal[$ky]);
                    }

                    $overallalls[$ky][$keys] = $overallquiz[$ky][$keys] + $overalltest[$ky][$keys] + $overalltest2[$ky][$keys] + $overallassign[$ky][$keys] + $overallextra[$ky][$keys] + $overallother[$ky][$keys] + $overallmidterm[$ky][$keys] + $overallfinal[$ky][$keys];

                    $overallall2[$ky][$keys] = round($overallalls[$ky][$keys], 1);

                    $overallall[$ky][$keys] = round($overallall2[$ky][$keys]);

                    $collectionall = collect($overallall[$ky]);

                    

                    //check grade
                    // $grade = DB::table('tblsubject_grade')->get();

                    foreach($gradeScale as $grd) {

                        if ($overallall[$ky][$keys] >= $grd->mark_start && $overallall[$ky][$keys] <= $grd->mark_end) {
                            $valGrade[$ky][$keys] = $grd->code;

                            $pointerGrade[$ky][$keys] = $grd->grade_value;

                            break;
                        } else {

                            $valGrade[$ky][$keys] = null;

                            $pointerGrade[$ky][$keys] = 0;
                        }
                    }

                    DB::table('student_subjek')
                    ->where([
                        ['student_ic', $std->ic],
                        ['sessionid', $std->session_id],
                        ['courseid', $std->course_id]
                        ])->update([
                            'grade' => $valGrade[$ky][$keys]
                        ]);
            
                }

            $quizavgoverall = number_format((float)$quizcollection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $testavgoverall = number_format((float)$testcollection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $test2avgoverall = number_format((float)$test2collection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $assignavgoverall = number_format((float)$assigncollection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $extraavgoverall = number_format((float)$extracollection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $otheravgoverall = number_format((float)$othercollection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $midtermavgoverall = number_format((float)$midtermcollection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $finalavgoverall = number_format((float)$finalcollection->sum() / count($collection->pluck('ic')), 2, '.', '');

            $avgoverall = number_format((float)$collectionall->sum() / count($collection->pluck('ic')), 2, '.', '');
        }

        

        //dd($valGrade);


        return view('lecturer.courseassessment.studentreport', compact('groups', 'students', 'id',
                                                                       'quiz', 'quizanswer', 'overallquiz', 'quizavg', 'quizmax', 'quizmin', 'quizcollection', 'quizavgoverall',
                                                                       'test', 'testanswer', 'overalltest', 'testavg', 'testmax', 'testmin', 'testcollection','testavgoverall',
                                                                       'test2', 'test2answer', 'overalltest2', 'test2avg', 'test2max', 'test2min', 'test2collection','test2avgoverall',
                                                                       'practical', 'practicalanswer', 'overallpractical', 'practicalavg', 'practicalmax', 'practicalmin', 'practicalcollection','practicalavgoverall',
                                                                       'assign', 'assignanswer', 'overallassign', 'assignavg', 'assignmax', 'assignmin', 'assigncollection','assignavgoverall',
                                                                       'extra', 'extraanswer', 'overallextra', 'extraavg', 'extramax', 'extramin', 'extracollection','extraavgoverall',
                                                                       'other', 'otheranswer', 'overallother', 'otheravg', 'othermax', 'othermin', 'othercollection','otheravgoverall',
                                                                       'midterm', 'midtermanswer', 'overallmidterm', 'midtermavg', 'midtermmax', 'midtermmin', 'midtermcollection','midtermavgoverall',
                                                                       'final', 'finalanswer', 'overallfinal', 'finalavg', 'finalmax', 'finalmin', 'finalcollection','finalavgoverall',
                                                                       'overallall', 'overallall2', 'avgoverall', 'valGrade', 'data'
                                                                    ));

    }

    public function userTraining()
    {

        return view('admin.staff.training');

    }

    public function getUserList(Request $request)
    {
        $students = DB::table('users')->where('name', 'LIKE', "%".$request->search."%")
                                         ->orwhere('ic', 'LIKE', "%".$request->search."%")
                                         ->orwhere('no_staf', 'LIKE', "%".$request->search."%")->get();

        $content = "";

        $content .= "<option value='0' selected disabled>-</option>";
        foreach($students as $std){

            $content .= "<option data-style=\"btn-inverse\"
            data-content=\"<div class='row'>
                <div class='col-md-2'>
                <div class='d-flex justify-content-center'>
                    <img src='' 
                        height='auto' width='70%' class='bg-light ms-0 me-2 rounded-circle'>
                        </div>
                </div>
                <div class='col-md-10 align-self-center lh-lg'>
                    <span><strong>". $std->name ."</strong></span><br>
                    <span>". $std->email ." | <strong class='text-fade'>". $std->ic ."</strong></span><br>
                    <span class='text-fade'></span>
                </div>
            </div>\" value='". $std->ic ."' ></option>";

        }
        
        return $content;

    }

    public function getUserInfo(Request $request)
    {

        $data['user'] = DB::table('users')->where('ic', $request->user)->first();

        $data['training'] = DB::table('tbluser_training')
                           ->where('user_ic', $request->user)
                           ->get();

        return view('admin.staff.trainingGetUser', compact('data'));

    }

    public function printUserTraining($id)
    {
        $training = \App\Models\UserTraining::with('survey')->findOrFail($id);
        $user = DB::table('users')->where('ic', $training->user_ic)->first();

        abort_if(!$user, 404);

        return view('staff.training.print', [
            'user' => $user,
            'training' => $training,
            'survey' => $training->survey,
            'surveySections' => \App\Models\TrainingSurvey::sections(),
        ]);
    }

    public function getTrainingData()
    {

        $data = DB::table('tbluser_training')->find(request()->id);

        return response()->json($data);

    }

    public function updateTrainingData(Request $request)
    {

        DB::table('tbluser_training')->where('id', $request->id)
        ->update([
            'training_name' => $request->name2,
            'organizer' => $request->organizer2,
            'training_type' => $request->type2,
            'start_date' => $request->start_date2,
            'end_date' => $request->end_date2,
            'start_time' => $request->start_time2,
            'end_time' => $request->end_time2,
            'year' => $request->year2,
            'cpd_point' => $request->cpd2,
        ]);

        return back();

    }

    public function storeUserTraining(Request $request)
    {

        $userData = $request->userData;

        $validator = Validator::make($request->all(), [
            'userData' => 'required'
        ]);

        if ($validator->fails()) {
            return ["message"=>"Field Error", "error" => $validator->messages()->get('*')];
        }

        try{ 
            DB::beginTransaction();
            DB::connection()->enableQueryLog();

            try{
                $user = json_decode($userData);

                DB::table('tbluser_training')->insert([
                    'user_ic' => $user->ic,
                    'training_name' => $user->name,
                    'organizer' => $user->organizer,
                    'training_type' => $user->type,
                    'start_date' => $user->start_date,
                    'end_date' => $user->end_date,
                    'start_time' => $user->start_time,
                    'end_time' => $user->end_time,
                    'year' => $user->year,
                    'cpd_point' => $user->cpd,
                ]);

                $training = DB::table('tbluser_training')
                           ->where('user_ic', $user->ic)
                           ->get();

                $content = "";
                $content .= '<thead>
                                <tr>
                                    <th style="width: 1%">
                                        No.
                                    </th>
                                    <th>
                                        Course Name
                                    </th>
                                    <th>
                                        Organizer
                                    </th>
                                    <th>
                                        Training Mode
                                    </th>
                                    <th>
                                        Start Date
                                    </th>
                                    <th>
                                        End Date
                                    </th>
                                    <th>
                                        Start Time
                                    </th>
                                    <th>
                                        End Time
                                    </th>
                                    <th>
                                        Year
                                    </th>
                                    <th>
                                        CPD Point
                                    </th>
                                    <th>
                    
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="table">';
                            
                foreach($training as $key => $tr){
                    //$registered = ($std->status == 'ACTIVE') ? 'checked' : '';
                    $content .= '
                    <tr>
                        <td>
                        '. $key+1 .'
                        </td>
                        <td>
                        '. $tr->training_name .'
                        </td>
                        <td>
                        '. $tr->organizer .'
                        </td>
                        <td>
                        '. $tr->training_type .'
                        </td>
                        <td>
                        '. $tr->start_date .'
                        </td>
                        <td>
                        '. $tr->start_date .'
                        </td>
                        <td>
                        '. $tr->start_time .'
                        </td>
                        <td>
                        '. $tr->start_time .'
                        </td>
                        <td>
                        '. $tr->year .'
                        </td>
                        <td>
                        '. $tr->cpd_point .'
                        </td>
                        <th>
                        <a class="btn btn-info btn-sm btn-sm mr-2" href="#" onclick="updateTraining('. $tr->id .')">
                            <i class="ti-pencil-alt"></i>
                            Edit
                        </a>
                        <a class="btn btn-danger btn-sm" href="#" onclick="deletedtl('. $tr->id .','. $user->ic .')">
                            <i class="ti-trash">
                            </i>
                            Delete
                        </a>
                </td>
                    </tr>
                    ';
                    }
                $content .= '</tbody>';
                
            }catch(QueryException $ex){
                DB::rollback();
                if($ex->getCode() == 23000){
                    return ["message"=>"Class code already existed inside the system"];
                }else{
                    \Log::debug($ex);
                    return ["message"=>"DB Error"];
                }
            }

            DB::commit();
        }catch(Exception $ex){
            return ["message"=>"Error"];
        }

        return ["message"=>"Success", "data" => $content];

    }

    public function deleteUserTraining(Request $request)
    {

        DB::table('tbluser_training')->where('id', $request->id)->delete();

        $training = DB::table('tbluser_training')
                           ->where('user_ic', $request->ic)
                           ->get();

        $content = "";
        $content .= '<thead>
                        <tr>
                            <th style="width: 1%">
                                No.
                            </th>
                            <th>
                                Course Name
                            </th>
                            <th>
                                Organizer
                            </th>
                            <th>
                                Training Mode
                            </th>
                            <th>
                                Start Date
                            </th>
                            <th>
                                End Date
                            </th>
                            <th>
                                Start Time
                            </th>
                            <th>
                                End Time
                            </th>
                            <th>
                                Year
                            </th>
                            <th>
                                CPD Point
                            </th>
                            <th>
            
                            </th>
                        </tr>
                    </thead>
                    <tbody id="table">';
                    
        foreach($training as $key => $tr){
            //$registered = ($std->status == 'ACTIVE') ? 'checked' : '';
            $content .= '
            <tr>
                <td>
                '. $key+1 .'
                </td>
                <td>
                '. $tr->training_name .'
                </td>
                <td>
                '. $tr->organizer .'
                </td>
                <td>
                '. $tr->training_type .'
                </td>
                <td>
                '. $tr->start_date .'
                </td>
                <td>
                '. $tr->start_date .'
                </td>
                <td>
                '. $tr->start_time .'
                </td>
                <td>
                '. $tr->start_time .'
                </td>
                <td>
                '. $tr->year .'
                </td>
                <td>
                '. $tr->cpd_point .'
                </td>
                <td>
                    <a class="btn btn-info btn-sm btn-sm mr-2" href="#" onclick="updateTraining('. $tr->id .')">
                        <i class="ti-pencil-alt"></i>
                        Edit
                    </a>
                    <a class="btn btn-danger btn-sm" href="#" onclick="deletedtl('. $tr->id .','. $request->ic .')">
                        <i class="ti-trash">
                        </i>
                        Delete
                    </a>
                </td>
            </tr>
            ';
            }
        $content .= '</tbody>';

        return $content;

    }

    public function lecturerProgram()
    {

        $data['session'] = DB::table('sessions')->orderBy('SessionID', 'DESC')->get();

        return view('admin.report.lecturerProgram', compact('data'));

    }

    public function academicStaffProgram(Request $request)
    {
        $selectedProgramId = $request->program_id;
        $selectedSessionId = $request->session_id;

        $rows = $this->buildAcademicStaffProgramRows(null, $selectedProgramId, $selectedSessionId);
        $programmes = DB::table('subjek_structure as ss')
            ->join('tblprogramme as p', 'ss.program_id', 'p.id')
            ->select('p.id', 'p.progcode', 'p.progname')
            ->distinct()
            // ->where('p.id', '!=', 26) // Exclude program with ID 26
            ->orderBy('p.progcode', 'asc')
            ->orderBy('p.progname', 'asc')
            ->get();

        $sessions = DB::table('sessions')
            ->whereIn('Year', [2026, 2025, 2024, 2023, 2022, 2021])
            ->orderBy('SessionID', 'DESC')
            ->get();

        return view('admin.report.academicStaffProgram', compact('rows', 'programmes', 'sessions', 'selectedProgramId', 'selectedSessionId'));
    }

    public function getAcademicStaffProgram(Request $request)
    {
        // Search is temporarily disabled; always return full list
        $rows = $this->buildAcademicStaffProgramRows();

        return view('admin.report.partials.academicStaffProgramRows', compact('rows'));
    }

    public function exportAcademicStaffProgram(Request $request)
    {
        $programId = $request->program_id;
        $sessionId = $request->session_id;

        if (empty($programId) || empty($sessionId)) {
            return redirect()->route('admin.report.academicStaffProgram', [
                'program_id' => $programId,
                'session_id' => $sessionId,
            ])->with('error', 'Please select Programme and Session before exporting.');
        }

        if (function_exists('set_time_limit')) {
            @\set_time_limit(0);
        }

        $rows = $this->buildAcademicStaffProgramRows(null, $programId, $sessionId);
        $exportRows = $this->flattenAcademicStaffProgramRowsForExport($rows);

        $filenameBase = 'academic_staff_program_' . date('YmdHis');
        $format = strtolower((string) $request->get('format', 'xlsx'));

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($exportRows) {
                $out = fopen('php://output', 'w');
                if ($out === false) {
                    return;
                }

                if (count($exportRows) > 0) {
                    fputcsv($out, array_keys($exportRows[0]));
                }

                foreach ($exportRows as $row) {
                    fputcsv($out, $row);
                }

                fclose($out);
            }, $filenameBase . '.csv', [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        return (new FastExcel(collect($exportRows)))->download($filenameBase . '.xlsx');
    }

    private function flattenAcademicStaffProgramRowsForExport(array $rows): array
    {
        $exportRows = [];

        foreach ($rows as $row) {
            $coursesThisRaw = $row['courses_this_program'] ?? [];
            $coursesOtherRaw = $row['courses_other_program'] ?? [];

            $coursesThis = is_array($coursesThisRaw)
                ? $coursesThisRaw
                : array_values(array_filter(array_map('trim', explode("\n", (string) $coursesThisRaw))));

            $coursesOther = is_array($coursesOtherRaw)
                ? $coursesOtherRaw
                : array_values(array_filter(array_map('trim', explode("\n", (string) $coursesOtherRaw))));

            $rowspan = max(count($coursesThis), count($coursesOther), 1);
            for ($i = 0; $i < $rowspan; $i++) {
                $isFirst = $i === 0;
                $exportRows[] = [
                    '#' => $isFirst ? $row['no'] : '',
                    'Name and Designation of Academic Staff' => $isFirst ? $row['name_designation'] : '',
                    'Appointment Status (full-time, part-time, contract, etc.)' => $isFirst ? $row['appointment_status'] : '',
                    'Nationality' => $isFirst ? $row['nationality'] : '',
                    'Courses Taught in This Programme' => $coursesThis[$i] ?? '',
                    'Courses Taught in Other Programmes' => $coursesOther[$i] ?? '',
                    'Academic Qualifications - Qualifications' => $isFirst ? $row['qualification'] : '',
                    'Academic Qualifications - Field of Specialisation' => $isFirst ? $row['field'] : '',
                    'Academic Qualifications - Year of Award' => $isFirst ? $row['year'] : '',
                    'Academic Qualifications - Name of Awarding Institution and Country' => $isFirst ? $row['institution'] : '',
                    'Research Focus Areas (Bachelor and above)' => $isFirst ? $row['research_focus'] : '',
                    'Past Work Experience - Positions Held' => $isFirst ? $row['positions'] : '',
                    'Past Work Experience - Employer' => $isFirst ? $row['employer'] : '',
                    'Past Work Experience - Years of Service (start and end)' => $isFirst ? $row['years_service'] : '',
                ];
            }
        }

        return $exportRows;
    }

    private function buildAcademicStaffProgramRows($search = null, $programId = null, $sessionId = null): array
    {
        if (empty($programId) || empty($sessionId)) {
            return [];
        }

        $staffQuery = DB::table('users as u')
            ->join('user_subjek as us', 'us.user_ic', 'u.ic')
            ->join('subjek as s', 'us.course_id', 's.sub_id')
            ->join('subjek_structure as ss', 'ss.courseID', 's.sub_id')
            ->whereIn('u.usrtype', ['LCT', 'DN', 'PL', 'AO'])
            ->where('u.status', 'ACTIVE')
            ->where('ss.program_id', $programId)
            ->where('us.session_id', $sessionId)
            ->select('u.ic', 'u.name', 'u.usrtype')
            ->distinct();

        $staff = $staffQuery
            ->orderByRaw("FIELD(u.usrtype,'LCT','DN','PL','AO')")
            ->orderBy('u.name', 'asc')
            ->get();
        $staffIcs = $staff->pluck('ic')->values()->all();

        $coursesByUser = collect();
        $coursesOtherByUser = collect();
        if (count($staffIcs) > 0) {
            $coursesByUser = DB::table('user_subjek as us')
                ->join('subjek as s', 'us.course_id', 's.sub_id')
                ->join('student_subjek as stsj', 'us.id', 'stsj.group_id')
                ->join('students as st', 'stsj.student_ic', 'st.ic')
                ->whereIn('us.user_ic', $staffIcs)
                ->where('us.session_id', $sessionId)
                ->where('st.program', $programId)
                ->select('us.user_ic', 's.course_code', 's.course_name')
                ->distinct()
                ->get()
                ->groupBy('user_ic');

            $coursesOtherByUser = DB::table('user_subjek as us')
                ->join('subjek as s', 'us.course_id', 's.sub_id')
                ->join('student_subjek as stsj', 'us.id', 'stsj.group_id')
                ->join('students as st', 'stsj.student_ic', 'st.ic')
                ->whereIn('us.user_ic', $staffIcs)
                ->where('us.session_id', $sessionId)
                ->where('st.program', '<>', $programId)
                ->select('us.user_ic', 's.course_code', 's.course_name')
                ->distinct()
                ->get()
                ->groupBy('user_ic');
        }

        $academics = DB::table('tbluser_academic')
            ->whereIn('user_ic', $staffIcs)
            ->orderBy('academic_id', 'asc')
            ->get()
            ->groupBy('user_ic');

        $experiences = DB::table('tbluser_experiences')
            ->whereIn('user_ic', $staffIcs)
            ->orderByRaw($this->monthYearOrderExpression() . ' DESC')
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('user_ic');

        $designationLabels = [
            'LCT' => 'Lecturer',
            'DN' => 'Dean',
            'PL' => 'Program Lead',
            'AO' => 'Administrative Officer',
        ];

        $academicLabels = [
            'DP' => 'DIPLOMA',
            'DG' => 'DEGREE',
            'MS' => 'MASTER',
            'PHD' => 'PHD',
        ];

        $rows = [];
        foreach ($staff as $index => $person) {
            $designation = $designationLabels[$person->usrtype] ?? (string) $person->usrtype;
            $lecAcademics = $academics->get($person->ic, collect());
            $qualificationsCol = $lecAcademics
                ->map(fn($a) => $academicLabels[$a->academic_id] ?? (string) $a->academic_id)
                ->implode("\n");

            $fieldCol = $lecAcademics
                ->map(fn($a) => mb_strtoupper((string) ($a->academic_name ?? ''), 'UTF-8'))
                ->filter()
                ->implode("\n");

            $yearCol = $lecAcademics
                ->map(fn($a) => (string) ($a->year_award ?? ''))
                ->filter()
                ->implode("\n");

            $instCol = $lecAcademics
                ->map(fn($a) => (string) ($a->university_name ?? ''))
                ->filter()
                ->implode("\n");

            $lecExp = $experiences->get($person->ic, collect());
            $positionsCol = $lecExp->map(fn($e) => (string) ($e->position ?? ''))->filter()->implode("\n");
            $employerCol = $lecExp->map(fn($e) => (string) ($e->employer ?? ''))->filter()->implode("\n");
            $yearsCol = $lecExp->map(function ($e) {
                $start = (string) ($e->year_start ?? '');
                $end = (string) ($e->year_end ?? '');
                if ($start === '' && $end === '') {
                    return '';
                }
                if ($end === '') {
                    $end = 'Present';
                }
                return $start . ' - ' . $end;
            })->filter()->implode("\n");

            $coursesThisProgramme = '';
            $coursesOtherProgramme = '';
            if (!empty($programId) && !empty($sessionId)) {
                $coursesThisProgramme = $coursesByUser
                    ->get($person->ic, collect())
                    ->map(function ($c) {
                        $code = trim((string) ($c->course_code ?? ''));
                        $name = trim((string) ($c->course_name ?? ''));
                        return $code !== '' ? ($code . ' - ' . $name) : $name;
                    })
                    ->unique()
                    ->implode("\n");

                $coursesOtherProgramme = $coursesOtherByUser
                    ->get($person->ic, collect())
                    ->map(function ($c) {
                        $code = trim((string) ($c->course_code ?? ''));
                        $name = trim((string) ($c->course_name ?? ''));
                        return $code !== '' ? ($code . ' - ' . $name) : $name;
                    })
                    ->unique()
                    ->implode("\n");
            }

            $rows[] = [
                'no' => $index + 1,
                'name_designation' => (string) $person->name,
                'appointment_status' => 'Full-time',
                'nationality' => 'Malaysian',
                'courses_this_program' => $coursesThisProgramme,
                'courses_other_program' => $coursesOtherProgramme,
                'qualification' => $qualificationsCol,
                'field' => $fieldCol,
                'year' => $yearCol,
                'institution' => $instCol,
                'research_focus' => '',
                'positions' => $positionsCol,
                'employer' => $employerCol,
                'years_service' => $yearsCol,
            ];
        }

        return $rows;
    }

    public function getLecturerProgram(Request $request)
    {
        if(!empty($request->session)){

            $data = [];
            
            $lecturers = DB::table('user_subjek')
                        ->join('users', 'user_subjek.user_ic', 'users.ic')
                        ->join('sessions', 'user_subjek.session_id', 'sessions.SessionID')
                        ->join('subjek', 'user_subjek.course_id', 'subjek.sub_id')
                        ->join('subjek_structure', 'subjek.sub_id', 'subjek_structure.courseID')
                        ->join('tblprogramme', 'subjek_structure.program_id', 'tblprogramme.id')
                        ->whereIn('sessions.SessionID', $request->session)
                        ->select(
                            'tblprogramme.progname AS program',
                            'tblprogramme.id AS program_id',
                            'subjek.course_name AS course', 
                            'subjek.course_code AS course_code',
                            'users.name AS lecturer', 
                            'users.ic', 
                            'sessions.SessionName AS session'
                        )
                        ->groupBy('user_subjek.id')
                        ->get();

            // Group by program
            $data['grouped_lecturers'] = $lecturers->groupBy('program');

            return view('admin.report.getLecturerProgram', compact('data'));

        }

        return view('admin.report.getLecturerProgram', ['data' => ['lecturers' => []]]);
    }

    /**
     * Display the HR / Admin WFH attendance report with user and date-range filters.
     */
    public function wfhReport(Request $request)
    {
        $authUser = Auth::guard('web')->user();

        if (!$authUser instanceof User || ($authUser->status ?? 'ACTIVE') === 'NOTACTIVE' || $authUser->usrtype !== 'ADM') {
            abort(403, 'Only Admin / HR users are authorized to view the WFH report.');
        }

        if (!Session::get('User')) {
            Session::put('User', $authUser);
        }

        $filters = $request->validate([
            'user_ic' => ['nullable', 'string', 'max:255'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ]);

        $users = User::whereNotNull('ic')
            ->where('ic', '!=', '')
            ->orderBy('name')
            ->get(['ic', 'name', 'usrtype']);

        $query = WfhAttendance::query()
            ->leftJoin('users', 'wfh_attendances.user_ic', '=', 'users.ic')
            ->select('wfh_attendances.*', 'users.name as user_name');

        if (!empty($filters['user_ic'])) {
            $query->where('wfh_attendances.user_ic', $filters['user_ic']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('wfh_attendances.attendance_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('wfh_attendances.attendance_date', '<=', $filters['date_to']);
        }

        $attendances = $query
            ->orderByDesc('wfh_attendances.attendance_date')
            ->orderByDesc('wfh_attendances.check_in_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.report.wfh', [
            'users' => $users,
            'attendances' => $attendances,
            'filters' => [
                'user_ic' => $filters['user_ic'] ?? '',
                'date_from' => $filters['date_from'] ?? '',
                'date_to' => $filters['date_to'] ?? '',
            ],
        ]);
    }
}
