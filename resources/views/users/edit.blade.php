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

                             {{-- Academic --}}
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
         <label for="Advisoryclass" class="form-label">Advisory Class</label>
     <input id="Advisoryclass" type="text" class="form-control form-control-sm" name="Advisory_class" value="{{ old('Advisory_class', $user->Advisory_class) }}">
    <br>
     <label for="class_count" class="form-label">Advisory Count</label>
     <input id="class_count" type="number" class="form-control form-control-sm" name="class_count" value="{{ old('class_count', $user->class_count) }}">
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
