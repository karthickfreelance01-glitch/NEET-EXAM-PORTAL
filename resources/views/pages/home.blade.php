@extends('layouts.app')

@section('title', 'Macnus NEET Model Examination 2026 — Online Mock Tests')
@section('description', 'Take full-length NEET model examinations online with live admin-controlled sessions, instant evaluation and NEET-style scorecards.')

@section('body')
<!-- Top strip -->
<div class="topstrip d-none d-md-block">
  <div class="container d-flex justify-content-between">
    <div class="d-flex gap-4"><span><i class="bi bi-telephone me-1"></i> +91 98765 43210</span><span><i class="bi bi-envelope me-1"></i> exams@macnusneet.in</span></div>
    <div class="d-flex gap-3"><span><i class="bi bi-megaphone me-1"></i> Registrations open for Model Exam 01 — closes 12 Dec</span></div>
  </div>
</div>

<!-- Header -->
<nav class="navbar navbar-expand-lg site-nav py-2">
  <div class="container">
    <a href="{{ route('home') }}" class="brand"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET<small>Model Examination</small></span></a>
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#mainNav"><i class="bi bi-list fs-2"></i></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-lg-1">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#exams">Examinations</a></li>
        <li class="nav-item"><a class="nav-link" href="#rules">Instructions</a></li>
        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="#pricing">Fees</a></li>
        <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
      <div class="d-flex gap-2 mt-3 mt-lg-0">
        <a href="{{ route('login') }}" class="btn btn-ghost"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
        <a href="{{ route('register') }}" class="btn btn-navy">Register Now <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero" id="home">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-badge mb-4 fade-up"><span>2026–27</span> NEET (UG) Model Examination Series</div>
        <h1 class="mb-4 fade-up">Practice like the <span class="hl">real NEET</span>, on a live exam platform.</h1>
        <p class="lead mb-4 fade-up">Full-length 720-mark model examinations conducted live, with server-controlled timing, instant automatic evaluation, all-India-style ranks and a downloadable NEET-style scorecard.</p>
        <div class="d-flex flex-wrap gap-3 mb-5 fade-up">
          <a href="{{ route('register') }}" class="btn btn-navy btn-lg">Register for Model Exam <i class="bi bi-arrow-right ms-1"></i></a>
          <a href="#exams" class="btn btn-ghost btn-lg"><i class="bi bi-calendar3 me-1"></i> View Schedule</a>
        </div>
        <div class="trust-row fade-up">
          <div><div class="n">12,400+</div><div class="t">Students registered</div></div>
          <div><div class="n">180</div><div class="t">Questions per test</div></div>
          <div><div class="n">98.6%</div><div class="t">Student satisfaction</div></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="position-relative px-lg-4">
          <div class="hero-card">
            <div class="hero-card-top">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="ls-up" style="color:#9fb4dc">Next live examination</span>
                <span class="pill pill-live">LIVE SOON</span>
              </div>
              <h4 class="text-white mb-1">NEET Model Examination 01</h4>
              <div style="color:#c7d4ee" class="small">Batch 01 · Saturday, 14 December 2026 · 2:00 PM IST</div>
            </div>
            <div class="p-4">
              <div class="countdown mb-4 justify-content-center" id="heroCountdown">
                <div><b id="cdD">03</b><small>Days</small></div><div><b id="cdH">16</b><small>Hours</small></div><div><b id="cdM">00</b><small>Mins</small></div><div><b id="cdS">00</b><small>Secs</small></div>
              </div>
              <div class="row g-2 text-center mb-4">
                <div class="col-3"><div class="bg-soft rounded-3 py-2"><div class="fw-800 text-navy">45</div><small class="text-ink-3 small-xs">Physics</small></div></div>
                <div class="col-3"><div class="bg-soft rounded-3 py-2"><div class="fw-800 text-navy">45</div><small class="text-ink-3 small-xs">Chemistry</small></div></div>
                <div class="col-3"><div class="bg-soft rounded-3 py-2"><div class="fw-800 text-navy">45</div><small class="text-ink-3 small-xs">Botany</small></div></div>
                <div class="col-3"><div class="bg-soft rounded-3 py-2"><div class="fw-800 text-navy">45</div><small class="text-ink-3 small-xs">Zoology</small></div></div>
              </div>
              <ul class="meta-list mb-4">
                <li><i class="bi bi-clock"></i> Duration: 3 hours 20 minutes</li>
                <li><i class="bi bi-award"></i> Maximum marks: 720 (+4 / −1)</li>
                <li><i class="bi bi-shield-check"></i> Server-controlled timer & auto-save</li>
              </ul>
              <a href="{{ route('register') }}" class="btn btn-teal w-100">Reserve your seat — ₹1,499</a>
            </div>
          </div>
          <div class="hero-float d-none d-md-flex" style="left:-28px;bottom:-26px"><span class="stat p-0"><span class="ico ico-green" style="width:38px;height:38px;font-size:1rem"><i class="bi bi-check2-circle"></i></span></span><div><b>Result published</b><div class="text-ink-3 small-xs">Model Exam 03 · 121 students</div></div></div>
          <div class="hero-float d-none d-md-flex" style="right:-10px;top:110px;animation-delay:1.5s"><span class="stat p-0"><span class="ico ico-violet" style="width:38px;height:38px;font-size:1rem"><i class="bi bi-trophy"></i></span></span><div><b>Rank #1 · 634/720</b><div class="text-ink-3 small-xs">Top score this series</div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Upcoming Examinations -->
