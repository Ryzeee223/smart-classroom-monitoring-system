<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RFInsiDe</title>
    
    @vite(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js'])
</head>
<body>
<style>
:root {
    --college-green: #2f8f62;
    --college-green-deep: #1f6d4a;
    --college-yellow: #f3d65d;
    --college-yellow-soft: #fff4bf;
    --college-blue: #2e6fb5;
    --college-blue-soft: #dfeefb;
    --college-bg: #f4f9f6;
    --college-panel: #ffffff;
    --college-text: #1b2e2b;
    --college-muted: #5b6f6a;
    --success-soft: rgba(47, 143, 98, 0.12);
    --warning-soft: rgba(243, 214, 93, 0.2);
    --danger-soft: rgba(175, 52, 52, 0.12);
    --shadow-soft: 0 18px 36px rgba(20, 55, 80, 0.10);
}

body {
    background: linear-gradient(180deg, #f5fbf8 0%, #eef5ff 100%);
    color: var(--college-text);
    overflow-x:hidden;
    overflow-y:auto;
}

.dashboard-container {
    padding-top:16px;
    padding-bottom:32px;
}

.dashboard-container .card {
    border:0;
    border-radius:18px;
    background: rgba(255,255,255,0.9);
    box-shadow: var(--shadow-soft);
}

.dashboard-container .card-header {
    border-bottom:1px solid rgba(25, 52, 58, 0.06);
    background: linear-gradient(135deg, rgba(47,143,98,0.12), rgba(46,111,181,0.10));
    padding: 1rem 1.25rem;
}

.dashboard-welcome {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding: 1.25rem 1.5rem;
    border: 1px solid rgba(46, 111, 181, 0.12);
    border-radius: 18px;
    background: linear-gradient(135deg, rgba(255,255,255,0.98), rgba(223,238,251,0.78));
    box-shadow: var(--shadow-soft);
}

.dashboard-profile-trigger {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.4rem 0.6rem;
    border: 0;
    border-radius: 999px;
    background: transparent;
    color: var(--college-green-deep);
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.2s ease, box-shadow 0.2s ease;
}

.dashboard-profile-trigger:hover,
.dashboard-profile-trigger:focus-visible {
    background: rgba(47, 143, 98, 0.08);
    box-shadow: 0 0 0 3px rgba(47, 143, 98, 0.12);
}

.dashboard-profile-trigger__picture {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border: 2px solid rgba(47, 143, 98, 0.28);
    border-radius: 50%;
    object-fit: cover;
}

.dashboard-profile-trigger__identity {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.2rem;
}

.dashboard-profile-trigger__name {
    line-height: 1.2;
}

.dashboard-profile-trigger__role {
    padding: 0.15rem 0.55rem;
    border-radius: 999px;
    background: rgba(47, 143, 98, 0.1);
    color: var(--college-green-deep);
    font-size: 0.72rem;
    font-weight: 700;
    line-height: 1.4;
}

.dashboard-container .stats-card {
    min-height: 160px;
    background: linear-gradient(135deg, rgba(255,255,255,0.98), rgba(243,247,255,0.90));
    border:1px solid rgba(42, 98, 116, 0.05);
    position: relative;
    overflow: hidden;
}

.dashboard-container .stats-card::before {
    content: "";
    position: absolute;
    inset: 0 auto 0 0;
    width: 6px;
    background: linear-gradient(180deg, var(--college-green), var(--college-yellow), var(--college-blue));
}

.stats-card-green::before {
    background: linear-gradient(180deg, var(--college-green), rgba(47,143,98,0.25));
}

.stats-card-yellow::before {
    background: linear-gradient(180deg, var(--college-yellow), rgba(243,214,93,0.25));
}

.stats-card-blue::before {
    background: linear-gradient(180deg, var(--college-blue), rgba(46,111,181,0.25));
}

.dashboard-container .stats-card .display-4 {
    font-size: clamp(2rem, 5vw, 2.8rem);
    line-height: 1;
}

.dashboard-container .stats-card .text-success { color: var(--college-green-deep) !important; }
.dashboard-container .stats-card .text-warning { color: #b18800 !important; }
.dashboard-container .stats-card .text-primary { color: var(--college-blue) !important; }

.dashboard-container .stats-card h6 {
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--college-muted);
    font-size: 0.72rem;
}

.classroom-shell {
    background: linear-gradient(180deg, rgba(255,255,255,0.65), rgba(236,245,252,0.76));
    border-radius: 18px;
    border: 1px solid rgba(46,111,181,0.08);
    overflow: hidden;
}

.building-tab {
    border: 1px solid rgba(46,111,181,0.10);
    background: linear-gradient(180deg, #f4f8fb 0%, #edf6f0 100%);
    color: var(--college-text);
    font-weight: 700;
    letter-spacing: 0.03em;
    border-radius: 12px !important;
    padding: 0.75rem 1.1rem;
    transition: all 0.2s ease;
    min-width: 96px;
}

.building-tab:hover {
    transform: translateY(-1px);
    border-color: rgba(47,143,98,0.28);
    box-shadow: 0 0 0 3px rgba(47,143,98,0.08), 0 10px 22px rgba(46,111,181,0.18), 0 0 18px rgba(47,143,98,0.18);
}

.building-tab.active {
    background: linear-gradient(135deg, var(--college-green) 0%, var(--college-blue) 100%);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 0 0 3px rgba(243,214,93,0.20), 0 14px 28px rgba(31,109,74,0.28), 0 0 28px rgba(46,111,181,0.30);
}

.building-tab.active::after {
    content: "";
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--college-yellow);
    margin-left: 0.6rem;
    vertical-align: middle;
    box-shadow: 0 0 0 3px rgba(243,214,93,0.15);
}

.building-title {
    margin: 0;
    font-weight: 800;
    letter-spacing: 0.02em;
    color: var(--college-green-deep);
    background: linear-gradient(90deg, rgba(47,143,98,0.12), rgba(46,111,181,0.08), rgba(243,214,93,0.12));
    border-radius: 12px;
    padding: 0.7rem 1rem;
    display: inline-block;
}

#classroomGrid .col {
    min-width: 0;
}

#classroomGrid .card {
    border-radius: 16px;
    border: 1px solid rgba(47,143,98,0.08);
    background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(246,251,249,0.96));
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

