<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - RFINSIDE</title>
    @include('partials.favicon')
    @vite(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js'])
    
</head>
<body>
<style>
    .app-sidebar{position:fixed; top:0; left:0; width:260px; height:100vh;}
    .app-shell{display:flex; min-height:100vh;}
    .app-shell__content{flex:1; min-width:0; margin-left:260px;}
    @media (max-width: 767.98px){
        .app-shell__content{margin-left:0;}
    }

    .edit-page { width: 100%; max-width: 900px; }
</style>

@include('sidebar')

<div class="app-shell">
    <div class="app-shell__content">
        <main class="container edit-page py-4">
            <h1 class="mb-4">Edit User</h1>

            @include('partials.feedback-modal')

            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="card shadow-lg border-0">
                    <div class="card-body">
                        <div class="row g-3">

                            {{-- basic info --}}
                            <div class="col-md-12">
                                <label class="form-label form-label-sm">First Name</label>
                                <input type="text" class="form-control form-control-sm" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label form-label-sm">Middle Name</label>
                                <input type="text" class="form-control form-control-sm" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label form-label-sm">Last Name</label>
                                <input type="text" class="form-control form-control-sm" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                            </div>
                            <div class="col-md-12">
                                <label for="" class="form-label form-label-sm">Employee ID</label>
                                <input type="text" class="form-control form-control-sm" name="employee_ID" value="{{ old('empoyee_ID', $user->employee_ID) }}" required>
                            </div>

                            {{-- role --}}
                            <div class="col-md-12">
                                <label class="form-label form-label-sm">Role</label>
                                <select name="role" class="form-select form-select-sm" required>
                                    @php
                                        $roleLabels = [
                                            2 => 'Dean',
                                            3 => 'Faculty',
                                            4 => 'Program Head',
                                        ];
                                    @endphp
                                    @foreach($roleLabels as $roleId => $roleName)
                                        <option value="{{ $roleId }}" {{ (string)old('role', $user->role) === (string)$roleId ? 'selected' : '' }}>
                                            {{ $roleName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="AcademicRank" class="form-label">Academic Rank</label>
                                <input id="AcademicRank" type="text" class="form-control form-control-sm" name="Academic_rank" value="{{ old('Academic_rank', $user->Academic_rank) }}">
                                <br>
                                <label for="EducationalAttainment" class="form-label">Educational Attainment</label>
                                <input id="EducationalAttainment" type="text" class="form-control form-control-sm" name="educational_attainment" value="{{ old('educational_attainment', $user->educational_attainment) }}">
                                <br>
                                <label for="scholarship" class="form-label">Scholarship</label>
                                <input id="scholarship" type="text" class="form-control form-control-sm" name="scholarship" value="{{ old('scholarship', $user->scholarship) }}">
                                <br>
                                <label for="tutorial_class" class="form-label">Tutorial Class</label>
                                <input id="tutorial_class" type="text" class="form-control form-control-sm" name="tutorial_class" value="{{ old('tutorial_class', $user->tutorial_class) }}">
                                <br>
                                <label for="designation" class="form-label">Designation</label>
                                <input id="designation" type="text" class="form-control form-control-sm" name="designation" value="{{ old('designation', $user->designation) }}">
                                <br>
                                <label for="advisory_student_organization" class="form-label">Advisory Student Organization</label>
                                <input id="advisory_student_organization" type="text" class="form-control form-control-sm" name="advisory_student_organization" value="{{ old('advisory_student_organization', $user->advisory_student_organization) }}">
                                <br>
                                <label for="employment_status" class="form-label">Employment Status</label>
                                <input id="employment_status" type="text" class="form-control form-control-sm" name="employment_status" value="{{ old('employment_status', $user->employment_status) }}">
                                <br>
                                <label for="equivalent_load_credits" class="form-label">Equivalent Load Credits</label>
                                <input id="equivalent_load_credits" type="number" min="0" step="0.01" class="form-control form-control-sm" name="equivalent_load_credits" value="{{ old('equivalent_load_credits', $user->equivalent_load_credits) }}">
                                <br>
                                @php
                                    $storedAdvisoryClassCodes = [
                                        1 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class)),
                                        2 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class_2)),
                                        3 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class_3)),
                                    ];
                                @endphp
                                @foreach([
                                    1 => ['input' => 'advisory_class_id_1', 'label' => 'Advisory Class 1'],
                                    2 => ['input' => 'advisory_class_id_2', 'label' => 'Advisory Class 2'],
                                    3 => ['input' => 'advisory_class_id_3', 'label' => 'Advisory Class 3'],
                                ] as $slot => $advisoryField)
                                    @php
                                        $hasOldSelection = session()->hasOldInput($advisoryField['input']);
                                        $oldSelection = old($advisoryField['input']);
                                    @endphp
                                    <label for="{{ $advisoryField['input'] }}" class="form-label">{{ $advisoryField['label'] }}</label>
                                    <select id="{{ $advisoryField['input'] }}" name="{{ $advisoryField['input'] }}" class="form-select form-select-sm mb-2">
                                        <option value="" @selected($hasOldSelection ? $oldSelection === null : $storedAdvisoryClassCodes[$slot] === '')>No advisory class</option>
                                        @foreach($advisoryClasses as $advisoryClass)
                                            @php
                                                $advisoryClassCode = strtoupper(
                                                    $advisoryClass->program->program_abbr
                                                    . $advisoryClass->year_level
                                                    . $advisoryClass->section
                                                );
                                                $isSelected = $hasOldSelection
                                                    ? (string) $oldSelection === (string) $advisoryClass->id
                                                    : $storedAdvisoryClassCodes[$slot] === $advisoryClassCode;
                                            @endphp
                                            <option value="{{ $advisoryClass->id }}" @selected($isSelected)>
                                                {{ $advisoryClassCode }} - {{ $advisoryClass->class_count }} students
                                            </option>
                                        @endforeach
                                    </select>
                                @endforeach
                            </div>
                            {{-- status --}}
                           <div class="col-md-12">
                            <label class="form-label form-label-sm">Status</label>
                            <select name="acc_status" class="form-select form-select-sm">
                                @php
                                    $accountStatusOptions = [
                                        'Present', 'Absent', 'On leave', 'Sick leave', 'Official Business leave',
                                        'Vacation leave', 'Maternity leave', 'Paternity leave', 'Special privilege leave',
                                        'Special Leave benefit for women', 'Special emergency Calamity leave',
                                        '10-day VAWC leave', 'Solo parent leave', 'Study leave', 'Adoption leave', 'Parental leave',
                                        'Business Leave', 'Vacation', 'Active',
                                    ];
                                    $selectedAccountStatus = old('acc_status', $user->acc_status);
                                @endphp
                                @if($selectedAccountStatus && !in_array($selectedAccountStatus, $accountStatusOptions, true))
                                    <option value="{{ $selectedAccountStatus }}" selected>{{ $selectedAccountStatus }}</option>
                                @endif
                                @foreach($accountStatusOptions as $accountStatusOption)
                                    <option value="{{ $accountStatusOption }}" @selected($selectedAccountStatus === $accountStatusOption)>{{ $accountStatusOption }}</option>
                                @endforeach
                            </select>
                           </div>

                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
                            <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>
</body>
</html>
