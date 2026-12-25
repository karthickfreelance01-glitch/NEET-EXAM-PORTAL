@extends('layouts.admin')

@section('title', 'Examination Scheduling — TESTIFY Admin')
@section('page_title', 'Examination Scheduling')
@section('crumb', 'Exam Management')

@section('content')
<div class="page-head"><div><h4 id="head">Schedule an examination</h4><p>Set up each examination separately. Students of the assigned batch see it on their dashboard as Upcoming.</p></div><div class="d-flex gap-2 flex-wrap"><a href="{{ route('admin.exams.schedule') }}" class="btn btn-ghost"><i class="icon-plus me-1"></i> New</a><a href="{{ route('admin.exams') }}" class="btn btn-ghost"><i class="icon-list me-1"></i> All examinations</a></div></div>
<div class="row g-4">
  <div class="col-xl-8">
    <form class="card-x" id="f" novalidate><div class="card-x-body">
      <div class="form-section mt-0"><i class="icon-clipboard-plus"></i> Examination</div>
      <div class="row g-3">
        <div class="col-md-8"><label class="form-label" for="ti">Examination title <span class="req">*</span></label><input class="form-control" id="ti" required maxlength="100"><div class="invalid-feedback">Enter a title.</div></div>
        <div class="col-md-4"><label class="form-label">Examination code</label><input class="form-control" id="co" readonly></div>
      </div>
      <div class="form-section"><i class="icon-calendar-clock"></i> Date and time</div>
      <div class="row g-3">
        <div class="col-md-3 col-6"><label class="form-label" for="da">Date <span class="req">*</span></label><input type="date" class="form-control" id="da" required><div class="invalid-feedback">Choose a date.</div></div>
        <div class="col-md-3 col-6"><label class="form-label" for="st">Start time <span class="req">*</span></label><input type="time" class="form-control" id="st" value="14:00" required></div>
        <div class="col-md-3 col-6"><label class="form-label" for="en">End time <span class="req">*</span></label><input type="time" class="form-control" id="en" value="17:20" required></div>
        <div class="col-md-3 col-6"><label class="form-label" for="du">Duration (minutes)</label><input type="number" class="form-control" id="du" value="200" min="10" max="600" required></div>
      </div>
      <div class="form-section"><i class="icon-users"></i> Assigned to</div>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Batches <span class="req">*</span></label><div class="d-flex flex-wrap gap-2" id="ba"></div><small class="text-ink-3" id="baN"></small></div>
        <div class="col-md-6"><label class="form-label" for="who">Individual students (optional)</label><select class="form-select" id="who"></select><div class="d-flex flex-wrap gap-2 mt-2" id="whoList"></div></div>
      </div>
      <div class="form-section"><i class="icon-circle-question-mark"></i> Questions and marks</div>
      <div class="row g-3">
        <div class="col-md-3 col-6"><label class="form-label" for="tq">Total questions</label><input type="number" class="form-control" id="tq" value="180" readonly></div>
        <div class="col-md-3 col-6"><label class="form-label" for="po">Positive marks</label><input type="number" class="form-control" id="po" value="4" min="1" step="0.5" required></div>
        <div class="col-md-3 col-6"><label class="form-label" for="ne">Negative marks</label><input type="number" class="form-control" id="ne" value="1" min="0" step="0.25" required></div>
        <div class="col-md-3 col-6"><label class="form-label">Total marks</label><input class="form-control" id="tm" readonly></div>
        <div class="col-12"><div class="bg-soft rounded-3 p-3 d-flex justify-content-between align-items-center flex-wrap gap-2"><div class="small"><b id="qs"></b><div class="text-ink-3">Physics 45 · Chemistry 45 · Biology 90</div></div><a href="{{ route('admin.exams.questions') }}" class="btn btn-light-navy btn-sm" id="pick"><i class="icon-list-checks me-1"></i> Select questions</a></div></div>
      </div>
      <div class="form-section"><i class="icon-list-checks"></i> Instructions and options</div>
      <textarea class="form-control mb-3" id="ins" rows="3" aria-label="Examination instructions">The examination opens only when the administrator starts it. Each correct answer earns 4 marks and each incorrect answer loses 1 mark. You can submit only once.</textarea>
      <div class="d-flex flex-wrap gap-4">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="w1"><label class="form-check-label small" for="w1">Allow resume after a stop</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="w2"><label class="form-check-label small" for="w2">Shuffle questions</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="w3"><label class="form-check-label small" for="w3">Shuffle options</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="w4"><label class="form-check-label small" for="w4">Show answers after the result</label></div>
      </div>
    </div>
    <div class="card-x-body border-top d-flex justify-content-end gap-2 flex-wrap"><button type="submit" class="btn btn-light-navy" data-draft="1">Save as draft</button><button type="submit" class="btn btn-navy" id="save"><i class="icon-calendar-check me-1"></i> Schedule examination</button></div></form>
  </div>
  <div class="col-xl-4"><div class="card-x sticky-side"><div class="card-x-head"><h6>Scheduled examinations</h6><span class="pill pill-navy" id="cnt"></span></div><div id="list"></div></div></div>
