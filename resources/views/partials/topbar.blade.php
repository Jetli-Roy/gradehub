@php
    $user = auth()->user();
    $name = $user->name ?? 'Ana Reyes';
    $initials = collect(explode(' ', $name))->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
@endphp
<header>
    <button type="button" class="ib mb" id="mb">@include('partials.icon', ['n' => 'menu'])</button>
    <div class="uni"><div class="lg">@include('partials.icon', ['n' => 'cap'])</div><div><b>{{ config('gradehub.university') }}</b><small>Excellence in Education</small></div></div>
    <div class="sp"></div>
    <div class="clk"><b id="tm"></b><small id="dt"></small></div>
    <button type="button" class="ib" id="th" title="Switch light/dark mode"></button>
    <button type="button" class="ib" title="Notifications">@include('partials.icon', ['n' => 'bell'])<span class="dot"></span></button>
    <div class="um">
        <button type="button" class="av" id="av" title="Account">{{ $initials }}</button>
        <div class="menu" id="um">
            <div class="mh"><b>{{ $name }}</b><small>{{ $user->email ?? 'ana.reyes@fvc.edu' }}</small></div>
            <a href="{{ route('accounts.index') }}">@include('partials.icon', ['n' => 'user'])Edit Account</a>
            <a href="{{ route('accounts.index') }}">@include('partials.icon', ['n' => 'lock'])Change Password</a>
            <a href="{{ route('chat.index') }}">@include('partials.icon', ['n' => 'bell'])My Messages</a>
            <hr>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">@include('partials.icon', ['n' => 'logout'])Log Out</button></form>
        </div>
    </div>
</header>
