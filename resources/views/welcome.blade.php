<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Локальный музыкальный плеер на Laravel: свои треки без «чистых» версий, синхронные тексты LRC, 8-полосный эквалайзер, две темы и личная статистика.">
    <title>VYNL SOUL — слушай оригинал</title>
    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%23161412'/%3E%3Ccircle cx='16' cy='16' r='6.5' fill='%23E04E2A'/%3E%3Ccircle cx='16' cy='16' r='1.6' fill='%23F7F3EA'/%3E%3C/svg%3E">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        // инициализация темы до отрисовки, чтобы не было вспышки
        (function() {
            if (localStorage.getItem('vs-theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        html {
            scroll-behavior: smooth;
            color-scheme: light;
        }

        html.dark {
            color-scheme: dark;
        }

        ::selection {
            background: #E04E2A;
            color: #F7F3EA;
        }

        /* бумажное зерно поверх всего */
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 70;
            pointer-events: none;
            opacity: .045;
            background-image: url("data:image/svg+xml;utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.6'/%3E%3C/svg%3E");
        }

        /* ---------- винил ---------- */
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .vinyl-disc {
            background:
                radial-gradient(circle at 50% 50%, transparent 62%, rgb(0 0 0 / .38) 96%),
                repeating-radial-gradient(circle at 50% 50%, #100E0C 0 2px, #26221C 2px 4.5px);
            animation: spin 1.8s linear infinite;
            /* 33 1/3 об/мин */
        }

        .vinyl-disc.is-paused {
            animation-play-state: paused;
        }

        .vinyl-sheen {
            background: conic-gradient(from 232deg,
                    rgb(255 255 255 / .13), transparent 14%, transparent 50%,
                    rgb(255 255 255 / .08) 66%, transparent 84%, rgb(255 255 255 / .13));
            mix-blend-mode: screen;
        }

        .tonearm {
            position: absolute;
            top: -6%;
            right: -2%;
            width: 15%;
            height: 64%;
            z-index: 6;
            pointer-events: none;
        }

        .tonearm .pivot {
            position: absolute;
            top: 0;
            right: 0;
            width: 44%;
            aspect-ratio: 1/1;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, #cfc9bd, #6f6a60 62%, #3a3733);
            box-shadow: 0 4px 10px rgb(0 0 0 / .3);
        }

        .tonearm .arm {
            position: absolute;
            top: 4%;
            right: calc(22% - 2px);
            width: 4px;
            height: 100%;
            border-radius: 4px;
            background: linear-gradient(180deg, #b9b3a6, #55504a 70%, #2e2b27);
            transform-origin: 50% 5%;
            transform: rotate(29deg);
            transition: transform .9s cubic-bezier(.3, 1.2, .35, 1);
        }

        .turntable.playing .tonearm .arm {
            transform: rotate(10deg);
        }

        .tonearm .arm::before {
            /* противовес */
            content: "";
            position: absolute;
            top: -8%;
            left: 50%;
            transform: translateX(-50%);
            width: 12px;
            height: 22px;
            border-radius: 6px;
            background: #26231F;
        }

        .tonearm .arm::after {
            /* головка со звукоснимателем */
            content: "";
            position: absolute;
            bottom: -1.5%;
            left: 50%;
            transform: translateX(-52%);
            width: 12px;
            height: 26px;
            border-radius: 3px;
            background: #1D1B18;
            box-shadow: inset 0 0 0 1px rgb(255 255 255 / .09);
        }

        /* прогресс трека */
        @keyframes fill {
            from {
                transform: scaleX(0);
            }

            to {
                transform: scaleX(1);
            }
        }

        .pbar {
            transform-origin: 0 50%;
            animation: fill 252s linear forwards;
            animation-play-state: paused;
        }

        .turntable.playing .pbar {
            animation-play-state: running;
        }

        /* ---------- бегущая строка ---------- */
        @keyframes marquee {
            to {
                transform: translateX(-50%);
            }
        }

        .marquee-track {
            animation: marquee 30s linear infinite;
        }

        /* ---------- демо текстов ---------- */
        .lrc-window {
            -webkit-mask-image: linear-gradient(180deg, transparent, #000 16%, #000 84%, transparent);
            mask-image: linear-gradient(180deg, transparent, #000 16%, #000 84%, transparent);
        }

        .lrc-line {
            transition: color .35s ease, opacity .35s ease;
        }

        .lrc-line .tc {
            transition: color .35s ease;
        }

        #lrcInner {
            transition: transform .5s ease;
        }

        /* мини-эквалайзер «сейчас играет» */
        @keyframes eqbar {

            0%,
            100% {
                transform: scaleY(.3);
            }

            50% {
                transform: scaleY(1);
            }
        }

        .eqbar {
            transform-origin: 50% 100%;
            animation: eqbar 1s ease-in-out infinite;
        }

        .eqbar:nth-child(2) {
            animation-delay: .18s;
        }

        .eqbar:nth-child(3) {
            animation-delay: .34s;
        }

        .eqbar:nth-child(4) {
            animation-delay: .1s;
        }

        /* ---------- вертикальные слайдеры EQ ---------- */
        input.eq {
            writing-mode: vertical-lr;
            direction: rtl;
            -webkit-appearance: none;
            appearance: none;
            width: 2.1rem;
            height: 8.5rem;
            background: transparent;
            cursor: pointer;
            accent-color: #E04E2A;
        }

        input.eq::-webkit-slider-runnable-track {
            width: 3px;
            border-radius: 2px;
            background: rgb(22 20 18 / .18);
        }

        html.dark input.eq::-webkit-slider-runnable-track {
            background: rgb(240 234 224 / .2);
        }

        input.eq::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 30px;
            border-radius: 5px;
            background: #F7F3EA;
            border: 2px solid #E04E2A;
            box-shadow: 0 3px 8px rgb(22 20 18 / .25);
        }

        html.dark input.eq::-webkit-slider-thumb {
            background: #F0EAE0;
            border-color: #FF5A36;
        }

        input.eq::-moz-range-track {
            width: 3px;
            border-radius: 2px;
            background: rgb(22 20 18 / .18);
        }

        html.dark input.eq::-moz-range-track {
            background: rgb(240 234 224 / .2);
        }

        input.eq::-moz-range-thumb {
            width: 20px;
            height: 30px;
            border-radius: 5px;
            background: #F7F3EA;
            border: 2px solid #E04E2A;
            box-shadow: 0 3px 8px rgb(22 20 18 / .25);
        }

        html.dark input.eq::-moz-range-thumb {
            background: #F0EAE0;
            border-color: #FF5A36;
        }

        @media (max-width: 480px) {
            input.eq {
                width: 1.6rem;
                height: 7.5rem;
            }

            input.eq::-webkit-slider-thumb {
                width: 16px;
                height: 24px;
            }

            input.eq::-moz-range-thumb {
                width: 16px;
                height: 24px;
            }
        }

        /* ---------- появление при скролле ---------- */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .vinyl-disc,
            .marquee-track,
            .eqbar {
                animation: none;
            }
        }
    </style>
</head>

<body class="bg-cream text-ink dark:bg-coal dark:text-bone font-sans antialiased">

    <!-- ================= НАВИГАЦИЯ ================= -->
    <header
        class="sticky top-0 z-50 border-b border-line/80 dark:border-doline/80 bg-cream/85 dark:bg-coal/85 backdrop-blur">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-6">
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                <span class="relative inline-block w-8 h-8 rounded-full bg-ink dark:bg-bone">
                    <span class="absolute inset-[30%] rounded-full bg-ember"></span>
                    <span class="absolute inset-[46%] rounded-full bg-cream dark:bg-coal"></span>
                </span>
                <span class="font-display font-bold text-lg tracking-wide">VYNL&nbsp;SOUL</span>
            </a>
            <nav
                class="hidden md:flex items-center gap-7 font-mono text-xs tracking-[0.18em] text-ink/70 dark:text-bone/70">
                <a class="hover:text-ember dark:hover:text-flame transition-colors" href="#fishki">ФИШКИ</a>
                <a class="hover:text-ember dark:hover:text-flame transition-colors" href="#texts">ТЕКСТЫ</a>
                <a class="hover:text-ember dark:hover:text-flame transition-colors" href="#eq">ЭКВАЛАЙЗЕР</a>
                <a class="hover:text-ember dark:hover:text-flame transition-colors" href="#kabinet">КАБИНЕТ</a>
            </nav>
            <div class="flex items-center gap-3">
                <button id="themeToggle" aria-label="Переключить тему"
                    class="w-10 h-10 rounded-full border border-line dark:border-doline flex items-center justify-center text-ink/70 dark:text-bone/70 hover:text-ember dark:hover:text-flame hover:border-ember/60 dark:hover:border-flame/60 transition-colors">
                    <svg id="iconMoon" class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
                    </svg>
                    <svg id="iconSun" class="w-[18px] h-[18px] hidden" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4" />
                        <path
                            d="M12 2v2m0 16v2M2 12h2m16 0h2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4" />
                    </svg>
                </button>
                @auth
                    <a href="{{ url('/library') }}"
                        class="hidden sm:inline-flex items-center gap-2 rounded-full bg-ink text-cream dark:bg-bone dark:text-coal px-5 h-10 font-mono text-xs tracking-[0.18em] hover:bg-ember hover:text-cream dark:hover:bg-flame dark:hover:text-coal transition-colors">
                        ОТКРЫТЬ ПЛЕЕР
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m0 0-6-6m6 6-6 6" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('auth.login') }}"
                        class="hidden sm:inline-flex items-center gap-2 rounded-full bg-ink text-cream dark:bg-bone dark:text-coal px-5 h-10 font-mono text-xs tracking-[0.18em] hover:bg-ember hover:text-cream dark:hover:bg-flame dark:hover:text-coal transition-colors">
                        ВОЙТИ
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m0 0-6-6m6 6-6 6" />
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main>

        <!-- ================= ГЕРОЙ ================= -->
        <section class="relative overflow-hidden">
            <div
                class="max-w-6xl mx-auto px-6 pt-14 pb-16 lg:pt-20 lg:pb-24 grid lg:grid-cols-[1.04fr_0.96fr] gap-14 lg:gap-10 items-center">

                <div>
                    <p class="reveal font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-6">
                        <span
                            class="inline-block w-8 border-t border-ember dark:border-flame align-middle mr-3"></span>ЛОКАЛЬНЫЙ
                        МУЗЫКАЛЬНЫЙ ПЛЕЕР
                    </p>
                    <h1
                        class="reveal font-display font-bold text-[clamp(2.5rem,5.4vw,4.6rem)] leading-[1.04] tracking-tight">
                        Слушай <em class="text-ember dark:text-flame">оригинал</em>, а&nbsp;не&nbsp;то, что осталось
                        после модерации.
                    </h1>
                    <p class="reveal mt-7 max-w-xl text-base md:text-lg leading-relaxed text-ink/70 dark:text-bone/70">
                        VYNL SOUL — плеер для твоей собственной коллекции. Ты загружаешь треки — плеер бережно
                        хранит их и&nbsp;проигрывает ровно так, как они звучали на&nbsp;записи. Без алгоритмов,
                        без рекламы, без «чистых» версий.
                    </p>
                    <div class="reveal mt-9 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ url('/library') }}"
                                class="inline-flex items-center gap-2.5 rounded-full bg-ember text-cream px-7 h-12 font-mono text-xs tracking-[0.18em] hover:bg-[#C6411F] dark:bg-flame dark:text-coal dark:hover:bg-[#E04E2A] transition-colors shadow-card">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                                ПРОДОЛЖИТЬ СЛУШАТЬ
                            </a>
                        @else
                            <a href="{{ route('auth.register') }}"
                                class="inline-flex items-center gap-2.5 rounded-full bg-ember text-cream px-7 h-12 font-mono text-xs tracking-[0.18em] hover:bg-[#C6411F] dark:bg-flame dark:text-coal dark:hover:bg-[#E04E2A] transition-colors shadow-card">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                                НАЧАТЬ СЛУШАТЬ
                            </a>
                        @endauth
                        <a href="#fishki"
                            class="inline-flex items-center rounded-full border border-ink/25 dark:border-bone/25 px-7 h-12 font-mono text-xs tracking-[0.18em] hover:border-ember dark:hover:border-flame hover:text-ember dark:hover:text-flame transition-colors">
                            ЧТО ВНУТРИ?
                        </a>
                    </div>
                    <p
                        class="reveal mt-9 font-mono text-[11px] tracking-[0.14em] text-ink/50 dark:text-bone/50 flex flex-wrap gap-x-3 gap-y-1.5">
                        <span>8-ПОЛОСНЫЙ EQ</span><span class="text-ember dark:text-flame">•</span>
                        <span>LRC-ТЕКСТЫ</span><span class="text-ember dark:text-flame">•</span>
                        <span>ЗАГРУЗКА ПАПКОЙ</span><span class="text-ember dark:text-flame">•</span>
                        <span>ДВЕ ТЕМЫ</span>
                    </p>
                </div>

                <!-- проигрыватель -->
                <div class="reveal turntable relative w-full max-w-[440px] mx-auto lg:justify-self-end"
                    style="transition-delay:.15s">
                    <!-- плита -->
                    <div class="relative w-full aspect-square">
                        <div class="absolute -inset-[4.5%] rounded-full bg-[#232019] shadow-2xl ring-1 ring-black/25">
                        </div>
                        <!-- диск -->
                        <div id="vinyl" class="vinyl-disc is-paused absolute inset-0 rounded-full">
                            <div
                                class="absolute inset-[31.5%] rounded-full bg-ember flex flex-col items-center justify-center text-cream">
                                <span class="font-mono text-[10px] tracking-[0.22em]">VYNL SOUL</span>
                                <span class="font-mono text-[8px] tracking-[0.16em] mt-1 opacity-80">SIDE A · 33⅓
                                    RPM</span>
                                <span class="w-2 h-2 rounded-full bg-ink mt-2.5"></span>
                            </div>
                        </div>
                        <!-- блик (не вращается) -->
                        <div class="vinyl-sheen pointer-events-none absolute inset-0 rounded-full z-[4]"></div>
                        <!-- тонарм -->
                        <div class="tonearm">
                            <div class="pivot"></div>
                            <div class="arm"></div>
                        </div>
                    </div>

                    <!-- карточка «сейчас играет» -->
                    <div
                        class="mt-8 rounded-2xl bg-ink text-cream dark:bg-[#1D1B18] dark:border dark:border-doline p-4 md:p-5 shadow-card flex items-center gap-4">
                        <button id="playBtn" aria-label="Играть или поставить на паузу"
                            class="shrink-0 w-12 h-12 rounded-full bg-ember hover:bg-[#C6411F] dark:bg-flame dark:hover:bg-[#E04E2A] flex items-center justify-center transition-colors">
                            <svg id="iconPlay" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                            <svg id="iconPause" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="6" y="5" width="4" height="14" rx="1" />
                                <rect x="14" y="5" width="4" height="14" rx="1" />
                            </svg>
                        </button>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">Оригинальный микс</p>
                            <p class="font-mono text-[10px] tracking-[0.18em] text-cream/50 mt-0.5">VYNL SOUL — ДЕМО ·
                                <span id="playLabel">ПАУЗА</span></p>
                            <div class="mt-2.5 h-1 rounded-full bg-cream/15 overflow-hidden">
                                <div class="pbar h-full w-full rounded-full bg-ember dark:bg-flame"
                                    style="transform:scaleX(0)"></div>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <div class="flex items-end gap-[3px] h-4 mb-1.5 justify-end">
                                <span class="eqbar block w-[3px] h-full bg-ember dark:bg-flame rounded-full"></span>
                                <span class="eqbar block w-[3px] h-full bg-ember dark:bg-flame rounded-full"></span>
                                <span class="eqbar block w-[3px] h-full bg-ember dark:bg-flame rounded-full"></span>
                                <span
                                    class="eqbar block w-[3px] h-full bg-ember/40 dark:bg-flame/40 rounded-full"></span>
                            </div>
                            <p id="timecode" class="font-mono text-[11px] text-cream/70">00:00 / 04:12</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= БЕГУЩАЯ СТРОКА ================= -->
        <div class="overflow-hidden bg-ink text-cream dark:bg-bone dark:text-coal py-3.5 select-none"
            aria-hidden="true">
            <div class="marquee-track flex whitespace-nowrap w-max font-mono text-[11px] tracking-[0.3em]">
                <span class="pr-8">БЕЗ АЛГОРИТМОВ&nbsp;&nbsp;•&nbsp;&nbsp;БЕЗ РЕКЛАМЫ&nbsp;&nbsp;•&nbsp;&nbsp;БЕЗ
                    «ЧИСТЫХ» ВЕРСИЙ&nbsp;&nbsp;•&nbsp;&nbsp;ТВОЯ БИБЛИОТЕКА — ТВОИ
                    ПРАВИЛА&nbsp;&nbsp;•&nbsp;&nbsp;ОРИГИНАЛЬНОЕ КАЧЕСТВО&nbsp;&nbsp;•&nbsp;&nbsp;ЗВУК БЕЗ
                    ПОСРЕДНИКОВ&nbsp;&nbsp;•&nbsp;&nbsp;</span>
                <span class="pr-8">БЕЗ АЛГОРИТМОВ&nbsp;&nbsp;•&nbsp;&nbsp;БЕЗ РЕКЛАМЫ&nbsp;&nbsp;•&nbsp;&nbsp;БЕЗ
                    «ЧИСТЫХ» ВЕРСИЙ&nbsp;&nbsp;•&nbsp;&nbsp;ТВОЯ БИБЛИОТЕКА — ТВОИ
                    ПРАВИЛА&nbsp;&nbsp;•&nbsp;&nbsp;ОРИГИНАЛЬНОЕ КАЧЕСТВО&nbsp;&nbsp;•&nbsp;&nbsp;ЗВУК БЕЗ
                    ПОСРЕДНИКОВ&nbsp;&nbsp;•&nbsp;&nbsp;</span>
            </div>
        </div>

        <!-- ================= 01 ФИШКИ ================= -->
        <section id="fishki" class="scroll-mt-24 py-20 lg:py-28">
            <div class="max-w-6xl mx-auto px-6">
                <div class="reveal max-w-2xl">
                    <p class="font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-4">01 — ФИШКИ</p>
                    <h2 class="font-display font-bold text-4xl md:text-5xl tracking-tight">Сделано для тех, кто слушает
                        внимательно</h2>
                    <p class="mt-5 text-ink/70 dark:text-bone/70 leading-relaxed">Шесть вещей, из-за которых VYNL SOUL
                        — не «ещё один плеер».</p>
                </div>

                <div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <article
                        class="reveal group rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 transition hover:-translate-y-1 hover:border-ember/70 dark:hover:border-flame/60 hover:shadow-card">
                        <div
                            class="w-10 h-10 rounded-xl bg-ember/10 dark:bg-flame/10 text-ember dark:text-flame flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 15V3m0 0L7 8m5-5 5 5" />
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold">Оригинал, а не радио-версия</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Никакой модерации
                            загруженного: файлы лежат на твоём сервере и играют без вмешательства — так, как звучала
                            запись.</p>
                    </article>

                    <article
                        class="reveal group rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 transition hover:-translate-y-1 hover:border-ember/70 dark:hover:border-flame/60 hover:shadow-card"
                        style="transition-delay:.06s">
                        <div
                            class="w-10 h-10 rounded-xl bg-ember/10 dark:bg-flame/10 text-ember dark:text-flame flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 6h12M4 11h12M4 16h8" />
                                <circle cx="17" cy="16" r="3" />
                                <path d="M17 14.7V16l1 .8" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold">Синхронные тексты</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Загружай .lrc с
                            таймкодами — строки подсвечиваются ровно в момент звучания. Есть только простой текст?
                            Прокрутится и он.</p>
                    </article>

                    <article
                        class="reveal group rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 transition hover:-translate-y-1 hover:border-ember/70 dark:hover:border-flame/60 hover:shadow-card"
                        style="transition-delay:.12s">
                        <div
                            class="w-10 h-10 rounded-xl bg-ember/10 dark:bg-flame/10 text-ember dark:text-flame flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <path d="M11 12h6m-6 3h4" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold">Папка целиком</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Выбери директорию — плеер
                            сам найдёт все mp3, wav и flac, прочитает теги и разложит по библиотеке. Без ста одиночных
                            загрузок.</p>
                    </article>

                    <article
                        class="reveal group rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 transition hover:-translate-y-1 hover:border-ember/70 dark:hover:border-flame/60 hover:shadow-card">
                        <div
                            class="w-10 h-10 rounded-xl bg-ember/10 dark:bg-flame/10 text-ember dark:text-flame flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 4v5m0 4v7M12 4v2m0 4v10M18 4v10m0 4v2" />
                                <circle cx="6" cy="10.5" r="1.8" />
                                <circle cx="12" cy="8.5" r="1.8" />
                                <circle cx="18" cy="12.5" r="1.8" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold">Эквалайзер на 8 полос</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/70 dark:text-bone/70">От 60 Гц до 15 кГц, ±12
                            дБ, пресеты под жанры. Свои настройки сохраняются в профиле и включаются вместе с треком.
                        </p>
                    </article>

                    <article
                        class="reveal group rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 transition hover:-translate-y-1 hover:border-ember/70 dark:hover:border-flame/60 hover:shadow-card"
                        style="transition-delay:.06s">
                        <div
                            class="w-10 h-10 rounded-xl bg-ember/10 dark:bg-flame/10 text-ember dark:text-flame flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" />
                                <path
                                    d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10 1.4 1.4M18.4 5.6 17 7M7 17l-1.4 1.4" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold">Две темы — один характер</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Кремовая — для дня,
                            виниловая — для ночи. Переключение в один клик, контраст выдержан по WCAG. Попробуй прямо
                            здесь.</p>
                    </article>

                    <article
                        class="reveal group rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 transition hover:-translate-y-1 hover:border-ember/70 dark:hover:border-flame/60 hover:shadow-card"
                        style="transition-delay:.12s">
                        <div
                            class="w-10 h-10 rounded-xl bg-ember/10 dark:bg-flame/10 text-ember dark:text-flame flex items-center justify-center mb-5">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 20v-6M10 20V8M15 20v-4M20 20v-9" />
                                <path d="M3 20h18" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-semibold">Личная статистика</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Минуты по месяцам, топ
                            треков и артистов, история прослушиваний. Посмотри, что ты слушаешь на самом деле.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================= 02 ТЕКСТЫ ================= -->
        <section id="texts" class="scroll-mt-24 py-20 lg:py-28 border-t border-line/70 dark:border-doline/70">
            <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-2 gap-14 items-center">
                <div class="reveal">
                    <p class="font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-4">02 — ТЕКСТЫ</p>
                    <h2 class="font-display font-bold text-4xl md:text-5xl tracking-tight">Слова едут вместе
                        с&nbsp;музыкой</h2>
                    <p class="mt-6 text-ink/70 dark:text-bone/70 leading-relaxed">
                        Формат простой: файл <span class="font-mono text-sm text-ember dark:text-flame">.lrc</span> —
                        по строке на фразу, а перед ней таймкод в квадратных скобках. Плеер сверяет метки
                        с&nbsp;позицией воспроизведения и подсвечивает строку ровно в её момент.
                    </p>
                    <p class="mt-4 text-ink/70 dark:text-bone/70 leading-relaxed">
                        Нет файла .lrc? Загружай обычный текст — он будет аккуратно прокручиваться.
                        А в планах — встроенный редактор: слушаешь и жмёшь «строка готова», плеер сам собирает таймкоды.
                    </p>
                    <div
                        class="mt-8 rounded-xl bg-ink text-cream dark:bg-[#1D1B18] p-5 font-mono text-[12px] leading-loose overflow-x-auto">
                        <p><span class="text-sand">[ti:Оригинальный микс]</span></p>
                        <p><span class="text-sand">[ar:VYNL SOUL]</span></p>
                        <p><span class="text-ember dark:text-flame">[00:00.00]</span> VYNL SOUL — SIDE A</p>
                        <p><span class="text-ember dark:text-flame">[00:12.40]</span> ночь ложится на иглу</p>
                        <p><span class="text-ember dark:text-flame">[00:18.90]</span> и пластинка оживает</p>
                        <p><span class="text-ember dark:text-flame">[00:24.30]</span> всё, что резали в студии</p>
                        <p><span class="text-ember dark:text-flame">[00:29.80]</span> здесь звучит без купюр</p>
                    </div>
                    <p class="mt-3 font-mono text-[10px] tracking-[0.14em] text-ink/50 dark:text-bone/50">ТАЙМКОД
                        [ММ:СС.СОТЫЕ] — МЕТКА НАЧАЛА СТРОКИ</p>
                </div>

                <!-- демо синхронных текстов -->
                <div class="reveal rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 md:p-8 shadow-card"
                    style="transition-delay:.12s">
                    <div class="flex items-center justify-between mb-6">
                        <p class="font-mono text-[10px] tracking-[0.22em] text-ink/50 dark:text-bone/50">СЕЙЧАС ИГРАЕТ
                            · <span id="lrcClock" class="text-ember dark:text-flame">00:24</span></p>
                        <div class="flex items-end gap-[3px] h-4">
                            <span class="eqbar block w-[3px] h-full bg-ember dark:bg-flame rounded-full"></span>
                            <span class="eqbar block w-[3px] h-full bg-ember dark:bg-flame rounded-full"></span>
                            <span class="eqbar block w-[3px] h-full bg-ember dark:bg-flame rounded-full"></span>
                        </div>
                    </div>
                    <div class="lrc-window h-[216px] overflow-hidden">
                        <ul id="lrcInner">
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:00.0</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">VYNL SOUL — SIDE A</span></li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:12.4</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">ночь ложится на иглу</span></li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:18.9</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">и пластинка оживает</span></li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:24.3</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">всё, что резали в студии</span></li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:29.8</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">здесь звучит без купюр</span></li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:35.2</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">оригинал — только оригинал</span>
                            </li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:41.6</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">так, как записали тогда</span></li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:47.0</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">без купюр и без правок</span></li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:52.4</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">игла читает каждую секунду</span>
                            </li>
                            <li class="lrc-line flex items-baseline gap-4 h-9"><span
                                    class="tc font-mono text-[10px] w-14 shrink-0 text-ink/40 dark:text-bone/40">00:58.1</span><span
                                    class="text-sm text-ink/45 dark:text-bone/45">и не спрашивает разрешения</span>
                            </li>
                        </ul>
                    </div>
                    <p class="mt-5 font-mono text-[10px] tracking-[0.14em] text-ink/40 dark:text-bone/40">ДЕМО
                        СИНХРОНИЗАЦИИ · ПОДСВЕТКА МЕНЯЕТСЯ КАЖДЫЕ ~1.7 С</p>
                </div>
            </div>
        </section>

        <!-- ================= 03 ЭКВАЛАЙЗЕР ================= -->
        <section id="eq" class="scroll-mt-24 py-20 lg:py-28 border-t border-line/70 dark:border-doline/70">
            <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-[0.92fr_1.08fr] gap-14 items-center min-w-0">

                <!-- демо EQ -->
                <div
                    class="reveal rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 md:p-8 shadow-card order-1 min-w-0">
                    <div class="flex flex-wrap gap-2 mb-8">
                        <button
                            class="preset rounded-full border border-ink/20 dark:border-bone/20 px-4 py-1.5 font-mono text-[10px] tracking-[0.16em] hover:border-ember dark:hover:border-flame transition-colors"
                            data-preset="flat">FLAT</button>
                        <button
                            class="preset rounded-full border border-ink/20 dark:border-bone/20 px-4 py-1.5 font-mono text-[10px] tracking-[0.16em] hover:border-ember dark:hover:border-flame transition-colors"
                            data-preset="bass">BASS+</button>
                        <button
                            class="preset rounded-full border border-ink/20 dark:border-bone/20 px-4 py-1.5 font-mono text-[10px] tracking-[0.16em] hover:border-ember dark:hover:border-flame transition-colors"
                            data-preset="vocal">VOCAL</button>
                        <button
                            class="preset rounded-full border border-ink/20 dark:border-bone/20 px-4 py-1.5 font-mono text-[10px] tracking-[0.16em] hover:border-ember dark:hover:border-flame transition-colors"
                            data-preset="rock">ROCK</button>
                        <button
                            class="preset rounded-full border border-ink/20 dark:border-bone/20 px-4 py-1.5 font-mono text-[10px] tracking-[0.16em] hover:border-ember dark:hover:border-flame transition-colors"
                            data-preset="jazz">JAZZ</button>
                    </div>

                    <svg viewBox="0 0 320 130" class="w-full h-auto mb-6" aria-hidden="true">
                        <line x1="16" y1="60" x2="304" y2="60" stroke="currentColor"
                            stroke-dasharray="3 5" class="text-ink/20 dark:text-bone/20" />
                        <path id="eqArea" class="fill-ember/10 dark:fill-flame/10" d="" />
                        <path id="eqCurve" class="stroke-ember dark:stroke-flame" stroke-width="2.5"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" d="" />
                    </svg>

                    <div class="overflow-x-auto pb-1 -mb-1 min-w-0">
                        <div class="flex items-end justify-between gap-1.5 md:gap-3 w-max min-w-full">
                            <div
                                class="flex flex-col justify-between h-[8.5rem] max-[480px]:h-[7.5rem] font-mono text-[9px] text-ink/40 dark:text-bone/40 shrink-0">
                                <span>+12</span><span>0</span><span>−12</span>
                            </div>
                            <div class="flex items-end gap-1.5 md:gap-3 shrink-0">
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="60 герц"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">60</span></div>
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="150 герц"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">150</span></div>
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="400 герц"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">400</span></div>
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="1 килогерц"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">1K</span></div>
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="2.4 килогерца"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">2.4K</span></div>
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="6 килогерц"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">6K</span></div>
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="10 килогерц"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">10K</span></div>
                                <div class="flex flex-col items-center gap-2"><input type="range" min="-12"
                                        max="12" step="1" value="0" class="eq"
                                        aria-label="15 килогерц"><span
                                        class="font-mono text-[9px] text-ink/50 dark:text-bone/50">15K</span></div>
                            </div>
                            <div class="w-4 shrink-0"></div>
                        </div>
                    </div>
                    <p class="mt-6 font-mono text-[10px] tracking-[0.14em] text-ink/40 dark:text-bone/40">ПОЛИЗУНКИ
                        РАБОЧИЕ — КРИВАЯ ПЕРЕСЧИТЫВАЕТСЯ, КАК В ПЛЕЕРЕ</p>
                </div>

                <div class="reveal order-2 lg:order-none" style="transition-delay:.12s">
                    <p class="font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-4">03 — ЭКВАЛАЙЗЕР
                    </p>
                    <h2 class="font-display font-bold text-4xl md:text-5xl tracking-tight">Звук, выкрученный
                        под&nbsp;тебя</h2>
                    <p class="mt-6 text-ink/70 dark:text-bone/70 leading-relaxed">
                        Восемь полос — от баса до «воздуха», от 60&nbsp;Гц до 15&nbsp;кГц, ±12&nbsp;дБ.
                        Крути ползунки прямо здесь: кривая пересчитывается так же, как в самом плеере.
                    </p>
                    <p class="mt-4 text-ink/70 dark:text-bone/70 leading-relaxed">
                        Пресеты — быстрый старт, ручки — полный контроль. Настройки живут в твоём профиле
                        и включаются автоматически вместе с треком. Под капотом — Web Audio API
                        и восемь BiquadFilter-фильтров, без потерь качества.
                    </p>
                    <ul class="mt-8 space-y-3 font-mono text-[11px] tracking-[0.12em] text-ink/60 dark:text-bone/60">
                        <li class="flex items-center gap-3"><span
                                class="w-1.5 h-1.5 rounded-full bg-ember dark:bg-flame shrink-0"></span>ВЫСОКИЙ НИЗКИЙ
                            ФИЛЬТР — HIGHSHELF / LOWSHELF</li>
                        <li class="flex items-center gap-3"><span
                                class="w-1.5 h-1.5 rounded-full bg-ember dark:bg-flame shrink-0"></span>ПРЕСЕТЫ: FLAT ·
                            BASS+ · VOCAL · ROCK · JAZZ</li>
                        <li class="flex items-center gap-3"><span
                                class="w-1.5 h-1.5 rounded-full bg-ember dark:bg-flame shrink-0"></span>СВОИ НАСТРОЙКИ
                            — В БАЗЕ, ПРИВЯЗКА К ПРОФИЛЮ</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- ================= 04 КАБИНЕТ ================= -->
        <section id="kabinet" class="scroll-mt-24 py-20 lg:py-28 border-t border-line/70 dark:border-doline/70">
            <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-[0.9fr_1.1fr] gap-14 items-center">
                <div class="reveal">
                    <p class="font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-4">04 — ЛИЧНЫЙ
                        КАБИНЕТ</p>
                    <h2 class="font-display font-bold text-4xl md:text-5xl tracking-tight">Кабинет, а не лента</h2>
                    <p class="mt-6 text-ink/70 dark:text-bone/70 leading-relaxed">
                        Никаких лайков и подписок: сколько минут ты слушал по месяцам, кто в топе,
                        какая настройка эквалайзера любимая. Спокойная статистика вместо бесконечной ленты.
                    </p>
                    <div class="mt-10">
                        <p class="font-mono text-[10px] tracking-[0.22em] text-ink/50 dark:text-bone/50 mb-4">ТОП-3 ЗА
                            ГОД · ДЕМО-ДАННЫЕ</p>
                        <ul class="divide-y divide-line dark:divide-doline border-y border-line dark:border-doline">
                            <li class="flex items-baseline gap-4 py-4">
                                <span class="font-mono text-xs text-ember dark:text-flame">01</span>
                                <span class="flex-1 min-w-0 text-sm font-medium">Midnight Pressing <span
                                        class="text-ink/50 dark:text-bone/50">— The Analog Room</span></span>
                                <span class="font-mono text-xs text-ink/50 dark:text-bone/50">132</span>
                            </li>
                            <li class="flex items-baseline gap-4 py-4">
                                <span class="font-mono text-xs text-ember dark:text-flame">02</span>
                                <span class="flex-1 min-w-0 text-sm font-medium">Тёплый шум <span
                                        class="text-ink/50 dark:text-bone/50">— Кассета 90</span></span>
                                <span class="font-mono text-xs text-ink/50 dark:text-bone/50">118</span>
                            </li>
                            <li class="flex items-baseline gap-4 py-4">
                                <span class="font-mono text-xs text-ember dark:text-flame">03</span>
                                <span class="flex-1 min-w-0 text-sm font-medium">Full Range <span
                                        class="text-ink/50 dark:text-bone/50">— Stem Master</span></span>
                                <span class="font-mono text-xs text-ink/50 dark:text-bone/50">96</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- демо статистики -->
                <div class="reveal rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-6 md:p-8 shadow-card"
                    style="transition-delay:.12s">
                    <div class="flex items-baseline justify-between mb-8">
                        <p class="font-mono text-[10px] tracking-[0.22em] text-ink/50 dark:text-bone/50">МИНУТЫ
                            ПРОСЛУШИВАНИЯ · {{ date('Y') }}</p>
                        <p class="font-mono text-xs text-ember dark:text-flame">▲ 610</p>
                    </div>
                    <div class="flex items-end gap-1.5 md:gap-2.5 h-44" id="chart">
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:45px"
                                title="180 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">Я</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:52px"
                                title="210 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">Ф</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:65px"
                                title="260 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">М</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:60px"
                                title="240 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">А</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:78px"
                                title="310 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">М</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:72px"
                                title="290 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">И</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:90px"
                                title="360 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">И</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:105px"
                                title="420 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">А</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:98px"
                                title="390 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">С</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:115px"
                                title="460 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">О</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-sand/70 dark:bg-sand/40" style="height:130px"
                                title="520 мин"></div><span
                                class="font-mono text-[9px] text-ink/40 dark:text-bone/40">Н</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-sm bg-ember dark:bg-flame" style="height:152px"
                                title="610 мин — сейчас"></div><span
                                class="font-mono text-[9px] text-ember dark:text-flame">Д</span>
                        </div>
                    </div>
                    <div
                        class="mt-8 pt-6 border-t border-line dark:border-doline flex flex-wrap gap-x-8 gap-y-2 font-mono text-[10px] tracking-[0.14em] text-ink/50 dark:text-bone/50">
                        <span>ВСЕГО ЗА ГОД — <span class="text-ink dark:text-bone">4 245 МИН</span></span>
                        <span>ЛЮБИМЫЙ EQ — <span class="text-ink dark:text-bone">ROCK</span></span>
                        <span>СРЕДНИЙ ТРЕК — <span class="text-ink dark:text-bone">4:12</span></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 05 КАК ЭТО РАБОТАЕТ ================= -->
        <section id="how" class="scroll-mt-24 py-20 lg:py-28 border-t border-line/70 dark:border-doline/70">
            <div class="max-w-6xl mx-auto px-6">
                <div class="reveal max-w-2xl">
                    <p class="font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-4">05 — КАК ЭТО
                        РАБОТАЕТ</p>
                    <h2 class="font-display font-bold text-4xl md:text-5xl tracking-tight">Три шага до первой пластинки
                    </h2>
                </div>
                <div class="mt-12 grid md:grid-cols-3 gap-5">
                    <article
                        class="reveal rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/[0.04] p-7">
                        <p class="font-mono text-xs text-ember dark:text-flame tracking-[0.22em] mb-6">ШАГ 01</p>
                        <h3 class="font-display text-2xl font-semibold">Заведи аккаунт</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Регистрация через Laravel
                            Breeze: минута — и у тебя свой профиль с настройками, EQ-пресетами и статистикой.</p>
                    </article>
                    <article
                        class="reveal rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/4 p-7"
                        style="transition-delay:.08s">
                        <p class="font-mono text-xs text-ember dark:text-flame tracking-[0.22em] mb-6">ШАГ 02</p>
                        <h3 class="font-display text-2xl font-semibold">Загрузи библиотеку</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Перетащи файлы или выбери
                            целую папку — плеер просканирует её, прочитает теги и разложит треки по полкам.</p>
                    </article>
                    <article
                        class="reveal rounded-2xl border border-line dark:border-doline bg-white/40 dark:bg-white/4 p-7"
                        style="transition-delay:.16s">
                        <p class="font-mono text-xs text-ember dark:text-flame tracking-[0.22em] mb-6">ШАГ 03</p>
                        <h3 class="font-display text-2xl font-semibold">Нажми play</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink/70 dark:text-bone/70">Винил закрутится, тексты
                            побегут строка за строкой, эквалайзер включит твою настройку. Дальше — только музыка.</p>
                    </article>
                </div>
            </div>
        </section>


        <!-- ================= ФИНАЛЬНЫЙ CTA ================= -->
        <section class="py-20 lg:py-24 px-6">
            <div
                class="reveal relative max-w-6xl mx-auto overflow-hidden rounded-4xl bg-ink text-cream dark:bg-bone dark:text-coal px-6 py-16 md:p-20 text-center">
                <div
                    class="pointer-events-none absolute -right-28 -top-28 w-104 h-104 rounded-full border border-cream/10 dark:border-coal/10">
                </div>
                <div
                    class="pointer-events-none absolute -right-16 -top-16 w-68 h-68 rounded-full border border-cream/10 dark:border-coal/10">
                </div>
                <div
                    class="pointer-events-none absolute -right-4 -top-4 w-32 h-32 rounded-full border border-cream/15 dark:border-coal/15">
                </div>
                <p class="font-mono text-[11px] tracking-[0.32em] text-cream/60 dark:text-coal/60 mb-5">ГОТОВ К ПЕРВОМУ
                    КРУГУ?</p>
                <h2 class="font-display font-bold text-4xl md:text-6xl tracking-tight">Оригинал уже ждёт.</h2>
                <p class="mt-6 max-w-md mx-auto text-cream/70 dark:text-coal/70 leading-relaxed">Первый трек
                    загружается за секунды. Регистрация — ещё быстрее. Остальное — дело техники.</p>
                <div class="mt-10 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('auth.register') }}"
                        class="inline-flex items-center gap-2.5 rounded-full bg-ember text-cream px-8 h-12 font-mono text-xs tracking-[0.18em] hover:bg-[#C6411F] transition-colors">
                        СОЗДАТЬ АККАУНТ
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m0 0-6-6m6 6-6 6" />
                        </svg>
                    </a>
                    <a href="{{ route('auth.login') }}"
                        class="inline-flex items-center rounded-full border border-cream/30 dark:border-coal/30 px-8 h-12 font-mono text-xs tracking-[0.18em] hover:border-cream/70 dark:hover:border-coal/70 transition-colors">ВОЙТИ</a>
                </div>
            </div>
        </section>

    </main>

    <!-- ================= ПОДВАЛ ================= -->
    <footer class="border-t border-line/70 dark:border-doline/70 py-14">
        <div class="max-w-6xl mx-auto px-6 grid gap-10 md:grid-cols-[1.2fr_0.9fr_0.9fr]">
            <div>
                <div class="flex items-center gap-3">
                    <span class="relative inline-block w-7 h-7 rounded-full bg-ink dark:bg-bone">
                        <span class="absolute inset-[30%] rounded-full bg-ember"></span>
                        <span class="absolute inset-[46%] rounded-full bg-cream dark:bg-coal"></span>
                    </span>
                    <span class="font-display font-bold">VYNL&nbsp;SOUL</span>
                </div>
                <p class="mt-4 text-sm text-ink/60 dark:text-bone/60 leading-relaxed max-w-xs">Локальный музыкальный
                    плеер. Твоя музыка — твои правила.</p>
            </div>
            <div>
                <p class="font-mono text-[10px] tracking-[0.22em] text-ink/50 dark:text-bone/50 mb-4">РАЗДЕЛЫ</p>
                <ul class="space-y-2.5 text-sm">
                    <li><a class="text-ink/70 dark:text-bone/70 hover:text-ember dark:hover:text-flame transition-colors"
                            href="#fishki">Фишки</a></li>
                    <li><a class="text-ink/70 dark:text-bone/70 hover:text-ember dark:hover:text-flame transition-colors"
                            href="#texts">Синхронные тексты</a></li>
                    <li><a class="text-ink/70 dark:text-bone/70 hover:text-ember dark:hover:text-flame transition-colors"
                            href="#eq">Эквалайзер</a></li>
                    <li><a class="text-ink/70 dark:text-bone/70 hover:text-ember dark:hover:text-flame transition-colors"
                            href="#kabinet">Личный кабинет</a></li>
                </ul>
            </div>
        </div>
        <div
            class="max-w-6xl mx-auto px-6 mt-12 pt-6 border-t border-line/70 dark:border-doline/70 flex flex-col sm:flex-row justify-between gap-3 font-mono text-[10px] tracking-[0.14em] text-ink/45 dark:text-bone/45">
            <p>© {{ date('Y') }} VYNL SOUL</p>
            <p>ЗАГРУЖАЙ ТОЛЬКО ТЕ ФАЙЛЫ, НА КОТОРЫЕ У ТЕБЯ ЕСТЬ ПРАВА</p>
        </div>
    </footer>

    <script>
        /* ================= тема ================= */
        const root = document.documentElement;
        const iconSun = document.getElementById('iconSun');
        const iconMoon = document.getElementById('iconMoon');

        function syncThemeIcons() {
            const dark = root.classList.contains('dark');
            iconSun.classList.toggle('hidden', !dark);
            iconMoon.classList.toggle('hidden', dark);
        }
        document.getElementById('themeToggle').addEventListener('click', () => {
            root.classList.toggle('dark');
            localStorage.setItem('vs-theme', root.classList.contains('dark') ? 'dark' : 'light');
            syncThemeIcons();
        });
        syncThemeIcons();

        /* ================= винил: play / pause ================= */
        const turntable = document.querySelector('.turntable');
        const vinyl = document.getElementById('vinyl');
        const playBtn = document.getElementById('playBtn');
        const iconPlay = document.getElementById('iconPlay');
        const iconPause = document.getElementById('iconPause');
        const playLabel = document.getElementById('playLabel');
        const timecode = document.getElementById('timecode');
        const TOTAL = 252; // 04:12
        let playing = false,
            t = 0;

        function fmt(s) {
            const m = Math.floor(s / 60),
                r = s % 60;
            return String(m).padStart(2, '0') + ':' + String(r).padStart(2, '0');
        }

        function applyPlayState() {
            turntable.classList.toggle('playing', playing);
            vinyl.classList.toggle('is-paused', !playing);
            iconPlay.classList.toggle('hidden', playing);
            iconPause.classList.toggle('hidden', !playing);
            playLabel.textContent = playing ? 'ИГРАЕТ — 33⅓ RPM' : 'ПАУЗА';
            timecode.textContent = fmt(t) + ' / 04:12';
        }
        playBtn.addEventListener('click', () => {
            if (!playing && t >= TOTAL) t = 0; // replay
            playing = !playing;
            applyPlayState();
        });
        setInterval(() => {
            if (!playing) return;
            t = Math.min(t + 1, TOTAL);
            timecode.textContent = fmt(t) + ' / 04:12';
            if (t >= TOTAL) {
                playing = false;
                applyPlayState();
            }
        }, 1000);
        applyPlayState();

        /* ================= демо синхронных текстов ================= */
        const lrcInner = document.getElementById('lrcInner');
        const lrcLines = Array.from(lrcInner.querySelectorAll('.lrc-line'));
        const lrcClock = document.getElementById('lrcClock');
        let li = 0;

        function setActiveLine(i) {
            lrcLines.forEach((el, idx) => {
                const on = idx === i;
                el.querySelector('span:last-child').classList.toggle('text-ember', on);
                el.querySelector('span:last-child').classList.toggle('dark:text-flame', on);
                el.querySelector('span:last-child').classList.toggle('font-semibold', on);
                el.querySelector('span:last-child').classList.toggle('text-ink/45', !on);
                el.querySelector('span:last-child').classList.toggle('dark:text-bone/45', !on);
                el.querySelector('.tc').classList.toggle('text-ember', on);
                el.querySelector('.tc').classList.toggle('dark:text-flame', on);
            });
            const visible = 6,
                lineH = 36;
            const off = Math.max(0, Math.min(i - 3, lrcLines.length - visible)) * lineH;
            lrcInner.style.transition = i === 0 ? 'none' : 'transform .5s ease';
            lrcInner.style.transform = 'translateY(' + (-off) + 'px)';
            lrcClock.textContent = lrcLines[i].querySelector('.tc').textContent.slice(0, 5);
        }
        setActiveLine(0);
        setInterval(() => {
            li = (li + 1) % lrcLines.length;
            setActiveLine(li);
        }, 1700);

        /* ================= эквалайзер ================= */
        const sliders = Array.from(document.querySelectorAll('input.eq'));
        const eqCurve = document.getElementById('eqCurve');
        const eqArea = document.getElementById('eqArea');
        const presets = {
            flat: [0, 0, 0, 0, 0, 0, 0, 0],
            bass: [10, 8, 5, 2, 0, 0, 1, 2],
            vocal: [-2, -1, 1, 4, 5, 3, 1, -1],
            rock: [5, 4, -1, -3, -1, 2, 5, 6],
            jazz: [4, 2, 0, 1, 2, 3, 3, 2]
        };

        function smoothPath(pts) {
            let d = 'M ' + pts[0][0].toFixed(1) + ' ' + pts[0][1].toFixed(1);
            for (let i = 1; i < pts.length; i++) {
                const [x0, y0] = pts[i - 1], [x1, y1] = pts[i];
                const mx = (x0 + x1) / 2;
                d += ' Q ' + x0.toFixed(1) + ' ' + y0.toFixed(1) + ' ' + mx.toFixed(1) + ' ' + ((y0 + y1) / 2).toFixed(1);
            }
            const last = pts[pts.length - 1];
            d += ' L ' + last[0].toFixed(1) + ' ' + last[1].toFixed(1);
            return d;
        }

        function drawCurve() {
            const pts = sliders.map((s, i) => [16 + i * (288 / 7), 60 - s.value * 3.8]);
            const d = smoothPath(pts);
            eqCurve.setAttribute('d', d);
            eqArea.setAttribute('d', d + ' L 304 118 L 16 118 Z');
        }
        sliders.forEach(s => s.addEventListener('input', () => {
            drawCurve();
            markActivePreset(null);
        }));

        function markActivePreset(name) {
            document.querySelectorAll('.preset').forEach(b => {
                const on = b.dataset.preset === name;
                b.classList.toggle('bg-ember', on);
                b.classList.toggle('text-cream', on);
                b.classList.toggle('border-ember', on);
                b.classList.toggle('dark:bg-flame', on);
                b.classList.toggle('dark:text-coal', on);
                b.classList.toggle('dark:border-flame', on);
            });
        }
        document.querySelectorAll('.preset').forEach(btn => {
            btn.addEventListener('click', () => {
                const v = presets[btn.dataset.preset];
                sliders.forEach((s, i) => s.value = v[i]);
                drawCurve();
                markActivePreset(btn.dataset.preset);
            });
        });
        // стартовое состояние — ROCK
        sliders.forEach((s, i) => s.value = presets.rock[i]);
        drawCurve();
        markActivePreset('rock');

        /* ================= появление при скролле ================= */
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                    io.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.12
        });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));
    </script>
</body>

</html>
