{{-- Layar loading, dikendalikan oleh public/js/kiko.js --}}
<div id="kikoLoader" class="kiko-loader" role="status" aria-hidden="true">
    @include('partials.mascot', ['class' => 'kiko--hop'])
    <p class="kiko-loader__label">MEMUAT...</p>
    <p class="kiko-fact" data-kiko-fact></p>
</div>
<script src="{{ asset('js/kiko.js') }}"></script>
