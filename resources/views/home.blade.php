@extends('layouts.main')
@section('title', 'LinguEdu: belajar bahasa bareng Kiko')

@php
    $mulai = Auth::check() ? route('dashboard.index') : route('register.simulasi');
    $ajakan = Auth::check() ? 'Lanjut belajar' : 'Mulai belajar';
@endphp

@section('content')
    <div class="lp">
        {{-- PEMBUKA --}}
        <section class="lp-hero" id="lpHero">
            <div class="lp-wrap lp-hero__grid">
                <div>
                    <h1>Belajar bahasa, sedikit demi sedikit, bareng Kiko.</h1>
                    <p class="lp-lead">Video, teori, kuis, dan latihan telepon dalam bahasa Inggris, Jepang, atau Korea.</p>
                    <div class="lp-cta">
                        <a href="{{ $mulai }}" class="le-btn le-btn--lg lp-btn">{{ $ajakan }}</a>
                        <a href="#paket" class="le-btn le-btn--lg lp-btn lp-btn--line">Lihat paket</a>
                    </div>
                </div>
                <div class="lp-kiko">
                    <span class="lp-word lp-word--1" lang="en">Hello!</span>
                    <span class="lp-word lp-word--2" lang="ja">こんにちは</span>
                    <span class="lp-word lp-word--3" lang="ko">안녕하세요</span>
                    @include('partials.mascot')
                </div>
            </div>
        </section>

        {{-- PILIH BAHASA --}}
        <section id="bahasa" class="lp-wrap lp-sec">
            <h2>Mau belajar bahasa apa?</h2>
            <div class="lp-langs">
                @foreach ([['inggris', 'Inggris', 'en', 'Hello!', 'Abc'], ['jepang', 'Jepang', 'ja', 'こんにちは', 'あ'], ['korea', 'Korea', 'ko', '안녕하세요', '한']] as [$kunci, $nama, $kode, $sapa, $huruf])
                    <a href="{{ route('register.simulasi', ['bahasa' => $kunci]) }}" class="lp-lang">
                        <span class="lp-lang__glyph" lang="{{ $kode }}" aria-hidden="true">{{ $huruf }}</span>
                        <span>
                            <strong>Bahasa {{ $nama }}</strong>
                            <span class="lp-lang__hi" lang="{{ $kode }}">{{ $sapa }}</span>
                        </span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- CARA BELAJAR --}}
        <section id="cara" class="lp-band">
            <div class="lp-wrap lp-sec">
                <h2>Cara belajarnya</h2>
                <ol class="lp-steps">
                    @foreach ([['bi-play-fill', 'Tonton video', 'Setiap materi dibuka dengan video.'], ['bi-book-fill', 'Baca teori', 'Konsep, contoh, dan ringkasannya.'], ['bi-patch-question-fill', 'Kerjakan kuis', 'Nilai langsung keluar. Lulus mulai dari 60.'], ['bi-unlock-fill', 'Buka level baru', 'Selesaikan satu level, level berikutnya terbuka.']] as [$ikon, $judul, $teks])
                        <li>
                            <span class="lp-steps__icon"><i class="bi {{ $ikon }}" aria-hidden="true"></i></span>
                            <h3>{{ $judul }}</h3>
                            <p>{{ $teks }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- TELEPON KIKO --}}
        <section id="telepon" class="lp-wrap lp-sec lp-split">
            <div class="lp-phone" role="img" aria-label="Contoh telepon dengan Kiko. Kiko bertanya: Where are you from? Jawaban yang dipilih: I am from Indonesia.">
                <div aria-hidden="true">
                    <p class="lp-phone__name">Kiko <span>00:12</span></p>
                    <div class="lp-phone__face is-talking">@include('partials.mascot', ['headset' => true])</div>
                    <p class="lp-phone__say">Nice to meet you! Where are you from?</p>
                    <p class="lp-phone__reply">I am a student.</p>
                    <p class="lp-phone__reply lp-phone__reply--ok"><i class="bi bi-check-lg"></i> I am from Indonesia.</p>
                </div>
            </div>
            <div>
                <h2>Latihan ngobrol lewat telepon</h2>
                <p class="lp-lead">Kiko menelepon dan bertanya. Kamu menjawab dengan mengetuk pilihan, atau mengucapkannya.</p>
                <ul class="lp-checks">
                    <li>Topik sehari-hari: kenalan dan pesan kopi</li>
                    <li>Ada cara baca dan artinya</li>
                    <li>Salah jawab? Coba lagi sampai pas</li>
                </ul>
            </div>
        </section>

        {{-- KEMAJUAN DAN SERTIFIKAT --}}
        <section class="lp-band">
            <div class="lp-wrap lp-sec lp-split lp-split--flip">
                <div>
                    <h2>Lihat kemajuanmu, raih sertifikat</h2>
                    <p class="lp-lead">Progres tiap level dan semua nilai kuis tercatat. Setelah Level 3 selesai, ikuti ujian akhir. Nilai 70 ke atas mendapat sertifikat LinguEdu yang bisa diunduh sebagai PDF.</p>
                </div>
                <div class="lp-cert" role="img" aria-label="Contoh sertifikat LinguEdu untuk Nadia Putri, Bahasa Inggris Basic, nilai 100.">
                    <div aria-hidden="true">
                        <span class="lp-cert__tag">Contoh</span>
                        <i class="bi bi-award-fill"></i>
                        <p>Sertifikat Kelulusan</p>
                        <strong>Nadia Putri</strong>
                        <p>Bahasa Inggris, Basic</p>
                        <span class="lp-cert__score">100 / 100</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- PAKET --}}
        <section id="paket" class="lp-wrap lp-sec">
            <h2>Pilih paket</h2>
            @if (count($paket))
                <div class="lp-plans" tabindex="0" role="group" aria-label="Daftar paket">
                    @foreach ($paket as $p)
                        @php $favorit = strtolower($p['nama_paket']) === 'intermediate'; @endphp
                        <article class="lp-plan {{ $favorit ? 'lp-plan--fav' : '' }}">
                            <h3>{{ $p['nama_paket'] }} @if ($favorit)<span>Favorit</span>@endif</h3>
                            <p class="lp-plan__price">Rp{{ number_format($p['harga'], 0, ',', '.') }}</p>
                            <ul class="lp-checks">
                                @foreach (array_filter(array_map('trim', preg_split('/[,\r\n]+/', $p['desc'] ?? ''))) as $isi)
                                    <li>{{ ucfirst($isi) }}</li>
                                @endforeach
                            </ul>
                            <a href="{{ route('register.simulasi', ['paket' => $p['id']]) }}" class="le-btn le-btn--block lp-btn {{ $favorit ? '' : 'lp-btn--line' }}">Pilih {{ $p['nama_paket'] }}</a>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="le-card le-empty">Daftar paket belum bisa dimuat. Coba muat ulang halaman ini sebentar lagi.</p>
            @endif
        </section>

        {{-- PERTANYAAN --}}
        <section class="lp-band">
            <div class="lp-wrap lp-sec lp-faq">
                <h2>Pertanyaan yang sering muncul</h2>
                <div>
                    @foreach ([['Kapan akun saya aktif?', 'Setelah admin memeriksa bukti pembayaranmu. Sebelum itu kamu belum bisa masuk.'], ['Bagaimana cara membayar?', 'Transfer BCA atau scan QRIS di halaman pendaftaran, lalu unggah bukti pembayarannya dalam format JPG atau PNG.'], ['Bisa dibuka di HP?', 'Bisa. Semua halaman menyesuaikan layar HP, dan tidak perlu memasang aplikasi.'], ['Berapa kali boleh ikut ujian akhir?', 'Satu kali, jadi selesaikan dulu semua materi dan kuisnya. Kuis per materi boleh diulang.']] as [$tanya, $jawab])
                        <details>
                            <summary>{{ $tanya }}</summary>
                            <p>{{ $jawab }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- AJAKAN TERAKHIR --}}
        <section class="lp-wrap lp-sec">
            <div class="lp-end">
                @include('partials.mascot', ['headset' => true])
                <div>
                    <h2>Kiko sudah menunggu teleponmu</h2>
                    <a href="{{ $mulai }}" class="le-btn le-btn--lg le-btn--white">{{ $ajakan }}</a>
                </div>
            </div>
        </section>
    </div>

    <div class="lp-sticky" id="lpSticky" inert>
        <a href="{{ $mulai }}" class="le-btn le-btn--lg le-btn--block lp-btn">{{ $ajakan }}</a>
    </div>
@endsection

@push('scripts')
    <script>
        // Di HP, tombol ajakan menempel di bawah setelah bagian pembuka terlewati.
        new IntersectionObserver(([e]) => {
            const bar = document.getElementById('lpSticky');
            bar.classList.toggle('is-on', !e.isIntersecting);
            bar.inert = e.isIntersecting;
        }).observe(document.getElementById('lpHero'));
    </script>
@endpush
