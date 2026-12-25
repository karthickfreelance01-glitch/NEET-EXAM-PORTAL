@php($org = config('neet.org'))
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="logo-plate d-inline-block">@include('partials.logo')</div>
        <p class="mt-3 mb-1 text-white fw-600">{{ $org['tagline'] }}</p>
        <p class="mb-0">{{ $org['platform'] }}</p>
      </div>
      <div class="col-6 col-lg-2"><h6>Explore</h6><ul><li><a href="{{ route('home') }}#about">About us</a></li><li><a href="{{ route('home') }}#exams">Examinations</a></li><li><a href="{{ route('home') }}#features">Features</a></li><li><a href="{{ route('home') }}#fees">Fees</a></li></ul></div>
      <div class="col-6 col-lg-2"><h6>Students</h6><ul><li><a href="{{ route('register') }}">Register now</a></li><li><a href="{{ route('login') }}">Student login</a></li><li><a href="{{ route('password.request') }}">Forgot password</a></li><li><a href="{{ route('scorecard.verify') }}">Verify a scorecard</a></li></ul></div>
      <div class="col-6 col-lg-2"><h6>Policies</h6><ul><li><a href="{{ route('policies') }}#terms">Terms</a></li><li><a href="{{ route('policies') }}#privacy">Privacy</a></li><li><a href="{{ route('policies') }}#refund">Refunds</a></li><li><a href="{{ route('login') }}#admin">Admin login</a></li></ul></div>
      <div class="col-6 col-lg-2"><h6>Contact</h6><ul><li><a href="tel:{{ str_replace(' ', '', $org['phone']) }}">{{ $org['phone'] }}</a></li><li><a href="mailto:{{ $org['email'] }}" class="text-break">{{ $org['email'] }}</a></li></ul></div>
    </div>
    <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
      <span>© {{ date('Y') }} {{ $org['name'] }}. All rights reserved.</span>
      <span>Independent model test series. Not affiliated with the National Testing Agency (NTA).</span>
    </div>
  </div>
</footer>
