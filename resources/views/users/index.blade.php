@extends('layouts.app')

@section('title', 'Users List')

@section('sidebar')
    @parent
    <hr>
    <p class="text-muted">Total Users: {{ count($users) }}</p>
@endsection

@section('content')
    <div class="container">
        <h1 class="mb-4">User Profiles</h1>

        <x-alert type="success" message="Users loaded successfully!">
            Displaying all registered users below.
        </x-alert>

        <x-card>
            <x-slot name="header">
                <h3 class="mb-0">User Directory</h3>
            </x-slot>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Bio Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            @include('partials.user-row')
                        @empty
                            @include('partials.no-users')
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-slot name="footer">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ count($users) }} users
                    </small>
                    <x-button class="btn-sm">
                        Add New User
                    </x-button>
                </div>
            </x-slot>
        </x-card>
    </div>

    @push('scripts')
        <script>
            console.log('Users page loaded');
            document.addEventListener('DOMContentLoaded', function() {
                console.log('Total users displayed: {{ count($users) }}');
            });
        </script>
    @endpush
@endsection