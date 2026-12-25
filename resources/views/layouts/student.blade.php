{{-- Student dashboard layout: sidebar + topbar + page content --}}
@extends('layouts.app')

@section('body_class', 'app')
@section('panel', 'student')

@section('body')
@include('partials.sidebar', ['panel' => 'student'])
<div class="main">
    @include('partials.topbar', ['panel' => 'student'])
    <main id="page" class="content">
        @yield('content')
    </main>
    @include('partials.app-footer')
</div>
@endsection
