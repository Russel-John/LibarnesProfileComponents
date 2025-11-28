<button {{ $attributes->merge(['class' => 'btn btn-primary']) }} style="padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onmouseover="this.style.background='#2980b9'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.15)';" onmouseout="this.style.background='#3498db'; this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)';">
    {{ $slot }}
</button>

<style>
    .btn-secondary {
        background: #95a5a6 !important;
    }
    .btn-secondary:hover {
        background: #7f8c8d !important;
    }
    .btn-lg {
        padding: 12px 24px !important;
        font-size: 1.1rem !important;
    }
</style>