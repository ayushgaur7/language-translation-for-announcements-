<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Station Display Board</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #0a0a0a;
            --bar:     #101010;
            --bar-alt: #0d0d0d;
            --border:  #1c1c1c;
            --text:    #efefef;
            --muted:   #444;
            --label-w: 90px;
        }

        html, body {
            height: 100%;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', system-ui, sans-serif;
            overflow: hidden;
        }
        body { display: flex; flex-direction: column; }

        /* ── Top bar ── */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
            height: 48px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .station-name {
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .clock {
            font-size: 0.8rem;
            letter-spacing: 0.08em;
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        /* ── Board ── */
        .board {
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* ── Single announcement row/bar ── */
        .ann-bar {
            flex: 1;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            min-height: 0;
        }
        .ann-bar:last-child { border-bottom: none; }
        .ann-bar:nth-child(even) { background: var(--bar-alt); }
        .ann-bar:nth-child(odd)  { background: var(--bar); }

        /* Language label — left column */
        .bar-lang {
            flex-shrink: 0;
            width: var(--label-w);
            padding: 0 1.25rem;
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--muted);
            border-right: 1px solid var(--border);
            align-self: stretch;
            display: flex;
            align-items: center;
            opacity: 0;
            transition: opacity 0.35s ease;
        }
        .bar-lang.visible { opacity: 1; }

        /* Message text — main area */
        .bar-text {
            flex: 1;
            padding: 0 2rem;
            font-weight: 300;
            line-height: 1.3;
            letter-spacing: -0.01em;
            color: var(--text);
            opacity: 0;
            transform: translateY(6px);
            transition: opacity 0.4s ease 0.05s, transform 0.4s ease 0.05s;
            /* Dynamic font size via JS */
        }
        .bar-text.visible { opacity: 1; transform: translateY(0); }

        /* Progress line at bottom of each bar */
        .bar-progress {
            position: absolute;
            bottom: 0; left: 0; right: 100%;
            height: 1px;
            background: #2a2a2a;
            /* transition set dynamically */
        }
        .bar-progress.animate { right: 0; }

        /* ── No-data ── */
        .no-data {
            flex: 1;
            display: none;
            justify-content: center;
            align-items: center;
            font-size: 0.65rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--muted);
        }

        /* ── Loader ── */
        @keyframes pulse { 0%,100%{opacity:0.2} 50%{opacity:0.8} }
        .loader {
            flex: 1;
            display: none;
            justify-content: center;
            align-items: center;
        }
        .loader-dot {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: var(--muted);
            animation: pulse 1.4s ease-in-out infinite;
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="station-name">Information · जानकारी · Información</div>
        <div class="clock" id="clock">00:00:00</div>
    </div>

    <div class="board" id="board">
        <div class="loader" id="loader"><div class="loader-dot"></div></div>
        <div class="no-data" id="no-data">No active announcements</div>
    </div>

    <script>
        // ── Clock ──
        (function () {
            const el = document.getElementById('clock');
            function tick() { el.textContent = new Date().toLocaleTimeString('en-GB', { hour12: false }); }
            setInterval(tick, 1000); tick();
        })();

        // ── Elements ──
        const board  = document.getElementById('board');
        const loader = document.getElementById('loader');
        const noData = document.getElementById('no-data');

        // annId → { el, langEl, textEl, prog, translations, idx, timerId }
        const rows = new Map();

        // ── Fixed duration (ms) ──
        const DISPLAY_DURATION = 8000;

        // ── Font size scales with bar height (number of bars) ──
        function barFontSize(count) {
            if (count === 1) return 'clamp(1.8rem, 4vw, 4rem)';
            if (count === 2) return 'clamp(1.4rem, 3vw, 3rem)';
            if (count === 3) return 'clamp(1.1rem, 2.4vw, 2.4rem)';
            if (count === 4) return 'clamp(0.95rem, 2vw, 2rem)';
            return 'clamp(0.8rem, 1.6vw, 1.6rem)';
        }

        // ── Show next translation in a row ──
        function cycleRow(state) {
            const { translations, langEl, textEl, prog } = state;
            if (!translations.length) return;

            const t        = translations[state.idx];
            state.idx      = (state.idx + 1) % translations.length;
            const duration = DISPLAY_DURATION;

            // Fade out
            langEl.classList.remove('visible');
            textEl.classList.remove('visible');
            prog.classList.remove('animate');
            prog.style.transition = 'none';

            setTimeout(() => {
                langEl.textContent = t.language ? t.language.name : t.language_code;
                textEl.textContent = t.translated_text;
                langEl.classList.add('visible');
                textEl.classList.add('visible');

                if (translations.length > 1) {
                    void prog.offsetWidth;
                    prog.style.transition = `right ${duration}ms linear`;
                    requestAnimationFrame(() => prog.classList.add('animate'));
                }
            }, 380);

            if (translations.length > 1) {
                clearTimeout(state.timerId);
                state.timerId = setTimeout(() => cycleRow(state), duration + 380);
            }
        }

        // ── Create a row element ──
        function createRow(ann, count) {
            const bar  = document.createElement('div');
            bar.className  = 'ann-bar';
            bar.dataset.id = ann.id;

            const langEl = document.createElement('div');
            langEl.className = 'bar-lang';

            const textEl = document.createElement('div');
            textEl.className  = 'bar-text';
            textEl.style.fontSize = barFontSize(count);

            const prog = document.createElement('div');
            prog.className = 'bar-progress';

            bar.appendChild(langEl);
            bar.appendChild(textEl);
            bar.appendChild(prog);

            return { el: bar, langEl, textEl, prog };
        }

        // ── Render / update ──
        function renderRows(announcements) {
            const count       = announcements.length;
            const incomingIds = new Set(announcements.map(a => String(a.id)));

            // Remove rows for gone announcements
            rows.forEach((state, id) => {
                if (!incomingIds.has(String(id))) {
                    clearTimeout(state.timerId);
                    state.el.remove();
                    rows.delete(id);
                }
            });

            // Add new rows
            announcements.forEach(ann => {
                if (rows.has(ann.id)) return;

                let translations = ann.translations || [];
                if (!translations.length) {
                    translations = [{ language_code: 'en', translated_text: ann.original_text, language: { name: 'English' } }];
                }

                const { el, langEl, textEl, prog } = createRow(ann, count);
                board.appendChild(el);

                const state = { el, langEl, textEl, prog, translations, idx: 0, timerId: null };
                rows.set(ann.id, state);
                cycleRow(state);
            });

            // Update font sizes if count changed
            rows.forEach(state => {
                state.textEl.style.fontSize = barFontSize(rows.size);
            });
        }

        // ── Fetch ──
        async function fetchActive() {
            try {
                const res  = await fetch('/api/active-announcements');
                if (!res.ok) return;
                const data = await res.json();

                loader.style.display = 'none';

                if (!data || !data.length) {
                    rows.forEach(s => clearTimeout(s.timerId));
                    rows.clear();
                    // Remove all bars
                    board.querySelectorAll('.ann-bar').forEach(el => el.remove());
                    noData.style.display = 'flex';
                    return;
                }

                noData.style.display = 'none';
                renderRows(data);

            } catch (e) { console.error(e); }
        }

        loader.style.display = 'flex';
        fetchActive();
        setInterval(fetchActive, 5000);
    </script>
</body>
</html>
