<?php

namespace App\Http\Controllers;

use App\Models\TrainingSurvey;
use App\Models\User;
use App\Models\UserTraining;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StaffTrainingController extends Controller
{
    public const TRAINING_TYPES = [
        'Indoor Program',
        'Outdoor Program',
    ];

    public function __construct()
    {
        $this->middleware('auth:web');
    }

    /**
     * Display the staff training submission form and the logged-in user's training records.
     */
    public function index()
    {
        $user = $this->authenticatedActiveStaffWithIc();

        if (!Session::get('User')) {
            Session::put('User', $user);
        }

        $trainings = UserTraining::with('survey')
            ->where('user_ic', $user->ic)
            ->orderByDesc('year')
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        return view('staff.training.index', [
            'user' => $user,
            'trainings' => $trainings,
            'trainingTypes' => self::TRAINING_TYPES,
            'surveySections' => TrainingSurvey::sections(),
            'totalCpdPoints' => $trainings->sum(fn ($item) => (float) ($item->cpd_point ?? 0)),
        ]);
    }

    /**
     * Store a new training record using the authenticated user's IC.
     */
    public function store(Request $request)
    {
        $user = $this->authenticatedActiveStaffWithIc();

        $validated = $this->validateTraining($request);

        $training = UserTraining::create(array_merge($validated, [
            'user_ic' => $user->ic,
        ]));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Success',
                'data' => $training,
            ], 201);
        }

        return redirect()
            ->route('staff.training.index')
            ->with('success', 'Training record has been added successfully.');
    }

    /**
     * Return a single training record owned by the authenticated staff member.
     */
    public function show($id)
    {
        $user = $this->authenticatedActiveStaffWithIc();

        $training = $this->findOwnedTrainingOrFail($id, $user->ic);

        return response()->json($training);
    }

    /**
     * Update an existing training record owned by the authenticated staff member.
     */
    public function update(Request $request, $id)
    {
        $user = $this->authenticatedActiveStaffWithIc();

        $training = $this->findOwnedTrainingOrFail($id, $user->ic);

        $validated = $this->validateTraining($request);

        $training->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Success',
                'data' => $training->fresh(),
            ]);
        }

        return redirect()
            ->route('staff.training.index')
            ->with('success', 'Training record has been updated successfully.');
    }

    /**
     * Delete a training record owned by the authenticated staff member.
     */
    public function destroy(Request $request, $id)
    {
        $user = $this->authenticatedActiveStaffWithIc();

        $training = $this->findOwnedTrainingOrFail($id, $user->ic);
        $training->survey()->delete();
        $training->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Success',
            ]);
        }

        return redirect()
            ->route('staff.training.index')
            ->with('success', 'Training record has been deleted successfully.');
    }

    /**
     * Return a training's existing survey (if any) for the authenticated staff member.
     */
    public function showSurvey($id)
    {
        $user = $this->authenticatedActiveStaffWithIc();

        $training = $this->findOwnedTrainingOrFail($id, $user->ic);

        return response()->json([
            'training' => $training,
            'survey' => $training->survey,
        ]);
    }

    /**
     * Render a single-page printable view combining training data and survey.
     */
    public function print($id)
    {
        $user = $this->authenticatedActiveStaffWithIc();

        $training = $this->findOwnedTrainingOrFail($id, $user->ic);

        return view('staff.training.print', [
            'user' => $user,
            'training' => $training,
            'survey' => $training->survey,
            'surveySections' => TrainingSurvey::sections(),
        ]);
    }

    /**
     * Store or update the Penilaian survey for an owned training record.
     */
    public function storeSurvey(Request $request, $id)
    {
        $user = $this->authenticatedActiveStaffWithIc();

        $training = $this->findOwnedTrainingOrFail($id, $user->ic);

        $validated = $this->validateSurvey($request);

        $survey = TrainingSurvey::updateOrCreate(
            ['tbluser_training_id' => $training->id],
            $validated
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Success',
                'data' => $survey,
            ]);
        }

        return redirect()
            ->route('staff.training.index')
            ->with('success', 'Penilaian latihan berjaya disimpan.');
    }

    /**
     * Calculate CPD points from inclusive training days and daily hours, rounded to 2 decimal places.
     */
    public static function calculateCpdPoint(string $startDate, string $endDate, string $startTime, string $endTime): string
    {
        $startDay = Carbon::parse($startDate)->startOfDay();
        $endDay = Carbon::parse($endDate)->startOfDay();
        $days = $startDay->diffInDays($endDay) + 1;

        [$startHour, $startMinute] = array_map('intval', explode(':', substr($startTime, 0, 5)));
        [$endHour, $endMinute] = array_map('intval', explode(':', substr($endTime, 0, 5)));

        $minutesPerDay = max(0, ($endHour * 60 + $endMinute) - ($startHour * 60 + $startMinute));
        $cpd = round(($minutesPerDay / 60) * $days, 2);

        return rtrim(rtrim(number_format($cpd, 2, '.', ''), '0'), '.') ?: '0';
    }

    /**
     * Validate training form inputs.
     */
    private function validateTraining(Request $request): array
    {
        $validated = $request->validate([
            'training_name' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'training_type' => ['required', Rule::in(self::TRAINING_TYPES)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'end_time' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'year' => ['required', 'digits:4', 'integer', 'min:1900', 'max:2100'],
            'cpd_point' => ['nullable', 'numeric', 'min:0'],
        ], [
            'training_type.in' => 'Please select a valid training mode.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
            'start_time.regex' => 'Start time must be a valid time (HH:MM).',
            'end_time.regex' => 'End time must be a valid time (HH:MM).',
        ]);

        if (substr($validated['end_time'], 0, 5) < substr($validated['start_time'], 0, 5)) {
            throw ValidationException::withMessages([
                'end_time' => ['End time must be on or after start time.'],
            ]);
        }

        if (!isset($validated['cpd_point']) || $validated['cpd_point'] === '') {
            $validated['cpd_point'] = self::calculateCpdPoint(
                $validated['start_date'],
                $validated['end_date'],
                $validated['start_time'],
                $validated['end_time']
            );
        }

        return $validated;
    }

    /**
     * Validate Penilaian survey inputs using the shared section definitions.
     */
    private function validateSurvey(Request $request): array
    {
        $rules = [];

        foreach (TrainingSurvey::sections() as $section) {
            foreach ($section['questions'] as $question) {
                $field = $question['field'];
                $fieldRules = [$question['required'] ? 'required' : 'nullable'];

                if ($question['type'] === 'radio') {
                    $fieldRules[] = Rule::in($question['options']);
                } elseif ($question['type'] === 'text') {
                    $fieldRules[] = 'string';
                    $fieldRules[] = 'max:255';
                } else {
                    $fieldRules[] = 'string';
                }

                $rules[$field] = $fieldRules;
            }
        }

        return $request->validate($rules);
    }

    /**
     * Find a training record scoped to the authenticated staff member's IC.
     */
    private function findOwnedTrainingOrFail($id, string $userIc): UserTraining
    {
        return UserTraining::where('id', $id)
            ->where('user_ic', $userIc)
            ->firstOrFail();
    }

    /**
     * Retrieve the authenticated active staff user with an IC configured.
     */
    private function authenticatedActiveStaffWithIc(): User
    {
        $user = Auth::guard('web')->user();

        if (!$user instanceof User || ($user->status ?? 'ACTIVE') === 'NOTACTIVE') {
            abort(403, 'Your account is not active.');
        }

        if (empty($user->ic)) {
            abort(403, 'Staff IC number is not configured on your account.');
        }

        return $user;
    }
}
