@php($v = '?v='.config('neet.version'))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', config('neet.org.name'))</title>
@hasSection('description')
<meta name="description" content="@yield('description')">
@endif
<link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
<meta name="theme-color" content="#071D3B">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/lucide-static@0.544.0/font/lucide.css" rel="stylesheet">
<link href="{{ asset('assets/css/app.css') }}{{ $v }}" rel="stylesheet">
@stack('styles')
</head>
<body class="@yield('body_class')" data-panel="@yield('panel')" data-images="{{ asset('assets/question-images') }}"@hasSection('body_style') style="@yield('body_style')"@endif>
@yield('body')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/data.js') }}{{ $v }}"></script>
<script src="{{ asset('assets/js/app.js') }}{{ $v }}"></script>
@stack('scripts')
</body>
</html>
