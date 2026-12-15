<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - RFInsiDe</title>
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js']); ?>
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
        <?php echo $__env->make('sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <!-- content -->
    <div class="">

    <div class="flex-grow-1" style="min-width: 0;">

        <!-- nav bar (mobile only) -->
        <div class="d-md-none mb-3">
            <?php echo $__env->make('sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <!-- main content -->
        <main class="">

            <h1 class="mb-4">Users Management</h1>


         <?php echo $__env->make('partials.feedback-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Add Users -->

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
        <div class="card p-3 shadow-lg bg-white border-1 h-100 card" >

            <form action="<?php echo e(route('users.store')); ?>" method="POST">
                 <?php echo csrf_field(); ?>
                <div class="row g-3">
                    
                <?php
                    $sessionRole = (int) (session('user_role') ?? 0);
                    $currentUser = \App\Models\User::find(session('user_id'));
                    $currentCollegeId = (int) ($currentUser?->college_id ?? 0);
                    $currentCollege = $currentCollegeId ? \App\Models\college::find($currentCollegeId) : null;
                    $currentCollegeName = $currentCollege?->college_name ?? '';
                ?>

                <div class="mt-2">
                    

                    <label class="form-label form-label-sm">College</label>

                    <select name="college_id" id="collegeSelect" class="form-select form-select-sm" <?php echo e($sessionRole === 2 ? 'disabled' : ''); ?>>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sessionRole === 2): ?>
                            <option value="<?php echo e($currentCollegeId); ?>" selected>
                                <?php echo e($currentCollegeName ?: 'Assigned college'); ?>

                            </option>
                        <?php else: ?>
                            <option value="" selected>Select College</option>
                            <?php $college = $college ?? collect(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $colleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $collegeId = (int) ($college->id ?? 0);
                                    // Hide the first-created college (id=1) from all user assignment choices.
                                    if ($collegeId === 1) {
                                        continue;
                                    }
                                    $collegeName = $college->college_name ?? $collegeId;
                                    $collegeCode = $college->abbreviation ?? '';
                                    $label = $collegeCode ? $collegeCode . ' - ' . $collegeName : $collegeName;
                                ?>
                                <option value="<?php echo e($collegeId); ?>"><?php echo e($label); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>

                    
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sessionRole === 2): ?>
                        <input type="hidden" name="college_id" value="<?php echo e($currentCollegeId); ?>">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
                
                     <div class="mt-3">
                    <label class="form-label form-label-sm" for="newUserRfidLabel">Assign RFID</label>
                    <input type="hidden" name="RFID_code" id="newUserRfidInput" data-rfid-input value="<?php echo e(old('RFID_code')); ?>">
                    <div class="input-group">
                        <span class="form-control form-control-sm bg-light font-monospace" id="newUserRfidLabel" data-rfid-label aria-live="polite">
                            <?php echo e(old('RFID_code') ?: 'Tap a card on the RFID reader to assign it'); ?>

                        </span>
                        <button class="btn btn-outline-secondary btn-sm" type="button" id="clearNewUserRfid" data-rfid-clear>Clear</button>
                    </div>
                </div>
                
                    <div class="col-md">

                        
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

            
<div class="row g-2 mt-2 d-box">

<div class="col-md-6 justify-content-center">
<label for="eduAttain" class="form-label">Educational Attainment</label>
<input id="eduAttain" type="text" class="form-control form-control-sm" name="educational_attainment" value="<?php echo e(old('educational_attainment')); ?>" placeholder="Enter Educational Attainment">
</div>
<div class="col-md-6 mt-2">
    <label for="acadRank" class="form-label">Academic Rank</label>
<input id="acadRank" type="text" class="form-control form-control-sm" name="Academic_rank" value="<?php echo e(old('Academic_rank')); ?>" placeholder="Enter Academic Rank (e.g. Instructor I)">
</div>

</div>

                
                      <div class="row g-2 mt-2">
                    <div class="col-md">
                        <label class="form-label form-label-sm">Role</label>
                        <select class="form-select form-select-sm" name="role" id="role-lead">
                            <option selected>Select role</option>
                            <?php
                                
                                $myRole = (int) (session('user_role') ?? 0);
                            ?>

                                
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($myRole === 1): ?>
                                
                                <option selected value="2">Dean</option>
                            <?php elseif($myRole === 2): ?>
                                
                                <option value="3">Faculty</option>
                                <option value="4">Program Head</option>
                            <?php else: ?>
                                
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                
                </div>



                <div class="row g-2 mt-2">
                    <div class="col-md">
                        
                        <label class="form-label form-label-sm">Employee ID</label>
                        <input type="text" class="form-control form-control-sm" name="employee_ID" id="employee_ID-lead" placeholder="Enter employee ID">
                    </div>

                    
                    <div class="col-md">
                        <label class="form-label form-label-sm">Email</label>
                        <input type="email" class="form-control form-control-sm" name="email" id="email-lead" placeholder="Enter email">
                    </div>
                </div>
                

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
                        <?php
                            $all_users = collect();
                            $all_users = $all_users->merge($account_users ?? []);
                        ?>

<?php
                            $sessionRole = (int) (session('user_role') ?? 0);
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $all_users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $uRole = (int) ($user->role ?? 0);
                                $isDeanSelf = $sessionRole === 2
                                    && $uRole === 2
                                    && (int) $user->id === (int) (session('user_id') ?? 0);
                                $canView = (
                                    $sessionRole === 1
                                        ? $uRole === 2
                                        : ($sessionRole === 2 && (in_array($uRole, [3,4], true) || $isDeanSelf))
                                );
                            ?>

                            <?php if(!$canView) continue; ?>

                            <tr>
                                <td><?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?></td>
                                <td>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($user->role):
                                        case (1): ?> Admin <?php break; ?>
                                        <?php case (2): ?> Dean <?php break; ?>
                                        <?php case (3): ?> Faculty <?php break; ?>
                                        <?php case (4): ?> Program Head <?php break; ?>
                                        <?php default: ?> Unknown
                                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $accountStatus = strtolower((string) ($user->acc_status ?? ''));
                                    ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($accountStatus === 'present'): ?>
                                        <span class="badge bg-success"><?php echo e($user->acc_status); ?></span>
                                    <?php elseif($accountStatus === 'absent'): ?>
                                        <span class="badge bg-danger"><?php echo e($user->acc_status); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?php echo e($user->acc_status ?? 'N/A'); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                </td>
                                <td>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->RFID_code): ?>
                                        <span class="badge bg-success">Assigned</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Not Assigned</span>   
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="text-center">

                                    
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit" title="Edit" aria-label="Edit"
                                                data-bs-toggle="modal" data-bs-target="#editUserModal<?php echo e($user->id); ?>">
                                            ✏️
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-success"
                                                title="Update IFL information" aria-label="Update IFL information for <?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?>"
                                                data-bs-toggle="modal" data-bs-target="#editIflModal<?php echo e($user->id); ?>">
                                            IFL
                                        </button>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($isDeanSelf)): ?>
                                            <form method="POST" action="<?php echo e(route('users.archive', $user->id)); ?>" onsubmit="return confirm('Archive this user?')" class="m-0">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Archive" aria-label="Archive">🗑</button>
                                            </form>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No User accounts</td>
                        </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $all_users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $uRole = (int) ($user->role ?? 0);
                    $isDeanSelf = $sessionRole === 2
                        && $uRole === 2
                        && (int) $user->id === (int) (session('user_id') ?? 0);
                    $canView = $sessionRole === 1
                        ? $uRole === 2
                        : ($sessionRole === 2 && (in_array($uRole, [3, 4], true) || $isDeanSelf));
                ?>
                <?php if(!$canView) continue; ?>

                <?php
                    $editRfidCode = strtoupper(trim((string) $user->RFID_code));
                    if (in_array($editRfidCode, ['0', 'N/A'], true)) {
                        $editRfidCode = '';
                    }
                ?>

                
                <div class="modal fade" id="editUserModal<?php echo e($user->id); ?>" tabindex="-1" aria-labelledby="editUserModalLabel<?php echo e($user->id); ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <form method="POST" action="<?php echo e(route('users.update', $user->id)); ?>" class="modal-content">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="_edit_user_id" value="<?php echo e($user->id); ?>">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editUserModalLabel<?php echo e($user->id); ?>">Edit User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="first_name_<?php echo e($user->id); ?>" class="form-label">First Name</label>
                                        <input id="first_name_<?php echo e($user->id); ?>" type="text" class="form-control" name="first_name" value="<?php echo e($user->first_name); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="middle_name_<?php echo e($user->id); ?>" class="form-label">Middle Name</label>
                                        <input id="middle_name_<?php echo e($user->id); ?>" type="text" class="form-control" name="middle_name" value="<?php echo e($user->middle_name); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name_<?php echo e($user->id); ?>" class="form-label">Last Name</label>
                                        <input id="last_name_<?php echo e($user->id); ?>" type="text" class="form-control" name="last_name" value="<?php echo e($user->last_name); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="employee_ID_<?php echo e($user->id); ?>" class="form-label">Employee ID</label>
                                        <input id="employee_ID_<?php echo e($user->id); ?>" type="text" class="form-control" name="employee_ID" value="<?php echo e($user->employee_ID); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="role_<?php echo e($user->id); ?>" class="form-label">Role</label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDeanSelf): ?>
                                            <input type="hidden" name="role" value="2">
                                            <input id="role_<?php echo e($user->id); ?>" type="text" class="form-control" value="Dean" readonly>
                                        <?php else: ?>
                                            <select id="role_<?php echo e($user->id); ?>" name="role" class="form-select" required>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [2 => 'Dean', 3 => 'Faculty', 4 => 'Program Head']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleId => $roleName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($roleId); ?>" <?php echo e((int) $user->role === $roleId ? 'selected' : ''); ?>><?php echo e($roleName); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="acc_status_<?php echo e($user->id); ?>" class="form-label">Status</label>
                                        <select id="acc_status_<?php echo e($user->id); ?>" name="acc_status" class="form-select">
                                            <?php
                                                $accountStatusOptions = [
                                                    'Present', 'Absent', 'On leave', 'Sick leave', 'Official Business leave',
                                                    'Vacation leave', 'Maternity leave', 'Paternity leave', 'Special privilege leave',
                                                    'Special Leave benefit for women', 'Special emergency Calamity leave',
                                                    '10-day VAWC leave', 'Solo parent leave', 'Study leave', 'Adoption leave', 'Parental leave',
                                                    'Business Leave', 'Vacation', 'Active',
                                                ];
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $accountStatusOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $accountStatusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($accountStatusOption); ?>" <?php if($user->acc_status === $accountStatusOption): echo 'selected'; endif; ?>><?php echo e($accountStatusOption); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                                    <label class="form-label">RFID card</label>
                                        <input
                                            type="hidden"
                                            name="RFID_code"
                                            id="editRfidInput<?php echo e($user->id); ?>"
                                            data-rfid-input
                                            value="<?php echo e($editRfidCode); ?>"
                                        >
                                        <div class="input-group">
                                            <span
                                                id="editRfidLabel<?php echo e($user->id); ?>"
                                                class="form-control bg-light font-monospace"
                                                data-rfid-label
                                                aria-live="polite"
                                            ><?php echo e($editRfidCode ?: 'No RFID assigned. Tap a card to assign or replace.'); ?></span>
                                            <button type="button" class="btn btn-outline-secondary" data-rfid-clear>Clear</button>
                                        </div>
                                        <div class="form-text">Tap a card on the connected RFID reader to assign or replace this UID.</div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('RFID_code') && (int) old('_edit_user_id') === (int) $user->id): ?>
                                            <div class="invalid-feedback d-block"><?php echo e($errors->first('RFID_code')); ?></div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

                
                <div class="modal fade" id="editIflModal<?php echo e($user->id); ?>" tabindex="-1" aria-labelledby="editIflModalLabel<?php echo e($user->id); ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <form method="POST" action="<?php echo e(route('users.ifl.update', $user->id)); ?>" class="modal-content">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="_ifl_user_id" value="<?php echo e($user->id); ?>">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editIflModalLabel<?php echo e($user->id); ?>">Update IFL Information — <?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-muted small">These details are shown in the faculty member’s Individual Faculty Load.</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="ifl_academic_rank_<?php echo e($user->id); ?>" class="form-label">Academic Rank</label>
                                        <input id="ifl_academic_rank_<?php echo e($user->id); ?>" type="text" class="form-control" name="Academic_rank" value="<?php echo e(old('Academic_rank', $user->Academic_rank)); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_educational_attainment_<?php echo e($user->id); ?>" class="form-label">Educational Attainment</label>
                                        <input id="ifl_educational_attainment_<?php echo e($user->id); ?>" type="text" class="form-control" name="educational_attainment" value="<?php echo e(old('educational_attainment', $user->educational_attainment)); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_scholarship_<?php echo e($user->id); ?>" class="form-label">Scholarship</label>
                                        <input id="ifl_scholarship_<?php echo e($user->id); ?>" type="text" class="form-control" name="scholarship" value="<?php echo e(old('scholarship', $user->scholarship)); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_tutorial_class_<?php echo e($user->id); ?>" class="form-label">Tutorial Class</label>
                                        <input id="ifl_tutorial_class_<?php echo e($user->id); ?>" type="text" class="form-control" name="tutorial_class" value="<?php echo e(old('tutorial_class', $user->tutorial_class)); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_designation_<?php echo e($user->id); ?>" class="form-label">Designation</label>
                                        <input id="ifl_designation_<?php echo e($user->id); ?>" type="text" class="form-control" name="designation" value="<?php echo e(old('designation', $user->designation)); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_employment_status_<?php echo e($user->id); ?>" class="form-label">Employment Status</label>
                                        <input id="ifl_employment_status_<?php echo e($user->id); ?>" type="text" class="form-control" name="employment_status" value="<?php echo e(old('employment_status', $user->employment_status)); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="ifl_advisory_student_organization_<?php echo e($user->id); ?>" class="form-label">Advisory Student Organization</label>
                                        <input id="ifl_advisory_student_organization_<?php echo e($user->id); ?>" type="text" class="form-control" name="advisory_student_organization" value="<?php echo e(old('advisory_student_organization', $user->advisory_student_organization)); ?>">
                                    </div>
                                </div>

                                
                                <hr class="my-4">
                                <h6 class="mb-1">Research Engagement</h6>
                                <p class="text-muted small">Add up to three research entries for the IFL.</p>
                                <?php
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
                                ?>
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
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($researchSlot = 1; $researchSlot <= 3; $researchSlot++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <?php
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
                                                ?>
                                                <tr>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="research_engagements[<?php echo e($researchSlot); ?>][capacity]"
                                                            value="<?php echo e($capacityValue); ?>"
                                                            maxlength="150"
                                                            aria-label="Research capacity <?php echo e($researchSlot); ?>"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="research_engagements[<?php echo e($researchSlot); ?>][research_title]"
                                                            value="<?php echo e($titleValue); ?>"
                                                            maxlength="255"
                                                            aria-label="Research title <?php echo e($researchSlot); ?>"
                                                        >
                                                    </td>
                                                    <td>
                                                        <select
                                                            class="form-select form-select-sm"
                                                            name="research_engagements[<?php echo e($researchSlot); ?>][status]"
                                                            aria-label="Research status <?php echo e($researchSlot); ?>"
                                                        >
                                                            <option value="">Select status</option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $researchStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $researchStatusValue => $researchStatusLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                                <option value="<?php echo e($researchStatusValue); ?>" <?php if($statusValue === $researchStatusValue): echo 'selected'; endif; ?>>
                                                                    <?php echo e($researchStatusLabel); ?>

                                                                </option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
                                                    </td>
                                                </tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                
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
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($extensionSlot = 1; $extensionSlot <= 3; $extensionSlot++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <?php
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
                                                ?>
                                                <tr>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="extension_engagements[<?php echo e($extensionSlot); ?>][capacity]"
                                                            value="<?php echo e($capacityValue); ?>"
                                                            maxlength="150"
                                                            aria-label="Extension capacity <?php echo e($extensionSlot); ?>"
                                                        >
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="text"
                                                            class="form-control form-control-sm"
                                                            name="extension_engagements[<?php echo e($extensionSlot); ?>][activity]"
                                                            value="<?php echo e($activityValue); ?>"
                                                            maxlength="255"
                                                            aria-label="Extension activity <?php echo e($extensionSlot); ?>"
                                                        >
                                                    </td>
                                                    <td>
                                                        <select
                                                            class="form-select form-select-sm"
                                                            name="extension_engagements[<?php echo e($extensionSlot); ?>][status]"
                                                            aria-label="Extension status <?php echo e($extensionSlot); ?>"
                                                        >
                                                            <option value="">Select status</option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $researchStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $researchStatusValue => $researchStatusLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                                <option value="<?php echo e($researchStatusValue); ?>" <?php if($statusValue === $researchStatusValue): echo 'selected'; endif; ?>>
                                                                    <?php echo e($researchStatusLabel); ?>

                                                                </option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
                                                    </td>
                                                </tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php
                                    $storedAdvisoryClassCodes = [
                                        1 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class)),
                                        2 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class_2)),
                                        3 => strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $user->Advisory_class_3)),
                                    ];
                                    $advisoryClassesForUser = ($advisoryClasses ?? collect())->filter(
                                        fn ($advisoryClass) => (int) ($advisoryClass->program?->college_id ?? 0) === (int) $user->college_id
                                    );
                                ?>
                                <h6 class="mt-4 mb-3">Advisory Classes</h6>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                                    1 => ['input' => 'advisory_class_id_1', 'label' => 'Advisory Class 1'],
                                    2 => ['input' => 'advisory_class_id_2', 'label' => 'Advisory Class 2'],
                                    3 => ['input' => 'advisory_class_id_3', 'label' => 'Advisory Class 3'],
                                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot => $advisoryField): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $inputId = $advisoryField['input'] . '_ifl_' . $user->id;
                                        $hasOldSelection = session()->hasOldInput($advisoryField['input']);
                                        $oldSelection = old($advisoryField['input']);
                                    ?>
                                    <div class="mb-3">
                                        <label for="<?php echo e($inputId); ?>" class="form-label"><?php echo e($advisoryField['label']); ?></label>
                                        <select id="<?php echo e($inputId); ?>" name="<?php echo e($advisoryField['input']); ?>" class="form-select">
                                            <option value="" <?php if($hasOldSelection ? $oldSelection === null : $storedAdvisoryClassCodes[$slot] === ''): echo 'selected'; endif; ?>>No advisory class</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $advisoryClassesForUser; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $advisoryClass): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <?php
                                                    $advisoryClassCode = strtoupper(
                                                        $advisoryClass->program->program_abbr
                                                        . $advisoryClass->year_level
                                                        . $advisoryClass->section
                                                    );
                                                    $isSelected = $hasOldSelection
                                                        ? (string) $oldSelection === (string) $advisoryClass->id
                                                        : $storedAdvisoryClassCodes[$slot] === $advisoryClassCode;
                                                ?>
                                                <option value="<?php echo e($advisoryClass->id); ?>" <?php if($isSelected): echo 'selected'; endif; ?>>
                                                    <?php echo e($advisoryClassCode); ?> - <?php echo e($advisoryClass->class_count); ?> students
                                                </option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Save IFL Details</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        </div>
    </div>
        </main>
    </div>
</div>
<?php echo $__env->make('partials.notifications-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</main>

</html>
<?php /**PATH D:\4th year\capstone project\RFInsiDe\resources\views/users.blade.php ENDPATH**/ ?>