<section class="section bg-soft" id="exams">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Examination Calendar</span>
      <h2>Upcoming model examinations</h2>
      <p>Each examination is conducted live for its assigned batch. Register early. Seats per batch are limited.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="exam-card card-hover">
          <div class="d-flex gap-3 align-items-start mb-3">
            <div class="date-chip"><div class="d">14</div><div class="m">Dec</div></div>
            <div><span class="pill pill-teal pill-dot mb-2">Registrations open</span><h5 class="mb-0">NEET Model Examination 01</h5><small class="text-ink-3">Batch 01 · Full syllabus (Class XI)</small></div>
          </div>
          <ul class="meta-list mb-4"><li><i class="bi bi-clock"></i> 2:00 PM – 5:20 PM IST</li><li><i class="bi bi-list-ol"></i> 180 questions · 720 marks</li><li><i class="bi bi-people"></i> 186 / 250 seats filled</li></ul>
          <div class="progress mb-4" style="height:6px"><div class="progress-bar bg-navy-grad" style="width:74%"></div></div>
          <a href="{{ route('register') }}" class="btn btn-outline-navy w-100">Register for this exam</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="exam-card card-hover">
          <div class="d-flex gap-3 align-items-start mb-3">
            <div class="date-chip"><div class="d">21</div><div class="m">Dec</div></div>
            <div><span class="pill pill-teal pill-dot mb-2">Registrations open</span><h5 class="mb-0">NEET Model Examination 04</h5><small class="text-ink-3">Batch 05 · Full syllabus (Class XII)</small></div>
          </div>
          <ul class="meta-list mb-4"><li><i class="bi bi-clock"></i> 2:00 PM – 5:20 PM IST</li><li><i class="bi bi-list-ol"></i> 180 questions · 720 marks</li><li><i class="bi bi-people"></i> 92 / 250 seats filled</li></ul>
          <div class="progress mb-4" style="height:6px"><div class="progress-bar bg-navy-grad" style="width:37%"></div></div>
          <a href="{{ route('register') }}" class="btn btn-outline-navy w-100">Register for this exam</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="exam-card card-hover">
          <div class="d-flex gap-3 align-items-start mb-3">
            <div class="date-chip"><div class="d">04</div><div class="m">Jan</div></div>
            <div><span class="pill pill-gold pill-dot mb-2">Opening soon</span><h5 class="mb-0">NEET Grand Test — Full Syllabus</h5><small class="text-ink-3">Batch 04 · Class XI + XII</small></div>
          </div>
          <ul class="meta-list mb-4"><li><i class="bi bi-clock"></i> 10:00 AM – 1:20 PM IST</li><li><i class="bi bi-list-ol"></i> 180 questions · 720 marks</li><li><i class="bi bi-people"></i> Registration opens 15 Dec</li></ul>
          <div class="progress mb-4" style="height:6px"><div class="progress-bar bg-navy-grad" style="width:0%"></div></div>
          <a href="#contact" class="btn btn-light-navy w-100"><i class="bi bi-bell me-1"></i> Notify me</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How it works -->
