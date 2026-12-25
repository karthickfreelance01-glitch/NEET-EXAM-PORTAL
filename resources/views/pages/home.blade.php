@extends('layouts.app')

@section('title', 'TESTIFY — Online NEET Model Examinations')
@section('description', 'Prepare, practice and evaluate your performance with full-length NEET model examinations, live timing, automatic evaluation and scorecards.')

@php($org = config('neet.org'))
@section('body')
<div class="topstrip d-none d-md-block">
  <div class="container d-flex justify-content-between">
    <div class="d-flex gap-4"><a href="tel:{{ str_replace(' ', '', $org['phone']) }}"><i class="icon-phone me-1"></i> {{ $org['phone'] }}</a><a href="mailto:{{ $org['email'] }}"><i class="icon-mail me-1"></i> {{ $org['email'] }}</a></div>
    <span id="stripNote">{{ $org['tagline'] }}</span>
  </div>
</div>

<nav class="navbar navbar-expand-xl site-nav py-2" id="siteNav">
  <div class="container">
    @include('partials.logo')
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu"><i class="icon-menu fs-2"></i></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-xl-1">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="#exams">Examinations</a></li>
        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
      <div class="d-flex gap-2 mt-3 mt-xl-0">
        <a href="{{ route('login') }}" class="btn btn-outline-navy">Student Login</a>
        <a href="{{ route('register') }}" class="btn btn-gold">Register Now</a>
      </div>
    </div>
  </div>
</nav>

<section class="hero" id="home">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h1 class="mb-4 fade-up">Your Journey to <span class="hl">Medical Excellence</span> Starts Here.</h1>
        <p class="lead mb-4 fade-up">Prepare, practice and evaluate your performance with TESTIFY's professional online examination platform.</p>
        <div class="d-flex flex-wrap gap-3 mb-5 fade-up">
          <a href="{{ route('register') }}" class="btn btn-gold btn-lg">Register Now</a>
          <a href="#exams" class="btn btn-outline-navy btn-lg">Explore Examinations</a>
        </div>
        <div class="hero-facts fade-up">
          <div><b>180</b><span>questions</span></div><div><b>720</b><span>marks</span></div><div><b>200</b><span>minutes</span></div><div><b>+4 / −1</b><span>NEET marking</span></div>
        </div>
      </div>
      <div class="col-lg-6"><div class="hero-art">@include('partials.hero-art')</div></div>
    </div>
  </div>
</section>

<section class="section" id="about">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <h2 class="fw-700 mb-3">About TESTIFY</h2>
        <p class="text-ink-2">TESTIFY is an online examination and assessment platform for medical entrance students. You write full-length model examinations on the same pattern as NEET (UG), at a fixed time, with the rest of your batch.</p>
        <p class="text-ink-2 mb-4">After each examination you see your marks in every subject, your rank and the answers you missed, so you know what to study next.</p>
        <a href="#exams" class="btn btn-navy">See upcoming examinations</a>
      </div>
      <div class="col-lg-6 reveal">
        <div class="card-x">
          <div class="card-x-head"><h5>Examination pattern</h5><span class="pill pill-navy">NEET (UG) format</span></div>
          <div class="table-responsive"><table class="table table-x pattern-table">
            <thead><tr><th>Subject</th><th class="text-center">Questions</th><th class="text-center">Marks</th></tr></thead>
            <tbody>
              <tr><td class="t-strong"><i class="icon-zap text-gold me-2"></i>Physics</td><td class="text-center">45</td><td class="text-center">180</td></tr>
              <tr><td class="t-strong"><i class="icon-flask-conical text-gold me-2"></i>Chemistry</td><td class="text-center">45</td><td class="text-center">180</td></tr>
              <tr><td class="t-strong"><i class="icon-leaf text-gold me-2"></i>Biology (Botany)</td><td class="text-center">45</td><td class="text-center">180</td></tr>
              <tr><td class="t-strong"><i class="icon-microscope text-gold me-2"></i>Biology (Zoology)</td><td class="text-center">45</td><td class="text-center">180</td></tr>
              <tr class="fw-700"><td class="t-strong">Total</td><td class="text-center t-strong">180</td><td class="text-center t-strong">720</td></tr>
            </tbody></table></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-soft" id="why">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4 reveal"><h2 class="fw-700">Why Choose TESTIFY?</h2><p class="text-ink-2">Practice helps most when it feels like the real day. These are the things we take care of.</p></div>
      <div class="col-lg-8 reveal">
        <div class="why pt-0 border-0"><span class="fi"><i class="icon-timer"></i></span><div><h5>Everyone starts together</h5><p>The administrator opens the examination for the whole batch, and one server clock runs for all.</p></div></div>
        <div class="why"><span class="fi"><i class="icon-target"></i></span><div><h5>NEET pattern and marking</h5><p>45 questions each in Physics, Chemistry, Botany and Zoology, with +4 and −1 marking.</p></div></div>
        <div class="why"><span class="fi"><i class="icon-clipboard-check"></i></span><div><h5>Checked before it is published</h5><p>Marks are calculated automatically and reviewed by the examination cell before you see them.</p></div></div>
        <div class="why"><span class="fi"><i class="icon-qr-code"></i></span><div><h5>A scorecard anyone can verify</h5><p>Every scorecard has its own number and a QR code that opens the verification page.</p></div></div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="exams">
  <div class="container">
    <div class="section-head reveal"><h2>Upcoming NEET Examinations</h2><p>Each examination is held live for its batch. Register before the date to get your place.</p></div>
    <div class="row g-4" id="examCards"></div>
  </div>
