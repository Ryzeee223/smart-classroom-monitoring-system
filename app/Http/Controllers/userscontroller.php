<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\college;
use App\Models\ProgramClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class userscontroller extends Controller
{
    private const IFL_INPUT_FIELDS = [
        'Academic_rank',
        'educational_attainment',
        'scholarship',
        'tutorial_class',
        'designation',
        'advisory_student_organization',
        'employment_status',
        'equivalent_load_credits',
        'advisory_class_id_1',
        'advisory_class_id_2',
        'advisory_class_id_3',
    ];

    public function edit($id)
    {
        $user = User::findOrFail($id);

        // Fill dropdown from college table (hide the first-created college: id=1)
        $colleges = college::query()->select(['id', 'college_name', 'abbreviation'])->where('id', '!=', 1)->get();
        $advisoryClasses = ProgramClass::with('program')
            ->whereHas('program', fn ($query) => $query->where('college_id', $user->college_id))
            ->orderBy('program_id')
            ->orderBy('year_level')
            ->orderBy('section')
            ->get();

        return view('users.edit', compact('user', 'colleges', 'advisoryClasses'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $isDeanEditingSelf = (int) (session('user_role') ?? 0) === 2
            && (int) (session('user_id') ?? 0) === (int) $user->id
            && (int) $user->role === 2;

        $rfidCodeSubmitted = $request->exists('RFID_code');
        if ($rfidCodeSubmitted) {
            $rfidCode = strtoupper(trim((string) $request->input('RFID_code')));
            $request->merge([
                'RFID_code' => $rfidCode === '' || in_array($rfidCode, ['0', 'N/A'], true)
                    ? null
                    : $rfidCode,
            ]);
        }

        $validationRules = array_merge([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'employee_ID' => 'required|string|max:255|unique:users,employee_ID,' . $id,
            'role' => 'required|integer|in:2,3,4',
            'acc_status' => 'nullable|string',
        ], $this->iflValidationRules());

        if ($rfidCodeSubmitted) {
            $validationRules['RFID_code'] = [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'RFID_code')->ignore($user->id),
                function ($attribute, $value, $fail) use ($user): void {
                    if (!is_string($value) || $value === '') {
                        return;
                    }

                    $rfidIsAssignedToAnotherUser = User::withTrashed()
                        ->where('id', '!=', $user->id)
                        ->whereRaw('UPPER(TRIM(RFID_code)) = ?', [$value])
                        ->exists();

                    if ($rfidIsAssignedToAnotherUser) {
                        $fail('This RFID card is already assigned to another user.');
                    }
                },
            ];
        }

        $validatedData = $request->validate($validationRules);

        $attributes = [
            'first_name' => $validatedData['first_name'],
            'middle_name' => $validatedData['middle_name'] ?? null,
            'last_name' => $validatedData['last_name'],
            'employee_ID' => $validatedData['employee_ID'],
            'role' => $isDeanEditingSelf ? $user->role : $validatedData['role'],
            'acc_status' => $validatedData['acc_status'] ?? null,
        ];

        $rfidChanged = false;
        if ($rfidCodeSubmitted) {
            $attributes['RFID_code'] = $validatedData['RFID_code'] ?? null;
            $rfidChanged = $attributes['RFID_code'] !== $user->RFID_code;
        }

        $submittedIflFields = array_intersect(self::IFL_INPUT_FIELDS, array_keys($request->all()));
        if ($submittedIflFields) {
            $attributes = array_merge(
                $attributes,
                $this->resolveIflAttributes($user, $request, $validatedData)
            );
        }
        $user->update($attributes);

        if ($rfidChanged) {
            Cache::store('database')->forget('latest_assignment_scan');
            Cache::store('database')->forget('latest_assignment_scan_data');
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function updateIfl(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validatedIflData = $request->validate(array_merge(
            $this->iflValidationRules(),
            $this->researchEngagementValidationRules()
        ));
        $iflAttributes = $this->resolveIflAttributes($user, $request, $validatedIflData);
        $hasResearchEngagements = array_key_exists('research_engagements', $request->all());
        $hasExtensionEngagements = array_key_exists('extension_engagements', $request->all());

        DB::transaction(function () use ($user, $iflAttributes, $hasResearchEngagements, $hasExtensionEngagements, $validatedIflData): void {
            if ($iflAttributes) {
                $user->update($iflAttributes);
            }

            if ($hasResearchEngagements) {
                $user->researchEngagements()->delete();
                foreach ($validatedIflData['research_engagements'] as $slot => $entry) {
                    if (!collect($entry)->contains(fn ($value) => filled($value))) {
                        continue;
                    }

                    $user->researchEngagements()->create([
                        'slot' => (int) $slot,
                        'capacity' => $entry['capacity'] ?? null,
                        'research_title' => $entry['research_title'] ?? null,
                        'status' => $entry['status'] ?? null,
                    ]);
                }
            }

            if ($hasExtensionEngagements) {
                $user->extensionEngagements()->delete();
                foreach ($validatedIflData['extension_engagements'] as $slot => $entry) {
                    if (!collect($entry)->contains(fn ($value) => filled($value))) {
                        continue;
                    }

                    $user->extensionEngagements()->create([
                        'slot' => (int) $slot,
                        'capacity' => $entry['capacity'] ?? null,
                        'activity' => $entry['activity'] ?? null,
                        'status' => $entry['status'] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('users.index')->with('success', 'IFL information updated successfully!');
    }

    private function iflValidationRules(): array
    {
        return [
            'advisory_class_id_1' => ['nullable', 'integer', 'exists:program_classes,id'],
            'advisory_class_id_2' => ['nullable', 'integer', 'exists:program_classes,id'],
            'advisory_class_id_3' => ['nullable', 'integer', 'exists:program_classes,id'],
            'Academic_rank' => ['nullable', 'string', 'max:100'],
            'educational_attainment' => ['nullable', 'string', 'max:150'],
            'scholarship' => ['nullable', 'string', 'max:150'],
            'tutorial_class' => ['nullable', 'string', 'max:150'],
            'designation' => ['nullable', 'string', 'max:150'],
            'advisory_student_organization' => ['nullable', 'string', 'max:150'],
            'employment_status' => ['nullable', 'string', 'max:100'],
            'equivalent_load_credits' => ['nullable', 'numeric', 'min:0', 'max:9999.99'],
        ];
    }

    private function researchEngagementValidationRules(): array
    {
        return [
            'research_engagements' => ['sometimes', 'array:1,2,3', 'size:3'],
            'research_engagements.*.capacity' => ['nullable', 'string', 'max:150'],
            'research_engagements.*.research_title' => ['nullable', 'string', 'max:255'],
            'research_engagements.*.status' => ['nullable', 'in:on-going,finished,presented,published,disseminated'],
            'extension_engagements' => ['sometimes', 'array:1,2,3', 'size:3'],
            'extension_engagements.*.capacity' => ['nullable', 'string', 'max:150'],
            'extension_engagements.*.activity' => ['nullable', 'string', 'max:255'],
            'extension_engagements.*.status' => ['nullable', 'in:on-going,finished,presented,published,disseminated'],
        ];
    }

    private function resolveIflAttributes(User $user, Request $request, array $validatedData): array
    {
        $iflAttributeNames = [
            'Academic_rank',
            'educational_attainment',
            'scholarship',
            'tutorial_class',
            'designation',
            'advisory_student_organization',
            'employment_status',
            'equivalent_load_credits',
        ];
        $iflAttributes = array_intersect_key($validatedData, array_flip($iflAttributeNames));

        $advisoryFields = [
            'advisory_class_id_1' => 'Advisory_class',
            'advisory_class_id_2' => 'Advisory_class_2',
            'advisory_class_id_3' => 'Advisory_class_3',
        ];
        $submittedAdvisoryFields = array_intersect(array_keys($advisoryFields), array_keys($request->all()));

        if ($submittedAdvisoryFields) {
            foreach ($advisoryFields as $inputName => $columnName) {
                if (!in_array($inputName, $submittedAdvisoryFields, true)) {
                    continue;
                }

                $iflAttributes[$columnName] = null;
                $advisoryClassId = $validatedData[$inputName] ?? null;
                if ($advisoryClassId) {
                    $advisoryClass = ProgramClass::with('program')->findOrFail($advisoryClassId);
                    if (!$advisoryClass->program || (int) $advisoryClass->program->college_id !== (int) $user->college_id) {
                        abort(403, "You can only assign an advisory class from the user's college.");
                    }

                    $iflAttributes[$columnName] = $advisoryClass->program->program_abbr
                        . $advisoryClass->year_level
                        . $advisoryClass->section;
                }
            }
        }

        return $iflAttributes;
    }

    public function softDelete($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        if ((int) (session('user_id') ?? 0) === (int) $id) {
            return back()->withErrors(['account' => 'You cannot archive your own account.']);
        }

        User::findOrFail($id)->delete();
    
        return back()->with('success', 'User archived successfully!');
    }

    public function index(){
        
    }
}