<section class="section">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">How it works</span><h2>From registration to scorecard in 5 steps</h2></div>
    <div class="steps reveal">
      <div class="step"><div class="num">01</div><h6>Register</h6><p class="text-ink-2 small mb-0">Fill in your details and upload a photograph.</p></div>
      <div class="step"><div class="num">02</div><h6>Pay securely</h6><p class="text-ink-2 small mb-0">Pay the fee online by UPI, card or net banking.</p></div>
      <div class="step"><div class="num">03</div><h6>Get your batch</h6><p class="text-ink-2 small mb-0">Your batch and exam timing appear on your dashboard.</p></div>
      <div class="step"><div class="num">04</div><h6>Take the live exam</h6><p class="text-ink-2 small mb-0">Start once the exam goes live. Answers save automatically.</p></div>
      <div class="step"><div class="num">05</div><h6>Download scorecard</h6><p class="text-ink-2 small mb-0">See your rank and download a scorecard with a QR code.</p></div>
    </div>
  </div>
</section>

<!-- Instructions & Pattern -->
<section class="section bg-soft" id="rules">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-6 reveal">
        <span class="eyebrow text-teal ls-up d-block mb-2">Examination Rules</span>
        <h2 class="fw-800 mb-3">Instructions for candidates</h2>
        <p class="text-ink-2 mb-4">Read these instructions carefully before the examination. Each rule applies to every model examination in the series.</p>
        <ol class="rules">
          <li>The examination becomes available only when the administrator starts it for your batch.</li>
          <li>The timer runs on the server. Refreshing the page or closing the browser does not stop or reset it.</li>
          <li>Every correct answer earns +4 marks, every incorrect answer −1 mark. Unanswered questions score 0.</li>
          <li>Answers are saved automatically. You can move between questions and mark them for review.</li>
          <li>If your connection drops, log in again and continue. Your saved answers are kept.</li>
          <li>When the administrator stops or ends the exam, answering is locked. Your dashboard stays available.</li>
          <li>You can submit only once. Submitted answers cannot be changed.</li>
        </ol>
      </div>
      <div class="col-lg-6 reveal">
        <div class="card-x">
          <div class="card-x-head"><h5><i class="bi bi-table me-2 text-navy"></i>Examination pattern</h5><span class="pill pill-navy">NEET (UG) format</span></div>
          <div class="table-responsive">
            <table class="table table-x pattern-table">
              <thead><tr><th>Subject</th><th class="text-center">Questions</th><th class="text-center">Marks</th></tr></thead>
              <tbody>
                <tr><td class="t-strong"><i class="bi bi-lightning-charge text-navy me-2"></i>Physics</td><td class="text-center">45</td><td class="text-center">180</td></tr>
                <tr><td class="t-strong"><i class="bi bi-droplet-half text-teal me-2"></i>Chemistry</td><td class="text-center">45</td><td class="text-center">180</td></tr>
                <tr><td class="t-strong"><i class="bi bi-flower1 text-success me-2"></i>Biology (Botany)</td><td class="text-center">45</td><td class="text-center">180</td></tr>
                <tr><td class="t-strong"><i class="bi bi-bug text-danger me-2"></i>Biology (Zoology)</td><td class="text-center">45</td><td class="text-center">180</td></tr>
                <tr class="fw-700"><td class="t-strong">Total</td><td class="text-center t-strong">180</td><td class="text-center t-strong">720</td></tr>
              </tbody>
            </table>
          </div>
          <div class="card-x-body border-top d-flex flex-wrap gap-4 small">
            <span><i class="bi bi-clock text-navy me-1"></i> <b>200 minutes</b></span>
            <span><i class="bi bi-plus-circle text-success me-1"></i> <b>+4</b> correct</span>
            <span><i class="bi bi-dash-circle text-danger me-1"></i> <b>−1</b> incorrect</span>
            <span><i class="bi bi-translate text-navy me-1"></i> English</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features -->