</section>

<section class="section bg-soft" id="features">
  <div class="container">
    <div class="section-head reveal"><h2>Examination Features</h2><p>What you can use before, during and after the examination.</p></div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-navy"><i class="icon-cloud-check"></i></div><h5>Answers save by themselves</h5><p>Each answer is saved when you choose it. If the connection drops, you continue where you stopped.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-gold"><i class="icon-bookmark"></i></div><h5>Mark for review</h5><p>Mark a question, move on, and return to it from the question palette.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-navy"><i class="icon-smartphone"></i></div><h5>Phone, tablet or computer</h5><p>The examination screen fits every size, with large answer buttons.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-gold"><i class="icon-brain"></i></div><h5>Question practice</h5><p>Practice by subject and topic, and read the working after each answer.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-navy"><i class="icon-bell"></i></div><h5>Alerts at the right time</h5><p>You are told when an examination is scheduled, when it starts and when the result is out.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-gold"><i class="icon-shield-check"></i></div><h5>Secure payment</h5><p>Pay by UPI, card or net banking through Razorpay and get a GST invoice by email.</p></div></div>
    </div>
  </div>
</section>

<section class="section" id="how">
  <div class="container">
    <div class="section-head reveal"><h2>How It Works</h2></div>
    <div class="steps reveal">
      <div class="step"><div class="num">1</div><h6>Register</h6><p class="text-ink-2 small mb-0">Fill in your details and add a photograph.</p></div>
      <div class="step"><div class="num">2</div><h6>Pay the fee</h6><p class="text-ink-2 small mb-0">Your login opens as soon as the payment is verified.</p></div>
      <div class="step"><div class="num">3</div><h6>See your schedule</h6><p class="text-ink-2 small mb-0">Your examinations appear on your dashboard.</p></div>
      <div class="step"><div class="num">4</div><h6>Write the exam</h6><p class="text-ink-2 small mb-0">Start when the administrator makes it live.</p></div>
      <div class="step"><div class="num">5</div><h6>Get your scorecard</h6><p class="text-ink-2 small mb-0">View your marks and rank, then download the PDF.</p></div>
    </div>
  </div>
</section>

