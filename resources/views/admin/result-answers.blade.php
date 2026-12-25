@extends('layouts.admin')

@section('title', 'Student Answers — TESTIFY Admin')
@section('page_title', 'Student Answers')
@section('crumb', 'Review Results')

@section('content')
<div class="page-head"><div class="user-cell" id="who"></div><div class="d-flex gap-2"><button class="btn btn-ghost btn-sm" id="prev"><i class="icon-chevron-left"></i> Previous student</button><button class="btn btn-ghost btn-sm" id="next">Next student <i class="icon-chevron-right"></i></button><a href="{{ route('admin.results') }}" id="back" class="btn btn-light-navy btn-sm">Back to results</a></div></div>
<div class="row g-4 mb-4">
  <div class="col-lg-4"><div class="card-x h-100"><div class="card-x-body text-center"><div class="ls-up text-ink-3 mb-2">Total marks</div><div class="font-head fw-800 text-navy" style="font-size:2.8rem;line-height:1" id="tot"></div><small class="text-ink-3">out of 720</small><div class="row g-2 mt-3 small" id="cnt"></div></div></div></div>
  <div class="col-lg-8"><div class="card-x h-100"><div class="card-x-head"><h5>Subject-wise marks</h5><small class="text-ink-3" id="exn"></small></div><div class="table-responsive"><table class="table table-x"><thead><tr><th>Subject</th><th class="text-center">Correct</th><th class="text-center">Incorrect</th><th class="text-center">Unanswered</th><th class="text-center">Marks</th></tr></thead><tbody id="subs"></tbody></table></div></div></div>
</div>
<div class="card-x">
  <div class="card-x-head"><ul class="nav nav-tabs-x border-0" id="tabs"></ul><select class="form-select form-select-sm" style="width:auto" id="fSub" aria-label="Subject"><option value="">All subjects</option><option>Physics</option><option>Chemistry</option><option value="Botany">Biology (Botany)</option><option value="Zoology">Biology (Zoology)</option></select></div>
  <div class="card-x-body" id="qs"></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3"><small class="text-ink-3" id="cntTxt"></small><button class="btn btn-ghost btn-sm" id="more">Show 10 more</button></div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const $ = id => document.getElementById(id), P = new URLSearchParams(location.search), SUBS = ['Physics', 'Chemistry', 'Botany', 'Zoology'];
const code = NEET.closed().some(e => e.code === P.get('exam')) ? P.get('exam') : NEET.closed()[0].code, all = NEET.resultsFor(code), i0 = Math.max(0, all.findIndex(r => r.reg === (P.get('s') || 'NMX26-00142'))), r = all[i0], url = '{{ route('admin.results.answers') }}';
const go = d => { const x = all[(i0 + d + all.length) % all.length]; location.href = `${url}?s=${x.reg}&exam=${code}`; };
$('prev').onclick = () => go(-1); $('next').onclick = () => go(1);
let filter = '', shown = 10, paper = [];
document.addEventListener('neet:ready', () => {
  $('back').href += '?exam=' + code;
  // sample answers with exactly the number of correct and incorrect answers this student has
  paper = NEET.examPaper(code).map((q, n) => { const s = Math.floor(n / 45), k = (n % 45 * 7 + r.rank * 5 + s) % 45, [c, w] = r.s[s]; const res = k < c ? 'Correct' : k < c + w ? 'Incorrect' : 'Unanswered';
    return { q, n: n + 1, res, a: res === 'Correct' ? q.ans : res === 'Incorrect' ? (q.ans + 1 + n % 3) % 4 : null }; });
  $('who').innerHTML = `${NEET.avatar(r.name, 'avatar-lg')}<div><h4 class="mb-0">${r.name}</h4><small class="text-ink-3">${r.sid}, roll number ${NEET.roll(r, code)}, rank ${r.rank}. ${r.auto ? 'Auto-submitted when time ended' : 'Submitted by the student'}</small></div>`;
  $('tot').textContent = r.total; $('exn').textContent = NEET.exam(code).title;
  $('cnt').innerHTML = [['Correct', r.correct, 'text-success'], ['Incorrect', r.wrong, 'text-danger'], ['Unanswered', 180 - r.correct - r.wrong, 'text-ink-3']].map(([l, v, c]) => `<div class="col-4"><div class="bg-soft rounded-3 p-2"><b class="d-block fs-5 ${c}">${v}</b>${l}</div></div>`).join('');
  const m = [r.phy, r.chem, r.bot, r.zoo];
  $('subs').innerHTML = SUBS.map((s, i) => `<tr><td class="t-strong">${NEET.subLabel[s]}</td><td class="text-center text-success">${r.s[i][0]}</td><td class="text-center text-danger">${r.s[i][1]}</td><td class="text-center">${45 - r.s[i][0] - r.s[i][1]}</td><td class="text-center t-strong">${m[i]} / 180</td></tr>`).join('');
  tabs(); draw();
});
function tabs() { const n = f => paper.filter(p => (!f || p.res === f) && (!fSub.value || p.q.sub === fSub.value)).length;
  $('tabs').innerHTML = [['', 'All'], ['Correct', 'Correct'], ['Incorrect', 'Incorrect'], ['Unanswered', 'Unanswered']].map(([v, l]) => `<li class="nav-item"><button class="nav-link ${filter === v ? 'active' : ''}" data-f="${v}">${l} <span class="pill pill-gray ms-1">${n(v)}</span></button></li>`).join('');
  $('tabs').querySelectorAll('button').forEach(b => b.onclick = () => { filter = b.dataset.f; shown = 10; tabs(); draw(); }); }
function draw() { const list = paper.filter(p => (!filter || p.res === filter) && (!fSub.value || p.q.sub === fSub.value));
  $('qs').innerHTML = list.slice(0, shown).map(p => `<div class="q-card"><div class="d-flex justify-content-between gap-2 flex-wrap mb-2"><span class="fw-700">Question ${p.n} <span class="pill pill-gray ms-1">${p.q.id}</span> ${NEET.pill(p.q.sub)}</span><span class="pill ${p.res === 'Correct' ? 'pill-green' : p.res === 'Incorrect' ? 'pill-rose' : 'pill-gray'}">${p.res} · ${p.res === 'Correct' ? '+4' : p.res === 'Incorrect' ? '−1' : '0'}</span></div>
    <p class="mb-3">${NEET.esc(p.q.text)}</p>${p.q.img ? `<div class="q-img">${p.q.img}</div>` : ''}<div class="row g-2">${p.q.opts.map((o, k) => `<div class="col-md-6"><div class="q-opt mb-0 ${k === p.q.ans ? 'correct' : k === p.a ? 'wrong' : ''}"><b>${'ABCD'[k]}</b><span>${NEET.esc(o)}</span><span class="ms-auto small fw-600 text-nowrap">${k === p.a && k === p.q.ans ? 'Student’s answer, correct' : k === p.a ? 'Student’s answer' : k === p.q.ans ? 'Correct answer' : ''}</span></div></div>`).join('')}</div></div>`).join('') || '<p class="text-center text-ink-3 my-4">No questions here.</p>';
  $('cntTxt').textContent = `Showing ${Math.min(shown, list.length)} of ${list.length} questions`; $('more').classList.toggle('d-none', shown >= list.length); }
fSub.onchange = () => { shown = 10; tabs(); draw(); }; $('more').onclick = () => { shown += 10; draw(); };
</script>
@endpush