#classroomGrid .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 28px rgba(31,109,74,0.10);
}

#classroomGrid .card .card-body {
    background: linear-gradient(90deg, rgba(47,143,98,0.05), rgba(255,255,255,0));
    border-bottom: 1px solid rgba(46,111,181,0.08);
}

#classroomGrid .card h6 {
    font-size: 1.05rem;
    color: var(--college-text);
}

#classroomGrid .card .badge {
    font-size: 0.72rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    padding: 0.5rem 0.75rem;
    border-radius: 999px;
}

#classroomGrid .badge.bg-success {
    background: linear-gradient(135deg, var(--college-green), var(--college-green-deep)) !important;
}

#classroomGrid .badge.bg-danger {
    background: linear-gradient(135deg, #d76464, #a63d3d) !important;
}

#classroomGrid .badge.bg-secondary {
    background: linear-gradient(135deg, #6d8490, #4d646d) !important;
}

#classroomGrid .card-footer {
    background: rgba(255,255,255,0.4);
    border: 0;
}

#classroomGrid .card-footer p {
    line-height: 1.55;
}

.alert-light {
    background: rgba(255,255,255,0.75);
    border: 1px dashed rgba(47,143,98,0.28);
    color: var(--college-text);
    border-radius: 14px;
}

body[data-theme="dark"] .dashboard-container .card {
    background: #111827;
    color: #edf2f7;
    border-color: rgba(148, 163, 184, 0.22);
}

body[data-theme="dark"] .dashboard-container .card-header {
    background: linear-gradient(135deg, rgba(47,143,98,0.2), rgba(46,111,181,0.2));
    border-bottom-color: rgba(148, 163, 184, 0.18);
}

