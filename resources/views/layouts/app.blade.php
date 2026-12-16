<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">

    <title>@yield('title', 'University Library Knowledge Assistant')</title>

    <!-- Load saved theme before displaying the page -->
    <script>
        (function () {
            const savedTheme = localStorage.getItem('library-theme');
            const theme = savedTheme === 'dark' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', theme);
            document.querySelector('meta[name="color-scheme"]')
                .setAttribute('content', theme);
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS and JavaScript -->
    @vite([
        'resources/css/app.css',
        'resources/css/library.css',
        'resources/css/auth.css',
        'resources/js/app.js',
        'resources/css/account.css',
        'resources/js/account.js',
    ])

    @stack('styles')
</head>
<body>

@php
    $onFaq       = request()->routeIs('faqs.*');
    $onResources = request()->routeIs('resources.*');
    $onChat      = request()->routeIs('chatbot.*');

    // The top search box searches the section you are currently in
    $searchAction      = $onFaq ? route('faqs.index') : route('resources.index');
    $searchPlaceholder = $onFaq ? 'Search FAQs…' : 'Search e-resources…';
    $searchValue       = ($onFaq || request()->routeIs('resources.index')) ? request('search') : '';
@endphp

<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            </span>
            <span class="brand-text">University<small>Library Knowledge Assistant</small></span>
        </a>

        <nav class="sb-nav" aria-label="Main">
            <a href="{{ url('/') }}" class="sb-link {{ request()->is('/') ? 'active' : '' }}">
                <span class="sb-ico"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7h-6v7H4a1 1 0 0 1-1-1z"/></svg></span>
                Home
            </a>
            <a href="{{ route('chatbot.index') }}" class="sb-link {{ $onChat ? 'active' : '' }}">
                <span class="sb-ico"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
                Chatbot
            </a>
            <a href="{{ route('faqs.index') }}" class="sb-link {{ $onFaq ? 'active' : '' }}">
                <span class="sb-ico"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3M12 17h.01"/></svg></span>
                FAQ
            </a>
            <a href="{{ route('resources.index') }}" class="sb-link {{ $onResources ? 'active' : '' }}">
                <span class="sb-ico"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg></span>
                E-Resources
            </a>
        </nav>

        <div class="sb-foot">
            <div class="sb-sep" style="margin:0 8px 10px"></div>

            <!-- Light / Dark Mode Toggle -->
            <button type="button" class="sb-link" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
                <span class="sb-ico">
                    <svg class="theme-icon sun-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.65 17.65l1.42 1.42M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.65 6.35l1.42-1.42"/></svg>
                    <svg class="theme-icon moon-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.985 12.486A9 9 0 0 1 11.514 3.015a9 9 0 1 0 9.47 9.47z"/></svg>
                </span>
                Appearance
            </button>
        </div>
    </aside>

    <div class="stage">

        <!-- Top bar -->
        <header class="topbar">
            <a href="{{ url('/') }}" class="brand tb-brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                </span>
                <span class="brand-text">Library</span>
            </a>

            <form class="tb-search" method="GET" action="{{ $searchAction }}" role="search">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" name="search" value="{{ $searchValue }}" placeholder="{{ $searchPlaceholder }}" aria-label="{{ $searchPlaceholder }}">
                @if(request()->routeIs('resources.index') && request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <button type="submit">Search</button>
            </form>


            <div class="tb-actions">

                <!-- Account Dropdown Menu -->
                @include('partials.account-dropdown')

                <!-- Light / Dark Mode Toggle -->
                <button type="button"
                        class="theme-toggle"
                        data-theme-toggle
                        aria-label="Switch color theme"
                        title="Switch color theme">

                    <svg class="theme-icon sun-icon"
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="12" r="4"/>

                        <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.65 17.65l1.42 1.42M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.65 6.35l1.42-1.42"/>

                    </svg>

                    <svg class="theme-icon moon-icon"
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M20.985 12.486A9 9 0 0 1 11.514 3.015a9 9 0 1 0 9.47 9.47z"/>

                    </svg>

                </button>

            </div>

        </header>

        <!-- Main Content -->
        <div class="body-grid">
            <main class="content">
                @yield('content')
            </main>
        </div>

    </div>

</div>




<!-- Theme Toggle JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggles = document.querySelectorAll('[data-theme-toggle]');

        function updateTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            document.querySelector('meta[name="color-scheme"]').setAttribute('content', theme);
            localStorage.setItem('library-theme', theme);
            toggles.forEach(function (t) {
                t.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
            });
        }

        toggles.forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-theme');
                updateTheme(current === 'dark' ? 'light' : 'dark');
            });
        });

        updateTheme(document.documentElement.getAttribute('data-theme'));
    });
</script>

<!-- Floating Chatbot Widget -->
@unless($onChat)
    @include('chatbot.widget')
@endunless

@stack('scripts')
</body>
</html>