<section class="section bg-soft" id="fees">
  <div class="container">
    <div class="section-head reveal"><h2>Examination Fees</h2><p>All fees include GST. You pay once per registration.</p></div>
    <div class="row g-4 align-items-stretch justify-content-center">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="price-card">
          <h4>Single Model Exam</h4><p class="text-ink-3 small">One full-length model examination</p>
          <div class="price">₹999 <small>/ exam</small></div>
          <ul class="price-feats"><li><i class="icon-circle-check"></i>1 live model examination</li><li><i class="icon-circle-check"></i>Subject-wise analysis</li><li><i class="icon-circle-check"></i>Batch rank & scorecard PDF</li><li><i class="icon-circle-check"></i>Email & dashboard alerts</li></ul>
          <a href="{{ route('register') }}?plan=single" class="btn btn-outline-navy w-100">Choose plan</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="price-card featured">
          <span class="ribbon">MOST POPULAR</span>
          <h4>Model Exam Series</h4><p class="small" style="color:#C9D5E6">3 model examinations</p>
          <div class="price">₹1,499 <small>/ series</small></div>
          <ul class="price-feats"><li><i class="icon-circle-check"></i>3 live model examinations</li><li><i class="icon-circle-check"></i>Detailed answer explanations</li><li><i class="icon-circle-check"></i>Overall & category rank</li><li><i class="icon-circle-check"></i>Answer review after the result</li></ul>
          <a href="{{ route('register') }}?plan=series" class="btn btn-gold w-100">Choose plan</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="price-card">
          <h4>Complete + Grand Test</h4><p class="text-ink-3 small">Series plus a full-syllabus grand test</p>
          <div class="price">₹2,499 <small>/ series</small></div>
          <ul class="price-feats"><li><i class="icon-circle-check"></i>3 model exams + 1 grand test</li><li><i class="icon-circle-check"></i>All series benefits</li><li><i class="icon-circle-check"></i>Priority result support</li><li><i class="icon-circle-check"></i>Overall rank and scorecard PDF</li></ul>
          <a href="{{ route('register') }}?plan=complete" class="btn btn-outline-navy w-100">Choose plan</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="success">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <h2 class="fw-700 mb-3">Student Success</h2>
        <p class="text-ink-2">Marks improve when you know where you lose them. After every examination, use your report in three steps.</p>
        <ul class="timeline mt-4">
          <li class="t-gold"><b>Find the weak subject</b><div class="text-ink-3">Compare your marks in all four subjects.</div></li>
          <li class="t-gold"><b>Look at the wrong answers</b><div class="text-ink-3">Each wrong answer costs five marks: the four you missed and one more.</div></li>
          <li class="t-gold"><b>Practice that topic</b><div class="text-ink-3">Use Question Practice before the next examination.</div></li>
        </ul>
      </div>
      <div class="col-lg-6 reveal">
        <div class="card-x"><div class="card-x-head"><h5>Student report</h5><span class="pill pill-gray">Sample</span></div><div class="card-x-body">
          <div class="d-flex justify-content-between align-items-end mb-4"><div><div class="font-head fw-700 text-navy" style="font-size:2.6rem;line-height:1">579</div><small class="text-ink-3">out of 720 marks</small></div><div class="text-end"><div class="font-head fw-700 text-navy fs-4">3</div><small class="text-ink-3">batch rank of 121</small></div></div>
          <div class="d-grid gap-3">
            <div><div class="pick-bar"><span>Physics</span><span>121 / 180</span></div><div class="progress" style="height:8px"><div class="progress-bar bg-navy-grad" style="width:67%"></div></div></div>
            <div><div class="pick-bar"><span>Chemistry</span><span>140 / 180</span></div><div class="progress" style="height:8px"><div class="progress-bar bg-navy-grad" style="width:78%"></div></div></div>
            <div><div class="pick-bar"><span>Biology</span><span>318 / 360</span></div><div class="progress" style="height:8px"><div class="progress-bar bg-teal" style="width:88%"></div></div></div>
          </div>
          <div class="bg-soft rounded-3 p-3 mt-4 small text-ink-2">Physics is the subject to work on first: 11 wrong answers.</div>
        </div></div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-soft" id="faq">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4 reveal">
        <h2 class="fw-700">Frequently Asked Questions</h2>
        <p class="text-ink-2">Have another question? Our examination cell answers between 9 AM and 7 PM, Monday to Saturday.</p>
        <a href="#contact" class="btn btn-light-navy"><i class="icon-headphones me-1"></i> Contact support</a>
      </div>
      <div class="col-lg-8 reveal">
        <div class="accordion accordion-x" id="faqAcc">
          <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#f1">Is this the official NEET (UG) examination?</button></h2><div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc"><div class="accordion-body">No. This is an independent model examination series by TESTIFY. It follows the NEET (UG) pattern for practice and is not connected with the National Testing Agency.</div></div></div>
          <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f2">When can I start the examination?</button></h2><div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">The Start button appears on your dashboard once the administrator puts your batch's examination live. You will also get an alert on your dashboard.</div></div></div>
          <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f3">What happens if my internet disconnects?</button></h2><div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Every answer is saved on the server the moment you choose it. Reconnect and log in again to continue. The server timer keeps running, so reconnect as quickly as you can.</div></div></div>
          <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f4">When will results be published?</button></h2><div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Answers are evaluated automatically once the exam ends. The examination cell reviews the results and usually publishes them within 48 hours. You will be told by email and on your dashboard.</div></div></div>
          <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f5">My payment was deducted but shows pending.</button></h2><div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">Payments are confirmed with Razorpay on the server, which usually takes a few minutes. If the status is still pending after 30 minutes, contact support with your transaction ID.</div></div></div>
          <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f6">Can I get a refund?</button></h2><div id="f6" class="accordion-collapse collapse" data-bs-parent="#faqAcc"><div class="accordion-body">You can ask for a refund up to 72 hours before your batch's examination. Approved refunds reach your original payment method within 5–7 working days.</div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="contact">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5 reveal">
        <h2 class="fw-700 mb-3">Contact us</h2>
        <p class="text-ink-2 mb-4">The examination cell answers Monday to Saturday, 9 AM to 7 PM.</p>
        <div class="d-grid gap-3">
          <div class="d-flex gap-3"><span class="stat p-0"><span class="ico ico-navy"><i class="icon-map-pin"></i></span></span><div><b>Address</b><div class="text-ink-2">{{ $org['address'] }}</div></div></div>
          <div class="d-flex gap-3"><span class="stat p-0"><span class="ico ico-gold"><i class="icon-phone"></i></span></span><div><b>Phone</b><div><a href="tel:{{ str_replace(' ', '', $org['phone']) }}">{{ $org['phone'] }}</a></div></div></div>
          <div class="d-flex gap-3"><span class="stat p-0"><span class="ico ico-navy"><i class="icon-mail"></i></span></span><div><b>Email</b><div><a href="mailto:{{ $org['email'] }}">{{ $org['email'] }}</a></div></div></div>
        </div>
      </div>
      <div class="col-lg-7 reveal">
        <form class="card-x card-x-body" id="contactForm" novalidate>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="cN">Full name <span class="req">*</span></label><input class="form-control" id="cN" required autocomplete="name"><div class="invalid-feedback">Enter your name.</div></div>
            <div class="col-md-6"><label class="form-label" for="cM">Mobile number <span class="req">*</span></label><input class="form-control" id="cM" required pattern="[0-9]{10}" maxlength="10" inputmode="numeric" autocomplete="tel-national"><div class="invalid-feedback">Enter a 10-digit number.</div></div>
            <div class="col-12"><label class="form-label" for="cT">Message <span class="req">*</span></label><textarea class="form-control" id="cT" rows="4" required></textarea><div class="invalid-feedback">Enter your message.</div></div>
            <div class="col-12 d-flex align-items-center gap-3 flex-wrap"><button class="btn btn-navy">Send message</button><small class="text-ink-3">Opens your email app with the message ready to send.</small></div>
          </div>
        </form>
      </div>
    </div>
    <div class="cta-band mt-5 reveal"><div class="row align-items-center g-4"><div class="col-lg-8"><h2 class="fw-700 mb-2">Ready for your first model examination?</h2><p class="mb-0" style="color:#C9D5E6">Register, pay the fee and see your schedule on your dashboard.</p></div><div class="col-lg-4 text-lg-end"><a href="{{ route('register') }}" class="btn btn-gold btn-lg">Register Now</a></div></div></div>
  </div>
