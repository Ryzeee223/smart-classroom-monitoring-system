<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - RFInsiDe</title>
    
    @vite(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js'])
    <link rel="stylesheet" href="bootstrap-icons-1.10.5/bootstrap-icons.css">
    
<style>
        
body {
    background:#f5f7fb;
    overflow-x:hidden;
    overflow-y:auto;
}
.dashboard-container {
    padding-top:16px;
    padding-bottom:32px;
}
.dashboard-container .card {
    border:0;
    border-radius:10px;
}
.dashboard-container .card-header {
    border-bottom:1px solid rgba(0,0,0,.06);
}
.dashboard-container .stats-card {
    min-height:132px;
}
        .account-row .col {
            padding: 0.25rem 0.5rem;
        }
        .users-table-scroll {
            max-height: 65vh;
            overflow: auto;
        }
        .users-table-scroll thead {
            position: sticky;
            top: 0;
            z-index: 1;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggles
            ['lead', 'fac'].forEach(suffix => {
                const toggle = document.getElementById('togglePassword-' + suffix);
                const password = document.getElementById('password-' + suffix);
                if (toggle && password) {
                    toggle.addEventListener('click', function () {
                        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                        password.setAttribute('type', type);
                        this.querySelector('i').classList.toggle('bi-eye');
                        this.querySelector('i').classList.toggle('bi-eye-slash');
                    });
                }
            });
        });
    </script>
</head>


    <main role="main" class="page-content">
<div class="container-fluid dashboard-container px-4" >
    <div class="d-none d-md-block app-sidebar">
        @include('sidebar')
    </div>

    <!-- content -->
    <div class="">

    <div class="flex-grow-1" style="min-width: 0;">

        <!-- nav bar (mobile only) -->
        <div class="d-md-none mb-3">
            @include('sidebar')
        </div>

        <!-- main content -->
        <main class="">

            <h1 class="mb-4">Users Management</h1>


         @include('partials.feedback-modal')

    <!-- Add Users -->

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
        <div class="card p-3 shadow-lg bg-white border-1 h-100 card" >

            <form action="{{ route('users.store') }}" method="POST">
                 @csrf
                <div class="row g-3">
                    {{-- college --}}
                @php
                    $sessionRole = (int) (session('user_role') ?? 0);
                    $currentUser = \App\Models\User::find(session('user_id'));
                    $currentCollegeId = (int) ($currentUser?->college_id ?? 0);
                    $currentCollege = $currentCollegeId ? \App\Models\college::find($currentCollegeId) : null;
                    $currentCollegeName = $currentCollege?->college_name ?? '';
                @endphp

                <div class="mt-2">
                    

                    <label class="form-label form-label-sm">College</label>

                    <select name="college_id" id="collegeSelect" class="form-select form-select-sm" {{ $sessionRole === 2 ? 'disabled' : '' }}>
                        @if($sessionRole === 2)
                            <option value="{{ $currentCollegeId }}" selected>
                                {{ $currentCollegeName ?: 'Assigned college' }}
                            </option>
                        @else
                            <option value="" selected>Select College</option>
                            @php $college = $college ?? collect(); @endphp
                            @foreach($colleges as $college)
                                @php
                                    $collegeId = (int) ($college->id ?? 0);
                                    // Hide the first-created college (id=1) from all user assignment choices.
                                    if ($collegeId === 1) {
                                        continue;
                                    }
                                    $collegeName = $college->college_name ?? $collegeId;
                                    $collegeCode = $college->abbreviation ?? '';
                                    $label = $collegeCode ? $collegeCode . ' - ' . $collegeName : $collegeName;
                                @endphp
                                <option value="{{ $collegeId }}">{{ $label }}</option>
                            @endforeach
                        @endif
                    </select>

                    {{-- Dean: lock college_id to their assigned college. --}}
                    {{-- Admin: choose the college for the new user. --}}
                    @if($sessionRole === 2)
                        <input type="hidden" name="college_id" value="{{ $currentCollegeId }}">
                    @endif

                </div>
                {{-- assign rfid --}}
                     <div class="mt-3">
                    @php $newUserRfid = old('_edit_user_id') ? '' : old('RFID_code'); @endphp
                    <div class="form-label form-label-sm">Assign RFID</div>
                    <input type="hidden" name="RFID_code" id="newUserRfidInput" data-rfid-input value="{{ $newUserRfid }}">
                    <div class="input-group">
                        <span class="form-control form-control-sm bg-light font-monospace" id="newUserRfidLabel" data-rfid-label aria-live="polite">
                            {{ $newUserRfid ?: 'Tap a card on the RFID reader to assign it' }}
                        </span>
                        <button class="btn btn-outline-secondary btn-sm" type="button" id="clearNewUserRfid" data-rfid-clear>Clear</button>
                    </div>
                </div>
                {{-- basic info --}}
                    <div class="col-md">

                        {{-- Fill-up form basic info  --}}
                        <label class="form-label form-label-sm">First Name</label>
                        <input type="text" class="form-control form-control-sm" name="first_name" id="first_name-lead" placeholder="Enter first name">
                    </div>
                    <div class="col-md">
                        <label class="form-label form-label-sm">Middle Initial</label>
                        <input type="text" class="form-control form-control-sm" name="middle_name" id="middle_name-lead" placeholder="Enter middle initial">
                    </div>
                    <div class="form-label form-label-sm">Last Name
                    <input type="text" class="form-control form control-sm" name="last_name" id="last_name-lead" placeholder="Enter last name">
                </div>
            
        </div>

            {{-- Educ attain & acad rank --}}