body[data-theme="dark"] .dashboard-container .stats-card {
    background: linear-gradient(135deg, #172233, #111827);
    border-color: rgba(148, 163, 184, 0.2);
}

body[data-theme="dark"] .dashboard-container .stats-card h6 {
    color: #cbd5e1;
}

body[data-theme="dark"] .dashboard-container .stats-card .text-success {
    color: #6ee7a8 !important;
}

body[data-theme="dark"] .dashboard-container .stats-card .text-warning {
    color: #f7dc6f !important;
}

body[data-theme="dark"] .dashboard-container .stats-card .text-primary {
    color: #7dbdf6 !important;
}

body[data-theme="dark"] .classroom-shell {
    background: #141f2e;
    border-color: rgba(148, 163, 184, 0.2);
}

body[data-theme="dark"] .building-tab {
    background: linear-gradient(135deg, #1f2937, #253449);
    border-color: rgba(148, 163, 184, 0.24);
    color: #e2e8f0;
}

body[data-theme="dark"] .building-tab.active {
    background: linear-gradient(135deg, var(--college-green), var(--college-blue));
    color: #fff;
}

body[data-theme="dark"] .building-title {
    background: linear-gradient(90deg, rgba(47,143,98,0.2), rgba(46,111,181,0.2), rgba(243,214,93,0.12));
    color: #86efac;
}

body[data-theme="dark"] #classroomGrid .card {
    background: linear-gradient(180deg, #1b2839, #172233);
    border-color: rgba(148, 163, 184, 0.22);
}

body[data-theme="dark"] #classroomGrid .card .card-body {
    background: linear-gradient(90deg, rgba(47,143,98,0.1), rgba(23,34,51,0.2));
    border-bottom-color: rgba(148, 163, 184, 0.18);
}

body[data-theme="dark"] #classroomGrid .card h6 {
    color: #f1f5f9;
}

body[data-theme="dark"] #classroomGrid .card-footer {
    background: rgba(15, 23, 42, 0.58);
}

body[data-theme="dark"] .dashboard-container .alert-light {
    background: #1f2937;
    border-color: rgba(47,143,98,0.4);
    color: #e2e8f0;
}

body[data-theme="dark"] .dashboard-welcome {
    border-color: rgba(148, 163, 184, 0.2);
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.96), rgba(31, 55, 74, 0.9));
}

body[data-theme="dark"] .dashboard-profile-trigger {
    color: #e2e8f0;
}

body[data-theme="dark"] .dashboard-profile-trigger__role {
    background: rgba(110, 231, 168, 0.14);
    color: #86efac;
}

body[data-theme="dark"] .dashboard-profile-trigger:hover,
body[data-theme="dark"] .dashboard-profile-trigger:focus-visible {
    background: rgba(110, 231, 168, 0.12);
}

@media (max-width: 575.98px) {
    .dashboard-welcome {
        align-items: center;
        flex-direction: row;
        padding: 1rem 1.1rem;
    }

    .dashboard-profile-trigger {
        gap: 0.5rem;
        padding: 0.25rem;
    }

}
</style>

        <!-- nav bar -->
    @include('sidebar')

