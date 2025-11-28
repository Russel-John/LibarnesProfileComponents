<div style="background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
    @isset($header)
        <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-bottom: 3px solid #5568d3;">
            {{ $header }}
        </div>
    @endisset
    
    <div style="padding: 25px;">
        {{ $slot }}
    </div>
    
    @isset($footer)
        <div style="padding: 15px 25px; background: #f8f9fa; border-top: 1px solid #e9ecef;">
            {{ $footer }}
        </div>
    @endisset
</div>