</div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), url = '{{ route('admin.exams.schedule') }}', id = new URLSearchParams(location.search).get('id');
let edit = NEET.exam(id); if (edit && !['Draft', 'Upcoming'].includes(edit.status)) edit = undefined;
const picked = edit ? NEET.students.filter(s => (edit.people || []).includes(s.sid)) : [];
const last = () => Math.max(0, ...NEET.exams.map(e => +e.code.slice(-2))), next = () => 'NMX-' + String(last() + 1).padStart(2, '0');
const nice = iso => iso === new Date().toLocaleDateString('en-CA') ? 'Today' : new Date(iso + 'T00:00').toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
$('ba').innerHTML = NEET.batches.map(b => `<input type="checkbox" class="btn-check" id="b${b.code}" value="${b.code}" autocomplete="off"><label class="btn btn-outline-navy btn-sm" for="b${b.code}">${b.name}</label>`).join('');
NEET.fill($('who'), NEET.students.filter(s => s.pay === 'Paid').map(s => [s.sid, `${s.name} — ${s.sid}`]), 'Add a student');
const batches = () => [...document.querySelectorAll('#ba input:checked')].map(x => x.value);
function sums() {
  $('tm').value = (+tq.value || 0) * (+po.value || 0);
  const n = NEET.batches.filter(b => batches().includes(b.code)).reduce((a, b) => a + b.students, 0);
  $('baN').textContent = batches().length ? `${n} students in the selected batches` : 'Select at least one batch';
}
function list() {
  const up = NEET.exams.filter(e => ['Live', 'Stopped', 'Upcoming', 'Draft'].includes(e.status));
  $('cnt').textContent = up.length;
  $('list').innerHTML = up.map(e => { const [d, m] = e.date === 'Today' ? ['•', 'Today'] : e.date.split(' ');
    return `<div class="sched"><div class="date-chip"><div class="d">${d}</div><div class="m">${m}</div></div><div class="flex-grow-1"><b class="small">${NEET.esc(e.title)}</b><div class="small text-ink-3">${NEET.time12(e.from)} – ${NEET.time12(e.to)} · ${e.batches.join(', ') || 'No batch'}</div><div class="mt-1">${NEET.pill(e.status)}</div></div>${['Live', 'Stopped'].includes(e.status) ? '' : `<a class="btn btn-ghost btn-icon btn-sm" href="${url}?id=${e.code}" title="Edit"><i class="icon-pencil"></i></a>`}</div>`; }).join('');
}
function people() { $('whoList').innerHTML = picked.map(s => `<span class="pill pill-navy">${s.name}<button type="button" class="btn-close" style="font-size:.5rem" data-x="${s.sid}" aria-label="Remove ${s.name}"></button></span>`).join('');
  document.querySelectorAll('[data-x]').forEach(b => b.onclick = () => { picked.splice(picked.findIndex(s => s.sid === b.dataset.x), 1); people(); }); }
