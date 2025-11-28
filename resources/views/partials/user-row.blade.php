<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>
        @isset($user->bio)
            <span class="badge bg-success">Has bio</span>
        @endisset

        @empty($user->bio)
            <span class="badge bg-secondary">No bio yet</span>
        @endempty
    </td>
    <td>
        <x-button href="{{ route('users.show', $user->id) }}" class="btn-sm">
            View Profile
        </x-button>
    </td>
</tr>