{{--
    Landing page: Educational Forum
    - The __() keys are translated in lang/fr.json: do not rename them.
    - If styles look missing (white buttons, wrong colors): stop `npm run dev` (Ctrl+C),
      then start it again (or run `npm run build`) so Tailwind regenerates its classes.
--}}
@php
    // Shared button styles (kept as full class names so Tailwind can detect them)
    $btn = 'inline-flex items-center justify-center rounded-xl font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900';
    $primary = 'bg-indigo-600 text-white shadow-md hover:-translate-y-0.5 hover:bg-indigo-500 hover:shadow-lg';
    $secondary = 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700';
    $sizeSm = 'px-4 py-2 text-sm';
    $sizeLg = 'px-6 py-3 text-base';

    // Heroicons (outline, 24x24)
    $features = [
        [
            __('Questions by module'),
            __('Post your question in the right module and get answers from other students.'),
            'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25',
        ],
        [
            __('Votes and best answer'),
            __('Vote for useful answers. The best answer is highlighted.'),
            'M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z',
        ],
        [
            __('Notifications'),
            __('Follow a topic and get notified when someone replies.'),
            'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0',
        ],
        [
            __('Full-text search'),
            __('Find a topic quickly by typing a few words.'),
            'm21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z',
        ],
        [
            __('Moderation'),
            __('Teachers handle reports and can hide or lock topics.'),
            'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
        ],
        [
            __('Three roles'),
            __('Student, teacher (moderator) and administrator.'),
            'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        ],
    ];

    $logoIcon = 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>{{ __('Educational Forum') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-600 antialiased dark:bg-slate-900 dark:text-slate-300">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur dark:border-slate-700 dark:bg-slate-900/80">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">

            <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $logoIcon }}" />
                    </svg>
                </span>
                <span class="truncate text-base font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-lg">
                    {{ __('Educational Forum') }}
                </span>
            </a>

            <nav class="flex shrink-0 items-center gap-2" aria-label="Main">
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ $btn }} {{ $secondary }} {{ $sizeSm }}">
                        {{ __('Dashboard') }}
                    </a>
                    <a href="{{ route('forum.index') }}" class="{{ $btn }} {{ $primary }} {{ $sizeSm }}">
                        {{ __('Open the forum') }}
                    </a>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="{{ $btn }} {{ $secondary }} {{ $sizeSm }}">
                        {{ __('Log in') }}
                    </a>
                    <a href="{{ route('register') }}" class="{{ $btn }} {{ $primary }} {{ $sizeSm }}">
                        {{ __('Register') }}
                    </a>
                @endguest
            </nav>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-slate-50 dark:from-indigo-950/50 dark:via-slate-900 dark:to-slate-900">
            <div class="pointer-events-none absolute -top-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-violet-300/30 blur-3xl dark:bg-violet-500/20" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-6xl px-4 py-20 sm:px-6 md:py-28 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">

                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-7 w-7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $logoIcon }}" />
                        </svg>
                    </span>

                    <h1 class="mt-8 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-slate-100 md:text-6xl">
                        {{ __('Educational Forum') }}
                    </h1>

                    <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600 dark:text-slate-300 md:text-xl">
                        {{ __('A help space between students, supervised by teachers.') }}
                    </p>

                    <div class="mt-10 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
                        @auth
                            <a href="{{ route('forum.index') }}" class="{{ $btn }} {{ $primary }} {{ $sizeLg }}">
                                {{ __('Open the forum') }}
                            </a>
                            <a href="{{ route('dashboard') }}" class="{{ $btn }} {{ $secondary }} {{ $sizeLg }}">
                                {{ __('Dashboard') }}
                            </a>
                        @endauth

                        @guest
                            <a href="{{ route('register') }}" class="{{ $btn }} {{ $primary }} {{ $sizeLg }}">
                                {{ __('Register') }}
                            </a>
                            <a href="{{ route('login') }}" class="{{ $btn }} {{ $secondary }} {{ $sizeLg }}">
                                {{ __('Log in') }}
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section class="mx-auto max-w-6xl px-4 pb-20 sm:px-6 md:pb-28 lg:px-8">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as [$title, $text, $icon])
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 dark:hover:border-indigo-500/50">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                            </svg>
                        </span>

                        <h2 class="mt-5 text-lg font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                            {{ $title }}
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">
                            {{ $text }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 py-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} {{ __('Educational Forum') }}
        </div>
    </footer>

</body>
</html>