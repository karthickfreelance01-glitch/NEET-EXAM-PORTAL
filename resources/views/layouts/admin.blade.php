{{-- Admin dashboard layout: sidebar + topbar + page content --}}
@extends('layouts.app')

@section('body_class', 'app')
@section('panel', 'admin')

@section('body')
@include('partials.sidebar', ['panel' => 'admin'])
<div class="main">
    @include('partials.topbar', ['panel' => 'admin'])
    <main id="page" class="content">
        @yield('content')
    </main>
    @include('partials.app-footer')
</div>
@endsection
