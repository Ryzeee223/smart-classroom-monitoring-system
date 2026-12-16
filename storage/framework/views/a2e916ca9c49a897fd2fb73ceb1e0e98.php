<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('logged_in')): ?>
    <?php
        $appHeaderUser = \App\Models\users::find(session('user_id'));
        $appHeaderName = trim(implode(' ', array_filter([
            $appHeaderUser?->first_name,
            $appHeaderUser?->middle_name,
            $appHeaderUser?->last_name,
        ]))) ?: 'User';
        $appHeaderRoles = [
            1 => 'Admin',
            2 => 'Dean',
            3 => 'Faculty',
            4 => 'Program Head',
        ];
        $appHeaderRoleId = (int) ($appHeaderUser?->role ?? session('user_role') ?? 0);
        $appHeaderRole = $appHeaderRoles[$appHeaderRoleId] ?? 'Unknown';
        $appHeaderCollege = $appHeaderUser?->college_id
            ? \App\Models\college::find($appHeaderUser->college_id)
            : null;
        $appHeaderCollegeName = $appHeaderCollege?->abbreviation ?: $appHeaderCollege?->college_name;
        $appHeaderPictureUrl = null;

        if ($appHeaderUser && !empty($appHeaderUser->profile_picture_mime)) {
            $appHeaderPictureUrl = route('profile.picture', [
                'user' => $appHeaderUser->id,
                'v' => $appHeaderUser->updated_at?->timestamp,
            ]);
        } elseif ($appHeaderUser && is_string($appHeaderUser->profile_picture) && $appHeaderUser->profile_picture !== '') {
            $appHeaderPicture = $appHeaderUser->profile_picture;
            $appHeaderPictureUrl = str_contains($appHeaderPicture, 'profile_pictures/')
                ? asset('storage/' . ltrim($appHeaderPicture, '/'))
                : asset('storage/profile_pictures/' . ltrim($appHeaderPicture, '/'));
        }

        $appHeaderProfileDetails = [
            'Employee ID' => $appHeaderUser?->employee_ID,
            'College' => $appHeaderCollegeName,
            'Account Status' => $appHeaderUser?->acc_status,
            'Employment Status' => $appHeaderUser?->employment_status,
        ];
        $appHeaderModalId = 'appHeaderProfileModal-' . \Illuminate\Support\Str::uuid();
        $appHeaderTerm = \App\Models\Report::activeTerm();
        $profileUpdateModalId = request()->routeIs('profile')
            ? 'updateProfileNameModal'
            : 'updateProfileNameModal-' . \Illuminate\Support\Str::uuid();
        $profileRequestModalId = request()->routeIs('profile')
            ? 'requestLetterModal'
            : 'requestLetterModal-' . \Illuminate\Support\Str::uuid();
        $profileRequestConfirmationModalId = request()->routeIs('profile')
            ? 'requestConfirmationModal'
            : 'requestConfirmationModal-' . \Illuminate\Support\Str::uuid();
        $profileRequestFormId = 'profileRequestForm-' . \Illuminate\Support\Str::uuid();
        $profilePicturePreviewId = 'profilePicturePreview-' . \Illuminate\Support\Str::uuid();
        $profilePictureInputId = 'profilePictureInput-' . \Illuminate\Support\Str::uuid();
        $profileFirstNameInputId = 'profileFirstName-' . \Illuminate\Support\Str::uuid();
        $profileMiddleNameInputId = 'profileMiddleName-' . \Illuminate\Support\Str::uuid();
        $profileLastNameInputId = 'profileLastName-' . \Illuminate\Support\Str::uuid();
        $profileEmployeeIdInputId = 'profileEmployeeId-' . \Illuminate\Support\Str::uuid();
        $profileRequestLetterInputId = 'profileRequestLetter-' . \Illuminate\Support\Str::uuid();
        $profileRequestReasonInputId = 'profileRequestReason-' . \Illuminate\Support\Str::uuid();
        $profileRequestConfirmLetterId = 'profileRequestConfirmLetter-' . \Illuminate\Support\Str::uuid();
        $profileRequestConfirmReasonId = 'profileRequestConfirmReason-' . \Illuminate\Support\Str::uuid();
        $profileRequestConfirmButtonId = 'profileRequestConfirmButton-' . \Illuminate\Support\Str::uuid();
        $profileRequestGoBackButtonId = 'profileRequestGoBackButton-' . \Illuminate\Support\Str::uuid();
    ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!request()->routeIs('profile')): ?>
    <style>
        body {
            padding-top: 76px;
        }

        .app-header {
            position: fixed;
            z-index: 1020;
            top: 1rem;
            right: 1.5rem;
            max-width: calc(100vw - 2rem);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
            padding: 0;
        }

        .app-header__notifications {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            flex: 0 0 auto;
            padding: 0;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(46, 111, 181, 0.14);
            color: #1d2a2a;
            box-shadow: 0 10px 24px rgba(20, 42, 55, 0.14);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .app-header__notifications:focus-visible {
            outline: 3px solid rgba(46, 111, 181, 0.35);
            outline-offset: 2px;
        }

        .app-header__notifications:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(20, 42, 55, 0.18);
        }

        .app-header__profile-trigger {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            height: 60px;
            padding: 0.4rem 0.8rem;
            border: 1px solid rgba(46, 111, 181, 0.14);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.96);
            color: #1d6a47;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(20, 42, 55, 0.14);
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .app-header__profile-trigger:hover,
        .app-header__profile-trigger:focus-visible {
            transform: translateY(-1px);
            background: #fff;
            box-shadow: 0 12px 26px rgba(20, 42, 55, 0.18);
        }

        .app-header__profile-picture {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border: 2px solid rgba(47, 143, 98, 0.28);
            border-radius: 50%;
            object-fit: cover;
        }

        .app-header__identity {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.2rem;
            min-width: 0;
            max-width: min(45vw, 240px);
        }

        .app-header__name {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.2;
        }

        .app-header__role {
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
            background: rgba(47, 143, 98, 0.1);
            color: #1d6a47;
            font-size: 0.72rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .app-header__term {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            height: 60px;
            max-width: 180px;
            padding: 0 1rem;
            border: 1px solid rgba(46, 111, 181, 0.14);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.96);
            color: #1d2a2a;
            box-shadow: 0 10px 24px rgba(20, 42, 55, 0.14);
        }

        .app-header__term-icon {
            font-size: 1.1rem;
            line-height: 1;
        }

        .app-header__term-details {
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
            line-height: 1.2;
        }

        .app-header__term-school-year {
            font-size: 0.82rem;
            font-weight: 700;
        }

        .app-header__term-semester {
            color: #5e6d71;
            font-size: 0.74rem;
        }

        .app-header__logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            height: 60px;
            padding: 0 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 10px 24px rgba(20, 42, 55, 0.14);
        }

        body[data-theme="dark"] .app-header__profile-trigger {
            color: #e2e8f0;
            background: rgba(17, 24, 39, 0.96);
            border-color: rgba(148, 163, 184, 0.22);
            box-shadow: 0 10px 24px rgba(2, 6, 23, 0.4);
        }

        body[data-theme="dark"] .app-header__role {
            background: rgba(110, 231, 168, 0.14);
            color: #86efac;
        }

        body[data-theme="dark"] .app-header__term {
            background: rgba(17, 24, 39, 0.96);
            border-color: rgba(148, 163, 184, 0.22);
            color: #e2e8f0;
            box-shadow: 0 10px 24px rgba(2, 6, 23, 0.4);
        }

        body[data-theme="dark"] .app-header__term-semester {
            color: #cbd5e1;
        }

        body[data-theme="dark"] .app-header__notifications {
            background: rgba(17, 24, 39, 0.96);
            border-color: rgba(148, 163, 184, 0.22);
            color: #e2e8f0;
            box-shadow: 0 10px 24px rgba(2, 6, 23, 0.4);
        }

        body[data-theme="dark"] .app-header__notifications .notification-icon {
            filter: none !important;
        }

        body[data-theme="dark"] .app-header__logout {
            background: rgba(17, 24, 39, 0.96);
            box-shadow: 0 10px 24px rgba(2, 6, 23, 0.4);
        }

        body[data-theme="dark"] .app-header__profile-trigger:hover,
        body[data-theme="dark"] .app-header__profile-trigger:focus-visible {
            background: #1f2937;
            box-shadow: 0 12px 26px rgba(2, 6, 23, 0.5);
        }

        body[data-theme="dark"] .app-header__notifications:hover {
            box-shadow: 0 12px 26px rgba(2, 6, 23, 0.5);
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 76px;
            }

            .app-header {
                top: 0.75rem;
                right: 0.75rem;
            }

            .app-header__identity {
                max-width: 20vw;
            }

            .app-header__term {
                max-width: 160px;
                padding: 0 0.75rem;
            }

            .app-header__profile-trigger {
                gap: 0.5rem;
                padding: 0.3rem 0.65rem;
            }

            .app-header__profile-picture {
                width: 38px;
                height: 38px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding-top: 140px;
            }

            .app-header {
                flex-wrap: wrap;
                width: calc(100vw - 1.5rem);
                row-gap: 0.4rem;
            }
        }
    </style>

    <header class="app-header">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($appHeaderRoleId, [2, 3, 4], true)): ?>
            <button
                type="button"
                class="notifications-trigger app-header__notifications btn btn-light btn-sm rounded-circle"
                aria-label="Open notifications"
                aria-haspopup="dialog"
                aria-controls="notificationsModal"
                aria-expanded="false"
                title="Notifications"
                data-notifications-url="<?php echo e(route('notifications.modal')); ?>"
            >
                <span aria-hidden="true" class="notification-icon" style="filter: grayscale(1) brightness(0);">🔔</span>
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <button
            type="button"
            class="app-header__profile-trigger"
            data-bs-toggle="modal"
            data-bs-target="#<?php echo e($appHeaderModalId); ?>"
            aria-haspopup="dialog"
            aria-label="View profile for <?php echo e($appHeaderName); ?>"
        >
            <img
                class="app-header__profile-picture"
                src="<?php echo e($appHeaderPictureUrl ?? asset('images/default-avatar.png')); ?>"
                alt=""
            >
            <span class="app-header__identity">
                <span class="app-header__name"><?php echo e($appHeaderName); ?></span>
                <span class="app-header__role"><?php echo e($appHeaderRole); ?></span>
            </span>
        </button>
        <div class="app-header__term" aria-label="Active school year and semester">
            <span class="app-header__term-icon" aria-hidden="true">📅</span>
            <span class="app-header__term-details">
                <span class="app-header__term-school-year"><?php echo e($appHeaderTerm?->school_year ?? 'School year not set'); ?></span>
                <span class="app-header__term-semester"><?php echo e($appHeaderTerm?->semester ?? 'Semester not set'); ?></span>
            </span>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="app-header__logout btn btn-outline-danger" aria-label="Logout" title="Logout">
                <span aria-hidden="true">⏻</span>
                <span>Logout</span>
            </button>
        </form>
    </header>

    <div class="modal fade" id="<?php echo e($appHeaderModalId); ?>" tabindex="-1" aria-labelledby="<?php echo e($appHeaderModalId); ?>Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="<?php echo e($appHeaderModalId); ?>Label">Profile</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <img
                            src="<?php echo e($appHeaderPictureUrl ?? asset('images/default-avatar.png')); ?>"
                            alt="Profile picture for <?php echo e($appHeaderName); ?>"
                            class="rounded-circle mb-3"
                            style="width: 128px; height: 128px; object-fit: cover;"
                        >
                        <h3 class="h5 mb-1"><?php echo e($appHeaderName); ?></h3>
                    </div>
                    <dl class="row mb-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $appHeaderProfileDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="col-12 col-md-6 mb-3">
                                <dt class="text-muted small"><?php echo e($label); ?></dt>
                                <dd class="mb-0"><?php echo e(filled($value) ? $value : 'Not provided'); ?></dd>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-primary"
                        data-app-modal-target="<?php echo e($profileUpdateModalId); ?>"
                    >Update Profile</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($appHeaderRoleId, [2, 3, 4], true)): ?>
                        <button
                            type="button"
                            class="btn btn-outline-primary"
                            data-app-modal-target="<?php echo e($profileRequestModalId); ?>"
                        >Request Letter</button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <a href="<?php echo e(route('profile')); ?>" class="btn btn-outline-primary">View full profile</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php echo $__env->make('partials.profile-action-modals', [
        'appHeaderUser' => $appHeaderUser,
        'appHeaderPictureUrl' => $appHeaderPictureUrl,
        'appHeaderRoleId' => $appHeaderRoleId,
        'profileUpdateModalId' => $profileUpdateModalId,
        'profileRequestModalId' => $profileRequestModalId,
        'profileRequestConfirmationModalId' => $profileRequestConfirmationModalId,
        'profileRequestFormId' => $profileRequestFormId,
        'profilePicturePreviewId' => $profilePicturePreviewId,
        'profilePictureInputId' => $profilePictureInputId,
        'profileFirstNameInputId' => $profileFirstNameInputId,
        'profileMiddleNameInputId' => $profileMiddleNameInputId,
        'profileLastNameInputId' => $profileLastNameInputId,
        'profileEmployeeIdInputId' => $profileEmployeeIdInputId,
        'profileRequestLetterInputId' => $profileRequestLetterInputId,
        'profileRequestReasonInputId' => $profileRequestReasonInputId,
        'profileRequestConfirmLetterId' => $profileRequestConfirmLetterId,
        'profileRequestConfirmReasonId' => $profileRequestConfirmReasonId,
        'profileRequestConfirmButtonId' => $profileRequestConfirmButtonId,
        'profileRequestGoBackButtonId' => $profileRequestGoBackButtonId,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        window.rfinsidePortalModal = window.rfinsidePortalModal || function (modal) {
            if (modal && modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
        };

        if (!window.rfinsideModalPortalBound) {
            window.rfinsideModalPortalBound = true;
            document.addEventListener('click', function (event) {
                const trigger = event.target instanceof Element
                    ? event.target.closest('.app-header__profile-trigger[data-bs-toggle="modal"][data-bs-target]')
                    : null;
                if (!trigger) return;

                const selector = trigger.getAttribute('data-bs-target');
                if (!selector || !selector.startsWith('#')) return;

                const targetModal = document.getElementById(selector.slice(1));
                if (targetModal && targetModal.classList.contains('modal')) {
                    window.rfinsidePortalModal(targetModal);
                }
            }, true);
        }

        if (!window.rfinsideProfileActionListenerBound) {
            window.rfinsideProfileActionListenerBound = true;
            document.addEventListener('click', function (event) {
                const trigger = event.target.closest('[data-app-modal-target]');
                if (!trigger) return;

                const targetId = trigger.dataset.appModalTarget;
                const targetModal = document.getElementById(targetId);
                if (!targetModal) {
                    console.error('Profile action modal was not found:', targetId);
                    return;
                }

                const currentModal = trigger.closest('.modal.show');
                const showTarget = function () {
                    window.rfinsidePortalModal(targetModal);
                    bootstrap.Modal.getOrCreateInstance(targetModal).show();
                };

                if (!currentModal || currentModal === targetModal) {
                    showTarget();
                    return;
                }

                currentModal.addEventListener('hidden.bs.modal', showTarget, { once: true });
                bootstrap.Modal.getOrCreateInstance(currentModal).hide();
            });
        }
    </script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Volumes/shared file/4th year/capstone project/RFInsiDe/resources/views/partials/app-header.blade.php ENDPATH**/ ?>