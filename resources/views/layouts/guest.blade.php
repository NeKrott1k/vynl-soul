<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VYNL SOUL') — слушай оригинал</title>
    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%23161412'/%3E%3Ccircle cx='16' cy='16' r='6.5' fill='%23E04E2A'/%3E%3Ccircle cx='16' cy='16' r='1.6' fill='%23F7F3EA'/%3E%3C/svg%3E">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        // тема — до первой отрисовки, чтобы не было вспышки
        (function() {
            if (localStorage.getItem('vs-theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        ::selection {
            background: #E04E2A;
            color: #F7F3EA;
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
        }

        .vinyl-sheen {
            background: conic-gradient(from 232deg,
                    rgb(255 255 255 / .13), transparent 14%, transparent 50%,
                    rgb(255 255 255 / .08) 66%, transparent 84%, rgb(255 255 255 / .13));
            mix-blend-mode: screen;
        }

        /* ---------- поля формы ---------- */
        .field {
            width: 100%;
            height: 3rem;
            border-radius: 0.85rem;
            background: rgb(255 255 255 / .55);
            border: 1.5px solid #E4DCC9;
            padding: 0 3rem 0 1.1rem;
            font-size: 0.925rem;
            color: #161412;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
            outline: none;
        }

        .field::placeholder {
            color: rgb(22 20 18 / .38);
        }

        .field:focus {
            border-color: #E04E2A;
            box-shadow: 0 0 0 4px rgb(224 78 42 / .14);
            background: #fff;
        }

        .dark .field {
            background: rgb(255 255 255 / .05);
            border-color: #2B2722;
            color: #F0EAE0;
        }

        .dark .field::placeholder {
            color: rgb(240 234 224 / .35);
        }

        .dark .field:focus {
            border-color: #FF5A36;
            box-shadow: 0 0 0 4px rgb(255 90 54 / .14);
            background: rgb(255 255 255 / .08);
        }

        .field.has-error {
            border-color: #C0392B;
        }

        .field.has-error:focus {
            box-shadow: 0 0 0 4px rgb(192 57 43 / .14);
        }

        .field.is-valid {
            border-color: #3E7C4F;
        }

        .field-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: rgb(22 20 18 / .35);
            pointer-events: none;
        }

        .dark .field-icon {
            color: rgb(240 234 224 / .35);
        }

        .field:focus~.field-icon {
            color: #E04E2A;
        }

        .dark .field:focus~.field-icon {
            color: #FF5A36;
        }

        .toggle-pass {
            position: absolute;
            right: .65rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1.75rem;
            height: 1.75rem;
            border-radius: .5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgb(22 20 18 / .4);
        }

        .toggle-pass:hover {
            color: #E04E2A;
            background: rgb(224 78 42 / .1);
        }

        .dark .toggle-pass {
            color: rgb(240 234 224 / .4);
        }

        .dark .toggle-pass:hover {
            color: #FF5A36;
            background: rgb(255 90 54 / .12);
        }

        .check {
            appearance: none;
            -webkit-appearance: none;
            width: 1.15rem;
            height: 1.15rem;
            border-radius: .35rem;
            border: 1.5px solid #C9BFA6;
            background: rgb(255 255 255 / .6);
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: all .15s ease;
        }

        .check:checked {
            background: #E04E2A;
            border-color: #E04E2A;
        }

        .check:checked::after {
            content: "";
            position: absolute;
            left: .32rem;
            top: .16rem;
            width: .3rem;
            height: .55rem;
            border: solid #F7F3EA;
            border-width: 0 2px 2px 0;
            transform: rotate(40deg);
        }

        .dark .check {
            border-color: #4A443A;
            background: rgb(255 255 255 / .06);
        }

        .dark .check:checked {
            background: #FF5A36;
            border-color: #FF5A36;
        }

        /* индикатор силы пароля */
        .meter {
            height: 4px;
            border-radius: 2px;
            background: rgb(22 20 18 / .1);
            overflow: hidden;
        }

        .dark .meter {
            background: rgb(240 234 224 / .12);
        }

        .meter>div {
            height: 100%;
            width: 0;
            border-radius: 2px;
            transition: width .3s ease, background .3s ease;
        }

        .req {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: 12px;
            color: rgb(22 20 18 / .45);
            transition: color .2s ease;
        }

        .dark .req {
            color: rgb(240 234 224 / .45);
        }

        .req.ok {
            color: #3E7C4F;
        }

        .req .dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .req.ok .dot {
            background: #3E7C4F;
        }

        .shake {
            animation: shake .35s ease;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .vinyl-disc,
            .shake {
                animation: none;
            }
        }
    </style>
</head>

<body class="bg-cream text-ink dark:bg-coal dark:text-bone font-sans antialiased min-h-screen">

    <div class="min-h-screen grid lg:grid-cols-[0.9fr_1.1fr]">

        <aside
            class="relative hidden lg:flex flex-col justify-between bg-ink text-cream dark:bg-[#1B1916] p-10 xl:p-14 overflow-hidden">
            <div class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(circle at 32% 40%, rgb(224 78 42 / .11), transparent 55%)"></div>

            <a href="{{ url('/') }}" class="flex items-center gap-3 z-10">
                <span class="relative inline-block w-8 h-8 rounded-full bg-cream">
                    <span class="absolute inset-[30%] rounded-full bg-ember"></span>
                    <span class="absolute inset-[46%] rounded-full bg-ink"></span>
                </span>
                <span class="font-display font-bold text-lg tracking-wide">VYNL&nbsp;SOUL</span>
            </a>

            @yield('aside')
        </aside>

        <main class="flex flex-col px-6 sm:px-10 lg:px-16 xl:px-24 py-8">
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-2 font-mono text-[11px] tracking-[0.16em] text-ink/55 dark:text-bone/55 hover:text-ember dark:hover:text-flame transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5m0 0 6-6m-6 6 6 6" />
                    </svg>
                    НА ГЛАВНУЮ
                </a>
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
            </div>

            <div class="lg:hidden mt-10 flex items-center gap-3">
                <span class="relative inline-block w-9 h-9 rounded-full bg-ink dark:bg-bone">
                    <span class="absolute inset-[30%] rounded-full bg-ember"></span>
                    <span class="absolute inset-[46%] rounded-full bg-cream dark:bg-coal"></span>
                </span>
                <span class="font-display font-bold text-xl tracking-wide">VYNL&nbsp;SOUL</span>
            </div>

            <div class="flex-1 flex items-start lg:items-center">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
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

        document.querySelectorAll('.toggle-pass').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.target);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('.eye').classList.toggle('hidden', show);
                btn.querySelector('.eye-off').classList.toggle('hidden', !show);
                btn.setAttribute('aria-label', show ? 'Скрыть пароль' : 'Показать пароль');
            });
        });

        @if ($errors->any())
            const form = document.querySelector('main form');
            if (form) {
                form.classList.add('shake');
            }
        @endif
    </script>
    @stack('scripts')
</body>

</html>