<div class="row g-2 mt-2 d-box">

<div class="col-md-6 justify-content-center">
<label for="eduAttain" class="form-label">Educational Attainment</label>
<input id="eduAttain" type="text" class="form-control form-control-sm" name="educational_attainment" value="{{ old('educational_attainment') }}" placeholder="Enter Educational Attainment">
</div>
<div class="col-md-6 mt-2">
    <label for="acadRank" class="form-label">Academic Rank</label>
<input id="acadRank" type="text" class="form-control form-control-sm" name="Academic_rank" value="{{ old('Academic_rank') }}" placeholder="Enter Academic Rank (e.g. Instructor I)">
</div>

</div>

                {{-- roles --}}
                      <div class="row g-2 mt-2">
                    <div class="col-md">
                        <label class="form-label form-label-sm">Role</label>
                        <select class="form-select form-select-sm" name="role" id="role-lead">
                            <option selected>Select role</option>
                            @php
                                
                                $myRole = (int) (session('user_role') ?? 0);
                            @endphp

                                {{-- admin=1||dean=2||faculty=3||head=4 --}}
                            @if($myRole === 1)
                                {{-- Admin can add: Dean --}}
                                <option selected value="2">Dean</option>
                            @elseif($myRole === 2)
                                {{-- Dean can add: Faculty, Program Head --}}
                                <option value="3">Faculty</option>
                                <option value="4">Program Head</option>
                            @else
                                {{-- Faculty & Program Head cannot add roles --}}
                            @endif
                        </select>
                    </div>
                
                </div>



                <div class="row g-2 mt-2">
                    <div class="col-md">
                        {{-- employee id --}}
                        <label class="form-label form-label-sm">Employee ID</label>
                        <input type="text" class="form-control form-control-sm" name="employee_ID" id="employee_ID-lead" placeholder="Enter employee ID">
                    </div>

                    {{-- email --}}
                    <div class="col-md">
                        <label class="form-label form-label-sm">Email</label>
                        <input type="email" class="form-control form-control-sm" name="email" id="email-lead" placeholder="Enter email">
                    </div>
                </div>
                
