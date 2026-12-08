<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>try{var t=localStorage.getItem('th')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<title>@yield('title') · GradeHub</title>
</head>
<body>
<div class="app">
    @include('partials.sidebar')
    <div class="col">
        @include('partials.topbar')
        <main id="main" class="pg">
            <div class="head"><div>
                <small class="crumb">@yield('group')</small>
                <h1>@yield('title')</h1>
                <p class="sub">@yield('desc')</p>
            </div></div>
            @if (session('status'))<div class="alert">{{ session('status') }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