</section>

@include('partials.site-footer')
@endsection

@push('scripts')
<script>
(function () {
  const list = NEET.exams.filter(e => ['Upcoming', 'Live'].includes(e.status)).sort((a, b) => a.iso.localeCompare(b.iso)).slice(0, 3);
  const full = iso => new Date(iso + 'T00:00').toLocaleDateString('en-IN', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  examCards.innerHTML = list.map(e => { const d = new Date(e.iso + 'T00:00');
    return `<div class="col-md-6 col-lg-4"><div class="exam-card card-hover ${e.status === 'Live' ? 'is-live' : ''}"><div class="d-flex gap-3 align-items-start mb-3"><div class="date-chip"><div class="d">${d.getDate()}</div><div class="m">${d.toLocaleDateString('en-GB', { month: 'short' })}</div></div><div>${NEET.pill(e.status)}<h5 class="mt-2 mb-0">${NEET.esc(e.title)}</h5></div></div>
      <ul class="meta-list mb-4"><li><i class="icon-calendar-days"></i> ${full(e.iso)}</li><li><i class="icon-clock"></i> ${NEET.time12(e.from)} – ${NEET.time12(e.to)}</li><li><i class="icon-list-ordered"></i> 180 questions, ${e.marks} marks</li><li><i class="icon-users"></i> ${e.batches.map(b => (NEET.batches.find(x => x.code === b) || {}).name).filter(Boolean).join(', ') || 'Selected students'}</li></ul>
      ${e.status === 'Live' ? '<a href="{{ route('login') }}" class="btn btn-navy w-100">Log in to write</a>' : '<a href="{{ route('register') }}" class="btn btn-outline-navy w-100">Register for this examination</a>'}</div></div>`; }).join('') || '<div class="col-12 text-center text-ink-3">New examinations will be announced here.</div>';
  const next = list.find(e => e.status === 'Upcoming');
  if (next) stripNote.textContent = `Next examination: ${next.title}, ${next.date}`;
  // highlight the menu item of the section on screen
  const links = [...document.querySelectorAll('#mainNav .nav-link')], spot = () => { let cur = links[0]; links.forEach(l => { const t = document.querySelector(l.getAttribute('href')); if (t && t.getBoundingClientRect().top < 160) cur = l; }); links.forEach(l => l.classList.toggle('active', l === cur)); };
  addEventListener('scroll', spot, { passive: true }); spot();
  links.forEach(l => l.addEventListener('click', () => bootstrap.Collapse.getInstance(mainNav)?.hide()));
  contactForm.addEventListener('submit', e => { e.preventDefault(); contactForm.classList.add('was-validated'); if (!contactForm.checkValidity()) return;
    location.href = 'mailto:{{ $org['email'] }}?subject=' + encodeURIComponent('Message from ' + cN.value) + '&body=' + encodeURIComponent(cT.value + '\n\n' + cN.value + '\n' + cM.value); });
})();
</script>
@endpush
