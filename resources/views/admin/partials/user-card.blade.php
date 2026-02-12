<!-- User Card Column -->
<div class="col-md-4 col-lg-3">
    <div class="card" style="height: fit-content;">
        @php
            $path = 'general/img/person/students/';
            if ($user->role === 'instructor') {
                $path = 'general/img/person/instructors/';
            }
        @endphp

        <img class="card-img-top"
            src="{{ $user->profile_picture ? asset($path . $user->profile_picture) : asset('admin/assets/img/waad.png') }}"
            alt="user image">

        <div class="card-body">
            <h5>{{ $user->name }}</h5>

            <h6>Email: {{ $user->email }}</h6>

            <h6>Role: {{ ucfirst($user->role) }}</h6>

            <h6>
                Registered at: {{ $user->created_at->format('jS M Y') }}
            </h6>

            @if ($user->role !== 'admin')
                <button type="button" class="btn btn-outline-danger mb-2" onclick='disableUser("{{ $user->name }}")'>
                    Disable
                </button>
            @endif
        </div>
    </div>
</div>
