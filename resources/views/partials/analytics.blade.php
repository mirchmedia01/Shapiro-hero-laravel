{{-- Google Analytics. Live host only, so local and preview visits never reach the reports. --}}
@if(filled(config('services.ga.id')) && in_array(request()->getHost(), ['www.shapirothehero.com', 'shapirothehero.com'], true))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.ga.id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ config('services.ga.id') }}');
    </script>
@endif
