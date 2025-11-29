@extends('layouts.app')

@section('title', 'User Profile - ' . $user->name)

@section('content')
    <div class="mb-4">
        <a href="/users" class="btn btn-outline-secondary mb-3">← Back to Users</a>
        <h1>User Profile</h1>
    </div>

    
    @php
        $componentType = $user->active ? 'alert' : 'button';
    @endphp

    <x-dynamic-component :component="$componentType" type="info" class="mb-4">
        {{ $user->name }} is {{ $user->active ? 'active' : 'inactive' }}.
    </x-dynamic-component>

    <div class="row">
        <div class="col-md-8">
            <x-card class="mb-4">
                <x-slot name="header">
                    <h3 class="mb-0">{{ $user->name }}'s Information</h3>
                </x-slot>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Name:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $user->name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Email:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $user->email }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Status:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($user->active)
                            <span class="badge bg-success">Active User</span>
                            <p class="text-muted mt-2">This user has full access to the system.</p>
                        @endif

                        @unless($user->active)
                            <span class="badge bg-danger">Inactive User</span>
                            <x-alert type="warning" message="Account Inactive" class="mt-2">
                                This user account is currently inactive and has limited access.
                            </x-alert>
                        @endunless
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Biography:</strong>
                    </div>
                    <div class="col-md-8">
                        @isset($user->bio)
                            <p>{{ $user->bio }}</p>
                        @endisset

                        @empty($user->bio)
                            <p class="text-muted fst-italic">No biography provided yet.</p>
                        @endempty
                    </div>
                </div>

                
                @isset($user->birthdate)
                    @php
                        $birthDate = new DateTime($user->birthdate);
                        $today = new DateTime('today');
                        $age = $birthDate->diff($today)->y;
                    @endphp
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Age:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $age }} years old
                        </div>
                    </div>
                @endisset

               
                @isset($user->signature)
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Signature:</strong>
                        </div>
                        <div class="col-md-8">
                            {!! $user->signature !!}
                        </div>
                    </div>
                @endisset

                <x-slot name="footer">
                    <div class="d-flex gap-2">
                        <x-button>Edit Profile</x-button>
                        <x-button class="btn-danger">Delete User</x-button>
                        <x-button class="btn-secondary">Send Message</x-button>
                    </div>
                </x-slot>
            </x-card>
        </div>

        <div class="col-md-4">
            
            <x-card class="mb-4">
                <x-slot name="header">
                    <h5 class="mb-0">Recent Activity</h5>
                </x-slot>

                @isset($user->activities)
                    <ul class="list-unstyled mb-0">
                        @forelse($user->activities as $activity)
                            <li class="mb-2 pb-2 border-bottom">
                                <small class="text-muted">
                                    {{ $loop->iteration }}. {{ $activity->description }}
                                </small>
                                @if($loop->first)
                                    <span class="badge bg-primary ms-2">Latest</span>
                                @endif
                                @if($loop->last)
                                    <span class="badge bg-secondary ms-2">Oldest</span>
                                @endif
                            </li>
                        @empty
                            <li class="text-muted">No recent activity</li>
                        @endforelse
                    </ul>
                @else
                    <p class="text-muted mb-0">No activity data available</p>
                @endisset
            </x-card>

            
            <x-card>
                <x-slot name="header">
                    <h5 class="mb-0">Statistics</h5>
                </x-slot>

                <div class="mb-2">
                    <strong>Member Since:</strong>
                    <br>
                    {{ $user->created_at ?? 'N/A' }}
                </div>
                
                <div class="mb-2">
                    <strong>Last Login:</strong>
                    <br>
                    {{ $user->last_login ?? 'Never' }}
                </div>

                @isset($user->login_count)
                    <div>
                        <strong>Total Logins:</strong>
                        <br>
                        {{ $user->login_count }}
                    </div>
                @endisset
            </x-card>
        </div>
    </div>

    @push('scripts')
        <script>
            console.log('User profile page loaded');
            console.log('User ID: {{ $user->id }}');
            console.log('User Status: {{ $user->active ? "Active" : "Inactive" }}');

            
            @php
                $animationCount = 3;
            @endphp
            
            let pulseCount = 0;
            const maxPulse = {{ $animationCount }};
            
            @while($animationCount > 0)
                setTimeout(() => {
                    console.log('Animation pulse {{ 4 - $animationCount }}');
                }, {{ (4 - $animationCount) * 1000 }});
                @php
                    $animationCount--;
                @endphp
            @endwhile

           
            document.querySelectorAll('.btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if(this.textContent.includes('Delete')) {
                        if(!confirm('Are you sure you want to delete this user?')) {
                            e.preventDefault();
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection