<div class="modal fade" id="{{ $profileUpdateModalId }}" tabindex="-1" aria-labelledby="{{ $profileUpdateModalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('profile.name.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="{{ $profileUpdateModalId }}Label">Update Profile</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 text-center">
                    <img
                        id="{{ $profilePicturePreviewId }}"
                        src="{{ $appHeaderPictureUrl ?? asset('images/default-avatar.png') }}"
                        alt="Profile picture preview"
                        class="rounded-circle mb-2"
                        style="width: 120px; height: 120px; object-fit: cover;"
                    >
                    <label for="{{ $profilePictureInputId }}" class="form-label d-block text-start">Profile picture <span class="text-muted">(optional)</span></label>
                    <input
                        type="file"
                        class="form-control @error('profile_picture') is-invalid @enderror"
                        id="{{ $profilePictureInputId }}"
                        name="profile_picture"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >
                    <div class="form-text text-start">JPG, PNG, or WebP. Maximum file size: 2 MB. Leave empty to keep your current picture.</div>
                    @error('profile_picture')
                        <div class="invalid-feedback d-block text-start">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="{{ $profileFirstNameInputId }}" class="form-label">First name</label>
                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="{{ $profileFirstNameInputId }}" name="first_name" value="{{ old('first_name', $appHeaderUser?->first_name ?? '') }}" maxlength="100" required>
                    @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="{{ $profileMiddleNameInputId }}" class="form-label">Middle name</label>
                    <input type="text" class="form-control @error('middle_name') is-invalid @enderror" id="{{ $profileMiddleNameInputId }}" name="middle_name" value="{{ old('middle_name', $appHeaderUser?->middle_name ?? '') }}" maxlength="100" required>
                    @error('middle_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="{{ $profileLastNameInputId }}" class="form-label">Last name</label>
                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="{{ $profileLastNameInputId }}" name="last_name" value="{{ old('last_name', $appHeaderUser?->last_name ?? '') }}" maxlength="100" required>
                    @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-0">
                    <label for="{{ $profileEmployeeIdInputId }}" class="form-label">Employee ID</label>
                    <input type="text" class="form-control @error('employee_ID') is-invalid @enderror" id="{{ $profileEmployeeIdInputId }}" name="employee_ID" value="{{ old('employee_ID', $appHeaderUser?->employee_ID ?? '') }}" maxlength="100" required>
                    @error('employee_ID') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Profile</button>
            </div>
        </form>
    </div>
</div>

@if(in_array($appHeaderRoleId, [2, 3, 4], true))
    <div class="modal fade" id="{{ $profileRequestModalId }}" tabindex="-1" aria-labelledby="{{ $profileRequestModalId }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="{{ $profileRequestFormId }}" action="{{ route('profile.request.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="{{ $profileRequestModalId }}Label">Request Letter</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Submit a request letter to the Dean.</p>
                    <div class="mb-3">
                        <label for="{{ $profileRequestLetterInputId }}" class="form-label">Your request</label>
                        <input
                            type="text"
                            name="letter"
                            id="{{ $profileRequestLetterInputId }}"
                            class="form-control @error('letter') is-invalid @enderror"
                            value="{{ old('letter') }}"
                            placeholder="State your request here..."
                            maxlength="255"
                            required
                        >
                        @error('letter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="{{ $profileRequestReasonInputId }}" class="form-label">Select option</label>
                        <select name="reason" id="{{ $profileRequestReasonInputId }}" class="form-select @error('reason') is-invalid @enderror" required>
                            <option value="" disabled @selected(old('reason') === null)>Select option</option>
                            <option value="Sick leave" @selected(old('reason') === 'Sick leave')>Sick leave</option>
                            <option value="official business leave" @selected(old('reason') === 'official business leave')>Official Business leave</option>
                            <option value="vacation leave" @selected(old('reason') === 'vacation leave')>Vacation leave</option>
                            <option value="maternity leave" @selected(old('reason') === 'maternity leave')>Maternity leave</option>
                            <option value="paternity leave" @selected(old('reason') === 'paternity leave')>Paternity leave</option>
                            <option value="Special privilege leave" @selected(old('reason') === 'Special privilege leave')>Special Privilege leave</option>
                            <option value="Special Leave benefit for women" @selected(old('reason') === 'Special Leave benefit for women')>Special leave benefit for women</option>
                            <option value="Special emergency Calamity leave" @selected(old('reason') === 'Special emergency Calamity leave')>Special emergency Calamity leave</option>
                            <option value="10-day VAWC leave" @selected(old('reason') === '10-day VAWC leave')>10-day VAWC leave</option>
                            <option value="Solo parent leave" @selected(old('reason') === 'Solo parent leave')>Solo parent leave</option>
                            <option value="Study leave" @selected(old('reason') === 'Study leave')>Study leave</option>
                            <option value="Adoption leave" @selected(old('reason') === 'Adoption leave')>Adoption leave</option>
                            <option value="Parental leave" @selected(old('reason') === 'Parental leave')>Parental leave</option>
                            <option value="other" @selected(old('reason') === 'other')>Other</option>
                        </select>
                        @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Request</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="{{ $profileRequestConfirmationModalId }}" tabindex="-1" aria-labelledby="{{ $profileRequestConfirmationModalId }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="{{ $profileRequestConfirmationModalId }}Label">Confirm Request</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Please double-check your request before sending.</p>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Your Request</dt>
                        <dd class="col-sm-8" id="{{ $profileRequestConfirmLetterId }}">-</dd>
                        <dt class="col-sm-4">Reason</dt>
                        <dd class="col-sm-8" id="{{ $profileRequestConfirmReasonId }}">-</dd>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="{{ $profileRequestGoBackButtonId }}">Go Back</button>
                    <button type="button" class="btn btn-primary" id="{{ $profileRequestConfirmButtonId }}">Confirm and Send</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById(@json($profileRequestFormId));
            const requestModalElement = document.getElementById(@json($profileRequestModalId));
            const confirmationModalElement = document.getElementById(@json($profileRequestConfirmationModalId));
            if (!form || !requestModalElement || !confirmationModalElement) return;

            const requestModal = bootstrap.Modal.getOrCreateInstance(requestModalElement);
            const confirmationModal = bootstrap.Modal.getOrCreateInstance(confirmationModalElement);
            const confirmButton = document.getElementById(@json($profileRequestConfirmButtonId));
            const goBackButton = document.getElementById(@json($profileRequestGoBackButtonId));
            let requestConfirmed = false;

            form.addEventListener('submit', function (event) {
                if (requestConfirmed) {
                    requestConfirmed = false;
                    return;
                }

                event.preventDefault();
                document.getElementById(@json($profileRequestConfirmLetterId)).textContent =
                    form.querySelector('[name="letter"]').value || 'Not provided';
                document.getElementById(@json($profileRequestConfirmReasonId)).textContent =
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
@endif

<script>
    window.rfinsideIsElementVisible = window.rfinsideIsElementVisible || function (element) {
        for (let node = element; node && node !== document.body; node = node.parentElement) {
            if (window.getComputedStyle(node).display === 'none') return false;
        }
        return true;
    };

    document.addEventListener('DOMContentLoaded', function () {
        const pictureInput = document.getElementById(@json($profilePictureInputId));
        const picturePreview = document.getElementById(@json($profilePicturePreviewId));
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

        @if($errors->hasAny(['first_name', 'middle_name', 'last_name', 'employee_ID', 'profile_picture']))
            const updateModalElement = document.getElementById(@json($profileUpdateModalId));
            if (updateModalElement && window.rfinsideIsElementVisible(updateModalElement)) {
                window.rfinsidePortalModal(updateModalElement);
                bootstrap.Modal.getOrCreateInstance(updateModalElement).show();
            }
        @endif

        @if($errors->hasAny(['letter', 'reason']))
            const requestModalElement = document.getElementById(@json($profileRequestModalId));
            if (requestModalElement && window.rfinsideIsElementVisible(requestModalElement)) {
                window.rfinsidePortalModal(requestModalElement);
                bootstrap.Modal.getOrCreateInstance(requestModalElement).show();
            }
        @endif
    });
</script>
