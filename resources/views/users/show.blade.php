@extends('layouts.app')

@section('title', 'User Profile: ' . $user->name)

@section('content')
    <x-card>
        <x-slot name="header">
            <h2 style="margin: 0; color: #2c3e50;">{{ $user->name }}'s Profile</h2>
        </x-slot>

        <div style="margin-bottom: 20px;">
            <p style="color: #7f8c8d; margin-bottom: 10px;">
                <strong>Email:</strong> {{ $user->email }}
            </p>
            
            @isset($user->age)
                @php
                    $birthYear = date('Y') - $user->age;
                    $ageGroup = $user->age < 30 ? 'Young Professional' : 'Experienced Professional';
                @endphp
                <p style="color: #7f8c8d; margin-bottom: 10px;">
                    <strong>Age:</strong> {{ $user->age }} years ({{ $ageGroup }})
                </p>
                <p style="color: #95a5a6; font-size: 0.9rem;">
                    <em>Born approximately in {{ $birthYear }}</em>
                </p>
            @endisset
        </div>

        <div style="margin: 20px 0;">
            @if($user->active)
                <span style="display: inline-block; background: #2ecc71; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                    ✓ Active User
                </span>
            @endif

            @unless($user->active)
                <x-alert type="warning" message="Inactive Account">
                    This user account is currently inactive. Contact support to reactivate.
                </x-alert>
            @endunless
        </div>

        <div style="margin: 20px 0;">
            <h3 style="color: #2c3e50; margin-bottom: 10px;">Biography</h3>
            @isset($user->bio)
                <div style="background: #ecf0f1; padding: 15px; border-radius: 5px; border-left: 4px solid #3498db;">
                    {!! nl2br(e($user->bio)) !!}
                </div>
            @else
                @empty($user->bio)
                    <p style="color: #95a5a6; font-style: italic;">
                        No bio yet. User hasn't added a biography.
                    </p>
                @endempty
            @endisset
        </div>

        {{-- Dynamic Component Based on User Status --}}
        <div style="margin: 20px 0;">
            @php
                $componentType = $user->active ? 'alert' : 'button';
            @endphp
            
            <x-dynamic-component :component="$componentType" 
                                 :type="$user->active ? 'info' : ''" 
                                 :message="$user->active ? 'Account Status' : ''">
                {{ $user->name }} is {{ $user->active ? 'active' : 'inactive' }}.
            </x-dynamic-component>
        </div>

        <x-slot name="footer">
            <div style="display: flex; gap: 10px;">
                <x-button>
                    Edit Profile
                </x-button>
                <x-button class="btn-secondary">
                    Send Message
                </x-button>
                <a href="/users" style="padding: 10px 20px; text-decoration: none; color: #7f8c8d; border: 1px solid #ddd; border-radius: 5px; display: inline-block;">
                    Back to List
                </a>
            </div>
        </x-slot>
    </x-card>

    {{-- Extra Credit: Fun Animation Loop --}}
    @php
        $animations = ['fade', 'slide', 'bounce'];
        $i = 0;
    @endphp
    
    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
        <h4 style="color: #2c3e50; margin-bottom: 10px;">Animation Styles Available:</h4>
        @while($i < count($animations))
            <span style="display: inline-block; margin: 5px; padding: 5px 10px; background: #3498db; color: white; border-radius: 3px; font-size: 0.85rem;">
                {{ $animations[$i] }}
            </span>
            @php $i++; @endphp
        @endwhile
    </div>
@endsection

@push('scripts')
    <script>
        console.log('User profile loaded: {{ $user->name }}');
        document.title = 'Profile: {{ $user->name }}';
    </script>
@endpush