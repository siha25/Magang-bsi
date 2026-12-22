{{-- BAGIAN: SHARED - Autentikasi Login Sistem --}}
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk ke Sistem - Pendidikan Ansuh | Yayasan Rumah Harapan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', var(--font-sans, system-ui, sans-serif);
        }
        .login-card-container {
            width: 100%;
            max-width: 460px;
        }
    </style>
</head>
<body class="min-h-screen w-full bg-[#f8faf9] flex items-center justify-center p-4 sm:p-6 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <div class="w-full max-w-[460px] mx-auto my-auto login-card-container" style="max-width: 460px;">
        {{-- Satu Kartu Login Terpadu --}}
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
            
            {{-- Header: Logo, Nama Aplikasi, Yayasan & Judul Masuk --}}
            <div class="text-center mb-6">
                <div class="inline-flex w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 items-center justify-center text-white shadow-xs shadow-emerald-600/20 mb-3.5">
                    <svg width="24" height="24" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight flex items-center justify-center gap-1.5">
                    <span>Pendidikan Ansuh</span>
                    <span class="inline-block w-2 h-2 rounded-full bg-orange-500"></span>
                </h1>
                <p class="text-xs sm:text-sm font-semibold text-emerald-700 mt-1">Yayasan Rumah Harapan</p>
                <p class="text-xs text-slate-500 mt-2 font-medium">Masuk Akun Pengurus</p>
            </div>

            {{-- Pesan Sukses Logout --}}
            @if (session('success'))
                <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @php
                $generalErrors = collect($errors->getMessages())->except(['email', 'password'])->flatten();
            @endphp

            {{-- Alert Kesalahan Login Umum --}}
            <div id="login-error-box" class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-800 text-xs {{ $generalErrors->isNotEmpty() ? '' : 'hidden' }}" role="alert">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div id="login-error-messages" class="space-y-0.5 leading-relaxed">
                        @foreach ($generalErrors as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Formulir Login --}}
            <form id="login-form" action="{{ route('login') }}" method="POST" class="space-y-4" novalidate>
                @csrf

                {{-- Input Email --}}
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-slate-700">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                        </div>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               autocomplete="email" 
                               required 
                               value="{{ old('email') }}"
                               placeholder="nama@rumahharapan.org" 
                               aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                               class="w-full h-11 pl-10 pr-3.5 rounded-xl border text-sm text-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/50 hover:border-slate-300' }}">
                    </div>
                    <p id="email-error" class="text-xs font-medium text-rose-600 {{ $errors->has('email') ? '' : 'hidden' }}">{{ $errors->first('email') }}</p>
                </div>

                {{-- Input Password --}}
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-semibold text-slate-700">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               autocomplete="current-password" 
                               required 
                               placeholder="••••••••" 
                               aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                               class="w-full h-11 pl-10 pr-10 rounded-xl border text-sm text-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/50 hover:border-slate-300' }}">
                        <button type="button" 
                                onclick="togglePasswordVisibility()" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer focus:outline-none"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-slash-icon" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    <p id="password-error" class="text-xs font-medium text-rose-600 {{ $errors->has('password') ? '' : 'hidden' }}">{{ $errors->first('password') }}</p>
                </div>

                {{-- Checkbox Remember Me --}}
                <div class="pt-0.5">
                    <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none group">
                        <input type="checkbox" 
                               name="remember" 
                               id="remember"
                               class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500/20 focus:ring-offset-0 transition cursor-pointer">
                        <span class="text-xs text-slate-600 group-hover:text-slate-800 transition-colors">Ingat saya pada perangkat ini</span>
                    </label>
                </div>

                {{-- Tombol Submit --}}
                <div class="pt-1.5 flex justify-center">
                    <button type="submit"
                            id="login-submit-btn"
                            class="w-full h-11 flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold text-sm shadow-xs cursor-pointer overflow-hidden whitespace-nowrap transition-[width,border-radius,background-color,box-shadow] duration-300 ease-out">
                        <span id="login-btn-idle" class="inline-flex items-center justify-center gap-2">
                            <span>Masuk ke Sistem</span>
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </span>
                        <span id="login-btn-spinner" class="hidden items-center justify-center" aria-hidden="true">
                            <svg class="w-5 h-5 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                        </span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Footer Hak Cipta Ringkas --}}
        <div class="mt-6 text-center text-xs text-slate-400">
            <p>© {{ date('Y') }} <strong class="font-semibold text-slate-600">SIPEPA</strong> — Yayasan Rumah Harapan • Divisi Pendidikan Anak Asuh</p>
        </div>
    </div>

    {{-- Script Toggle Password & Morphing Loading Submit --}}
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            const eyeSlashIcon = document.getElementById('eye-slash-icon');
            if (passwordInput && eyeIcon && eyeSlashIcon) {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                eyeIcon.classList.toggle('hidden', isPassword);
                eyeSlashIcon.classList.toggle('hidden', !isPassword);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const loginForm = document.getElementById('login-form');
            const submitBtn = document.getElementById('login-submit-btn');
            const idleState = document.getElementById('login-btn-idle');
            const spinnerState = document.getElementById('login-btn-spinner');
            const errorBox = document.getElementById('login-error-box');
            const errorMessages = document.getElementById('login-error-messages');
            const fieldControls = {
                email: {
                    input: document.getElementById('email'),
                    error: document.getElementById('email-error'),
                },
                password: {
                    input: document.getElementById('password'),
                    error: document.getElementById('password-error'),
                },
            };

            if (!loginForm || !submitBtn || !idleState || !spinnerState) {
                return;
            }

            let isSubmitting = false;
            let widthResetTimer = null;

            const setFieldError = (field, message) => {
                const control = fieldControls[field];
                if (!control) return;

                if (control.input) {
                    control.input.classList.remove('border-slate-200', 'bg-slate-50/50', 'hover:border-slate-300');
                    control.input.classList.add('border-rose-400', 'bg-rose-50/20');
                    control.input.setAttribute('aria-invalid', 'true');
                }
                if (control.error) {
                    control.error.textContent = message;
                    control.error.classList.remove('hidden');
                }
            };

            const clearFieldError = (field) => {
                const control = fieldControls[field];
                if (!control) return;

                if (control.input) {
                    control.input.classList.remove('border-rose-300', 'border-rose-400', 'bg-rose-50/20');
                    control.input.classList.add('border-slate-200', 'bg-slate-50/50', 'hover:border-slate-300');
                    control.input.setAttribute('aria-invalid', 'false');
                }
                if (control.error) {
                    control.error.textContent = '';
                    control.error.classList.add('hidden');
                }
            };

            Object.keys(fieldControls).forEach((field) => {
                fieldControls[field].input?.addEventListener('input', () => clearFieldError(field));
            });

            const showGeneralErrors = (messages) => {
                if (!errorBox || !errorMessages || messages.length === 0) return;
                errorMessages.replaceChildren();
                messages.forEach((msg) => {
                    const p = document.createElement('p');
                    p.textContent = msg;
                    errorMessages.appendChild(p);
                });
                errorBox.classList.remove('hidden');
            };

            const clearErrors = () => {
                clearFieldError('email');
                clearFieldError('password');
                if (!errorBox || !errorMessages) return;
                errorBox.classList.add('hidden');
                errorMessages.replaceChildren();
            };

            const setVisualState = (state) => {
                idleState.classList.toggle('hidden', state !== 'idle');
                idleState.classList.toggle('inline-flex', state === 'idle');

                spinnerState.classList.toggle('hidden', state !== 'loading');
                spinnerState.classList.toggle('inline-flex', state === 'loading');
            };

            const morphToLoading = () => {
                if (widthResetTimer) {
                    clearTimeout(widthResetTimer);
                    widthResetTimer = null;
                }

                const fullWidth = submitBtn.parentElement ? submitBtn.parentElement.clientWidth : submitBtn.offsetWidth;
                submitBtn.style.width = fullWidth + 'px';
                void submitBtn.offsetWidth;

                setVisualState('loading');
                submitBtn.style.width = '44px';
                submitBtn.classList.remove('rounded-xl');
                submitBtn.classList.add('rounded-full', 'cursor-wait');
                submitBtn.setAttribute('aria-busy', 'true');
            };

            const expandButton = (state, clearInlineWidthAfter = false) => {
                setVisualState(state);
                submitBtn.classList.remove('rounded-full', 'cursor-wait');
                submitBtn.classList.add('rounded-xl');
                submitBtn.removeAttribute('aria-busy');

                const targetWidth = submitBtn.parentElement ? submitBtn.parentElement.clientWidth : 0;
                submitBtn.style.width = targetWidth ? targetWidth + 'px' : '';

                if (clearInlineWidthAfter) {
                    widthResetTimer = setTimeout(() => {
                        if (!isSubmitting) {
                            submitBtn.style.width = '';
                        }
                    }, 320);
                }
            };

            window.addEventListener('pageshow', () => {
                isSubmitting = false;
                submitBtn.style.width = '';
                submitBtn.classList.remove('rounded-full', 'cursor-wait');
                submitBtn.classList.add('rounded-xl');
                submitBtn.removeAttribute('aria-busy');
                setVisualState('idle');
            });

            loginForm.addEventListener('submit', async (event) => {
                if (typeof window.fetch !== 'function') {
                    return;
                }

                event.preventDefault();
                if (isSubmitting) {
                    return;
                }

                isSubmitting = true;
                clearErrors();
                morphToLoading();

                const startedAt = Date.now();
                const ensureMinDelay = async (minMs) => {
                    const remaining = minMs - (Date.now() - startedAt);
                    if (remaining > 0) {
                        await new Promise((resolve) => setTimeout(resolve, remaining));
                    }
                };

                try {
                    const response = await fetch(loginForm.action, {
                        method: 'POST',
                        body: new FormData(loginForm),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    await ensureMinDelay(450);

                    if (response.status === 422) {
                        const data = await response.json().catch(() => ({}));
                        const fieldErrors = data.errors || {};
                        const extraMessages = [];
                        let firstInvalidField = null;

                        Object.entries(fieldErrors).forEach(([field, messages]) => {
                            const firstMessage = Array.isArray(messages) ? messages[0] : messages;
                            if (!firstMessage) return;

                            if (fieldControls[field]) {
                                setFieldError(field, firstMessage);
                                if (!firstInvalidField) {
                                    firstInvalidField = field;
                                }
                            } else {
                                extraMessages.push(firstMessage);
                            }
                        });

                        if (!Object.keys(fieldErrors).length) {
                            extraMessages.push(data.message || 'Periksa kembali email dan kata sandi Anda.');
                        }

                        showGeneralErrors(extraMessages);
                        isSubmitting = false;
                        expandButton('idle', true);
                        if (firstInvalidField && fieldControls[firstInvalidField]?.input) {
                            fieldControls[firstInvalidField].input.focus();
                        }
                        return;
                    }

                    if (response.status === 419) {
                        window.location.reload();
                        return;
                    }

                    if (!response.ok) {
                        showGeneralErrors(['Terjadi gangguan pada server. Silakan coba lagi.']);
                        isSubmitting = false;
                        expandButton('idle', true);
                        return;
                    }

                    const targetUrl = response.url && !response.url.endsWith('/login')
                        ? response.url
                        : '/dashboard';

                    window.location.assign(targetUrl);
                } catch (error) {
                    await ensureMinDelay(350);
                    showGeneralErrors(['Koneksi terputus. Periksa internet Anda lalu coba lagi.']);
                    isSubmitting = false;
                    expandButton('idle', true);
                }
            });
        });
    </script>

</body>
</html>
