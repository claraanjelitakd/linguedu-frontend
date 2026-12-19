@extends('member.dashboard.main')

@section('title', $materi['judul'] ?? 'Video Pembelajaran')
@section('page_title', 'Video Pembelajaran')

@section('content')
    @php
        use Illuminate\Support\Str;

        $judul      = $materi['judul'] ?? 'Video Pembelajaran';
        $rawUrl     = $materi['url_video'] ?? null;   // apa adanya dari DB
        $fileVideo  = $materi['video_url'] ?? null;   // dari accessor (file upload)
        $teks       = $materi['teks_teori'] ?? 'Belum ada deskripsi untuk materi ini.';

        // --- Tentukan mana yang dipakai ---
        $directVideoUrl = null;   // untuk <video>
        $embedUrl       = null;   // untuk <iframe> (YouTube)

        // 1️⃣ Prioritas: file upload
        if ($fileVideo) {
            $directVideoUrl = $fileVideo;
        }
        // 2️⃣ Kalau tidak ada file, cek apakah url_video itu direct file (.mp4, .webm, dll)
        elseif ($rawUrl && Str::endsWith($rawUrl, ['.mp4', '.webm', '.ogg', '.mov', '.avi'])) {
            $directVideoUrl = $rawUrl;
        }
        // 3️⃣ Kalau bukan file, anggap YouTube → ubah ke embed
        elseif ($rawUrl) {
            $matches = [];
            if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/))([^\s&?/]+)~', $rawUrl, $matches)) {
                $videoId = $matches[1];
                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
            } else {
                // fallback terakhir: pakai apa adanya (bisa saja tetap ditolak, tapi jarang)
                $embedUrl = $rawUrl;
            }
        }
    @endphp

    @include('member.dashboard.partials.lesson-steps', ['active' => 1, 'slug' => $slug])

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <div class="relative rounded-2xl overflow-hidden bg-slate-900 shadow-xl" style="aspect-ratio: 16 / 9;">
                @if ($directVideoUrl)
                    {{-- 🎥 Pakai file mp4 / direct video --}}
                    <video controls class="absolute inset-0 w-full h-full">
                        <source src="{{ $directVideoUrl }}" type="video/mp4">
                        Browser kamu tidak mendukung video tag.
                    </video>
                @elseif ($embedUrl)
                    {{-- ▶️ Pakai YouTube embed --}}
                    <iframe src="{{ $embedUrl }}" title="{{ $judul }}" allowfullscreen class="absolute inset-0 w-full h-full border-0"></iframe>
                @else
                    <div class="absolute inset-0 grid place-items-center text-slate-400">
                        <div class="text-center"><i class="bi bi-camera-video-off text-4xl"></i>
                            <p class="mt-2 mb-0">Video belum tersedia.</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-5">
                <span class="le-badge le-badge--brand"><i class="bi bi-play-circle"></i> Langkah 1 dari 3</span>
                <h2 class="text-2xl font-extrabold mt-3 mb-2">{{ $judul }}</h2>
                <div class="text-slate-600 leading-relaxed">{!! $teks !!}</div>
            </div>
        </div>

        <aside class="le-card le-card__body h-fit">
            <p class="le-eyebrow m-0">Berikutnya</p>
            <h3 class="text-lg font-extrabold mt-2 mb-1">Pelajari teorinya</h3>
            <p class="text-sm text-slate-500 m-0">Setelah menonton video, baca ringkasan teori lalu kerjakan kuis untuk menyelesaikan materi ini.</p>
            <ul class="mt-4 space-y-3 list-none p-0 text-sm">
                <li class="flex items-center gap-3"><span class="le-stat__icon le-tint-brand" style="width:36px;height:36px;font-size:16px"><i class="bi bi-play-fill"></i></span> Tonton video sampai selesai</li>
                <li class="flex items-center gap-3"><span class="le-stat__icon le-tint-sky" style="width:36px;height:36px;font-size:16px"><i class="bi bi-book"></i></span> Baca teori & contoh</li>
                <li class="flex items-center gap-3"><span class="le-stat__icon le-tint-amber" style="width:36px;height:36px;font-size:16px"><i class="bi bi-patch-question"></i></span> Kerjakan kuis (lulus ≥ 60)</li>
            </ul>
            <button id="nextBtn" class="le-btn le-btn--primary le-btn--block le-btn--lg mt-6">
                Lanjut ke Teori <i class="bi bi-arrow-right"></i>
            </button>
        </aside>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.getElementById("nextBtn").addEventListener("click", () => {
                window.location.href = "{{ route('member.teori', ['slug' => $slug]) }}";
            });
        });
    </script>
@endsection
