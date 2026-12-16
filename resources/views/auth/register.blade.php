
@extends('layouts.auth')

@section('title', 'Register | University Library Knowledge Assistant')

@section('content')

<div class="auth-container">

    <div class="auth-card">

        <!-- Register Header -->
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

                    <path d="M16 21v-2a4 4 0 0 0-4-4H6
                             a4 4 0 0 0-4 4v2"/>

                    <circle cx="9" cy="7" r="4"/>

                    <path d="M19 8v6"/>
                    <path d="M22 11h-6"/>

                </svg>

            </div>

            <span class="auth-label">
                UNIVERSITY LIBRARY
            </span>

            <h1>Create Account</h1>

            <p>Create your student library account</p>

        </div>


        <!-- Register Form -->
        <form action="{{ route('register.submit') }}"
              method="POST"
              class="auth-form">

            @csrf


            <!-- Full Name -->
            <div class="auth-form-group">

                <label for="name">
                    Full Name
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

                        <circle cx="12" cy="8" r="4"/>

                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                    </svg>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Enter your full name"
                           autocomplete="name"
                           maxlength="255"
                           required
                           autofocus>

                </div>

                @error('name')
                    <span class="auth-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror

            </div>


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
                           required>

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
                           placeholder="Create your password"
                           autocomplete="new-password"
                           minlength="8"
                           maxlength="72"
                           required>

                    <button type="button"
                            class="auth-password-toggle"
                            data-password-toggle="password"
                            aria-label="Show password"
                            aria-pressed="false">

                        <svg xmlns="http://www.w3.org/2000/svg"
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

                <small class="auth-hint">
                    Password must be at least 8 characters.
                </small>

                @error('password')
                    <span class="auth-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            <!-- Confirm Password -->
            <div class="auth-form-group">

                <label for="password_confirmation">
                    Confirm Password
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
                           id="password_confirmation"
                           name="password_confirmation"
                           placeholder="Confirm your password"
                           autocomplete="new-password"
                           minlength="8"
                           maxlength="72"
                           required>

                    <button type="button"
                            class="auth-password-toggle"
                            data-password-toggle="password_confirmation"
                            aria-label="Show password"
                            aria-pressed="false">

                        <svg xmlns="http://www.w3.org/2000/svg"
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

                @error('password_confirmation')
                    <span class="auth-error" role="alert">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            <!-- Register Button -->
            <button type="submit" class="auth-submit">
                Create Account
            </button>

        </form>


        <!-- Login Link -->
        <div class="auth-switch">

            Already have an account?

            <a href="{{ route('login') }}">
                Login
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

    const toggleButtons = document.querySelectorAll(
        '[data-password-toggle]'
    );

    toggleButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const inputId = button.dataset.passwordToggle;
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = button.querySelector('svg');

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            button.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );

            button.setAttribute(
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


    // Confirm password validation
    const password = document.getElementById('password');

    const confirmPassword = document.getElementById(
        'password_confirmation'
    );

    function validatePassword() {

        if (password.value !== confirmPassword.value) {

            confirmPassword.setCustomValidity(
                'Passwords do not match.'
            );

        } else {

            confirmPassword.setCustomValidity('');

        }

    }

    password.addEventListener('input', validatePassword);

    confirmPassword.addEventListener('input', validatePassword);

});
</script>

@endpush
