@extends('layouts.app')

@section('title', 'Scorecard — TESTIFY')
@section('body_class', 'sc-page')

@php($org = config('neet.org'))
@section('body')
<div class="sc-actions no-print">
  <div class="d-flex align-items-center gap-3">
    <a href="{{ route('student.results') }}" id="back" class="btn btn-ghost btn-sm"><i class="icon-arrow-left"></i> Back</a>
    <div><b class="font-head">Scorecard</b><div class="small text-ink-3" id="sub"></div></div>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('scorecard.verify') }}" id="lnkV" class="btn btn-ghost btn-sm"><i class="icon-scan-line me-1"></i> Verify</a>
    <button class="btn btn-light-navy btn-sm" onclick="window.print()"><i class="icon-printer me-1"></i> Print scorecard</button>
    <button class="btn btn-gold btn-sm" onclick="window.print()" title="Choose Save as PDF in the print window"><i class="icon-download me-1"></i> Download PDF</button>
  </div>
</div>

<div class="container py-5 text-center d-none" id="none"><div class="card-x card-x-body mx-auto" style="max-width:520px"><div class="overlay-ico ico-gold"><i class="icon-hourglass"></i></div><h4>No scorecard to show</h4><p class="text-ink-2 mb-0" id="noneText"></p></div></div>

<div class="a4-wrap"><div class="a4" id="card">
  <div class="sc-head">
    <div class="sc-logo"><img src="{{ asset('assets/img/testify-logo.png') }}" alt="{{ $org['name'] }}" width="520" height="373"></div>
    <div class="sc-title"><h1>NEET MODEL EXAMINATION</h1><div class="yr">2026 – 27</div><div class="sub">SCORE CARD</div></div>
    <div class="sc-right">Scorecard No.<br><b id="no"></b><br><span id="issued"></span><br><span class="tag" id="tag"></span></div>
  </div>

  <table class="sc-table">
    <tr><td class="l">Roll Number</td><td class="v" id="roll"></td><td class="l">Application Number</td><td class="v" id="app"></td>
      <td rowspan="5" class="pic"><div id="qr" class="sc-qr"></div></td>
      <td rowspan="5" class="pic"><svg class="sc-photo" viewBox="0 0 120 144" role="img" aria-label="Candidate photograph"><rect width="120" height="144" fill="#E4EBF5"/><circle cx="60" cy="56" r="26" fill="#9FB2CC"/><path d="M14 144c4-30 22-46 46-46s42 16 46 46z" fill="#9FB2CC"/></svg></td></tr>
    <tr><td class="l">Candidate's Name</td><td class="v" colspan="3"><b id="name"></b></td></tr>
    <tr><td class="l">Mother's Name</td><td class="v" id="mother"></td><td class="l">Date of Birth</td><td class="v" id="dob"></td></tr>
    <tr><td class="l">Father's Name</td><td class="v" id="father"></td><td class="l">Gender</td><td class="v" id="gender"></td></tr>
    <tr><td class="l">Category</td><td class="v" id="cat"></td><td class="l">Student ID</td><td class="v" id="sid"></td></tr>
    <tr><td class="l">Examination</td><td class="v" colspan="3" id="exam"></td><td class="l" style="width:auto">Batch</td><td class="v">Batch 02</td></tr>
  </table>

  <table class="sc-table">
    <thead><tr><td class="h" colspan="5">Subject-wise Performance</td></tr>
    <tr class="sh"><td>Subject</td><td class="c">Marks Obtained</td><td class="c">Maximum Marks</td><td class="c">Percentage</td><td class="c">Percentile</td></tr></thead>
    <tbody id="perf"></tbody>
  </table>

  <table class="sc-table">
    <tr><td class="l" style="width:38%">Total marks obtained (out of <span id="max"></span>)</td><td class="v big" colspan="5" id="total"></td></tr>
    <tr><td class="l">Total marks in words</td><td class="v" colspan="5" id="words"></td></tr>
    <tr class="sh"><td>Overall Rank</td><td>Batch</td><td>Batch Rank</td><td>Category</td><td>Category Rank</td><td>Result</td></tr>
    <tr id="ranks"></tr>
  </table>

  <table class="sc-table">
    <thead><tr><td class="h" colspan="6">Answer Analysis</td></tr>
    <tr class="sh"><td>Subject</td><td class="c">Questions</td><td class="c">Correct</td><td class="c">Incorrect</td><td class="c">Unanswered</td><td class="c">Accuracy</td></tr></thead>
    <tbody id="ans"></tbody>
  </table>

  <div class="sc-sign">
    <div class="dt">Date of examination: <span id="held"></span><br>Date of result: <span id="out"></span></div>
    <div class="sg"><div class="line" id="sign">S. Ramya</div><span id="signAs">Controller of Examinations</span><br><span style="font-weight:500;font-size:8pt">{{ $org['name'] }}</span></div>
  </div>

  <div class="sc-info">
    <h6>IMPORTANT INFORMATION</h6>
    <ol>
      <li>{{ $org['name'] }} issues this scorecard for its <b>NEET Model Examination</b> series, for practice. It is <b>not</b> an official NEET (UG) scorecard and has no connection with the National Testing Agency (NTA).</li>
      <li>Candidate details are printed as entered at registration. Ask the examination cell for a correction within 7 days of the result.</li>
      <li>Marks: +4 for each correct answer, −1 for each incorrect answer and 0 for each unanswered question.</li>
      <li>The Overall Rank covers all batches of this examination. The Batch Rank covers the candidate's own batch.</li>
      <li>Candidates with equal marks are ranked by Biology marks, then Chemistry marks, then fewer incorrect answers.</li>
      <li>Scan the QR code, or enter the scorecard number on the verification page, to check that this scorecard is genuine.</li>
    </ol>
  </div>
  <div class="sc-foot"><span>{{ $org['name'] }} · {{ $org['address'] }} · {{ $org['email'] }}</span><span>Page 1 of 1</span></div>
