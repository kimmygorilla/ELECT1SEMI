@extends('layouts.app')

@section('title', 'All Users')

@section('sidebar')
    @parent
    <hr>
    <div class="mt-3">
        <p class="text-muted">Total Users: {{ count($users) }}</p>
    </div>
@endsection

@section('content')
    <div class="mb-4">
        <h1>User Management System</h1>
        <p class="text-muted">Browse all registered users</p>
    </div>

    <x-alert type="success" message="User data loaded successfully!">
        Showing all active and inactive users in the system.
    </x-alert>

    <x-card>
        <x-slot name="header">
            <h3 class="mb-0">Users Directory</h3>
        </x-slot>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User Info</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr data-user-id="{{ $user->id }}" style="cursor: pointer;">
                            <td>
                                <strong>{{ $loop->iteration }}</strong>
                                @if($loop->first)
                                    <span class="badge bg-primary ms-1">First</span>
                                @endif
                                @if($loop->last)
                                    <span class="badge bg-secondary ms-1">Last</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $user->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $user->email }}</small>
                                    <br>
                                    @isset($user->bio)
                                        <span class="badge bg-info">Has bio</span>
                                    @endisset
                                    
                                    @empty($user->bio)
                                        <span class="badge bg-secondary">No bio yet</span>
                                    @endempty
                                </div>
                            </td>
                            <td>
                                @if($user->active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <x-button class="btn-sm">
                                    View Profile
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <p class="text-muted mb-0">No users found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot name="footer">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">
                    @if(count($users) > 0)
                        Displaying {{ count($users) }} user(s)
                    @endif
                </span>
                <x-button class="btn-lg">
                    Add New User
                </x-button>
            </div>
        </x-slot>
    </x-card>

    @push('scripts')
        <script>
            console.log('Users page loaded!');
            console.log('Total users: {{ count($users) }}');
            
           
            document.querySelectorAll('tbody tr').forEach(row => {
                row.addEventListener('click', function() {
                    console.log('Row clicked:', this.dataset.userId);
                });
            });
        </script>
    @endpush
@endsection