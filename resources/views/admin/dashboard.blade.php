@extends('layouts.admin')

@section('title', 'Admin Dashboard — TESTIFY')
@section('page_title', 'Dashboard')
@section('crumb', 'Admin')

@section('content')
<div class="page-head">
  <div><h4>Welcome, Dr. Ramya</h4><p>Students, payments and examinations of the NEET model examination series.</p></div>
  <div class="d-flex gap-2 flex-wrap"><a href="{{ route('admin.questions.pdfs') }}" class="btn btn-ghost btn-sm"><i class="icon-file-up me-1"></i> Upload question PDF</a><a href="{{ route('admin.exams.schedule') }}" class="btn btn-gold btn-sm"><i class="icon-plus me-1"></i> New examination</a></div>
</div>

<div id="live"></div>
<div class="row g-3 mb-4" id="stats"></div>

<div class="row g-4 mb-4">
  <div class="col-xl-8"><div class="card-x h-100"><div class="card-x-head"><h5>Registrations and revenue</h5><div class="d-flex gap-3 small"><span><i class="dot-fill text-navy"></i> Registrations</span><span><i class="dot-fill" style="color:#E5A323"></i> Revenue (₹K)</span></div></div><div class="card-x-body"><div style="position:relative;height:330px"><canvas id="c1"></canvas></div></div></div></div>
  <div class="col-xl-4"><div class="card-x h-100"><div class="card-x-head"><h5>Payment status</h5></div><div class="card-x-body"><div style="position:relative;height:210px"><canvas id="c2"></canvas></div>
    <div class="d-grid gap-2 mt-3 small" id="payKey"></div></div></div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-xl-6"><div class="card-x h-100"><div class="card-x-head"><h5>Average marks by subject</h5><small class="text-ink-3">out of 180</small></div><div class="card-x-body"><div style="position:relative;height:270px"><canvas id="c3"></canvas></div></div></div></div>
  <div class="col-xl-6"><div class="card-x h-100"><div class="card-x-head"><h5>Score distribution, Model Examination 01</h5></div><div class="card-x-body"><div style="position:relative;height:270px"><canvas id="c4"></canvas></div></div></div></div>
</div>

<div class="row g-4">
  <div class="col-xl-4 col-md-6"><div class="card-x h-100"><div class="card-x-head"><h5>Recent registrations</h5><a href="{{ route('admin.students') }}" class="small fw-600">View all</a></div><div class="table-responsive"><table class="table table-x"><thead><tr><th>Student</th><th>Payment</th></tr></thead><tbody id="tReg"></tbody></table></div></div></div>
  <div class="col-xl-4 col-md-6"><div class="card-x h-100"><div class="card-x-head"><h5>Recent payments</h5><a href="{{ route('admin.payments') }}" class="small fw-600">View all</a></div><div class="table-responsive"><table class="table table-x"><thead><tr><th>Student</th><th>Amount</th><th>Status</th></tr></thead><tbody id="tPay"></tbody></table></div></div></div>
  <div class="col-xl-4"><div class="card-x h-100"><div class="card-x-head"><h5>Recent activity</h5><a href="{{ route('admin.live-control') }}" class="small fw-600">Exam control</a></div><div class="card-x-body pt-2"><div class="log-feed" id="log" style="max-height:none"></div></div></div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const $ = id => document.getElementById(id), T = NEET.stats();
