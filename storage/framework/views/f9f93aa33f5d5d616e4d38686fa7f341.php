<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - RFINSIDE</title>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js']); ?>
    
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

<?php echo $__env->make('sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="app-shell">
    <div class="app-shell__content">
        <main class="container edit-page py-4">
            <h1 class="mb-4">Edit User</h1>

            <?php echo $__env->make('partials.feedback-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <form method="POST" action="<?php echo e(route('users.update', $user->id)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="card shadow-lg border-0">
                    <div class="card-body">
                        <div class="row g-3">

                            
                            <div class="col-md-12">
                                <label class="form-label form-label-sm">First Name</label>
                                <input type="text" class="form-control form-control-sm" name="first_name" value="<?php echo e(old('first_name', $user->first_name)); ?>" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label form-label-sm">Middle Name</label>
                                <input type="text" class="form-control form-control-sm" name="middle_name" value="<?php echo e(old('middle_name', $user->middle_name)); ?>">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label form-label-sm">Last Name</label>
                                <input type="text" class="form-control form-control-sm" name="last_name" value="<?php echo e(old('last_name', $user->last_name)); ?>" required>
                            </div>
                            <div class="col-md-12">
                                <label for="" class="form-label form-label-sm">Employee ID</label>
                                <input type="text" class="form-control form-control-sm" name="employee_ID" value="<?php echo e(old('empoyee_ID', $user->employee_ID)); ?>" required>
                            </div>

                            
                            <div class="col-md-12">
                                <label class="form-label form-label-sm">Role</label>
                                <select name="role" class="form-select form-select-sm" required>
                                    <?php
                                        $roleLabels = [
                                            2 => 'Dean',
                                            3 => 'Assistant Dean',
                                            4 => 'Faculty',
                                            5 => 'Program Head',
                                        ];
                                    ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roleLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleId => $roleName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($roleId); ?>" <?php echo e((string)old('role', $user->role) === (string)$roleId ? 'selected' : ''); ?>>
                                            <?php echo e($roleName); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>

                            
<div class="col-md-12">
    <label for="AcademicRank" class="form-label">Academic Rank</label>
        <input type="text" class="form-control form-control-sm" value="<?php echo e(old('Academic Rank', $user->Academic_rank)); ?>">
   <br>
        <label for="Advisoryclass" class="form-label">Advisory Class</label>
    <input type="text" class="form-control form-control-sm" value="<?php echo e(old('Advisory_class', $user->Advisory_class)); ?>">
    <br>
    <label for="" class="form-label">Advisory Count</label>
    <input type="text" class="form-control form-control-sm" value="<?php echo e(old('classr_count', $user->class_count)); ?>">
</div>
                            
                           <div class="col-md-12">
                            <label class="form-label form-label-sm">Status</label>
                            <select name="acc_status" class="form-select form-select-sm">
                                <?php
                                    $accountStatusOptions = [
                                        'Present', 'Absent', 'On leave', 'Sick leave', 'Official Business leave',
                                        'Vacation leave', 'Maternity leave', 'Paternity leave', 'Special privilege leave',
                                        'Special Leave benefit for women', 'Special emergency Calamity leave',
                                        '10-day VAWC leave', 'Solo parent leave', 'Study leave', 'Adoption leave', 'Parental leave',
                                        'Business Leave', 'Vacation', 'Active',
                                    ];
                                    $selectedAccountStatus = old('acc_status', $user->acc_status);
                                ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedAccountStatus && !in_array($selectedAccountStatus, $accountStatusOptions, true)): ?>
                                    <option value="<?php echo e($selectedAccountStatus); ?>" selected><?php echo e($selectedAccountStatus); ?></option>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $accountStatusOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $accountStatusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($accountStatusOption); ?>" <?php if($selectedAccountStatus === $accountStatusOption): echo 'selected'; endif; ?>><?php echo e($accountStatusOption); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                           </div>

                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary btn-sm">Back</a>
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
<?php /**PATH /Volumes/shared file/4th year/capstone project/RFInsiDe/resources/views/users/edit.blade.php ENDPATH**/ ?>