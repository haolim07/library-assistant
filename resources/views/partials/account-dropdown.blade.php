
@guest

    <!-- Login Button -->
    <a href="{{ route('login') }}" class="btn btn-sm">
        Login
    </a>

@endguest

@auth

    @php
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
    @endphp

    <div class="account-dropdown" id="accountDropdown">

        <!-- Account Toggle Button -->
        <button type="button"
                class="account-toggle"
                id="accountToggle"
                aria-expanded="false"
                aria-controls="accountMenu">

            <!-- User Avatar -->
            <span class="account-avatar">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </span>

            <!-- User Information -->
            <span class="account-info">
                <span class="account-name">
                    {{ $user->name }}
                </span>

                <span class="account-role">
                    {{ $isAdmin ? 'Administrator' : 'Student' }}
                </span>
            </span>

            <!-- Dropdown Arrow -->
            <svg class="account-chevron"
                 width="18"
                 height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="m6 9 6 6 6-6"/>

            </svg>

        </button>

        <!-- Dropdown Menu -->
        <div class="account-menu" id="accountMenu" hidden>

            <!-- Account Details -->
            <div class="account-menu-header">

                <div class="account-menu-name">
                    {{ $user->name }}
                </div>

                <div class="account-menu-email">
                    {{ $user->email }}
                </div>

                <span class="account-role-badge {{ $isAdmin ? 'admin' : 'student' }}">
                    {{ $isAdmin ? 'Administrator' : 'Student' }}
                </span>

            </div>

            <div class="account-divider"></div>

            <!-- Admin Dashboard -->
            @if($isAdmin)

                <a href="{{ route('admin.dashboard') }}"
                   class="account-menu-item">

                    <svg width="19"
                         height="19"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>

                    </svg>

                    <span>Admin Dashboard</span>

                </a>

            @endif

            

            <div class="account-divider"></div>

            <!-- Logout -->
            <form method="POST"
                  action="{{ route('logout') }}"
                  class="account-logout-form">

                @csrf

                <button type="submit"
                        class="account-menu-item account-logout">

                    <svg width="19"
                         height="19"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M10 17l5-5-5-5"/>
                        <path d="M15 12H3"/>
                        <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>

                    </svg>

                    <span>Logout</span>

                </button>

            </form>

        </div>

    </div>

@endauth
