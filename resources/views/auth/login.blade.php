<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('messages.sign_in') }} | ASNET Desk</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <script>
        if (localStorage.getItem('asnet-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-outfit dark:bg-gray-950">

    <main class="flex min-h-screen">

        <section class="relative hidden w-1/2 overflow-hidden bg-[#465fff] p-12 lg:flex lg:flex-col lg:justify-between xl:p-16">

            <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full border border-white/10"></div>
            <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-40 -left-32 h-96 w-96 rounded-full bg-white/5 blur-3xl"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-white/20 bg-white/10 shadow-2xl shadow-blue-950/10 backdrop-blur-sm">
                    <img src="{{ asset('favicon.png') }}" alt="ASNET Desk" class="h-9 w-9 object-contain">
                </div>

                <div>
                    <h1 class="text-xl font-bold tracking-wide text-white">ASNET Desk</h1>
                    <p class="text-xs text-blue-100">{{ __('messages.support_management_system') }}</p>
                </div>
            </div>

            <div class="relative z-10 max-w-full">

                <h2 class="text-4xl font-bold leading-tight text-white xl:text-5xl">
                    {{ __('messages.manage_tickets') }}
                    <br>
                    <span class="whitespace-nowrap text-blue-200">{{ __('messages.provide_solutions_faster') }}</span>
                </h2>

                <p class="mt-6 max-w-md text-base leading-7 text-blue-100">
                    {{ __('messages.a_centralized_platform_to_manage_customer_requests_monitor_tickets_and_streamline_your_support_operations') }}
                </p>

                <div class="mt-10 flex items-center gap-3">
                    <div class="h-1 w-10 rounded-full bg-white"></div>
                    <div class="h-1 w-5 rounded-full bg-white/40"></div>
                    <div class="h-1 w-5 rounded-full bg-white/20"></div>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between text-xs text-blue-100">
                <span>© {{ date('Y') }} ASNET Desk</span>
                <span>{{ __('messages.reliable_efficient_connected') }}</span>
            </div>
        </section>

        <section class="flex w-full items-center justify-center px-5 py-10 sm:px-10 lg:w-1/2">

            <div class="w-full max-w-md">

                <div class="mb-10 text-center lg:hidden">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#465fff] shadow-lg shadow-[#465fff]/20">
                        <img src="{{ asset('favicon.png') }}" alt="ASNET Desk"
                            class="h-12 w-12 object-contain">
                    </div>

                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">
                        ASNET Desk
                    </h1>

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('messages.support_management_system') }}
                    </p>
                </div>

                <div class="mb-9">

                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                        {{ __('messages.welcome_back') }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-400">
                        {{ __('messages.please_sign_in_to_continue') }}
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900 dark:bg-green-500/10 dark:text-green-400">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login" class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('messages.name_/_username') }}
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 5a4 4 0 014 4v2" />
                                </svg>
                            </div>

                            <input
                                type="text"
                                id="login"
                                name="login"
                                value="{{ old('login') }}"
                                placeholder="{{ __('messages.enter_your_name_or_username') }}"
                                autocomplete="username"
                                autofocus
                                required
                                class="h-12 w-full rounded-xl border border-gray-200 bg-gray-50 pl-12 pr-4 text-sm text-gray-800 outline-none transition-all placeholder:text-gray-400 focus:border-[#465fff] focus:bg-white focus:ring-4 focus:ring-[#465fff]/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:focus:bg-gray-950">

                        </div>

                        @error('login')
                            <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('messages.password') }}
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                        d="M16 10V7a4 4 0 00-8 0v3m-2 0h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2zm6 4v3" />
                                </svg>
                            </div>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="{{ __('messages.enter_your_password') }}"
                                autocomplete="current-password"
                                required
                                class="h-12 w-full rounded-xl border border-gray-200 bg-gray-50 pl-12 pr-12 text-sm text-gray-800 outline-none transition-all placeholder:text-gray-400 focus:border-[#465fff] focus:bg-white focus:ring-4 focus:ring-[#465fff]/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:focus:bg-gray-950">

                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-gray-400 transition hover:text-[#465fff]"
                                aria-label="{{ __('messages.toggle_password_visibility') }}">

                                <svg id="eyeIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                        d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="group flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#465fff] px-4 text-sm font-semibold text-white shadow-lg shadow-[#465fff]/20 transition-all hover:-translate-y-0.5 hover:bg-[#364be8] hover:shadow-xl hover:shadow-[#465fff]/25 focus:outline-none focus:ring-4 focus:ring-[#465fff]/20">

                        {{ __('messages.sign_in') }}

                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-7-7l7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <div class="mt-10 border-t border-gray-100 pt-6 text-center dark:border-gray-800">
                    <p class="text-xs text-gray-400 dark:text-gray-500">
                        © {{ date('Y') }} ASNET Desk.
                    </p>
                </div>

            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M9.9 5.2A10.5 10.5 0 0112 5c6 0 9.5 7 9.5 7s-1.2 2.4-3.1 3.9M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 7 9.5 7c1.1 0 2.1-.2 3-.6" />
                `;
            } else {
                password.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                `;
            }
        }
    </script>
</body>
</html>