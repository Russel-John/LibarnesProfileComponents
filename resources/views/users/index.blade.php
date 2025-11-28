@extends('layouts.app')

@section('title', 'Users List')

@section('content')
    <x-alert type="success" message="Users loaded successfully!">
        Displaying all registered users in the system.
    </x-alert>

    <div style="margin: 20px 0;">
        <h2 style="color: #2c3e50; margin-bottom: 10px;">All Users</h2>
        @if(count($users) > 0)
            <p style="color: #7f8c8d; margin-bottom: 20px;">
                Total users: <strong>{{ count($users) }}</strong>
            </p>
        @endif
    </div>

    {{-- Using @foreach to demonstrate $loop variable --}}
    <div style="margin-bottom: 20px;">
        @if(count($users) > 0)
            @foreach($users as $user)
                <div class="user-card" style="background: white; padding: 20px; margin-bottom: 15px; border-radius: 8px; border-left: 4px solid #3498db; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div style="flex: 1;">
                            <h3 style="color: #2c3e50; margin-bottom: 5px;">
                                @if($loop->first)
                                    <span style="background: #f39c12; color: white; padding: 2px 8px; border-radius: 3px; font-size: 0.7rem; margin-right: 5px;">
                                        FEATURED
                                    </span>
                                @endif
                                {{ $user->name }}
                                <span style="color: #95a5a6; font-size: 0.8rem; font-weight: normal;">
                                    (#{{ $loop->iteration }} of {{ $loop->count }})
                                </span>
                            </h3>
                            
                            <p style="color: #7f8c8d; margin-bottom: 10px;">
                                📧 {{ $user->email }}
                            </p>
                            
                            <div>
                                @isset($user->bio)
                                    <span style="display: inline-block; background: #2ecc71; color: white; padding: 3px 10px; border-radius: 15px; font-size: 0.85rem;">
                                        ✓ Has bio
                                    </span>
                                @else
                                    @empty($user->bio)
                                        <span style="display: inline-block; background: #e74c3c; color: white; padding: 3px 10px; border-radius: 15px; font-size: 0.85rem;">
                                            ✗ No bio yet
                                        </span>
                                    @endempty
                                @endisset
                                
                                @if($user->active)
                                    <span style="display: inline-block; background: #3498db; color: white; padding: 3px 10px; border-radius: 15px; font-size: 0.85rem; margin-left: 5px;">
                                        Active
                                    </span>
                                @endif
                            </div>
                            
                            @if($loop->last)
                                <p style="margin-top: 10px; color: #95a5a6; font-size: 0.85rem; font-style: italic;">
                                    ✓ Last user in the list
                                </p>
                            @endif
                        </div>
                        
                        <div>
                            <a href="/users/{{ $user->id }}" style="display: inline-block; padding: 8px 16px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; font-size: 0.9rem; transition: 0.3s;">
                                View Profile →
                            </a>
                        </div>
                    </div>
                    
                    @unless($loop->last)
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #ecf0f1; color: #95a5a6; font-size: 0.8rem;">
                            {{ $loop->remaining }} more user(s) below
                        </div>
                    @endunless
                </div>
            @endforeach
        @else
            @include('partials.no-users')
        @endif
    </div>

    {{-- Alternative: Using @each (comment out the @foreach above to use this) --}}
    {{-- 
    <div style="margin-bottom: 20px;">
        @each('partials.user-row', $users, 'user', 'partials.no-users')
    </div>
    --}}

    <div style="margin-top: 30px;">
        <x-button class="btn-lg">
            Add New User
        </x-button>
    </div>
@endsection

@push('scripts')
    <script>
        console.log('Users page loaded!');
        console.log('Total users displayed: {{ count($users) }}');
        
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            const userCards = document.querySelectorAll('.user-card');
            userCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
@endpush