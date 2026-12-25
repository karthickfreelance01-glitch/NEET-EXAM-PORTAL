@php
    $nav  = config("neet.nav.$panel");
    $user = config("neet.users.$panel");
    $home = $panel === 'admin' ? route('admin.dashboard') : route('student.dashboard');
@endphp
<aside class="sidebar" id="sidebar">
    <div class="sb-brand">
        @include('partials.logo', ['href' => $home])
        <div class="tag">{{ config('neet.org.tagline') }}</div>
    </div>
    <nav class="sb-nav">
        @foreach ($nav as $item)
            @if (isset($item['heading']))
                <div class="sb-label">{{ $item['heading'] }}</div>
            @else
                <a class="sb-link {{ request()->routeIs($item['route'], ...($item['also'] ?? [])) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                    <i class="{{ $item['icon'] }}"></i><span>{{ $item['label'] }}</span>
                    @if (($item['badge'] ?? null) === 'LIVE')
                        <span class="badge-live">LIVE</span>
                    @elseif (($item['badge'] ?? null) === 'UNREAD')
                        <span class="badge-mini" data-unread hidden></span>
                    @elseif (!empty($item['badge']))
                        <span class="badge-mini">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endif
        @endforeach
    </nav>
    <div class="sb-foot">
        <div class="sb-user">
            <span class="avatar" style="background:{{ $user['color'] }}">{{ $user['initials'] }}</span>
            <div class="flex-grow-1"><div class="n">{{ $user['name'] }}</div><div class="r">{{ $user['role'] }}</div></div>
            <a href="{{ route('login') }}" class="text-white-50" title="Logout"><i class="icon-log-out"></i></a>
        </div>
    </div>
</aside>
<div class="sb-backdrop" id="sbBackdrop"></div>
