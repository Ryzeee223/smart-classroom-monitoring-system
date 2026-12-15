<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile</title>
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js']); ?>
    
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="row">
                <div class="col-md-3 profile-sidebar-column"><?php echo $__env->make('sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>

                <div class="col-md-9 mt-5 profile-content-column">
                    <?php echo $__env->make('partials.feedback-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="card shadow-lg">
                        <div class="card-body">
                            
                                            
                            <div class="d-flex align-items-center gap-3">
                                <?php
                                  
                                    $profileUrl = null;
                                    if (isset($user) && $user && !empty($user->profile_picture_mime)) {
                                        $profileUrl = route('profile.picture', [
                                            'user' => $user->id,
                                            'v' => $user->updated_at?->timestamp,
                                        ]);
                                    } elseif (isset($user) && $user && !empty($user->profile_picture)) {
                                        $pic = $user->profile_picture;

                                        // If it already contains the directory, use it as-is
                                        if (is_string($pic) && str_contains($pic, 'profile_pictures/')) {
                                            $profileUrl = asset('storage/' . ltrim($pic, '/'));
                                        } else {
                                            // Assume it's a filename only
                                            $profileUrl = asset('storage/profile_pictures/' . ltrim((string) $pic, '/'));
                                        }
                                    }
                                ?>

                                <div class="text-center">
                                    <img
                                        src="<?php echo e($profileUrl ?? asset('images/default-avatar.png')); ?>"
                                        alt="Profile picture"
                                        style="width:140px; height:140px; object-fit:cover; border-radius:50%;"
                                    >
                                </div>

                                <div class="flex-grow-1">
                                    <h4 class="mb-1"><?php echo e($user ? ($user->first_name .' '.$user->middle_name .' ' . $user->last_name) : 'Guest'); ?></h4>
                                    <?php
                                        $currentCollegeId = (int) ($user?->college_id ?? 0);
                                        $currentCollege = $currentCollegeId ? \App\Models\college::find($currentCollegeId) : null;
                                        $currentCollegeName = $currentCollege?->abbreviation ?: $currentCollege?->college_name;
                                    ?>
                                    <dl class="row text-muted mb-0">
                                        <div class="col-12 col-sm-6">
                                            <dt>Employee ID</dt>
                                            <dd><?php echo e($user?->employee_ID ?: 'Not provided'); ?></dd>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <dt>College</dt>
                                            <dd><?php echo e($currentCollegeName ?: 'No College Assigned'); ?></dd>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <dt>Account Status</dt>
                                            <dd><?php echo e($AccStatus ?? 'Unknown'); ?></dd>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <dt>Employee Status</dt>
                                            <dd><?php echo e($user?->employment_status ?: 'Not provided'); ?></dd>
                                        </div>
                                    </dl>
                                </div>
                                
                            </div>
                            <hr>
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <button
                                    class="btn btn-primary"
                                    type="button"
                                    data-app-modal-target="updateProfileNameModal"
                                >Update Profile</button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($user) && in_array((int) $user->role, [2, 3, 4], true)): ?>
                                    <button
                                        class="btn btn-outline-primary"
                                        type="button"
                                        data-app-modal-target="requestLetterModal"
                                    >Request Letter</button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <hr>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($user) && in_array((int) $user->role, [2, 3, 4], true)): ?>
                                <div class="mt-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="mb-3">Request History</h4>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($requests) && $requests->count() > 0): ?>
                                                <div class="table-responsive">
                                                    <table class="table table-sm align-middle">
                                                        <thead>
                                                            <tr>
                                                                <th>Letter</th>
                                                                <th>Reason</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                                <tr>
                                                                    <td><?php echo e($r->letter); ?></td>
                                                                    <td><?php echo e($r->reason); ?></td>
                                                                    <?php
                                                                        // DB::table() returns timestamps as strings by default
                                                                        $createdAt = $r->created_at;
                                                                        $createdAtFormatted = null;
                                                                        if (!empty($createdAt)) 
                                                                        {
                                                                            try {
                                                                                $createdAtFormatted = \Carbon\Carbon::parse($createdAt)->format('Y-m-d');
                                                                            } catch (\Throwable $e) {
                                                                                $createdAtFormatted = $createdAt;
                                                                            }
                                                                        }


                                                                    ?>
                                                                    <td><?php echo e($createdAtFormatted ?? '-'); ?></td>
                                                                    <td> <?php echo e($r->status); ?></td>
                                                                </tr>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <hr class="my-4">
                                                <p class="text-muted mb-0">No requests yet.</p>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('partials.notifications-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH D:\4th year\capstone project\RFInsiDe\resources\views/profile.blade.php ENDPATH**/ ?>