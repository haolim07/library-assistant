
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      data-theme="light">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'University Library Knowledge Assistant')
    </title>

    <!-- Load saved theme -->
    <script>
        try {
            const savedTheme = localStorage.getItem('library-theme');

            document.documentElement.dataset.theme =
                savedTheme === 'dark' ? 'dark' : 'light';
        } catch (error) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Vite -->
    @vite([
        'resources/css/app.css',
        'resources/css/library.css',
        'resources/css/auth.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>

<body class="auth-page">

    <!-- Authentication Navigation -->
    <header class="auth-navbar">

        <!-- University Logo -->
        <a href="{{ route('home') }}" class="auth-brand">

            <div class="auth-brand-icon">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="24"
                     height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>

                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>

                </svg>

            </div>

            <div class="auth-brand-text">
                <strong>University</strong>
                <span>Library Knowledge Assistant</span>
            </div>

        </a>

        <!-- Appearance Button -->
        <button type="button"
                class="auth-theme-button"
                id="authThemeToggle"
                aria-label="Switch appearance">

            <!-- Sun Icon -->
            <svg id="authSunIcon"
                 xmlns="http://www.w3.org/2000/svg"
                 width="22"
                 height="22"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="12" cy="12" r="4"/>

                <path d="M12 2v2"/>
                <path d="M12 20v2"/>
                <path d="m4.93 4.93 1.42 1.42"/>
                <path d="m17.65 17.65 1.42 1.42"/>
                <path d="M2 12h2"/>
                <path d="M20 12h2"/>
                <path d="m6.35 17.65-1.42 1.42"/>
                <path d="m19.07 4.93-1.42 1.42"/>

            </svg>

            <!-- Moon Icon -->
            <svg id="authMoonIcon"
                 xmlns="http://www.w3.org/2000/svg"
                 width="22"
                 height="22"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 style="display: none;">

                <path d="M20.985 12.486a9 9 0 1 1-9.473-9.472
                         c.405-.022.617.46.402.803
                         a6.5 6.5 0 0 0 8.268 8.268
                         c.344-.215.825-.004.803.401"/>

            </svg>

        </button>

    </header>

    <!-- Authentication Content -->
    <main class="auth-main">

        @yield('content')

    </main>

    <!-- Appearance JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const themeButton =
                document.getElementById('authThemeToggle');

            const sunIcon =
                document.getElementById('authSunIcon');

            const moonIcon =
                document.getElementById('authMoonIcon');

            function updateThemeButton() {

                const isDark =
                    document.documentElement.dataset.theme === 'dark';

                sunIcon.style.display =
                    isDark ? 'none' : 'block';

                moonIcon.style.display =
                    isDark ? 'block' : 'none';

                themeButton.setAttribute(
                    'aria-label',
                    isDark
                        ? 'Switch to light mode'
                        : 'Switch to dark mode'
                );

                themeButton.title =
                    isDark
                        ? 'Switch to light mode'
                        : 'Switch to dark mode';
            }

            themeButton.addEventListener('click', function () {

                const currentTheme =
                    document.documentElement.dataset.theme;

                const newTheme =
                    currentTheme === 'dark' ? 'light' : 'dark';

                document.documentElement.dataset.theme = newTheme;

                try {
                    localStorage.setItem(
                        'library-theme',
                        newTheme
                    );
                } catch (error) {
                    // Theme still works for the current page.
                }

                updateThemeButton();

            });

            updateThemeButton();

        });
    </script>

    @stack('scripts')

</body>

</html>