</div></div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
  const $ = id => document.getElementById(id), P = new URLSearchParams(location.search), admin = P.get('from') === 'admin';
  const latest = NEET.myExams().filter(e => e.status === 'Result Published').pop(), code = P.get('exam') || (latest && latest.code), c = NEET.card(code, (admin && P.get('s')) || 'NMX26-00142');
  if (admin) $('back').href = '{{ route('admin.scorecards') }}';
  if (!c || (!c.published && !admin)) { $('card').parentNode.classList.add('d-none'); $('none').classList.remove('d-none'); $('noneText').textContent = c ? `The result of ${c.exam.title} is not published yet.` : 'This examination or student was not found.'; return; }
  const r = c.r, set = (id, v) => $(id).textContent = v, day = d => d.toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }), pc = (m, x) => (m / x * 100).toFixed(2) + '%';
  document.title = `Scorecard ${c.no} — TESTIFY`;
  set('sub', `${c.exam.title}, ${r.name}`); set('no', c.no); set('issued', c.published ? 'Issued: ' + day(c.out) : ''); set('tag', c.published ? c.exam.code : 'PREVIEW, NOT PUBLISHED');
  set('roll', c.roll); set('app', r.reg); set('name', r.name.toUpperCase()); set('mother', c.s.mother.toUpperCase()); set('father', c.s.father.toUpperCase()); set('dob', NEET.dmy(c.s.dob)); set('gender', c.s.gender); set('cat', c.s.cat); set('sid', r.sid); set('exam', c.exam.title);
  $('perf').innerHTML = [['Physics', r.phy, 180, 'phy'], ['Chemistry', r.chem, 180, 'chem'], ['Biology (Botany and Zoology)', r.bio, 360, 'bio'], ['Total', r.total, 720, 'total']].map(([n, m, x, k], i) => `<tr class="${i === 3 ? 'tot' : ''}"><td class="l">${n}</td><td class="c"><b>${m}</b></td><td class="c">${x}</td><td class="c">${pc(m, x)}</td><td class="c">${c.pct(k)}</td></tr>`).join('');
  set('max', c.exam.marks); set('total', r.total); set('words', NEET.words(r.total) + ' Only');
  $('ranks').innerHTML = `<td><b>${r.rank}</b> <small>of ${c.size.all}</small></td><td>B02</td><td><b>${r.rank}</b> <small>of ${c.size.batch}</small></td><td>${c.s.cat}</td><td><b>${r.catRank}</b></td><td class="${c.pass ? 'res-pass' : 'res-fail'}">${c.pass ? 'QUALIFIED' : 'NOT QUALIFIED'}</td>`;
  const sum = j => r.s.reduce((a, x) => a + x[j], 0), row = (n, q, ok, no, t) => `<tr class="${t || ''}"><td class="l">${n}</td><td class="c">${q}</td><td class="c">${ok}</td><td class="c">${no}</td><td class="c">${q - ok - no}</td><td class="c">${ok + no ? (ok / (ok + no) * 100).toFixed(1) : '0.0'}%</td></tr>`;
  $('ans').innerHTML = ['Physics', 'Chemistry', 'Biology (Botany)', 'Biology (Zoology)'].map((n, i) => row(n, 45, r.s[i][0], r.s[i][1])).join('') + row('Total', 180, sum(0), sum(1), 'tot');
  set('held', day(c.held)); set('out', c.published ? day(c.out) : 'Not published');
  set('sign', NEET.kept('scorecard', 0, 'S. Ramya')); set('signAs', NEET.kept('scorecard', 1, 'Controller of Examinations'));
  if (NEET.kept('scorecard', 2, true) === false) document.querySelectorAll('#perf tr').forEach(tr => tr.lastElementChild.textContent = '—');
  if (NEET.kept('scorecard', 3, true) === false) $('ranks').children[4].textContent = '—';
  if (NEET.state.photo && r.sid === 'STU26-00142') document.querySelector('.sc-photo').outerHTML = `<img class="sc-photo" src="${NEET.state.photo}" alt="Candidate photograph">`;
  $('lnkV').href = '{{ route('scorecard.verify') }}?sc=' + c.no;
  try { new QRCode($('qr'), { text: '{{ route('scorecard.verify') }}?sc=' + c.no, width: 220, height: 220, colorDark: '#071D3B', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M }); } catch (e) { $('qr').textContent = 'QR code needs an internet connection'; }
  // Always one A4 page, also when a name is long
  const a4 = $('card'), fit = on => { a4.style.zoom = ''; if (on) { const h = a4.scrollHeight, max = 297 / 25.4 * 96 - 2; if (h > max) a4.style.zoom = max / h; } };
  window.addEventListener('beforeprint', () => fit(true)); window.addEventListener('afterprint', () => fit(false));
  // From "Download PDF" or "Print": open the print window, where "Save as PDF" is an option
  if (P.has('print')) window.addEventListener('load', () => setTimeout(() => window.print(), 700));
})();
</script>
@endpush
