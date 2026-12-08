<nav id="nav">
    <div class="brand"><div class="lg">@include('partials.icon', ['n' => 'cap'])</div><div><b>GradeHub</b><small>Grading System</small></div></div>
    <div class="term"><small>Current term</small><b>1st Sem 2026–27</b></div>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">@include('partials.icon', ['n' => 'home'])Dashboard</a>
    @foreach (config('gradehub.menu') as $group)
        @php $open = collect($group['items'])->contains(fn ($i) => request()->routeIs($i['active'])); @endphp
        <button type="button" class="gh {{ $open ? 'open' : '' }}">@include('partials.icon', ['n' => $group['icon']])<span>{{ $group['title'] }}</span>@include('partials.icon', ['n' => 'chev', 'c' => 'ic ch'])</button>
        <div class="gb {{ $open ? 'open' : '' }}">
            @foreach ($group['items'] as $item)
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['active']) ? 'on' : '' }}"><i class="bu"></i>{{ $item['title'] }}@if (!empty($item['new']))<span class="tag">new</span>@endif @if (!empty($item['badge']))<em>{{ $item['badge'] }}</em>@endif</a>
            @endforeach
        </div>
    @endforeach
    <div class="help">@include('partials.icon', ['n' => 'help'])<b>Need help?</b><small>Read the user guide or contact the registrar’s office.</small><button type="button" class="g">Open guide</button></div>
</nav>
