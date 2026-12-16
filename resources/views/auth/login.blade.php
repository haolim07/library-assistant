
@extends('layouts.auth')

@section('title', 'Login | University Library Knowledge Assistant')

@section('content')

<div class="auth-container">

    <div class="auth-card">

        <!-- Login Header -->
        <div class="auth-header">

            <div class="auth-logo">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="30"
                     height="30"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 7v14"/>
                    <path d="M3 18V5a1 1 0 0 1 1-1h3a5 5 0 0 1 5 5
                             5 5 0 0 1 5-5h3a1 1 0 0 1 1 1v13
                             a1 1 0 0 1-1 1h-4a4 4 0 0 0-4 2
                             4 4 0 0 0-4-2H4a1 1 0 0 1-1-1Z"/>

                </svg>
            </div>

            <span class="auth-label">
                UNIVERSITY LIBRARY
            </span>

            <h1>Welcome Back</h1>

            <p>Sign in to your library account</p>

        </div>


        <!-- Success Message -->
        @if (session('success'))

            <div class="auth-alert auth-alert-success" role="status">
                {{ session('success') }}
            </div>

        @endif


        <!-- Login Form -->
        <form action="{{ route('login.submit') }}"
              method="POST"
              class="auth-form">

            @csrf


            <!-- Email Address -->
            <div class="auth-form-group">

                <label for="email">
                    Email Address
                </label>

                <div class="auth-input-wrap">

                    <svg class="auth-input-icon"
                         xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="2" y="4" width="20"
                              height="16" rx="2"/>

                        <path d="m22 7-10 6L2 7"/>

                    </svg>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Enter your email address"
                           autocomplete="email"
                           maxlength="255"
                           required
                           autofocus>

                </div>

                @error('email')
                    <span class="auth-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            <!-- Password -->
            <div class="auth-form-group">

                <label for="password">
                    Password
                </label>

                <div class="auth-input-wrap">

                    <svg class="auth-input-icon"
                         xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="3" y="11" width="18"
                              height="11" rx="2"/>

                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

                    </svg>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password"
                           required>

                    <!-- Show / Hide Password -->
                    <button type="button"
                            class="auth-password-toggle"
                            id="togglePassword"
                            aria-label="Show password"
                            aria-pressed="false">

                        <svg id="eyeIcon"
                             xmlns="http://www.w3.org/2000/svg"
                             width="20"
                             height="20"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M2 12s3.5-7 10-7
                                     10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>

                            <circle cx="12" cy="12" r="3"/>

                        </svg>

                    </button>

                </div>

                @error('password')
                    <span class="auth-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            <!-- Remember Me -->
            <div class="auth-options">

                <label class="auth-remember">

                    <input type="checkbox"
                           name="remember"
                           value="1"
                           {{ old('remember') ? 'checked' : '' }}>

                    <span>Remember me</span>

                </label>

            </div>


            <!-- Login Button -->
            <button type="submit" class="auth-submit">
                Login
            </button>

        </form>


        <!-- Register Link -->
        <div class="auth-switch">

            Don't have an account?

            <a href="{{ route('register') }}">
                Register
            </a>

        </div>


        <!-- Divider -->
        <div class="auth-divider"></div>


        <!-- Back to Home -->
        <a href="{{ route('home') }}"
           class="auth-back">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="18"
                 height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>

            </svg>

            Back to Home

        </a>

    </div>

    <p class="auth-footer">
        University Library Knowledge Assistant
    </p>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';

        togglePassword.setAttribute(
            'aria-label',
            isHidden ? 'Hide password' : 'Show password'
        );

        togglePassword.setAttribute(
            'aria-pressed',
            String(isHidden)
        );

        if (isHidden) {

            eyeIcon.innerHTML = `
                <path d="m3 3 18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5
                         c6.5 0 10 7 10 7a13.8 13.8 0 0 1-3 3.9"/>
                <path d="M6.5 6.5C3.6 8.5 2 12 2 12
                         s3.5 7 10 7a9.8 9.8 0 0 0 4.5-1"/>
            `;

        } else {

            eyeIcon.innerHTML = `
                <path d="M2 12s3.5-7 10-7
                         10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
            `;

        }

    });

});
</script>

@endpush