{{-- password --}}
                <div class="mt-2">
                    <label class="form-label form-label-sm">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control form-control-sm" name="password" id="password-lead" placeholder="Enter password">
                        <button class="btn btn-outline-secondary btn-sm" type="button" id="togglePassword-lead">
                            
                        </button>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                   

                    
                </div>
                <div class="col-md d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm w-100 h-100">Create User</button>
                    </div>
               
                    <div class="row g-2 mt-2" id="adminCourseRow" style="display:none;">
                    
                </div>

                <script>
                    (function() {
                        const roleSelect = document.getElementById('role-lead');
                        const adminCourseRow = document.getElementById('adminCourseRow');
                        const toggleAdminCourse = () => {
                            if (!roleSelect || !adminCourseRow) return;
                            adminCourseRow.style.display = (roleSelect.value === '1') ? 'block' : 'none';
                        };
                        if (roleSelect) roleSelect.addEventListener('change', toggleAdminCourse);
                        toggleAdminCourse();

                        
                        adminCourseRow.style.display = (roleSelect.value === '1') ? 'block' : 'none';
                    })();

                    document.addEventListener('DOMContentLoaded', function () {
                        const createRfidInput = document.getElementById('newUserRfidInput');
                        const createRfidLabel = document.getElementById('newUserRfidLabel');
                        const emptyRfidMessage = 'No RFID assigned. Tap a card to assign or replace.';

                        document.querySelectorAll('[data-rfid-clear]').forEach(function (clearButton) {
                            clearButton.addEventListener('click', function () {
                                const form = clearButton.closest('form');
                                const input = form?.querySelector('[data-rfid-input]');
                                const label = form?.querySelector('[data-rfid-label]');
                                if (!input || !label) return;

                                input.value = '';
                                label.textContent = emptyRfidMessage;
                            });
                        });

                        function getActiveRfidTarget() {
                            const activeModal = document.querySelector('.modal.show');
                            if (activeModal) {
                                if (!activeModal.id.startsWith('editUserModal')) return null;

                                const input = activeModal.querySelector('[data-rfid-input]');
                                const label = activeModal.querySelector('[data-rfid-label]');
                                return input && label ? { input: input, label: label } : null;
                            }

                            return createRfidInput && createRfidLabel
                                ? { input: createRfidInput, label: createRfidLabel }
                                : null;
                        }

                        let scanRequestPending = false;
                        async function readScannedRfid() {
                            if (scanRequestPending || !getActiveRfidTarget()) return;
                            scanRequestPending = true;

                            try {
                                const response = await fetch('/api/check-latest-assignment', { cache: 'no-store' });
                                if (!response.ok) throw new Error(`RFID scan check failed: ${response.status}`);
                                const data = await response.json();
                                const target = getActiveRfidTarget();
                                const uid = typeof data.uid === 'string' ? data.uid.trim().toUpperCase() : '';

                                if (target && uid && !['0', 'N/A'].includes(uid)) {
                                    target.input.value = uid;
                                    target.label.textContent = uid;
                                }
                            } catch (error) {
                                console.error('Unable to read the RFID scanner:', error);
                                const target = getActiveRfidTarget();
                                if (target && !target.input.value) target.label.textContent = 'Unable to read scanner';
                            } finally {
                                scanRequestPending = false;
                            }
                        }

                        readScannedRfid();
                        window.setInterval(readScannedRfid, 2000);

                        document.querySelectorAll('.modal[id^="editUserModal"]').forEach(function (modal) {
                            modal.addEventListener('shown.bs.modal', readScannedRfid);
                        });
                    });
                </script>
         </form>
        </div>
        </div>
        <div class="col-lg-6">
        <div class="card p-3 shadow-lg bg-white border-1 h-100 card">
            <h5 class="mb-3 d-flex justify-content-between align-items-center">
                User Accounts
               
            </h5>
            <div class="table-responsive users-table-scroll mb-0">
                <table class="table table-hover table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>RFID UID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $all_users = collect();
                            $all_users = $all_users->merge($account_users ?? []);
                        @endphp

