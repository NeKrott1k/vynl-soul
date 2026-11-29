@extends('layouts.guest')

@section('title', 'Регистрация')

@section('aside')
    <div class="z-10">
        <div class="relative w-56 h-56 xl:w-64 xl:h-64 mb-10">
            <div class="absolute -inset-[4.5%] rounded-full bg-[#232019] shadow-2xl ring-1 ring-black/25"></div>
            <div class="vinyl-disc absolute inset-0 rounded-full">
                <div
                    class="absolute inset-[31.5%] rounded-full bg-ember flex flex-col items-center justify-center text-cream">
                    <span class="font-mono text-[9px] tracking-[0.22em]">VYNL SOUL</span>
                    <span class="font-mono text-[7px] tracking-[0.16em] mt-1 opacity-80">SIDE B · 33⅓ RPM</span>
                    <span class="w-2 h-2 rounded-full bg-ink mt-2.5"></span>
                </div>
            </div>
            <div class="vinyl-sheen pointer-events-none absolute inset-0 rounded-full"></div>
        </div>
        <h2 class="font-display font-bold text-4xl xl:text-[2.9rem] leading-[1.1] tracking-tight">
            Первая&nbsp;пластинка — с&nbsp;нуля.
        </h2>
        <p class="mt-5 max-w-sm text-cream/65 leading-relaxed text-[0.95rem]">
            Одна регистрация — и&nbsp;плеер станет твоим: библиотека без чужих плейлистов,
            статистика только про тебя, эквалайзер, выкрученный под&nbsp;твой слух.
        </p>
        <ul class="mt-8 space-y-2.5 font-mono text-[11px] tracking-[0.14em] text-cream/45">
            <li class="flex items-center gap-3"><span
                    class="w-1.5 h-1.5 rounded-full bg-ember shrink-0"></span>ЗАГОТОВЛЕННОЕ МЕСТО ПОД БИБЛИОТЕКУ</li>
            <li class="flex items-center gap-3"><span class="w-1.5 h-1.5 rounded-full bg-ember shrink-0"></span>5 ПРЕСЕТОВ
                EQ СРАЗУ ВНУТРИ</li>
        </ul>
    </div>

    <p class="font-mono text-[10px] tracking-[0.18em] text-cream/30 z-10">
        СТОРОНА B — РЕГИСТРАЦИЯ · СТОРОНА A —
        <a href="{{ route('auth.login') }}" class="text-cream/50 hover:text-flame transition-colors">ВХОД</a>
    </p>
@endsection