<section class="section" id="features">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Why students choose us</span><h2>Built like the real examination</h2><p>The exam engine controls access, timing and evaluation on the server.</p></div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-navy"><i class="bi bi-broadcast-pin"></i></div><h5>Live, admin-controlled exams</h5><p>The administrator starts, stops and ends each batch in real time, so every student begins together.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-teal"><i class="bi bi-hdd-network"></i></div><h5>Server-side timing</h5><p>The server keeps the official time. A browser refresh or a slow device does not change it.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-green"><i class="bi bi-cloud-check"></i></div><h5>Auto-save & reconnect</h5><p>Each answer saves as soon as you choose it. After a dropped connection you continue where you stopped.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-violet"><i class="bi bi-cpu"></i></div><h5>Instant evaluation</h5><p>Results include subject-wise marks, negative marking, batch rank and overall rank.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-gold"><i class="bi bi-qr-code"></i></div><h5>Verifiable scorecard</h5><p>The A4 scorecard carries your photograph, a unique number and a QR code anyone can verify.</p></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="feature card-hover"><div class="fi ico-rose"><i class="bi bi-shield-lock"></i></div><h5>Secure payments</h5><p>Fees are paid through Razorpay and verified on the server. A GST invoice is emailed to you.</p></div></div>
    </div>
  </div>
</section>

<!-- Pricing -->
<section class="section bg-soft" id="pricing">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Examination Fees</span><h2>Simple, transparent pricing</h2><p>All fees include GST. You pay once per registration.</p></div>
    <div class="row g-4 align-items-stretch justify-content-center">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="price-card">
          <h4>Single Model Exam</h4><p class="text-ink-3 small">One full-length model examination</p>
          <div class="price">₹999 <small>/ exam</small></div>
          <ul class="price-feats"><li><i class="bi bi-check-circle-fill"></i>1 live model examination</li><li><i class="bi bi-check-circle-fill"></i>Subject-wise analysis</li><li><i class="bi bi-check-circle-fill"></i>Batch rank & scorecard PDF</li><li><i class="bi bi-check-circle-fill"></i>Email & dashboard alerts</li></ul>
          <a href="{{ route('register') }}?plan=single" class="btn btn-outline-navy w-100">Choose plan</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="price-card featured">
          <span class="ribbon">MOST POPULAR</span>
          <h4>Model Exam Series</h4><p class="small" style="color:#c3d0ea">3 model examinations</p>
          <div class="price">₹1,499 <small>/ series</small></div>
          <ul class="price-feats"><li><i class="bi bi-check-circle-fill"></i>3 live model examinations</li><li><i class="bi bi-check-circle-fill"></i>Detailed answer explanations</li><li><i class="bi bi-check-circle-fill"></i>Overall & category rank</li><li><i class="bi bi-check-circle-fill"></i>Performance trend report</li></ul>
          <a href="{{ route('register') }}?plan=series" class="btn btn-gold w-100">Choose plan</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="price-card">
          <h4>Complete + Grand Test</h4><p class="text-ink-3 small">Series plus a full-syllabus grand test</p>
          <div class="price">₹2,499 <small>/ series</small></div>
          <ul class="price-feats"><li><i class="bi bi-check-circle-fill"></i>3 model exams + 1 grand test</li><li><i class="bi bi-check-circle-fill"></i>All series benefits</li><li><i class="bi bi-check-circle-fill"></i>Priority result support</li><li><i class="bi bi-check-circle-fill"></i>Printed scorecard on request</li></ul>
          <a href="{{ route('register') }}?plan=complete" class="btn btn-outline-navy w-100">Choose plan</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section" id="faq">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4 reveal">
        <span class="eyebrow text-teal ls-up d-block mb-2">FAQ</span>
        <h2 class="fw-800">Frequently asked questions</h2>
        <p class="text-ink-2">Have another question? Our examination cell answers between 9 AM and 7 PM, Monday to Saturday.</p>
        <a href="#contact" class="btn btn-light-navy"><i class="bi bi-headset me-1"></i> Contact support</a>
      </div>
      <div class="col-lg-8 reveal">
        <div class="accordion accordion-x" id="faqAcc">
          <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#f1">Is this the official NEET (UG) examination?</button></h2><div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc"><div class="accordion-body">No. This is an independent model examination series by Macnus NEET Academy. It follows the NEET (UG) pattern for practice and is not connected with the National Testing Agency.</div></div></div>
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