function draw() {
  const n = (...s) => NEET.exams.filter(e => s.includes(e.status)).length;
  $('live').innerHTML = NEET.exams.filter(e => e.status === 'Live').map(e => { const p = NEET.progress(e); return `<div class="live-banner mb-4"><span class="pill pill-live">LIVE</span><div class="flex-grow-1"><b>${NEET.esc(e.title)}</b><div class="small text-ink-2">${e.batches.map(NEET.batchName).join(', ')}. ${p.writing} of ${p.total} writing, ${p.submitted} submitted, <b data-cd="${e.code}">${NEET.clock(NEET.secondsLeft(e))}</b> left</div></div>
    <a href="{{ route('admin.monitoring') }}?id=${e.code}" class="btn btn-ghost btn-sm">Monitor</a><a href="{{ route('admin.live-control') }}?id=${e.code}" class="btn btn-navy btn-sm">Exam control</a></div>`; }).join('');
  $('stats').innerHTML = [['Total students', T.students, 'icon-users', 'ico-navy', '{{ route('admin.students') }}'], ['Paid registrations', T.paid, 'icon-badge-check', 'ico-green', '{{ route('admin.registrations') }}'], ['Pending payments', T.pending, 'icon-hourglass', 'ico-gold', '{{ route('admin.payments') }}'], ['Total questions', NEET.questions.length, 'icon-circle-question-mark', 'ico-blue', '{{ route('admin.questions') }}'],
    ['Scheduled examinations', n('Upcoming'), 'icon-calendar-days', 'ico-blue', '{{ route('admin.exams') }}?st=Upcoming'], ['Live examinations', n('Live'), 'icon-radio', 'ico-rose', '{{ route('admin.live-control') }}'], ['Completed examinations', n('Completed', 'Result Published'), 'icon-circle-check', 'ico-navy', '{{ route('admin.exams') }}'], ['Published results', n('Result Published'), 'icon-trophy', 'ico-gold', '{{ route('admin.results') }}']]
    .map(([l, v, i, c, u]) => `<div class="col-6 col-xl-3"><a href="${u}" class="card-x stat card-hover text-decoration-none h-100"><span class="ico ${c}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v.toLocaleString('en-IN')}</div></div></a></div>`).join('');
  $('log').innerHTML = NEET.activity().slice(0, 7).map(l => `<div class="lf"><time>${NEET.ago(l.at)}</time><i class="${l.icon} ${l.cls}"></i><span>${NEET.esc(l.text)}</span></div>`).join('') || '<div class="text-center text-ink-3 py-4">No activity yet</div>';
}
$('tReg').innerHTML = NEET.students.slice(0, 6).map(s => `<tr><td><div class="user-cell">${NEET.avatar(s.name)}<div class="t-strong">${NEET.esc(s.name)}<small>${s.sid}</small></div></div></td><td>${NEET.pill(s.pay)}</td></tr>`).join('');
$('tPay').innerHTML = NEET.payments.slice(0, 6).map(p => `<tr><td><div class="t-strong">${NEET.esc(p.name)}</div><small class="text-ink-3">${p.date}</small></td><td class="t-strong">${NEET.inr(p.amt)}</td><td>${NEET.pill(p.status === "Created" ? "Pending" : p.status)}</td></tr>`).join('');
draw(); document.addEventListener('neet:state', draw);
setInterval(() => { NEET.tick(); document.querySelectorAll('[data-cd]').forEach(x => { const e = NEET.exam(x.dataset.cd); e.status === 'Live' ? x.textContent = NEET.clock(NEET.secondsLeft(e)) : draw(); }); }, 1000);

Chart.defaults.maintainAspectRatio = false; Chart.defaults.font.family = 'Inter'; Chart.defaults.color = '#64748B'; Chart.defaults.plugins.legend.display = false;
const grid = { color: '#EDF1F7' }, flat = { grid: { display: false } };
new Chart(c1, { data: { labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], datasets: [
  { type: 'line', label: 'Revenue (₹K)', data: [44, 71, 98, 137, 172, 187], borderColor: '#E5A323', backgroundColor: '#E5A323', tension: .35, yAxisID: 'y1', pointRadius: 4, pointBackgroundColor: '#fff', borderWidth: 2.5 },
  { type: 'bar', label: 'Registrations', data: [38, 61, 84, 118, 148, 162], backgroundColor: '#102D52', borderRadius: 6, yAxisID: 'y', maxBarThickness: 26 } ] },
  options: { scales: { y: { grid, beginAtZero: true, title: { display: true, text: 'Registrations' } }, y1: { position: 'right', ...flat, beginAtZero: true, title: { display: true, text: 'Revenue (₹K)' } }, x: flat } } });
const PAY = [['Captured', T.paid, '#16803D'], ['Pending', T.pending, '#E5A323'], ['Failed', T.failed, '#D1345B'], ['Refunded', T.refunded, '#6D3FC0']];
new Chart(c2, { type: 'doughnut', data: { labels: PAY.map(p => p[0]), datasets: [{ data: PAY.map(p => p[1]), backgroundColor: PAY.map(p => p[2]), borderWidth: 2, borderColor: '#fff' }] }, options: { cutout: '70%' } });
$('payKey').innerHTML = PAY.map(p => `<div class="d-flex justify-content-between"><span><i class="dot-fill" style="color:${p[2]}"></i> ${p[0]}</span><b>${p[1]}</b></div>`).join('');
const closed = NEET.closed().reverse(), avg = (c, k) => { const r = NEET.resultsFor(c); return +(r.reduce((a, x) => a + x[k], 0) / r.length).toFixed(1); };
new Chart(c3, { type: 'bar', data: { labels: ['Physics', 'Chemistry', 'Botany', 'Zoology'], datasets: closed.map((e, i) => ({ label: e.title, data: ['phy', 'chem', 'bot', 'zoo'].map(k => avg(e.code, k)), backgroundColor: ['#102D52', '#E5A323', '#2A5A9C', '#94A3B8'][i % 4], borderRadius: 5, maxBarThickness: 38 })) },
  options: { plugins: { legend: { display: true, position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } }, scales: { y: { grid, max: 180, beginAtZero: true }, x: flat } } });
new Chart(c4, { type: 'bar', data: { labels: ['0–100', '101–200', '201–300', '301–400', '401–500', '501–600', '601–720'], datasets: [{ label: 'Students', data: [4, 18, 61, 132, 118, 71, 14], backgroundColor: '#2A5A9C', borderRadius: 5 }] },
  options: { scales: { y: { grid, title: { display: true, text: 'Students' } }, x: { ...flat, title: { display: true, text: 'Marks' } } } } });
</script>
@endpush
