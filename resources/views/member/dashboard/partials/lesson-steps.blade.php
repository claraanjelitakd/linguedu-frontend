{{-- Lesson progress strip: Video -> Teori -> Kuis. Expects $active (1-3) and $slug. --}}
@php
    $lessonSteps = [
        1 => ['label' => 'Video', 'icon' => 'bi-play-circle-fill', 'url' => route('member.video', ['slug' => $slug])],
        2 => ['label' => 'Teori', 'icon' => 'bi-book-fill', 'url' => route('member.teori', ['slug' => $slug])],
        3 => ['label' => 'Kuis', 'icon' => 'bi-patch-question-fill', 'url' => route('member.kuis.show', ['slug' => $slug])],
    ];
@endphp
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <a href="{{ route('dashboard.materi') }}" class="le-btn le-btn--ghost le-btn--sm">
        <i class="bi bi-arrow-left"></i> Semua materi
    </a>
    <div class="flex items-center gap-1 sm:gap-2 text-xs sm:text-sm font-bold">
        @foreach ($lessonSteps as $n => $st)
            @php $state = $n < $active ? 'done' : ($n === $active ? 'current' : 'next'); @endphp
            <a href="{{ $st['url'] }}"
                class="flex items-center gap-1.5 rounded-full px-3 py-1.5 {{ $state === 'current' ? 'bg-brand-600 text-white shadow' : ($state === 'done' ? 'bg-emerald-50 text-emerald-700' : 'bg-white text-slate-400 border border-slate-200') }}">
                <i class="bi {{ $state === 'done' ? 'bi-check-circle-fill' : $st['icon'] }}"></i> {{ $st['label'] }}
            </a>
            @if ($n < 3)
                <span class="w-3 sm:w-6 h-px bg-slate-300"></span>
            @endif
        @endforeach
    </div>
</div>
