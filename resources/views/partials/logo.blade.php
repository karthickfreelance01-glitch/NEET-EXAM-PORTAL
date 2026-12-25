{{-- TESTIFY logo. The artwork has navy letters, so it always sits on a white or light background. --}}
<a href="{{ $href ?? route('home') }}" class="logo {{ $class ?? '' }}"><img src="{{ asset('assets/img/testify-logo.png') }}" alt="{{ config('neet.org.name') }}" width="520" height="373"></a>
