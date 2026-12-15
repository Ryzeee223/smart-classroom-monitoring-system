<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile</title>
    
    @vite(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js'])
    
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="row">
                <div class="col-md-3 profile-sidebar-column">@include('sidebar')</div>

                <div class="col-md-9 mt-5 profile-content-column">
                    @include('partials.feedback-modal')
                    <div class="card shadow-lg">
                        <div class="card-body">
                            
                                            
                            <div class="d-flex align-items-center gap-3">
                                @php
                                  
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
                                @endphp

                                <div class="text-center">
                                    <img
                                        src="{{ $profileUrl ?? asset('images/default-avatar.png') }}"
                                        alt="Profile picture"
                                        style="width:140px; height:140px; object-fit:cover; border-radius:50%;"
                                    >
                                </div>

                                <div class="flex-grow-1">
                                    <h4 class="mb-1">{{ $user ? ($user->first_name .' '.$user->middle_name .' ' . $user->last_name) : 'Guest' }}</h4>
                                    @php
                                        $currentCollegeId = (int) ($user?->college_id ?? 0);
                                        $currentCollege = $currentCollegeId ? \App\Models\college::find($currentCollegeId) : null;
                                        $currentCollegeName = $currentCollege?->abbreviation ?: $currentCollege?->college_name;
                                    @endphp
                                    <dl class="row text-muted mb-0">
                                        <div class="col-12 col-sm-6">
                                            <dt>Employee ID</dt>
                                            <dd>{{ $user?->employee_ID ?: 'Not provided' }}</dd>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <dt>College</dt>
                                            <dd>{{ $currentCollegeName ?: 'No College Assigned' }}</dd>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <dt>Account Status</dt>
                                            <dd>{{ $AccStatus ?? 'Unknown' }}</dd>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <dt>Employee Status</dt>
                                            <dd>{{ $user?->employment_status ?: 'Not provided' }}</dd>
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
                                @if(isset($user) && in_array((int) $user->role, [2, 3, 4], true))
                                    <button
                                        class="btn btn-outline-primary"
                                        type="button"
                                        data-app-modal-target="requestLetterModal"
                                    >Request Letter</button>
                                @endif
                            </div>
                            <hr>
                            {{-- Request history --}}
                            @if(isset($user) && in_array((int) $user->role, [2, 3, 4], true))
                                <div class="mt-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="mb-3">Request History</h4>
                                            @if(isset($requests) && $requests->count() > 0)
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
                                                            @foreach($requests as $r)
                                                                <tr>
                                                                    <td>{{ $r->letter }}</td>
                                                                    <td>{{ $r->reason }}</td>
                                                                    @php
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


                                                                    @endphp
                                                                    <td>{{ $createdAtFormatted ?? '-' }}</td>
                                                                    <td> {{$r->status}}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <hr class="my-4">
                                                <p class="text-muted mb-0">No requests yet.</p>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('partials.notifications-modal')
</body>
</html>
