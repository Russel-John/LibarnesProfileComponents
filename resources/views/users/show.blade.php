@extends('layouts.app')

@section('title', 'User Profile - ' . $user->name)

@section('content')
    <div class="container">
        <h1 class="mb-4">User Profile</h1>

        {{-- Dynamic Component Based on User Status --}}
        @php
            $componentType = $user->active ? 'alert' : 'button';
        @endphp

        <x-dynamic-component :component="$componentType" type="info" class="mb-4">
            {{ $user->name }} is {{ $user->active ? 'active' : 'inactive' }}.
        </x-dynamic-component>

        <x-card>
            <x-slot name="header">
                <h3 class="mb-0">{{ $user->name }}</h3>
            </x-slot>

            <div class="row">
                <div class="col-md-8">
                    <h5>Contact Information</h5>
                    <p><strong>Email:</strong> {{ $user->email }}</p>

                    {{-- Conditional Directives --}}
                    @if($user->active)
                        <p class="text-success">
                            <strong>Status:</strong> ✓ Active User
                        </p>
                    @endif

                    @unless($user->active)
                        <x-alert type="warning" message="Inactive Account">
                            This user account is currently inactive. Please contact support.
                        </x-alert>
                    @endunless

                    <hr>

                    <h5>Biography</h5>
                    @isset($user->bio)
                        <p>{{ $user->bio }}</p>
                    @else
                        <p class="text-muted fst-italic">No biography available.</p>
                    @endisset

                    @empty($user->bio)
                        <div class="alert alert-info">
                            User hasn't added a bio yet.
                        </div>
                    @endempty

                    @php
                        // Calculate age from birthdate
                        $birthdate = new DateTime($user->birthdate);
                        $today = new DateTime();
                        $age = $today->diff($birthdate)->y;
                    @endphp

                    <p><strong>Age:</strong> {{ $age }} years old</p>

                    <hr>

                    <h5>Skills</h5>
                    @isset($user->skills)
                        <ul>
                            @foreach($user->skills as $skill)
                                <li>
                                    <span class="badge bg-primary">{{ $skill }}</span>
                                    @if($loop->first)
                                        <small class="text-muted">(Primary skill)</small>
                                    @endif
                                    @if($loop->last)
                                        <small class="text-muted">(Latest skill)</small>
                                    @endif
                                    <small class="text-muted">
                                        [{{ $loop->iteration }}/{{ $loop->count }}]
                                    </small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No skills listed</p>
                    @endisset
                </div>

                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6>Quick Stats</h6>
                            <ul class="list-unstyled">
                                <li>ID: {{ $user->id }}</li>
                                <li>Active: {{ $user->active ? 'Yes' : 'No' }}</li>
                                @isset($user->skills)
                                    <li>Skills: {{ count($user->skills) }}</li>
                                @endisset
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <x-slot name="footer">
                <div class="d-flex gap-2">
                    <x-button href="{{ route('users.index') }}">
                        ← Back to List
                    </x-button>
                    <x-button class="btn-success">
                        Edit Profile
                    </x-button>
                </div>
            </x-slot>
        </x-card>
    </div>

    @push('scripts')
        <script>
            console.log('User profile loaded: {{ $user->name }}');
        </script>
    @endpush
@endsection