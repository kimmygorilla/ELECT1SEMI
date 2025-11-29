<tr data-user-id="{{ $user->id }}" style="cursor: pointer;">
    <td>
        <strong>#{{ $user->id }}</strong>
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