@php
                            $sessionRole = (int) (session('user_role') ?? 0);
                        @endphp

                        @forelse($all_users as $user)
                            @php
                                $uRole = (int) ($user->role ?? 0);
                                $isDeanSelf = $sessionRole === 2
                                    && $uRole === 2
                                    && (int) $user->id === (int) (session('user_id') ?? 0);
                                $canView = (
                                    $sessionRole === 1
                                        ? $uRole === 2
                                        : ($sessionRole === 2 && (in_array($uRole, [3,4], true) || $isDeanSelf))
                                );
                            @endphp

                            @continue(!$canView)

                            <tr>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td>
                                    @switch($user->role)
                                        @case(1) Admin @break
                                        @case(2) Dean @break
                                        @case(3) Faculty @break
                                        @case(4) Program Head @break
                                        @default Unknown
                                    @endswitch
                                </td>
                                <td>
                                    @php
                                        $accountStatus = strtolower((string) ($user->acc_status ?? ''));
                                    @endphp
                                    @if ($accountStatus === 'present')
                                        <span class="badge bg-success">{{ $user->acc_status }}</span>
                                    @elseif ($accountStatus === 'absent')
                                        <span class="badge bg-danger">{{ $user->acc_status }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $user->acc_status ?? 'N/A' }}</span>
                                    @endif

                                </td>
                                <td>
                                    @if($user->RFID_code)
                                        <span class="badge bg-success">Assigned</span>
                                    @else
                                        <span class="badge bg-danger">Not Assigned</span>   
                                    @endif
                                </td>
                                <td class="text-center">

                                    {{-- Archive modal --}}
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit" title="Edit" aria-label="Edit"
                                                data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                            ✏️
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-success"
                                                title="Update IFL information" aria-label="Update IFL information for {{ $user->first_name }} {{ $user->last_name }}"
                                                data-bs-toggle="modal" data-bs-target="#editIflModal{{ $user->id }}">
                                            IFL
                                        </button>

                                        @unless($isDeanSelf)
                                            <form method="POST" action="{{ route('users.archive', $user->id) }}" onsubmit="return confirm('Archive this user?')" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Archive" aria-label="Archive">🗑</button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No User accounts</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @foreach($all_users as $user)
                @php
                    $uRole = (int) ($user->role ?? 0);
                    $isDeanSelf = $sessionRole === 2
                        && $uRole === 2
                        && (int) $user->id === (int) (session('user_id') ?? 0);
                    $canView = $sessionRole === 1
                        ? $uRole === 2
                        : ($sessionRole === 2 && (in_array($uRole, [3, 4], true) || $isDeanSelf));
                @endphp
                @continue(!$canView)

                @php
                    $rfidValue = (int) old('_edit_user_id') === (int) $user->id
                        ? old('RFID_code', $user->RFID_code)
                        : $user->RFID_code;
                    $editRfidCode = strtoupper(trim((string) $rfidValue));
                    if (in_array($editRfidCode, ['0', 'N/A'], true)) {
                        $editRfidCode = '';
                    }
                @endphp

                {{-- Update modal --}}
                <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <form method="POST" action="{{ route('users.update', $user->id) }}" class="modal-content">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_edit_user_id" value="{{ $user->id }}">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Edit User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="first_name_{{ $user->id }}" class="form-label">First Name</label>
                                        <input id="first_name_{{ $user->id }}" type="text" class="form-control" name="first_name" value="{{ $user->first_name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="middle_name_{{ $user->id }}" class="form-label">Middle Name</label>
                                        <input id="middle_name_{{ $user->id }}" type="text" class="form-control" name="middle_name" value="{{ $user->middle_name }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name_{{ $user->id }}" class="form-label">Last Name</label>
                                        <input id="last_name_{{ $user->id }}" type="text" class="form-control" name="last_name" value="{{ $user->last_name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="employee_ID_{{ $user->id }}" class="form-label">Employee ID</label>
                                        <input id="employee_ID_{{ $user->id }}" type="text" class="form-control" name="employee_ID" value="{{ $user->employee_ID }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="role_{{ $user->id }}" class="form-label">Role</label>
                                        @if($isDeanSelf)
                                            <input type="hidden" name="role" value="2">
                                            <input id="role_{{ $user->id }}" type="text" class="form-control" value="Dean" readonly>
                                        @else
                                            <select id="role_{{ $user->id }}" name="role" class="form-select" required>
                                                @foreach([2 => 'Dean', 3 => 'Faculty', 4 => 'Program Head'] as $roleId => $roleName)
                                                    <option value="{{ $roleId }}" {{ (int) $user->role === $roleId ? 'selected' : '' }}>{{ $roleName }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>

                                    <div class="col-md-12">
                                        <label for="acc_status_{{ $user->id }}" class="form-label">Status</label>
                                        <select id="acc_status_{{ $user->id }}" name="acc_status" class="form-select">
                                            @php
                                                $accountStatusOptions = [
                                                    'Present', 'Absent', 'On leave', 'Sick leave', 'Official Business leave',
                                                    'Vacation leave', 'Maternity leave', 'Paternity leave', 'Special privilege leave',
                                                    'Special Leave benefit for women', 'Special emergency Calamity leave',
                                                    '10-day VAWC leave', 'Solo parent leave', 'Study leave', 'Adoption leave', 'Parental leave',
                                                    'Business Leave', 'Vacation', 'Active',
                                                ];
                                            @endphp
                                            @foreach($accountStatusOptions as $accountStatusOption)
                                                <option value="{{ $accountStatusOption }}" @selected($user->acc_status === $accountStatusOption)>{{ $accountStatusOption }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-label">RFID card</div>
                                        <input type="hidden" name="RFID_code" id="editRfidInput{{ $user->id }}" data-rfid-input value="{{ $editRfidCode }}">
                                        <div class="input-group">
                                            <span id="editRfidLabel{{ $user->id }}" class="form-control bg-light font-monospace" data-rfid-label aria-live="polite">{{ $editRfidCode ?: 'No RFID assigned. Tap a card to assign or replace.' }}</span>
                                            <button type="button" class="btn btn-outline-secondary" data-rfid-clear>Clear</button>
                                        </div>
                                        <div class="form-text">Tap a card on the connected RFID reader to assign or replace this UID.</div>
                                        @if($errors->has('RFID_code') && (int) old('_edit_user_id') === (int) $user->id)
                                            <div class="invalid-feedback d-block">{{ $errors->first('RFID_code') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- IFL MODAL --}}
                <div class="modal fade" id="editIflModal{{ $user->id }}" tabindex="-1" aria-labelledby="editIflModalLabel{{ $user->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <form method="POST" action="{{ route('users.ifl.update', $user->id) }}" class="modal-content">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_ifl_user_id" value="{{ $user->id }}">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editIflModalLabel{{ $user->id }}">Update IFL Information — {{ $user->first_name }} {{ $user->last_name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-muted small">These details are shown in the faculty member’s Individual Faculty Load.</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="ifl_academic_rank_{{ $user->id }}" class="form-label">Academic Rank</label>
                                        <input id="ifl_academic_rank_{{ $user->id }}" type="text" class="form-control" name="Academic_rank" value="{{ old('Academic_rank', $user->Academic_rank) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_educational_attainment_{{ $user->id }}" class="form-label">Educational Attainment</label>
                                        <input id="ifl_educational_attainment_{{ $user->id }}" type="text" class="form-control" name="educational_attainment" value="{{ old('educational_attainment', $user->educational_attainment) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_scholarship_{{ $user->id }}" class="form-label">Scholarship</label>
                                        <input id="ifl_scholarship_{{ $user->id }}" type="text" class="form-control" name="scholarship" value="{{ old('scholarship', $user->scholarship) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_tutorial_class_{{ $user->id }}" class="form-label">Tutorial Class</label>
                                        <input id="ifl_tutorial_class_{{ $user->id }}" type="text" class="form-control" name="tutorial_class" value="{{ old('tutorial_class', $user->tutorial_class) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_designation_{{ $user->id }}" class="form-label">Designation</label>
                                        <input id="ifl_designation_{{ $user->id }}" type="text" class="form-control" name="designation" value="{{ old('designation', $user->designation) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_employment_status_{{ $user->id }}" class="form-label">Employment Status</label>
                                        <input id="ifl_employment_status_{{ $user->id }}" type="text" class="form-control" name="employment_status" value="{{ old('employment_status', $user->employment_status) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_advisory_student_organization_{{ $user->id }}" class="form-label">Advisory Student Organization</label>
                                        <input id="ifl_advisory_student_organization_{{ $user->id }}" type="text" class="form-control" name="advisory_student_organization" value="{{ old('advisory_student_organization', $user->advisory_student_organization) }}">
                                    </div>
                                </div>

                                {{-- research engagement --}}
                                <hr class="my-4">
                                <h6 class="mb-1">Research Engagement</h6>
                                <p class="text-muted small">Add up to three research entries for the IFL.</p>
                                @php
                                    $researchEngagementsBySlot = $user->researchEngagements->keyBy('slot');
                                    $extensionEngagementsBySlot = $user->extensionEngagements->keyBy('slot');
                                    $isOldIflForUser = (int) old('_ifl_user_id', 0) === (int) $user->id;
                                    $researchStatuses = [
                                        'on-going' => 'On-going',
                                        'finished' => 'Finished',
                                        'presented' => 'Presented',
                                        'published' => 'Published',
                                        'disseminated' => 'Disseminated',
                                    ];
                                @endphp
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Capacity</th>
                                                <th scope="col">Research Title</th>
                                                <th scope="col">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for($researchSlot = 1; $researchSlot <= 3; $researchSlot++)
                                                @php
                                                    $researchEngagement = $researchEngagementsBySlot->get($researchSlot);
                                                    $capacityValue = $isOldIflForUser
                                                        ? old("research_engagements.$researchSlot.capacity", $researchEngagement?->capacity)
                                                        : $researchEngagement?->capacity;
                                                    $titleValue = $isOldIflForUser
                                                        ? old("research_engagements.$researchSlot.research_title", $researchEngagement?->research_title)
                                                        : $researchEngagement?->research_title;
                                                    $statusValue = $isOldIflForUser
                                                        ? old("research_engagements.$researchSlot.status", $researchEngagement?->status)
                                                        : $researchEngagement?->status;
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="research_engagements[{{ $researchSlot }}][capacity]"
                                                            value="{{ $capacityValue }}"
                                                            maxlength="150"
                                                            aria-label="Research capacity {{ $researchSlot }}"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="research_engagements[{{ $researchSlot }}][research_title]"
                                                            value="{{ $titleValue }}"
                                                            maxlength="255"
                                                            aria-label="Research title {{ $researchSlot }}"
                                                        >
                                                    </td>
                                                    <td>
                                                        <select
                                                            class="form-select form-select-sm"
                                                            name="research_engagements[{{ $researchSlot }}][status]"
                                                            aria-label="Research status {{ $researchSlot }}"
                                                        >
                                                            <option value="">Select status</option>
                                                            @foreach($researchStatuses as $researchStatusValue => $researchStatusLabel)
                                                                <option value="{{ $researchStatusValue }}" @selected($statusValue === $researchStatusValue)>
                                                                    {{ $researchStatusLabel }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Extension engagement --}}
                                <hr class="my-4">
                                <h6 class="mb-1">Extension Engagement</h6>
                                <p class="text-muted small">Add up to three extension entries for the IFL.</p>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Capacity</th>
                                                <th scope="col">Extension Activity</th>
                                                <th scope="col">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for($extensionSlot = 1; $extensionSlot <= 3; $extensionSlot++)
                                                @php
                                                    $extensionEngagement = $extensionEngagementsBySlot->get($extensionSlot);
                                                    $capacityValue = $isOldIflForUser
                                                        ? old("extension_engagements.$extensionSlot.capacity", $extensionEngagement?->capacity)
                                                        : $extensionEngagement?->capacity;
                                                    $activityValue = $isOldIflForUser
                                                        ? old("extension_engagements.$extensionSlot.activity", $extensionEngagement?->activity)
                                                        : $extensionEngagement?->activity;
                                                    $statusValue = $isOldIflForUser
                                                        ? old("extension_engagements.$extensionSlot.status", $extensionEngagement?->status)
                                                        : $extensionEngagement?->status;
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="extension_engagements[{{ $extensionSlot }}][capacity]"
                                                            value="{{ $capacityValue }}"
                                                            maxlength="150"
                                                            aria-label="Extension capacity {{ $extensionSlot }}"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="extension_engagements[{{ $extensionSlot }}][activity]"
                                                            value="{{ $activityValue }}"
                                                            maxlength="255"
                                                            aria-label="Extension activity {{ $extensionSlot }}"
                                                        >
                                                    </td>
                                                    <td>
                                                        <select
                                                            class="form-select form-select-sm"
                                                            name="extension_engagements[{{ $extensionSlot }}][status]"
                                                            aria-label="Extension status {{ $extensionSlot }}"
                                                        >
                                                            <option value="">Select status</option>
                                                            @foreach($researchStatuses as $researchStatusValue => $researchStatusLabel)
                                                                <option value="{{ $researchStatusValue }}" @selected($statusValue === $researchStatusValue)>
                                                                    {{ $researchStatusLabel }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>

                                @php
                                    $storedAdvisoryClassCodes = [
                                        1 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class)),
                                        2 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class_2)),
                                        3 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class_3)),
                                    ];
                                    $advisoryClassesForUser = ($advisoryClasses ?? collect())->filter(
                                        fn ($advisoryClass) => (int) ($advisoryClass->program?->college_id ?? 0) === (int) $user->college_id
                                    );
                                @endphp
                                <h6 class="mt-4 mb-3">Advisory Classes</h6>
                                @foreach([
                                    1 => ['input' => 'advisory_class_id_1', 'label' => 'Advisory Class 1'],
                                    2 => ['input' => 'advisory_class_id_2', 'label' => 'Advisory Class 2'],
                                    3 => ['input' => 'advisory_class_id_3', 'label' => 'Advisory Class 3'],
                                ] as $slot => $advisoryField)
                                    @php
                                        $inputId = $advisoryField['input'] . '_ifl_' . $user->id;
                                        $hasOldSelection = session()->hasOldInput($advisoryField['input']);
                                        $oldSelection = old($advisoryField['input']);
                                    @endphp
                                    <div class="mb-3">
                                        <label for="{{ $inputId }}" class="form-label">{{ $advisoryField['label'] }}</label>
                                        <select id="{{ $inputId }}" name="{{ $advisoryField['input'] }}" class="form-select">
                                            <option value="" @selected($hasOldSelection ? $oldSelection === null : $storedAdvisoryClassCodes[$slot] === '')>No advisory class</option>
                                            @foreach($advisoryClassesForUser as $advisoryClass)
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
                                    </div>
                                @endforeach
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Save IFL Details</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        </div>
    </div>
        </main>
    </div>
</div>
@include('partials.notifications-modal')
</main>

</html>