$('who').onchange = e => { const s = NEET.students.find(x => x.sid === e.target.value); if (s && !picked.includes(s)) picked.push(s); e.target.value = ''; people(); };
const mins = t => { const [h, m] = t.split(':').map(Number); return h * 60 + m; };
st.onchange = en.onchange = () => { const d = mins(en.value || '0:0') - mins(st.value || '0:0'); if (d > 0) du.value = d; };
$('f').addEventListener('input', sums);
function set(e) { ti.value = e ? e.title : `NEET Model Examination ${String(last()).padStart(2, '0')}`; co.value = e ? e.code : next(); da.value = e ? e.iso : ''; da.min = new Date().toLocaleDateString('en-CA');
  if (e) { st.value = e.from; en.value = e.to; du.value = e.dur; po.value = e.pos; ne.value = e.neg; }
  document.querySelectorAll('#ba input').forEach(x => x.checked = !!e && e.batches.includes(x.value));
  tq.value = 180; qs.textContent = e ? `${e.q} of 180 questions selected` : 'Save this examination first, then select its questions'; $('pick').classList.toggle('disabled', !e); $('pick').href = '{{ route('admin.exams.questions') }}?id=' + (e ? e.code : ''); sums(); }
$('f').addEventListener('submit', ev => { ev.preventDefault(); $('f').classList.add('was-validated');
  if (!$('f').checkValidity()) return NEET.toast('Fill in the marked fields first.', 'err');
  if (mins(en.value) <= mins(st.value)) return NEET.toast('The end time must be after the start time.', 'err');
  if (+du.value > mins(en.value) - mins(st.value)) return NEET.toast('The duration is longer than the time between start and end.', 'err');
  if (!batches().length && !picked.length) return NEET.toast('Select a batch or at least one student.', 'err');
  const draft = !!(ev.submitter && ev.submitter.dataset.draft), old = NEET.exam(co.value);
  const rec = { ...(old || { q: 0 }), code: co.value, title: ti.value.trim(), batches: batches(), iso: da.value, date: nice(da.value), from: st.value, to: en.value, dur: +du.value, pos: +po.value, neg: +ne.value, people: picked.map(s => s.sid), status: draft ? 'Draft' : 'Upcoming' };
  const store = () => { NEET.saveExam(rec.code, rec); if (!draft) { NEET.log(rec.code, 'icon-calendar-check', 'text-navy', `Dr. S. Ramya ${old && old.status === 'Upcoming' ? 'changed' : 'scheduled'} ${rec.title}`); if (rec.batches.includes('B02') || rec.people.includes('STU26-00142')) NEET.notify('student', 'icon-calendar-check', 'ico-green', 'Examination scheduled', `${rec.title} is on ${rec.date}, ${NEET.time12(rec.from)}`); } list(); NEET.toast(draft ? 'Saved as a draft' : `${NEET.esc(rec.title)} is scheduled for ${rec.date}`, 'ok', draft ? '' : 'Examination scheduled'); edit = NEET.exam(rec.code); history.replaceState(null, '', url + '?id=' + rec.code); $('f').classList.remove('was-validated'); mode(); set(edit); };
  draft ? store() : NEET.confirm({ title: 'Schedule this examination?', text: `<b>${NEET.esc(rec.title)}</b><br>${rec.date}, ${NEET.time12(rec.from)} – ${NEET.time12(rec.to)}<br>${rec.batches.join(', ')}${picked.length ? ` + ${picked.length} student(s)` : ''}`, ok: 'Schedule', icon: 'icon-calendar-check', cls: 'btn-navy' }, store); });
const mode = () => { if (!edit) return; head.textContent = 'Edit ' + edit.title; $('save').innerHTML = '<i class="icon-check me-1"></i> ' + (edit.status === 'Draft' ? 'Schedule examination' : 'Save changes'); };
mode();
set(edit); list(); people();
</script>
@endpush
