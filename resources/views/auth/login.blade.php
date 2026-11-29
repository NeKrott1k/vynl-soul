@extends('layouts.guest')

@section('title', 'Вход')

@section('aside')
    <div class="z-10">
        <div class="relative w-56 h-56 xl:w-64 xl:h-64 mb-10">
            <div class="absolute -inset-[4.5%] rounded-full bg-[#232019] shadow-2xl ring-1 ring-black/25"></div>
            <div class="vinyl-disc absolute inset-0 rounded-full">
                <div
                    class="absolute inset-[31.5%] rounded-full bg-ember flex flex-col items-center justify-center text-cream">
                    <span class="font-mono text-[9px] tracking-[0.22em]">VYNL SOUL</span>
                    <span class="font-mono text-[7px] tracking-[0.16em] mt-1 opacity-80">SIDE A · 33⅓ RPM</span>
                    <span class="w-2 h-2 rounded-full bg-ink mt-2.5"></span>
                </div>
            </div>
            <div class="vinyl-sheen pointer-events-none absolute inset-0 rounded-full"></div>
        </div>
        <h2 class="font-display font-bold text-4xl xl:text-[2.9rem] leading-[1.1] tracking-tight">
            Снова за&nbsp;иглу.
        </h2>
        <p class="mt-5 max-w-sm text-cream/65 leading-relaxed text-[0.95rem]">
            Библиотека на месте, эквалайзер помнит твою настройку, а&nbsp;пластинка ждёт, где остановилась.
        </p>
        <ul class="mt-8 space-y-2.5 font-mono text-[11px] tracking-[0.14em] text-cream/45">
            <li class="flex items-center gap-3"><span class="w-1.5 h-1.5 rounded-full bg-ember shrink-0"></span>ТВОИ ФАЙЛЫ —
                БЕЗ ИЗМЕНЕНИЙ</li>
            <li class="flex items-center gap-3"><span class="w-1.5 h-1.5 rounded-full bg-ember shrink-0"></span>EQ-ПРЕСЕТЫ
                СОХРАНЕНЫ</li>
            <li class="flex items-center gap-3"><span class="w-1.5 h-1.5 rounded-full bg-ember shrink-0"></span>СТАТИСТИКА
                ЖДЁТ ПРОДОЛЖЕНИЯ</li>
        </ul>
    </div>

    <p class="font-mono text-[10px] tracking-[0.18em] text-cream/30 z-10">
        СТОРОНА A — ВХОД · СТОРОНА B —
        <a href="{{ route('auth.register') }}" class="text-cream/50 hover:text-flame transition-colors">РЕГИСТРАЦИЯ</a>
    </p>
@endsection

@section('content')
    <div class="w-full max-w-md mx-auto py-12">

        <p class="font-mono text-[11px] tracking-[0.32em] text-ember dark:text-flame mb-4">СТОРОНА A</p>
        <h1 class="font-display font-bold text-4xl sm:text-5xl tracking-tight">Вход</h1>
        <p class="mt-4 text-ink/65 dark:text-bone/65 leading-relaxed">Продолжай с&nbsp;того же места. Плеер помнит очередь.
        </p>

        {{-- ошибки валидации и Auth::attempt() --}}
        @if ($errors->any())
            <div
                class="mt-7 flex items-start gap-3 rounded-xl border border-[#C0392B]/35 bg-[#C0392B]/[0.07] dark:bg-[#C0392B]/10 px-4 py-3.5">
                <svg class="w-[18px] h-[18px] text-[#C0392B] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9.5" />
                    <path d="M12 7.5v5.5m0 3.5v.01" />
                </svg>
                <div>
                    <p class="text-sm font-medium text-[#C0392B]">Неверный email или пароль.</p>
                    <p class="text-[13px] text-[#C0392B]/75 mt-0.5">Проверь раскладку и Caps&nbsp;Lock — или <a
                            href="{{ route('password.request') }}" class="underline underline-offset-2">восстанови
                            пароль</a>.</p>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('auth.login') }}" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="email"
                    class="block font-mono text-[11px] tracking-[0.18em] text-ink/60 dark:text-bone/60 mb-2">EMAIL</label>
                <div class="relative">
                    <input id="email" name="email" type="email" autocomplete="email" autofocus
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
                <div class="flex items-baseline justify-between mb-2">
                    <label for="password"
                        class="font-mono text-[11px] tracking-[0.18em] text-ink/60 dark:text-bone/60">ПАРОЛЬ</label>
                    <a href="{{ route('password.request') }}"
                        class="font-mono text-[11px] tracking-[0.1em] text-ember dark:text-flame hover:underline underline-offset-4">ЗАБЫЛ
                        ПАРОЛЬ?</a>
                </div>
                <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="current-password"
                        class="field pl-11 pr-12 @error('password') has-error @enderror" placeholder="••••••••" required>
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
                @error('password')
                    <p class="mt-1.5 font-mono text-[11px] text-[#C0392B]">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2.5 cursor-pointer select-none pt-1">
                <input type="checkbox" name="remember" class="check" @checked(old('remember'))>
                <span class="text-sm text-ink/70 dark:text-bone/70">Запомнить меня</span>
            </label>

            <button type="submit"
                class="w-full h-12 mt-2 rounded-full bg-ember text-cream font-mono text-xs tracking-[0.2em] hover:bg-[#C6411F] dark:bg-flame dark:text-coal dark:hover:bg-[#E04E2A] transition-colors shadow-[0_14px_34px_-16px_rgb(224_78_42/.55)]">
                ОПУСТИТЬ ИГЛУ
            </button>
        </form>

        <p class="mt-8 text-sm text-ink/60 dark:text-bone/60 text-center">
            Впервые здесь?
            <a href="{{ route('auth.register') }}"
                class="font-medium text-ember dark:text-flame hover:underline underline-offset-4">Создай аккаунт</a>
        </p>
    </div>
@endsection
