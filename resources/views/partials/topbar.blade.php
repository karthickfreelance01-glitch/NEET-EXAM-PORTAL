@php
    $user   = config("neet.users.$panel");
    $notifs = config("neet.notifications.$panel");
    $notifsUrl = $panel === 'admin' ? route('admin.notifications') : route('student.notifications');
@endphp
<header class="topbar">
    <button class="tb-btn d-lg-none" id="sbToggle" aria-label="Menu"><i class="icon-menu fs-5"></i></button>
    <div class="me-auto">
        <div class="crumb">@yield('crumb') <i class="icon-chevron-right small-xs"></i> @yield('page_title')</div>
        <h1 class="page-title">@yield('page_title')</h1>
    </div>
    @if ($panel === 'admin')
        <div class="search-box tb-search d-none d-md-block"><i class="icon-search"></i><input class="form-control form-control-sm" id="find" autocomplete="off" placeholder="Search pages, students, payments" aria-label="Search" data-students="{{ route('admin.students') }}" data-payments="{{ route('admin.payments') }}" data-exams="{{ route('admin.exams') }}" data-questions="{{ route('admin.questions') }}"><div class="find-dd" id="findDd" hidden></div></div>
    @endif
    <span class="pill pill-green d-none d-xl-inline-flex"><i class="icon-clock"></i><span id="serverClock">Server time</span></span>
    <div class="dropdown">
        <button class="tb-btn" data-bs-toggle="dropdown" aria-label="Notifications"><i class="icon-bell"></i><span class="dot"></span></button>
        <div class="dropdown-menu dropdown-menu-end notif-dd">
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom"><b class="font-head">Notifications</b><button type="button" class="btn btn-link btn-sm p-0" data-mark-read>Mark all read</button></div>
            <div id="ddNotes" data-url="{{ $notifsUrl }}">
            @foreach ($notifs as $n)
                <a href="{{ $notifsUrl }}" class="notif-item text-decoration-none {{ $n['unread'] ? 'unread' : '' }}">
                    <span class="ni {{ $n['tone'] }}"><i class="{{ $n['icon'] }}"></i></span>
                    <div><div class="fw-600 text-dark">{{ $n['title'] }}</div><div class="text-ink-3">{{ $n['text'] }}</div><small class="text-ink-3">{{ $n['time'] }}</small></div>
                </a>
            @endforeach
            </div>
            <a href="{{ $notifsUrl }}" class="d-block text-center py-2 small fw-600">View all notifications</a>
        </div>
    </div>
    <div class="dropdown">
        <button class="btn p-0 border-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown">
            <span class="avatar" style="background:{{ $user['color'] }}">{{ $user['initials'] }}</span><i class="icon-chevron-down small-xs text-ink-3 d-none d-sm-inline"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li class="px-3 py-2"><div class="fw-700">{{ $user['name'] }}</div><small class="text-ink-3">{{ $user['role'] }}</small></li>
            <li><hr class="dropdown-divider"></li>
            @if ($panel === 'admin')
                <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="icon-user"></i> Account settings</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="icon-shield-check"></i> Change password</a></li>
            @else
                <li><a class="dropdown-item" href="{{ route('student.profile') }}"><i class="icon-user"></i> My profile</a></li>
                <li><a class="dropdown-item" href="{{ route('student.profile') }}#security"><i class="icon-shield-check"></i> Change password</a></li>
            @endif
            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="icon-globe"></i> Visit website</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="{{ route('login') }}"><i class="icon-log-out text-danger"></i> Logout</a></li>
        </ul>
    </div>
</header>
