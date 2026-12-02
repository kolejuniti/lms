<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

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

        $trainings = UserTraining::where('user_ic', $user->ic)
            ->orderByDesc('year')
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        return view('staff.training.index', [
            'user' => $user,
            'trainings' => $trainings,
            'trainingTypes' => self::TRAINING_TYPES,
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
            'cpd_point' => ['required', 'numeric', 'min:0'],
        ], [
            'training_type.in' => 'Please select a valid training mode.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
            'start_time.regex' => 'Start time must be a valid time (HH:MM).',
            'end_time.regex' => 'End time must be a valid time (HH:MM).',
        ]);

        if (
            $validated['start_date'] === $validated['end_date']
            && substr($validated['end_time'], 0, 5) < substr($validated['start_time'], 0, 5)
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'end_time' => ['End time must be on or after start time when start and end dates are the same.'],
            ]);
        }

        return $validated;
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
