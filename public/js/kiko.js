/* Fakta bahasa dan layar loading Kiko. Layar hanya muncul kalau perpindahan halaman terasa lama. */
(function () {
    const FACTS = [
        'Kalimat "The quick brown fox jumps over the lazy dog" memuat semua huruf alfabet Inggris.',
        'Huruf yang paling sering dipakai dalam bahasa Inggris adalah huruf E.',
        '"I am." sudah termasuk kalimat lengkap dalam bahasa Inggris.',
        'Bahasa Jepang memakai tiga jenis aksara sekaligus: hiragana, katakana, dan kanji.',
        'Hiragana dan katakana masing-masing punya 46 huruf dasar.',
        'Kata serapan asing dalam bahasa Jepang biasanya ditulis dengan katakana.',
        'Daftar kanji umum di Jepang berisi 2.136 karakter.',
        'Hangul, aksara Korea, diumumkan pada 1446 di masa Raja Sejong.',
        'Hangul modern punya 24 huruf dasar: 14 konsonan dan 10 vokal.',
        'Bentuk huruf Korea ㄴ meniru posisi lidah saat mengucapkannya.',
    ];
    const DELAY = 400;
    const loader = document.getElementById('kikoLoader');
    const pick = () => FACTS[Math.floor(Math.random() * FACTS.length)];

    document.querySelectorAll('[data-kiko-fact]').forEach(el => { el.textContent = pick(); });
    if (!loader) return;

    let timer, guard;
    function hide() {
        clearTimeout(timer);
        clearTimeout(guard);
        loader.classList.remove('is-open');
        loader.setAttribute('aria-hidden', 'true');
    }
    window.addEventListener('beforeunload', () => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            loader.querySelector('[data-kiko-fact]').textContent = pick();
            loader.classList.add('is-open');
            loader.setAttribute('aria-hidden', 'false');
            guard = setTimeout(hide, 20000); // jaga-jaga kalau perpindahan dibatalkan
        }, DELAY);
    });
    window.addEventListener('pageshow', hide);
})();
