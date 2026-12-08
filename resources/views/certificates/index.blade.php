@extends('layouts.front')

@section('content')
<div class="mx-auto max-w-[1200px] px-4 lg:px-6 pt-10 pb-20">
    <div class="mb-10 text-center mt-6">
        <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tighter border-b-4 border-black dark:border-white pb-4 inline-block">Certificates</h1>
        <p class="mt-4 text-sm md:text-base font-bold tracking-widest uppercase">My Licenses & Certifications</p>
    </div>

    @php
        $issuers = $certificates->pluck('issuing_organization')->filter()->unique()->sort()->values();
    @endphp

    <div class="mb-8 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
        <input id="cert-search" type="search" placeholder="Search name, issuer, or credential ID..." class="w-full md:w-96 border-2 border-black dark:border-white bg-transparent px-4 py-3 text-sm font-bold uppercase tracking-widest focus:outline-none focus:border-[#FEA201]" />
        <div class="flex items-center gap-3">
            <select id="cert-issuer" class="border-2 border-black dark:border-white bg-[#F8F8F5] dark:bg-[#0A0A0A] px-4 py-3 text-sm font-bold uppercase tracking-widest focus:outline-none">
                <option value="">All issuers</option>
                @foreach($issuers as $issuer)
                <option value="{{ $issuer }}">{{ $issuer }}</option>
                @endforeach
            </select>
            <span id="cert-count" class="text-xs font-black uppercase tracking-widest opacity-60"></span>
        </div>
    </div>

    <div id="cert-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($certificates as $cert)
        @php
            $initials = collect(preg_split('/\s+/', (string) $cert->issuing_organization))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
        @endphp
        <article data-cert-card
                 data-org="{{ $cert->issuing_organization }}"
                 data-search="{{ strtolower($cert->name.' '.$cert->issuing_organization.' '.$cert->credential_id) }}"
                 class="group border-4 border-black dark:border-white p-6 relative hover:-translate-y-2 hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[8px_8px_0px_0px_rgba(255,255,255,1)] transition bg-white dark:bg-black flex flex-col h-full">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-4">
                    @if($cert->image_path)
                    <img src="{{ image_url($cert->image_path) }}" alt="{{ $cert->name }}" class="h-12 w-12 object-contain border-2 border-black dark:border-white bg-white p-1">
                    @else
                    <div class="h-12 w-12 shrink-0 flex items-center justify-center border-2 border-black dark:border-white bg-black text-white dark:bg-white dark:text-black text-sm font-black">{{ strtoupper($initials) }}</div>
                    @endif
                    <p class="text-xs font-bold uppercase tracking-widest">{{ $cert->issuing_organization }}</p>
                </div>
                <h2 class="text-xl font-black uppercase leading-tight group-hover:underline underline-offset-4 decoration-2">{{ $cert->name }}</h2>
                <div class="mt-4 space-y-1">
                    <p class="text-xs font-medium italic opacity-70">Issued: {{ $cert->issue_date }} {{ $cert->expiration_date ? '- Expires: ' . $cert->expiration_date : '' }}</p>
                    @if($cert->credential_id)
                    <p class="text-xs font-medium opacity-50 mt-2">Credential ID: {{ $cert->credential_id }}</p>
                    @endif
                </div>
            </div>

            @if($cert->credential_url)
            <div class="mt-4 pt-4 border-t-2 border-black dark:border-white">
                <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener noreferrer" class="block text-center w-full bg-black text-white dark:bg-white dark:text-black py-2 text-xs font-black uppercase tracking-widest hover:opacity-80 transition">
                    Show Credential &rarr;
                </a>
            </div>
            @endif
        </article>
        @endforeach
    </div>

    <p id="cert-empty" class="hidden text-center font-black uppercase tracking-widest opacity-60 mt-10">No certificates match your filter.</p>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var search = document.getElementById('cert-search');
    var issuer = document.getElementById('cert-issuer');
    var cards = Array.prototype.slice.call(document.querySelectorAll('[data-cert-card]'));
    var empty = document.getElementById('cert-empty');
    var count = document.getElementById('cert-count');
    if (!search || !cards.length) return;

    function apply() {
        var q = (search.value || '').toLowerCase().trim();
        var org = issuer ? issuer.value : '';
        var shown = 0;

        cards.forEach(function (card) {
            var text = (card.getAttribute('data-search') || '').toLowerCase();
            var ok = (!q || text.indexOf(q) > -1) && (!org || card.getAttribute('data-org') === org);
            card.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });

        if (empty) empty.classList.toggle('hidden', shown > 0);
        if (count) count.textContent = shown + ' / ' + cards.length;
    }

    search.addEventListener('input', apply);
    if (issuer) issuer.addEventListener('change', apply);
    apply();
})();
</script>
@endpush