@extends('layouts.admin')

@section('title', 'Batch Management — TESTIFY Admin')
@section('page_title', 'Batch Management')
@section('crumb', 'Exam Management')

@section('content')
<div class="page-head"><div><h4>Batches</h4><p>Group students into batches, then assign examinations to a batch.</p></div><button class="btn btn-navy" id="add"><i class="icon-plus me-1"></i> Create batch</button></div>
<div class="row g-4" id="cards"></div>
<div class="modal fade" id="mBatch" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="f" novalidate>
  <div class="modal-header"><h5 class="modal-title" id="fT"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div class="row g-3">
    <div class="col-8"><label class="form-label" for="bN">Batch name <span class="req">*</span></label><input class="form-control" id="bN" required maxlength="40"></div>
    <div class="col-4"><label class="form-label" for="bC">Code</label><input class="form-control" id="bC" readonly></div>
    <div class="col-6"><label class="form-label" for="bS">Start date <span class="req">*</span></label><input type="date" class="form-control" id="bS" required></div>
    <div class="col-6"><label class="form-label" for="bE">End date <span class="req">*</span></label><input type="date" class="form-control" id="bE" required></div>
    <div class="col-12"><label class="form-label" for="bT">Status</label><select class="form-select" id="bT"><option>Active</option><option>Draft</option><option>Completed</option></select></div>
  </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save batch</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), nice = d => new Date(d + 'T00:00').toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }), show = on => bootstrap.Modal.getOrCreateInstance($('mBatch'))[on ? 'show' : 'hide'](); let cur = null;
function draw() { NEET.reload(); $('cards').innerHTML = NEET.batches.slice().sort((a, b) => a.code.localeCompare(b.code)).map(b => { const ex = NEET.exams.filter(e => e.batches.includes(b.code)), live = ex.some(e => e.status === 'Live');
  return `<div class="col-md-6 col-xl-3"><div class="exam-card card-hover d-flex flex-column ${live ? 'is-live' : ''}"><div class="d-flex justify-content-between align-items-start mb-2"><div><small class="text-ink-3">${b.code}</small><h5 class="mb-0">${NEET.esc(b.name)}</h5></div>${NEET.pill(live ? 'Live' : b.status)}</div>
  <div class="fact-list"><div><span>Students</span><b>${b.students}</b></div><div><span>From</span><b>${nice(b.start)}</b></div><div><span>To</span><b>${nice(b.end)}</b></div><div><span>Examinations</span><b>${ex.length}</b></div></div>
  <div class="small text-ink-2 mb-3">${ex.map(e => NEET.esc(e.title)).join('<br>') || 'No examination yet'}</div>
  <div class="d-flex gap-2 mt-auto"><button class="btn btn-light-navy btn-sm flex-fill" data-e="${b.code}">Edit</button><a href="{{ route('admin.students') }}?batch=${b.code}" class="btn btn-ghost btn-sm flex-fill">Students</a>${b.students || ex.length ? '' : `<button class="btn btn-ghost btn-sm text-danger" data-d="${b.code}" title="Delete"><i class="icon-trash-2"></i></button>`}</div></div></div>`; }).join('');
  $('cards').querySelectorAll('[data-e]').forEach(x => x.onclick = () => open_(NEET.batches.find(b => b.code === x.dataset.e)));
  $('cards').querySelectorAll('[data-d]').forEach(x => x.onclick = () => NEET.confirm({ title: 'Delete this batch?', text: NEET.esc(NEET.batchName(x.dataset.d)), ok: 'Delete', cls: 'btn-danger', icon: 'icon-trash-2', iconCls: 'ico-rose' }, () => { NEET.lists.batches.remove(x.dataset.d); draw(); NEET.toast('Batch deleted', 'err'); })); }
function open_(b) { cur = b; const n = String(Math.max(0, ...NEET.batches.map(x => +x.code.slice(1))) + 1).padStart(2, '0'); $('f').classList.remove('was-validated'); $('fT').textContent = b ? 'Edit ' + b.name : 'Create batch'; $('bN').value = b ? b.name : 'Batch ' + n; $('bC').value = b ? b.code : 'B' + n; $('bS').value = b ? b.start : ''; $('bE').value = b ? b.end : ''; $('bT').value = b ? b.status : 'Active'; show(true); }
$('add').onclick = () => open_(null);
$('f').onsubmit = e => { e.preventDefault(); $('f').classList.add('was-validated'); if (!$('f').checkValidity()) return; if ($('bE').value < $('bS').value) return NEET.toast('The end date must be after the start date.', 'err');
  NEET.lists.batches.save($('bC').value, { code: $('bC').value, name: $('bN').value.trim(), start: $('bS').value, end: $('bE').value, status: $('bT').value, ...(cur ? {} : { students: 0 }) }); show(false); draw(); NEET.toast(cur ? 'Batch saved' : 'Batch created. Assign students to it from Student Management.'); };
draw();
</script>
@endpush