<!-- CTA + Contact -->
<section class="section pt-0" id="contact">
  <div class="container">
    <div class="cta-band mb-5 reveal">
      <div class="row align-items-center g-4 position-relative" style="z-index:1">
        <div class="col-lg-8"><h2 class="fw-800 mb-2">Ready to test yourself on the real pattern?</h2><p class="mb-0" style="color:#c3d0ea">Register today and get your batch and exam timing on your dashboard right away.</p></div>
        <div class="col-lg-4 text-lg-end"><a href="{{ route('register') }}" class="btn btn-gold btn-lg">Start Registration <i class="bi bi-arrow-right ms-1"></i></a></div>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-lg-5 reveal">
        <h3 class="fw-800 mb-3">Contact the examination cell</h3>
        <div class="d-grid gap-3">
          <div class="d-flex gap-3"><span class="stat p-0"><span class="ico ico-navy"><i class="bi bi-geo-alt"></i></span></span><div><b>Address</b><div class="text-ink-2 small">2nd Floor, Gandhi Road, Erode, Tamil Nadu 638001</div></div></div>
          <div class="d-flex gap-3"><span class="stat p-0"><span class="ico ico-teal"><i class="bi bi-telephone"></i></span></span><div><b>Phone</b><div class="text-ink-2 small">+91 98765 43210 · Mon–Sat, 9 AM – 7 PM</div></div></div>
          <div class="d-flex gap-3"><span class="stat p-0"><span class="ico ico-gold"><i class="bi bi-envelope"></i></span></span><div><b>Email</b><div class="text-ink-2 small">exams@macnusneet.in</div></div></div>
        </div>
      </div>
      <div class="col-lg-7 reveal">
        <form class="card-x card-x-body" data-demo="Thank you! Our team will contact you shortly." novalidate>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Full name <span class="req">*</span></label><input class="form-control" required placeholder="Your name"></div>
            <div class="col-md-6"><label class="form-label">Mobile number <span class="req">*</span></label><input class="form-control" required placeholder="10-digit mobile"></div>
            <div class="col-12"><label class="form-label">Email</label><input type="email" class="form-control" placeholder="you@example.com"></div>
            <div class="col-12"><label class="form-label">Message <span class="req">*</span></label><textarea class="form-control" rows="4" required placeholder="How can we help?"></textarea></div>
            <div class="col-12"><button class="btn btn-navy">Send message <i class="bi bi-send ms-1"></i></button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a href="{{ route('home') }}" class="brand mb-3"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET<small>Model Examination</small></span></a>
        <p class="mt-3">Full-length NEET (UG) model examinations, run live with server-controlled timing and automatic evaluation.</p>
        <div class="social mt-3"><a href="#"><i class="bi bi-youtube"></i></a><a href="#"><i class="bi bi-instagram"></i></a><a href="#"><i class="bi bi-telegram"></i></a><a href="#"><i class="bi bi-whatsapp"></i></a></div>
      </div>
      <div class="col-6 col-lg-2"><h6>Examination</h6><ul><li><a href="#exams">Schedule</a></li><li><a href="#rules">Instructions</a></li><li><a href="#pricing">Fees</a></li><li><a href="{{ route('scorecard.verify') }}">Verify scorecard</a></li></ul></div>
      <div class="col-6 col-lg-2"><h6>Students</h6><ul><li><a href="{{ route('register') }}">Register</a></li><li><a href="{{ route('login') }}">Student login</a></li><li><a href="{{ route('password.request') }}">Forgot password</a></li><li><a href="#faq">FAQ</a></li></ul></div>
      <div class="col-6 col-lg-2"><h6>Policies</h6><ul><li><a href="#">Terms & conditions</a></li><li><a href="#">Privacy policy</a></li><li><a href="#">Refund policy</a></li></ul></div>
      <div class="col-6 col-lg-2"><h6>Admin</h6><ul><li><a href="{{ route('login') }}#admin">Admin login</a></li><li><a href="#contact">Support</a></li></ul></div>
    </div>
    <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
      <span>© 2026 Macnus NEET Academy. All rights reserved.</span>
      <span>Independent model test series — not affiliated with the National Testing Agency (NTA).</span>
    </div>
  </div>
</footer>
@endsection

@push('scripts')
<script>
// Countdown to next exam (display only)
(function(){
  const target = new Date('2026-12-14T14:00:00+05:30').getTime();
  const pad = n => String(Math.max(0,n)).padStart(2,'0');
  function t(){ const d = target - Date.now(); const s = Math.floor(d/1000);
    cdD.textContent = pad(Math.floor(s/86400)); cdH.textContent = pad(Math.floor(s%86400/3600));
    cdM.textContent = pad(Math.floor(s%3600/60)); cdS.textContent = pad(s%60); }
  t(); setInterval(t,1000);
})();
</script>
@endpush
