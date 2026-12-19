/* Latihan telepon dengan Kiko. Naskahnya dari config/percakapan.php, suaranya dari browser. */
(function () {
    const { courses, nama } = window.KIKO_CALL;
    const $ = id => document.getElementById(id);
    const screen = $('callScreen');
    const synth = window.speechSynthesis;
    const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    let course, scene, turn, firstTry, score, seconds, clock, ring, audio, listener;
    let session = 0; // naik setiap telepon dimulai atau ditutup, supaya sisa giliran lama berhenti
    let muted = false;

    const isi = s => s.replaceAll('{nama}', nama);
    const show = (el, on) => { el.hidden = !on; };

    function button(text, roman, mean) {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'call-reply';
        b.textContent = isi(text);
        for (const t of [roman, mean]) {
            if (!t) continue;
            const s = document.createElement('small');
            s.textContent = isi(t);
            b.append(s);
        }
        return b;
    }

    // ---------- suara ----------
    const voiceFor = locale => synth?.getVoices().find(v => v.lang.replace('_', '-').startsWith(locale.slice(0, 2)));
    synth?.getVoices(); // memicu browser memuat daftar suara

    function speak(text) {
        const me = session;
        screen.classList.add('is-talking');
        return new Promise(resolve => {
            let guard;
            const done = () => {
                clearTimeout(guard);
                if (me === session) screen.classList.remove('is-talking');
                resolve(me === session);
            };
            const voice = !muted && voiceFor(course.locale);
            guard = setTimeout(done, voice ? 4000 + text.length * 250 : 900 + text.length * 35);
            if (!voice) return;
            const u = new SpeechSynthesisUtterance(text);
            u.voice = voice;
            u.lang = course.locale;
            u.rate = 0.9;
            u.onend = u.onerror = done;
            synth.cancel();
            synth.speak(u);
        });
    }

    function ringOnce() {
        if (muted) return;
        try {
            audio = audio || new (window.AudioContext || window.webkitAudioContext)();
            [523, 659, 784].forEach((f, i) => {
                const o = audio.createOscillator(), g = audio.createGain(), t = audio.currentTime + i * 0.16;
                o.frequency.value = f;
                g.gain.setValueAtTime(0.0001, t);
                g.gain.exponentialRampToValueAtTime(0.12, t + 0.03);
                g.gain.exponentialRampToValueAtTime(0.0001, t + 0.3);
                o.connect(g).connect(audio.destination);
                o.start(t);
                o.stop(t + 0.32);
            });
        } catch (e) { /* nada dering boleh gagal */ }
    }

    // ---------- alur ----------
    function open(c, s) {
        session++;
        course = c;
        scene = s;
        turn = 0;
        score = 0;
        seconds = 0;
        screen.hidden = false;
        screen.className = 'call-screen is-ringing';
        document.body.style.overflow = 'hidden';
        $('callStatus').textContent = 'Panggilan masuk...';
        $('callRing').querySelector('p').textContent = `${s.title} · ${c.label}`;
        show($('callRing'), true);
        show($('callTalk'), false);
        show($('callDone'), false);
        ringOnce();
        ring = setInterval(ringOnce, 1900);
        $('callAnswer').focus();
    }

    function stopAll() {
        session++;
        clearInterval(ring);
        clearInterval(clock);
        synth?.cancel();
        listener?.abort();
        screen.classList.remove('is-ringing', 'is-talking');
    }

    function close() {
        stopAll();
        screen.hidden = true;
        document.body.style.overflow = '';
    }

    function answer() {
        clearInterval(ring);
        screen.classList.remove('is-ringing');
        show($('callRing'), false);
        show($('callTalk'), true);
        const tick = () => { $('callStatus').textContent = `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`; };
        tick();
        clock = setInterval(() => { seconds++; tick(); }, 1000);
        next();
    }

    async function next() {
        const [say, roman, mean, replies] = scene.turns[turn];
        firstTry = true;
        $('callSay').textContent = isi(say);
        $('callRoman').textContent = isi(roman);
        $('callMean').textContent = isi(mean);
        $('callReplies').replaceChildren();
        $('callMic').disabled = true;
        $('callNote').textContent = !muted && !voiceFor(course.locale) ? `Perangkat ini belum punya suara ${course.label}. Baca teksnya, ya.` : '';
        if (!await speak(isi(say))) return;

        replies.map((r, i) => ({ r, ok: i === 0 }))
            .sort(() => Math.random() - 0.5)
            .forEach(({ r, ok }) => {
                const b = button(...r);
                b.dataset.ok = ok ? '1' : '';
                b.dataset.text = isi(r[0]);
                b.addEventListener('click', () => choose(b));
                $('callReplies').append(b);
            });
        $('callMic').disabled = !Recognition;
        $('callNote').textContent = Recognition ? 'Ketuk jawabanmu, atau tekan Bicara dan ucapkan.' : 'Ketuk jawabanmu.';
    }

    async function choose(b) {
        listener?.abort();
        if (!b.dataset.ok) {
            firstTry = false;
            b.classList.add('is-wrong');
            b.disabled = true;
            $('callNote').textContent = 'Kurang cocok dengan pertanyaan Kiko. Coba jawaban lain.';
            return;
        }
        $('callReplies').querySelectorAll('button').forEach(x => { x.disabled = true; });
        $('callMic').disabled = true;
        b.classList.add('is-right');
        if (firstTry) score++;
        $('callNote').textContent = firstTry ? 'Tepat sekali!' : 'Nah, itu jawabannya!';
        const me = session;
        await new Promise(r => setTimeout(r, 1100));
        if (me !== session) return;
        turn++;
        turn < scene.turns.length ? next() : finish();
    }

    function finish() {
        stopAll();
        const total = scene.turns.length;
        $('callStatus').textContent = 'Panggilan selesai';
        $('callScore').textContent = `${score} dari ${total} jawaban tepat di percobaan pertama`;
        $('callPraise').textContent = score === total ? 'Keren, lancar sekali!' : score >= total / 2 ? 'Bagus! Sekali lagi pasti makin lancar.' : 'Tidak apa-apa, latihan lagi bareng Kiko, yuk.';
        show($('callTalk'), false);
        show($('callDone'), true);
        $('callAgain').focus();
    }

    // ---------- mikrofon ----------
    const bersih = s => s.toLowerCase().normalize('NFKC').replace(/[^\p{L}\p{N}]/gu, '');
    function mirip(a, b) {
        const pasangan = s => { const p = []; for (let i = 0; i < s.length - 1; i++) p.push(s.slice(i, i + 2)); return p; };
        const x = pasangan(bersih(a)), y = pasangan(bersih(b)), n = x.length + y.length;
        let sama = 0;
        for (const p of x) { const i = y.indexOf(p); if (i > -1) { sama++; y.splice(i, 1); } }
        return n ? 2 * sama / n : 0;
    }

    function listen() {
        if (listener) return listener.abort();
        synth?.cancel();
        const me = session;
        listener = new Recognition();
        listener.lang = course.locale;
        listener.maxAlternatives = 4;
        $('callMic').classList.add('is-on');
        $('callNote').textContent = 'Kiko mendengarkan...';
        let pesan = 'Suaramu belum terdengar. Coba lagi, atau ketuk jawabannya.';
        let cocok = null;
        listener.onresult = e => {
            const alt = [...e.results[0]].map(x => x.transcript);
            let best = 0;
            for (const b of $('callReplies').querySelectorAll('button:not(:disabled)')) {
                for (const t of alt) { const m = mirip(t, b.dataset.text); if (m > best) { best = m; cocok = b; } }
            }
            if (best < 0.55) { cocok = null; pesan = `Terdengar: "${alt[0]}". Coba ucapkan salah satu jawaban di atas.`; }
        };
        listener.onerror = e => {
            if (e.error === 'not-allowed') pesan = 'Mikrofon belum diizinkan. Kamu tetap bisa mengetuk jawabannya.';
            if (e.error === 'network') pesan = 'Pengenalan suara butuh internet. Ketuk saja jawabannya.';
            if (e.error === 'aborted') pesan = 'Ketuk jawabanmu, atau tekan Bicara dan ucapkan.';
        };
        listener.onend = () => {
            listener = null;
            $('callMic').classList.remove('is-on');
            if (me !== session || $('callMic').disabled) return;
            cocok ? choose(cocok) : ($('callNote').textContent = pesan);
        };
        listener.start();
    }

    // ---------- daftar percakapan ----------
    courses.forEach(c => {
        const h = document.createElement('h2');
        h.className = 'text-lg font-extrabold mt-6 mb-3';
        h.textContent = c.label;
        const grid = document.createElement('div');
        grid.className = 'call-scenes';
        c.scenes.forEach(s => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'le-card le-card--hover le-card__body call-scene';
            const icon = document.createElement('span');
            icon.className = 'call-scene__icon';
            icon.innerHTML = `<i class="bi ${s.icon}"></i>`;
            const t = document.createElement('span');
            const judul = document.createElement('strong');
            judul.className = 'block';
            judul.textContent = s.title;
            const desc = document.createElement('span');
            desc.className = 'text-sm text-slate-500';
            desc.textContent = s.desc;
            t.append(judul, desc);
            b.append(icon, t);
            b.addEventListener('click', () => open(c, s));
            grid.append(b);
        });
        $('callList').append(h, grid);
    });

    $('callAnswer').addEventListener('click', answer);
    document.querySelectorAll('[data-call-close]').forEach(b => b.addEventListener('click', close));
    $('callAgain').addEventListener('click', () => open(course, scene));
    $('callMic').addEventListener('click', listen);
    $('callRepeat').addEventListener('click', () => speak($('callSay').textContent));
    $('callMute').addEventListener('click', () => {
        muted = !muted;
        if (muted) synth?.cancel();
        $('callMute').classList.toggle('is-on', muted);
        $('callMute').setAttribute('aria-pressed', muted);
        $('callMute').querySelector('i').className = `bi ${muted ? 'bi-volume-mute-fill' : 'bi-volume-up-fill'}`;
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !screen.hidden) close(); });
    window.addEventListener('pagehide', stopAll);
})();