@section('content')
    <div class="w-full max-w-md mx-auto py-12">

        <p class="font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-4">СТОРОНА B</p>
        <h1 class="font-display font-bold text-4xl sm:text-5xl tracking-tight">Регистрация</h1>
        <p class="mt-4 text-ink/65 dark:text-bone/65 leading-relaxed">Минута на форму — и&nbsp;собственная библиотека готова
            принять первые файлы.</p>

        <form method="POST" action="{{ route('auth.register') }}" id="regForm" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="name"
                    class="block font-mono text-[11px] tracking-[0.18em] text-ink/60 dark:text-bone/60 mb-2">ИМЯ</label>
                <div class="relative">
                    <input id="name" name="name" type="text" autocomplete="name" autofocus
                        class="field pl-11 @error('name') has-error @enderror" placeholder="Как тебя зовут?"
                        value="{{ old('name') }}" required>
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="3.7" />
                        <path d="M4.5 20.5c1.3-3.4 4.2-5 7.5-5s6.2 1.6 7.5 5" />
                    </svg>
                </div>
                @error('name')
                    <p class="mt-1.5 font-mono text-[11px] text-[#C0392B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email"
                    class="block font-mono text-[11px] tracking-[0.18em] text-ink/60 dark:text-bone/60 mb-2">EMAIL</label>
                <div class="relative">
                    <input id="email" name="email" type="email" autocomplete="email"
                        class="field pl-11 @error('email') has-error @enderror" placeholder="dj@vinylsoul.local"
                        value="{{ old('email') }}" required>
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2.5" />
                        <path d="m3.5 7 8.5 6 8.5-6" />
                    </svg>
                </div>
                @error('email')
                    <p class="mt-1.5 font-mono text-[11px] text-[#C0392B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password"
                    class="block font-mono text-[11px] tracking-[0.18em] text-ink/60 dark:text-bone/60 mb-2">ПАРОЛЬ</label>
                <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="new-password"
                        class="field pl-11 pr-12 @error('password') has-error @enderror" placeholder="Минимум 8 символов"
                        required>
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4.5" y="10.5" width="15" height="9.5" rx="2.5" />
                        <path d="M8 10.5V7a4 4 0 0 1 8 0v3.5" />
                    </svg>
                    <button type="button" class="toggle-pass" data-target="password" aria-label="Показать пароль">
                        <svg class="eye w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg class="eye-off w-[18px] h-[18px] hidden" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M4 4l16 16M9.9 5.9A9.9 9.9 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a17.3 17.3 0 0 1-3.2 3.9M6.1 8.2A16.6 16.6 0 0 0 2.5 12S6 18.5 12 18.5a9.6 9.6 0 0 0 3.4-.6" />
                            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                        </svg>
                    </button>
                </div>
                {{-- сила пароля --}}
                <div class="meter mt-2.5">
                    <div id="meterFill"></div>
                </div>
                <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1">
                    <span class="req" data-req="len"><span class="dot"></span>8+ символов</span>
                    <span class="req" data-req="case"><span class="dot"></span>буквы разных регистров</span>
                    <span class="req" data-req="num"><span class="dot"></span>цифра</span>
                </div>
                @error('password')
                    <p class="mt-1.5 font-mono text-[11px] text-[#C0392B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password-confirm"
                    class="block font-mono text-[11px] tracking-[0.18em] text-ink/60 dark:text-bone/60 mb-2">ПОДТВЕРДИ
                    ПАРОЛЬ</label>
                <div class="relative">
                    <input id="password-confirm" name="password_confirmation" type="password"
                        autocomplete="new-password"
                        class="field pl-11 @error('password_confirmation') has-error @enderror" placeholder="Ещё раз"
                        required>
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l7 3v5c0 4.4-3 8.4-7 9.5C8 19.4 5 15.4 5 11V6z" />
                        <path d="m9.2 11.8 2 2 3.6-3.9" />
                    </svg>
                </div>
                @error('password_confirmation')
                    <p class="mt-1.5 font-mono text-[11px] text-[#C0392B]">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full h-12 mt-2 rounded-full bg-ember text-cream font-mono text-xs tracking-[0.2em] hover:bg-[#C6411F] dark:bg-flame dark:text-coal dark:hover:bg-[#E04E2A] transition-colors shadow-[0_14px_34px_-16px_rgb(224_78_42/.55)]">
                НАЧАТЬ КОЛЛЕКЦИЮ
            </button>

            <p class="text-[12px] leading-relaxed text-ink/45 dark:text-bone/45">
                Регистрируясь, ты обещаешь загружать только те файлы, на&nbsp;которые у&nbsp;тебя есть права.
            </p>
        </form>

        <p class="mt-8 text-sm text-ink/60 dark:text-bone/60 text-center">
            Уже есть аккаунт?
            <a href="{{ route('auth.login') }}"
                class="font-medium text-ember dark:text-flame hover:underline underline-offset-4">Войди</a>
        </p>
    </div>
@endsection

@push('scripts')
    <script>
        /* сила пароля — живой отклик, правила продублированы в Request на сервере */
        const password = document.getElementById('password');
        const confirm = document.getElementById('password-confirm');
        const meterFill = document.getElementById('meterFill');
        const reqs = {
            len: v => v.length >= 8,
            case: v => /[a-zа-яё]/.test(v) && /[A-ZА-ЯЁ]/.test(v),
            num: v => /\d/.test(v)
        };

        function updateStrength() {
            const v = password.value;
            const passed = Object.values(reqs).filter(fn => fn(v)).length;
            const widths = ['0%', '34%', '67%', '100%'];
            const colors = ['#C0392B', '#C0392B', '#B8860B', '#3E7C4F'];
            meterFill.style.width = v ? widths[passed] : '0';
            meterFill.style.background = colors[passed];
            document.querySelectorAll('.req').forEach(el => {
                el.classList.toggle('ok', reqs[el.dataset.req](v));
            });
            password.classList.toggle('is-valid', Object.values(reqs).every(fn => fn(v)));
            confirm.classList.toggle('is-valid', confirm.value.length > 0 && confirm.value === v);
        }
        password.addEventListener('input', updateStrength);
        confirm.addEventListener('input', updateStrength);
        updateStrength();
    </script>
@endpush
