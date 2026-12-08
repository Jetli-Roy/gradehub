<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>try{var t=localStorage.getItem('th')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<title>{{ $mode === 'register' ? 'Register' : 'Login' }} · GradeHub</title>
</head>
<body>
<div class="card auth" style="margin-top:8vh">
    <div class="brand"><div class="lg">@include('partials.icon', ['n' => 'cap'])</div><div><b>{{ config('gradehub.university') }}</b><small>GradeHub Grading System</small></div></div>
    <div class="bar" style="margin-top:12px">
        <a class="btn {{ $mode === 'login' ? '' : 'g' }}" href="{{ route('login') }}" style="flex:1;text-align:center;text-decoration:none">Login</a>
        <a class="btn {{ $mode === 'register' ? '' : 'g' }}" href="{{ route('register') }}" style="flex:1;text-align:center;text-decoration:none">Register</a>
    </div>
    @if ($errors->any())<div class="alert bad">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ $mode === 'register' ? route('register') : route('login') }}">
        @csrf
        @if ($mode === 'register')<input name="name" placeholder="Full name" value="{{ old('name') }}" required>@endif
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>
        @if ($mode === 'register')<input type="password" name="password_confirmation" placeholder="Confirm password" required>@endif
        <button type="submit" style="width:100%">{{ $mode === 'register' ? 'Create account' : 'Sign in' }}</button>
    </form>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
