<!DOCTYPE html>
<html lang="en" data-auth-mode="{{ $mode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#071329">
    <script>
        try {
            const savedTheme = localStorage.getItem('th');
            document.documentElement.setAttribute('data-theme', savedTheme || 'dark');
        } catch (error) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>{{ $mode === 'register' ? 'Create account' : 'Welcome back' }} · </title>
</head>
<body class="auth-page">
    <main class="auth-layout">
        <section class="auth-visual" aria-label="The Fisher Valley College">
            <div class="auth-visual-shade"></div>
            <div class="auth-visual-topline">
                <span class="auth-visual-kicker">THE FISHER VALLEY COLLEGE, INC.</span>
                <span class="auth-visual-pill"><i></i> A Christ-Centered Institution</span>
            </div>

            <div class="auth-visual-center">
                <div class="auth-school-logo">
                    <img src="{{ asset('images/tfvc-logo (2).png') }}" alt="The Fisher Valley College official seal">
                </div>
                <div class="auth-visual-copy">
                    <span class="auth-visual-overline">TAGUIG CITY</span>
                    <h2>Knowledge.<br><em>Character.</em> Purpose.</h2>
                    <p style="font-size: 1.25vh;">Empowering every learner to grow, achieve, and make a difference.</p>
                </div>
            </div>

            <div class="auth-visual-bottom">
                <span class="auth-visual-line"></span>
                <span style="font-size: 1.5vh;">YOUR JOURNEY. YOUR FUTURE. YOUR GRADES!.</span>
            </div>
        </section>

        <section class="auth-panel" aria-labelledby="auth-title">
            <div class="auth-panel-glow" aria-hidden="true"></div>
            <div class="auth-panel-inner">
                <a class="auth-brand" href="{{ route('login') }}" aria-label="GradeHub sign in">
                    <span class="auth-brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none"><path d="M16 4 27 8v7c0 7-4.7 11.2-11 13-6.3-1.8-11-6-11-13V8l11-4Z" stroke="currentColor" stroke-width="1.7"/><path d="m10 16 4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="auth-brand-copy">

                    <!-- kayo na bahala sa lalagay niyo -->
                        <strong>Kayo na bahala sa lalagay niyo</strong>


                        <small>Academic Management Portal</small>
                    </span>
                    <span class="auth-brand-status"><i></i> Secure portal</span>
                </a>

                <div class="auth-heading">
                    <span class="auth-eyebrow">{{ $mode === 'register' ? 'JOIN THE COMMUNITY' : 'WELCOME BACK' }}</span>
                    <h1 id="auth-title">{{ $mode === 'register' ? 'Create your account' : 'Sign in' }}</h1>
                    <p>{{ $mode === 'register' ? 'Set up your account and get started with your academic workspace.' : 'Enter your credentials to continue to your academic workspace.' }}</p>
                </div>

                @if (session('status'))
                    <div class="auth-notice success" role="status"><span aria-hidden="true">✓</span>{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="auth-notice error" role="alert" data-auth-error>
                        <span class="auth-notice-icon" aria-hidden="true">!</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form class="auth-form" method="POST" action="{{ $mode === 'register' ? route('register') : route('login') }}" data-auth-form novalidate>
                    @csrf

                    @if ($mode === 'register')
                        <div class="auth-field">
                            <label for="name">Full name</label>
                            <div class="auth-input-wrap @error('name') has-error @enderror">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.7-3.3 3.1-5 7-5s6.3 1.7 7 5"/></svg>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Enter your full name" autocomplete="name" maxlength="255" required autofocus aria-describedby="name-error">
                            </div>
                            @error('name')<small class="auth-field-error" id="name-error">{{ $message }}</small>@enderror
                        </div>
                    @endif

                    <div class="auth-field">
                        <label for="email">Email address</label>
                        <div class="auth-input-wrap @error('email') has-error @enderror">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="14" rx="2.5"/><path d="m4.5 7 7.5 6 7.5-6"/></svg>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" inputmode="email" required @if ($mode === 'login') autofocus @endif aria-describedby="email-error">
                        </div>
                        @error('email')<small class="auth-field-error" id="email-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="auth-field">
                        <div class="auth-label-row"><label for="password">Password</label>@if ($mode === 'login')<span class="auth-label-hint">Keep your account secure</span>@endif</div>
                        <div class="auth-input-wrap @error('password') has-error @enderror">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="10" width="15" height="10" rx="2.2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input id="password" name="password" type="password" placeholder="{{ $mode === 'register' ? 'At least 8 characters' : 'Enter your password' }}" autocomplete="{{ $mode === 'register' ? 'new-password' : 'current-password' }}" minlength="{{ $mode === 'register' ? '8' : '1' }}" required aria-describedby="password-error @if ($mode === 'register') password-strength-text @endif">
                            <button class="auth-password-toggle" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false">Show</button>
                        </div>
                        @error('password')<small class="auth-field-error" id="password-error">{{ $message }}</small>@enderror
                        @if ($mode === 'register')
                            <div class="auth-strength" aria-live="polite">
                                <div class="auth-strength-bars"><i></i><i></i><i></i><i></i></div>
                                <span id="password-strength-text">Use at least 8 characters with a mix of letters and numbers.</span>
                            </div>
                        @endif
                    </div>

                    @if ($mode === 'register')
                        <div class="auth-field">
                            <label for="password_confirmation">Confirm password</label>
                            <div class="auth-input-wrap @error('password_confirmation') has-error @enderror">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="10" width="15" height="10" rx="2.2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Re-enter your password" autocomplete="new-password" minlength="8" required aria-describedby="password-confirmation-error">
                                <button class="auth-password-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Show confirm password" aria-pressed="false">Show</button>
                            </div>
                            @error('password_confirmation')<small class="auth-field-error" id="password-confirmation-error">{{ $message }}</small>@enderror
                            <small class="auth-field-error auth-match-message" id="password-match-message" aria-live="polite"></small>
                        </div>
                    @endif

                    @if ($mode === 'login')
                        <div class="auth-options">
                            <label class="auth-check"><input type="checkbox" name="remember" value="1"><span class="auth-check-box"></span><span>Remember me</span></label>
                            <span class="auth-secure-note"><span aria-hidden="true">●</span> Protected sign in</span>
                        </div>
                    @endif

                    <button class="auth-submit" type="submit" data-submit-button>
                        <span class="auth-submit-label">{{ $mode === 'register' ? 'Create account' : 'Sign in' }}</span>
                        <span class="auth-submit-loader" aria-hidden="true"></span>
                        <svg class="auth-submit-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </button>
                </form>

                <p class="auth-switch-copy">{{ $mode === 'register' ? 'Already have an account?' : "Don't have an account yet?" }}
                    <a href="{{ $mode === 'register' ? route('login') : route('register') }}">{{ $mode === 'register' ? 'Sign in' : 'Create one' }}</a>
                </p>

                <footer class="auth-footer">
                    <span>© {{ date('Y') }}</span>
                    <span>THE FISHER VALLEY COLLEGE, INC.</span>
                </footer>
            </div>
        </section>
    </main>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
