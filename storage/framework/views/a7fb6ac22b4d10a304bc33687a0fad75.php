<div class="modal fade" id="<?php echo e($profileUpdateModalId); ?>" tabindex="-1" aria-labelledby="<?php echo e($profileUpdateModalId); ?>Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="<?php echo e(route('profile.name.update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="<?php echo e($profileUpdateModalId); ?>Label">Update Profile</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 text-center">
                    <img
                        id="<?php echo e($profilePicturePreviewId); ?>"
                        src="<?php echo e($appHeaderPictureUrl ?? asset('images/default-avatar.png')); ?>"
                        alt="Profile picture preview"
                        class="rounded-circle mb-2"
                        style="width: 120px; height: 120px; object-fit: cover;"
                    >
                    <label for="<?php echo e($profilePictureInputId); ?>" class="form-label d-block text-start">Profile picture <span class="text-muted">(optional)</span></label>
                    <input
                        type="file"
                        class="form-control <?php $__errorArgs = ['profile_picture'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        id="<?php echo e($profilePictureInputId); ?>"
                        name="profile_picture"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >
                    <div class="form-text text-start">JPG, PNG, or WebP. Maximum file size: 2 MB. Leave empty to keep your current picture.</div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['profile_picture'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback d-block text-start"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="<?php echo e($profileFirstNameInputId); ?>" class="form-label">First name</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="<?php echo e($profileFirstNameInputId); ?>" name="first_name" value="<?php echo e(old('first_name', $appHeaderUser?->first_name ?? '')); ?>" maxlength="100" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="<?php echo e($profileMiddleNameInputId); ?>" class="form-label">Middle name</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['middle_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="<?php echo e($profileMiddleNameInputId); ?>" name="middle_name" value="<?php echo e(old('middle_name', $appHeaderUser?->middle_name ?? '')); ?>" maxlength="100" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['middle_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="<?php echo e($profileLastNameInputId); ?>" class="form-label">Last name</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="<?php echo e($profileLastNameInputId); ?>" name="last_name" value="<?php echo e(old('last_name', $appHeaderUser?->last_name ?? '')); ?>" maxlength="100" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="mb-0">
                    <label for="<?php echo e($profileEmployeeIdInputId); ?>" class="form-label">Employee ID</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['employee_ID'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="<?php echo e($profileEmployeeIdInputId); ?>" name="employee_ID" value="<?php echo e(old('employee_ID', $appHeaderUser?->employee_ID ?? '')); ?>" maxlength="100" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['employee_ID'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Profile</button>
            </div>
        </form>
    </div>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($appHeaderRoleId, [2, 3, 4], true)): ?>
    <div class="modal fade" id="<?php echo e($profileRequestModalId); ?>" tabindex="-1" aria-labelledby="<?php echo e($profileRequestModalId); ?>Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="<?php echo e($profileRequestFormId); ?>" action="<?php echo e(route('profile.request.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="<?php echo e($profileRequestModalId); ?>Label">Request Letter</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Submit a request letter to the Dean.</p>
                    <div class="mb-3">
                        <label for="<?php echo e($profileRequestLetterInputId); ?>" class="form-label">Your request</label>
                        <input
                            type="text"
                            name="letter"
                            id="<?php echo e($profileRequestLetterInputId); ?>"
                            class="form-control <?php $__errorArgs = ['letter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('letter')); ?>"
                            placeholder="State your request here..."
                            maxlength="255"
                            required
                        >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['letter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div>
                        <label for="<?php echo e($profileRequestReasonInputId); ?>" class="form-label">Select option</label>
                        <select name="reason" id="<?php echo e($profileRequestReasonInputId); ?>" class="form-select <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="" disabled <?php if(old('reason') === null): echo 'selected'; endif; ?>>Select option</option>
                            <option value="Sick leave" <?php if(old('reason') === 'Sick leave'): echo 'selected'; endif; ?>>Sick leave</option>
                            <option value="official business leave" <?php if(old('reason') === 'official business leave'): echo 'selected'; endif; ?>>Official Business leave</option>
                            <option value="vacation leave" <?php if(old('reason') === 'vacation leave'): echo 'selected'; endif; ?>>Vacation leave</option>
                            <option value="maternity leave" <?php if(old('reason') === 'maternity leave'): echo 'selected'; endif; ?>>Maternity leave</option>
                            <option value="paternity leave" <?php if(old('reason') === 'paternity leave'): echo 'selected'; endif; ?>>Paternity leave</option>
                            <option value="Special privilege leave" <?php if(old('reason') === 'Special privilege leave'): echo 'selected'; endif; ?>>Special Privilege leave</option>
                            <option value="Special Leave benefit for women" <?php if(old('reason') === 'Special Leave benefit for women'): echo 'selected'; endif; ?>>Special leave benefit for women</option>
                            <option value="Special emergency Calamity leave" <?php if(old('reason') === 'Special emergency Calamity leave'): echo 'selected'; endif; ?>>Special emergency Calamity leave</option>
                            <option value="10-day VAWC leave" <?php if(old('reason') === '10-day VAWC leave'): echo 'selected'; endif; ?>>10-day VAWC leave</option>
                            <option value="Solo parent leave" <?php if(old('reason') === 'Solo parent leave'): echo 'selected'; endif; ?>>Solo parent leave</option>
                            <option value="Study leave" <?php if(old('reason') === 'Study leave'): echo 'selected'; endif; ?>>Study leave</option>
                            <option value="Adoption leave" <?php if(old('reason') === 'Adoption leave'): echo 'selected'; endif; ?>>Adoption leave</option>
                            <option value="Parental leave" <?php if(old('reason') === 'Parental leave'): echo 'selected'; endif; ?>>Parental leave</option>
                            <option value="other" <?php if(old('reason') === 'other'): echo 'selected'; endif; ?>>Other</option>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Request</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="<?php echo e($profileRequestConfirmationModalId); ?>" tabindex="-1" aria-labelledby="<?php echo e($profileRequestConfirmationModalId); ?>Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="<?php echo e($profileRequestConfirmationModalId); ?>Label">Confirm Request</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Please double-check your request before sending.</p>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Your Request</dt>
                        <dd class="col-sm-8" id="<?php echo e($profileRequestConfirmLetterId); ?>">-</dd>
                        <dt class="col-sm-4">Reason</dt>
                        <dd class="col-sm-8" id="<?php echo e($profileRequestConfirmReasonId); ?>">-</dd>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="<?php echo e($profileRequestGoBackButtonId); ?>">Go Back</button>
                    <button type="button" class="btn btn-primary" id="<?php echo e($profileRequestConfirmButtonId); ?>">Confirm and Send</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById(<?php echo json_encode($profileRequestFormId, 15, 512) ?>);
            const requestModalElement = document.getElementById(<?php echo json_encode($profileRequestModalId, 15, 512) ?>);
            const confirmationModalElement = document.getElementById(<?php echo json_encode($profileRequestConfirmationModalId, 15, 512) ?>);
            if (!form || !requestModalElement || !confirmationModalElement) return;

            const requestModal = bootstrap.Modal.getOrCreateInstance(requestModalElement);
            const confirmationModal = bootstrap.Modal.getOrCreateInstance(confirmationModalElement);
            const confirmButton = document.getElementById(<?php echo json_encode($profileRequestConfirmButtonId, 15, 512) ?>);
            const goBackButton = document.getElementById(<?php echo json_encode($profileRequestGoBackButtonId, 15, 512) ?>);
            let requestConfirmed = false;

            form.addEventListener('submit', function (event) {
                if (requestConfirmed) {
                    requestConfirmed = false;
                    return;
                }

                event.preventDefault();
                document.getElementById(<?php echo json_encode($profileRequestConfirmLetterId, 15, 512) ?>).textContent =
                    form.querySelector('[name="letter"]').value || 'Not provided';
                document.getElementById(<?php echo json_encode($profileRequestConfirmReasonId, 15, 512) ?>).textContent =
                    form.querySelector('[name="reason"]').selectedOptions[0]?.text || 'Not selected';

                requestModalElement.addEventListener('hidden.bs.modal', function () {
                    window.rfinsidePortalModal(confirmationModalElement);
                    confirmationModal.show();
                }, { once: true });
                requestModal.hide();
            });

            confirmationModalElement.addEventListener('hidden.bs.modal', function () {
                if (requestConfirmed) {
                    form.requestSubmit();
                    return;
                }
                window.rfinsidePortalModal(requestModalElement);
                requestModal.show();
            });

            confirmButton.addEventListener('click', function () {
                requestConfirmed = true;
                confirmationModal.hide();
            });

            goBackButton.addEventListener('click', function () {
                confirmationModal.hide();
            });
        });
    </script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<script>
    window.rfinsideIsElementVisible = window.rfinsideIsElementVisible || function (element) {
        for (let node = element; node && node !== document.body; node = node.parentElement) {
            if (window.getComputedStyle(node).display === 'none') return false;
        }
        return true;
    };

    document.addEventListener('DOMContentLoaded', function () {
        const pictureInput = document.getElementById(<?php echo json_encode($profilePictureInputId, 15, 512) ?>);
        const picturePreview = document.getElementById(<?php echo json_encode($profilePicturePreviewId, 15, 512) ?>);
        if (pictureInput && picturePreview) {
            let previewUrl = null;
            pictureInput.addEventListener('change', function () {
                const file = pictureInput.files?.[0];
                if (!file) return;

                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = URL.createObjectURL(file);
                picturePreview.src = previewUrl;
            });
        }

        <?php if($errors->hasAny(['first_name', 'middle_name', 'last_name', 'employee_ID', 'profile_picture'])): ?>
            const updateModalElement = document.getElementById(<?php echo json_encode($profileUpdateModalId, 15, 512) ?>);
            if (updateModalElement && window.rfinsideIsElementVisible(updateModalElement)) {
                window.rfinsidePortalModal(updateModalElement);
                bootstrap.Modal.getOrCreateInstance(updateModalElement).show();
            }
        <?php endif; ?>

        <?php if($errors->hasAny(['letter', 'reason'])): ?>
            const requestModalElement = document.getElementById(<?php echo json_encode($profileRequestModalId, 15, 512) ?>);
            if (requestModalElement && window.rfinsideIsElementVisible(requestModalElement)) {
                window.rfinsidePortalModal(requestModalElement);
                bootstrap.Modal.getOrCreateInstance(requestModalElement).show();
            }
        <?php endif; ?>
    });
</script>
<?php /**PATH /Volumes/shared file/4th year/capstone project/RFInsiDe/resources/views/partials/profile-action-modals.blade.php ENDPATH**/ ?>