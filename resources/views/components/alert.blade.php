<div style="padding: 15px 20px; margin-bottom: 20px; border-radius: 5px; border-left: 4px solid {{ $getBorderColor() }}; background-color: {{ $getBackgroundColor() }}; color: {{ $getTextColor() }};">
    @if($message)
        <strong style="display: block; margin-bottom: 5px; font-size: 1.1rem;">
            @if($type === 'success') ✓ @endif
            @if($type === 'warning') ⚠ @endif
            @if($type === 'danger') ✗ @endif
            @if($type === 'info') ℹ @endif
            {{ $message }}
        </strong>
    @endif
    
    <div style="font-size: 0.95rem;">
        {{ $slot }}
    </div>
</div>