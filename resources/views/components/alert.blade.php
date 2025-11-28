<div class="alert {{ $alertClass() }} alert-dismissible fade show" role="alert">
    @if($message)
        <strong>{{ $message }}</strong>
    @endif
    
    <div>
        {{ $slot }}
    </div>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>