<main role="main" class="page-content">


            @php
                $profileUser = $currentUser ?? null;
                $profileName = $fullName ?? trim(implode(' ', array_filter([
                    $profileUser?->first_name,
                    $profileUser?->middle_name,
                    $profileUser?->last_name,
                ])));
                $profileRole = $roleName ?? 'Unknown';
                $profilePictureUrl = null;
                if ($profileUser && !empty($profileUser->profile_picture_mime)) {
                    $profilePictureUrl = route('profile.picture', [
                        'user' => $profileUser->id,
                        'v' => $profileUser->updated_at?->timestamp,
                    ]);
                } elseif ($profileUser && !empty($profileUser->profile_picture)) {
                    $profilePicture = $profileUser->profile_picture;
                    $profilePictureUrl = str_contains($profilePicture, 'profile_pictures/')
                        ? asset('storage/' . ltrim($profilePicture, '/'))
                        : asset('storage/profile_pictures/' . ltrim($profilePicture, '/'));
                }
                $profileDetails = [
                    'Employee ID' => $profileUser?->employee_ID,
                    'College' => $currentCollegeName ?? null,
                    'Account Status' => $profileUser?->acc_status,
                    'Employment Status' => $profileUser?->employment_status,
                ];
            @endphp
            <div class="container-fluid dashboard-container px-4">
                <header class="dashboard-welcome">
                    <button
                        type="button"
                        class="dashboard-profile-trigger"
                        data-bs-toggle="modal"
                        data-bs-target="#dashboardProfileModal"
                        aria-haspopup="dialog"
                        aria-label="View profile for {{ $profileName ?: 'User' }}"
                    >
                        <img
                            class="dashboard-profile-trigger__picture"
                            src="{{ $profilePictureUrl ?? asset('images/default-avatar.png') }}"
                            alt=""
                        >
                        <span class="dashboard-profile-trigger__identity">
                            <span class="dashboard-profile-trigger__name">{{ $profileName ?: 'User' }}</span>
                            <span class="dashboard-profile-trigger__role">{{ $profileRole }}</span>
                        </span>
                    </button>
                </header>

                <div class="modal fade" id="dashboardProfileModal" tabindex="-1" aria-labelledby="dashboardProfileModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title fs-5" id="dashboardProfileModalLabel">Profile</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="text-center mb-4">
                                    <img
                                        src="{{ $profilePictureUrl ?? asset('images/default-avatar.png') }}"
                                        alt="Profile picture for {{ $profileName ?: 'User' }}"
                                        class="rounded-circle mb-3"
                                        style="width: 128px; height: 128px; object-fit: cover;"
                                    >
                                    <h3 class="h5 mb-1">{{ $profileName ?: 'User' }}</h3>
                                </div>
                                <dl class="row mb-0">
                                    @foreach($profileDetails as $label => $value)
                                        <div class="col-12 col-md-6 mb-3">
                                            <dt class="text-muted small">{{ $label }}</dt>
                                            <dd class="mb-0">{{ filled($value) ? $value : 'Not provided' }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ route('profile') }}" class="btn btn-outline-primary">View full profile</a>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-2 d-flex justify-content-end " style="radius:10px;">
                    </div>
            <div class="row justify-content-center row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">

            <div class="col">
                <div class="card stats-card stats-card-green h-100 shadow-lg">
                    <div class="card-body d-flex flex-column align-items-center text-center p-4">
                        <h6 class="text-muted mb-2">Rooms</h6>
                        <div class="display-4 fw-bold text-success mb-0">{{ $countRoom ?? 0}}</div>

                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card stats-card stats-card-yellow h-100 shadow-lg">
                    <div class="card-body d-flex flex-column align-items-center text-center p-4">
                        <h6 class="text-muted mb-2">Occupied</h6>
                        <div class="display-4 fw-bold text-warning mb-0" id="occupied-room-count">{{ $occupiedRooms ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card stats-card stats-card-blue h-100 shadow-lg">

                    <div class="card-body d-flex flex-column align-items-center text-center p-4">
                        <h6 class="text-muted mb-2">Faculty</h6>
                        {{-- Count accounts for: Dean (2), Faculty (3), Program Head (4) --}}
                        <div class="display-4 fw-bold text-primary mb-0">{{ $facultyCount ?? 0 }}</div>
                    </div>
                </div> 
            </div>
           

            </div>

        <!-- Main Content Row -->
        <div class="row g-4 mb-4">


            <!-- Live Classroom Status -->
            <div class="col-12">
                <div class="card shadow-lg classroom-shell">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold text-dark">Live Classroom Status</h5>
                    </div>

                    {{-- add a navbar of buildings (click to filter classrooms) --}}
                    <div class="card-body p-0">
                        <p class="p-4 pb-3 text-muted small mb-0">Rooms update automatically as Faculty tap registered RFID Cards.</p>

                        {{-- Building selector --}}
                        <div class="px-3 pb-2">
                            <div class="nav nav-pills flex-column flex-sm-row gap-2" role="tablist" aria-label="Buildings">
                                @php
                                    $bldng = $buildings ?? null;
                                @endphp

                                @if($bldng && $buildings->count())
                                    @foreach($buildings as $bIndex => $b)
                                        @php
                                            $abbr = $b->bldg_abbr ?? $b->abbr ?? $b->name ?? ('B' . ($bIndex + 1));
                                            $name = $b->bldg_name ?? $abbr;
                                        @endphp

                                        <button
                                            class="nav-link building-tab {{ $bIndex === 0 ? 'active' : '' }}"
                                            type="button"
                                            data-building="{{ $abbr }}"
                                            data-building-name="{{ $name }}"
                                        >
                                            {{ $abbr }}
                                        </button>
                                    @endforeach
                                @else
                                    <button class="nav-link building-tab" type="button" data-building="None">N/A</button>
                                @endif

                            </div>
                        </div>

                        {{-- Building header --}}
                        <div class="px-4 pb-2 pt-1">
                            <h3 class="building-title"></h3>
                        </div>

                        {{-- Classroom grid (populated by JS when clicking a building) --}}
                        <div class="row row-cols-1 row-cols-md-2 g-3 px-4 pb-4" id="classroomGrid"></div>

                        {{-- Room data for the selected building tab --}}
                        @php
                        
                            // If not present, fall back to empty.
                            $roomsForGrid = $rooms ?? collect();

                            // Build the grid data in PHP so the @json directive only receives a simple variable.
                            $roomsGridData = $roomsForGrid->map(function ($r) {
                                return [
                                    'id' => $r->id ?? null,
                                    'name' => $r->room_name ?? '',
                                    'type' => $r->room_type ?? '',
                                    'bldg_abbr' => optional($r->building)->bldg_abbr ?? ($r->building_abbr ?? ''),
                                    'bldg_name' => optional($r->building)->bldg_name ?? ($r->building_name ?? ''),
                                    'status' => $r->status ?? 'unknown',
                                ];
                            })->values();
                        @endphp

                        <script>
                            window.__roomsGrid = @json($roomsGridData);
                        </script>


                    </div>
                </div>
            </div>

            <script>
                (function () {
                    const grid = document.getElementById('classroomGrid');
                    const buildingTitle = document.querySelector('.building-title');
                    const rooms = window.__roomsGrid || [];

                    function formatLiveTime(value) {
                        if (!value) return '-';
                        const [hours, minutes] = value.split(':');
                        const date = new Date(2000, 0, 1, Number(hours), Number(minutes));
                        return date.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
                    }

                    function setActiveBuildingButton(button) {
                        document.querySelectorAll('.building-tab').forEach(tab => {
                            const isActive = tab === button;
                            tab.classList.toggle('active', isActive);
                            tab.setAttribute('aria-selected', String(isActive));
                            tab.setAttribute('tabindex', isActive ? '0' : '-1');
                        });
                    }

                    function renderForBuilding(abbr, name) {
                        if (!grid) return;

                        const filtered = rooms.filter(r => (r.bldg_abbr || '') === (abbr || ''));

                        const title = name || (abbr ? `Building ${abbr}` : '');

                        if (!filtered.length) {
                            grid.innerHTML = `
                                <div class="col-12">
                                    <div class="alert alert-light border" role="alert">
                                        No rooms found for building <strong>${title}</strong>.
                                    </div>
                                </div>
                            `;
                            if (buildingTitle) buildingTitle.textContent = title;
                            return;
                        }

                        grid.innerHTML = filtered.map(r => {
                            const subtitle = [r.type].filter(Boolean).join(' ');
                            const live = r.live;
                            const liveDetails = live
                                ? `<p class="mb-0 text-muted fs-6"><small class="fw-bold text-uppercase">Faculty:</small> ${live.faculty}</p>
                                   <p class="mb-0 text-muted fs-6"><small class="fw-bold text-uppercase">Attendance:</small> ${formatLiveTime(live.time_in)} - ${formatLiveTime(live.time_out)}</p>
                                   <p class="mb-0 text-muted fs-6"><small class="fw-bold text-uppercase">Class:</small> ${live.course_code} | ${live.start} - ${live.end}</p>`
                                : '<p class="mb-0 text-muted fs-6"><small class="fw-bold text-uppercase">Faculty:</small> None</p>';
                            return `
                                <div class="col">
                                    <div class="card shadow-lg h-100 border-1">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                <div>
                                                    <h6 class="mb-1 fw-bold small">${r.name || ''}</h6>
                                                    <p class="mb-0 text-muted fs-6">${r.bldg_abbr ? r.bldg_abbr : ''}</p>
                                                </div>
                                                <span class="badge ${r.status === 'vacant' ? 'bg-success' : r.status === 'occupied' ? 'bg-danger' : 'bg-secondary'} rounded-pill px-2 py-1 fs-6">${r.status || 'unknown'}</span>
                                                
                                            </div>
                                        </div>
                                        <div class="card-footer p-2 pt-1 bg-transparent border-0">
                                            ${liveDetails}
                                        </div>
                                    </div>
                                </div>
                            `;
                        }).join('');

                        if (buildingTitle) buildingTitle.textContent = title;
                    }

                    async function refreshLiveRooms() {
                        const response = await fetch('/api/live-classrooms', { headers: { Accept: 'application/json' } });
                        if (!response.ok) throw new Error(`Live classroom endpoint returned HTTP ${response.status}`);

                        const data = await response.json();
                        const liveRooms = data.rooms || [];
                        rooms.splice(0, rooms.length, ...liveRooms);

                        const occupiedCount = document.getElementById('occupied-room-count');
                        if (occupiedCount) {
                            occupiedCount.textContent = liveRooms.filter((room) => String(room.status).toLowerCase() === 'occupied').length;
                        }

                        const activeBtn = document.querySelector('.building-tab.active');
                        renderForBuilding(
                            activeBtn ? activeBtn.getAttribute('data-building') : '',
                            activeBtn ? activeBtn.getAttribute('data-building-name') : ''
                        );
                    }

                    document.addEventListener('DOMContentLoaded', function () {
                        const activeBtn = document.querySelector('.building-tab.active');
                        const initialAbbr = activeBtn ? activeBtn.getAttribute('data-building') : '';
                        const initialName = activeBtn ? activeBtn.getAttribute('data-building-name') : '';

                        if (initialAbbr !== undefined) renderForBuilding(initialAbbr, initialName);

                        document.querySelectorAll('.building-tab').forEach(btn => {
                            btn.addEventListener('click', function () {
                                const abbr = this.getAttribute('data-building') || '';
                                const name = this.getAttribute('data-building-name') || '';
                                setActiveBuildingButton(this);
                                renderForBuilding(abbr, name);
                            });
                        });

                        refreshLiveRooms().catch(error => console.error('Live classroom refresh error:', error));
                        setInterval(() => refreshLiveRooms().catch(error => console.error('Live classroom refresh error:', error)), 2000);
                    });
                })();
            </script>


                </div>
            </div>

            <div class="row g-3 mb-5 justify-content-center">
                <div class="col-12 col-xl-11 mt-2">
                    <div class="card shadow-lg">
                        <div class="card-header">
                            <h5 class="mb-0 fw-bold">Upcoming Classes</h5>
                            <span class="text-muted small">{{ now()->translatedFormat('l, F d, Y') }}</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Time</th>
                                            <th>Faculty</th>
                                            <th>Class</th>
                                            <th>Program</th>
                                            <th>Room</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse(($upcomingClasses ?? collect()) as $upcomingClass)
                                            <tr>
                                                <td>{{ $upcomingClass->upcoming_start_display }} - {{ $upcomingClass->upcoming_end_display }}</td>
                                                <td>{{ trim(($upcomingClass->User?->first_name ?? '') . ' ' . ($upcomingClass->User?->last_name ?? '')) ?: 'Faculty' }}</td>
                                                <td>
                                                    <strong>{{ $upcomingClass->course?->course_code ?? 'N/A' }}</strong>
                                                    <div class="small text-muted">{{ $upcomingClass->course?->course_name ?? 'N/A' }}</div>
                                                </td>
                                                <td>{{ $upcomingClass->Program?->program_abbr ?? 'N/A' }} {{ $upcomingClass->year_level }}{{ $upcomingClass->section }}</td>
                                                <td>{{ $upcomingClass->room?->room_name ?? 'N/A' }}</td>
                                                <td>
                                                    <span class="badge {{ $upcomingClass->upcoming_status === 'In progress' ? 'bg-primary' : 'bg-success' }}">
                                                        {{ $upcomingClass->upcoming_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">No upcoming classes scheduled today.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </main>
    @include('partials.notifications-modal')
</body>
</html>
