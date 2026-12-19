@extends('member.dashboard.main')

@section('title', 'Telepon Kiko')
@section('page_title', 'Telepon Kiko')

@section('content')
    <div class="call">
        <div class="call-hero">
            @include('partials.mascot', ['headset' => true])
            <div>
                <h1 class="text-2xl">Teleponan sama Kiko</h1>
                <p>Pilih topik, angkat teleponnya, lalu jawab dengan mengetuk atau berbicara.</p>
            </div>
        </div>

        <div id="callList"></div>

        <p class="text-sm text-slate-500 mt-6 mb-0">
            Tombol Bicara memakai pengenalan suara dari browser. Di Chrome, rekaman suaramu bisa diproses oleh server Google.
            LinguEdu tidak menyimpan suaramu. Kalau tidak mau memakai mikrofon, ketuk saja jawabannya.
        </p>
    </div>

    <div id="callScreen" class="call-screen" role="dialog" aria-modal="true" aria-label="Telepon dengan Kiko" hidden>
        <div class="call-top">
            <strong>Kiko</strong>
            <span id="callStatus"></span>
        </div>

        <div class="call-stage">
            <div class="call-avatar">@include('partials.mascot', ['headset' => true])</div>
        </div>

        <div class="call-panel">
            <div id="callRing">
                <p class="text-center font-semibold mb-5"></p>
                <div class="call-actions">
                    <button type="button" class="call-btn call-btn--end" data-call-close><i class="bi bi-telephone-x-fill"></i> Tolak</button>
                    <button type="button" class="call-btn call-btn--ok" id="callAnswer"><i class="bi bi-telephone-fill"></i> Angkat</button>
                </div>
            </div>

            <div id="callTalk" hidden>
                <div class="call-bubble" aria-live="polite">
                    <p class="call-say" id="callSay"></p>
                    <p class="call-roman" id="callRoman"></p>
                    <p class="call-mean" id="callMean"></p>
                </div>
                <div class="call-replies" id="callReplies"></div>
                <p class="call-note" id="callNote" role="status"></p>
                <div class="call-actions">
                    <button type="button" class="call-btn" id="callMute" aria-pressed="false"><i class="bi bi-volume-up-fill"></i> Suara</button>
                    <button type="button" class="call-btn" id="callRepeat"><i class="bi bi-arrow-repeat"></i> Ulangi</button>
                    <button type="button" class="call-btn" id="callMic"><i class="bi bi-mic-fill"></i> Bicara</button>
                    <button type="button" class="call-btn call-btn--end" data-call-close><i class="bi bi-telephone-x-fill"></i> Tutup</button>
                </div>
            </div>

            <div id="callDone" hidden>
                <div class="call-bubble">
                    <p class="call-say" id="callPraise"></p>
                    <p class="call-mean" id="callScore"></p>
                </div>
                <div class="call-actions mt-6">
                    <button type="button" class="call-btn call-btn--ok" id="callAgain"><i class="bi bi-telephone-fill"></i> Telepon lagi</button>
                    <button type="button" class="call-btn" data-call-close><i class="bi bi-grid-fill"></i> Topik lain</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.KIKO_CALL = { courses: @json($courses), nama: @json($nama) };
    </script>
    <script src="{{ asset('js/call.js') }}"></script>
@endpush
