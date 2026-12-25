@extends('layouts.student')

@section('title', 'My Results — TESTIFY')
@section('page_title', 'My Results')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>My results</h4><p>A result appears here after the administrator publishes it.</p></div>
  <select class="form-select" id="ex" style="width:auto" aria-label="Examination"></select></div>

<div class="card-x mb-4">
  <div class="card-x-head"><div><h5 id="rT"></h5><small class="text-ink-3" id="rD"></small></div>
    <div class="d-flex gap-2 flex-wrap"><a id="lV" class="btn btn-navy btn-sm"><i class="icon-eye me-1"></i> View scorecard</a><a id="lD" class="btn btn-gold btn-sm"><i class="icon-download me-1"></i> Download PDF</a><a id="lP" class="btn btn-ghost btn-sm"><i class="icon-printer me-1"></i> Print scorecard</a></div></div>
  <div class="card-x-body"><div class="row g-4 align-items-center">
    <div class="col-lg-3 text-center"><div style="position:relative;width:180px;height:180px;margin:0 auto"><canvas id="ring" width="180" height="180"></canvas><div style="position:absolute;inset:0;display:grid;place-items:center"><div><div class="font-head fw-700 text-navy" style="font-size:2.4rem;line-height:1" id="rTot"></div><small class="text-ink-3" id="rMax"></small></div></div></div></div>
    <div class="col-md-6 col-lg-5"><dl class="kv mb-0" id="who"></dl></div>
    <div class="col-md-6 col-lg-4"><dl class="kv mb-0" id="ranks"></dl></div>
  </div></div>
</div>

<div class="card-x">
  <div class="card-x-head"><h5>Subject-wise marks</h5></div>
  <div class="table-responsive"><table class="table table-x"><thead><tr><th>Subject</th><th class="text-center">Correct</th><th class="text-center">Incorrect</th><th class="text-center">Unanswered</th><th class="text-center">Marks</th><th style="width:24%">Performance</th><th></th></tr></thead><tbody id="subs"></tbody></table></div>
</div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), ME = 'NMX26-00142', card = '{{ route('scorecard') }}', practice = '{{ route('student.practice') }}';
function fill() {
  const mine = NEET.myExams(), open = mine.filter(e => e.status === 'Result Published').reverse(), shut = mine.filter(e => ['Live', 'Stopped', 'Completed'].includes(e.status)), keep = $('ex').value || new URLSearchParams(location.search).get('exam');
  $('ex').innerHTML = open.map(e => `<option value="${e.code}">${NEET.esc(e.title)}</option>`).join('') + shut.map(e => `<option disabled>${NEET.esc(e.title)} (not published yet)</option>`).join('');
  if (open.some(e => e.code === keep)) $('ex').value = keep;
  draw();
}
function draw() {
  const c = NEET.card($('ex').value, ME), r = c.r, day = d => d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  $('rT').textContent = c.exam.title; $('rD').textContent = `Held on ${day(c.held)}. Result published on ${day(c.out)}.`;
  $('lV').href = `${card}?exam=${c.exam.code}`; $('lD').href = $('lP').href = `${card}?exam=${c.exam.code}&print=1`;
  $('rTot').textContent = r.total; $('rMax').textContent = 'out of ' + c.exam.marks;
  $('who').innerHTML = [['Student name', r.name], ['Student ID', r.sid], ['Roll number', c.roll], ['Physics marks', r.phy + ' / 180'], ['Chemistry marks', r.chem + ' / 180'], ['Biology marks', r.bio + ' / 360']].map(([k, v]) => `<dt>${k}</dt><dd>${v}</dd>`).join('');
  $('ranks').innerHTML = [['Total marks', r.total], ['Maximum marks', c.exam.marks], ['Overall rank', `${r.rank} of ${c.size.all}`], ['Batch rank', `${r.rank} of ${c.size.batch}`], ['Percentage', (r.total / c.exam.marks * 100).toFixed(2) + '%'], ['Result status', c.pass ? '<span class="pill pill-green">Qualified</span>' : '<span class="pill pill-rose">Not qualified</span>']].map(([k, v]) => `<dt>${k}</dt><dd>${v}</dd>`).join('');
  $('subs').innerHTML = [['Physics', r.phy, 'Physics'], ['Chemistry', r.chem, 'Chemistry'], ['Biology (Botany)', r.bot, 'Botany'], ['Biology (Zoology)', r.zoo, 'Zoology']].map(([n, m, s], i) => `<tr><td class="t-strong">${n}</td><td class="text-center text-success">${r.s[i][0]}</td><td class="text-center text-danger">${r.s[i][1]}</td><td class="text-center">${45 - r.s[i][0] - r.s[i][1]}</td><td class="text-center t-strong">${m} / 180</td><td><div class="progress" style="height:8px"><div class="progress-bar ${m / 180 < .7 ? 'bg-teal' : 'bg-navy-grad'}" style="width:${Math.max(0, m / 1.8).toFixed(0)}%"></div></div></td><td class="text-end"><a class="btn btn-ghost btn-sm" href="${practice}?subject=${s}">Practice</a></td></tr>`).join('');
  const g = $('ring').getContext('2d'); g.clearRect(0, 0, 180, 180); g.lineWidth = 13; g.lineCap = 'round'; g.strokeStyle = '#E4EBF5'; g.beginPath(); g.arc(90, 90, 78, 0, Math.PI * 2); g.stroke(); g.strokeStyle = '#E5A323'; g.beginPath(); g.arc(90, 90, 78, -Math.PI / 2, -Math.PI / 2 + Math.PI * 2 * Math.max(0, r.total / c.exam.marks)); g.stroke();
}
$('ex').onchange = draw; fill(); document.addEventListener('neet:state', fill);
</script>
@endpush
