@extends('layouts.admin')

@section('title', 'Email Management — TESTIFY Admin')
@section('page_title', 'Email Management')
@section('crumb', 'System')

@section('content')
<div class="page-head"><div><h4>Email management</h4><p>Templates, emails to a group of students, and the delivery list.</p></div><button class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#mBulk"><i class="icon-mail-plus me-1"></i> Write an email</button></div>
<div class="stat-row mb-4" id="stats"></div>
<div class="card-x mb-4"><div class="card-x-head"><h5>Email templates</h5></div><div class="table-responsive"><table class="table table-x"><thead><tr><th>Template</th><th>Subject</th><th>In use</th><th class="text-end">Action</th></tr></thead><tbody id="tpl"></tbody></table></div></div>
<div class="card-x"><div class="card-x-head"><h5>Delivery list</h5></div><div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Sent to</th><th>Email</th><th>Time</th><th>Status</th></tr></thead><tbody></tbody></table></div><div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div></div>

<div class="modal fade" id="mTpl" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content" id="fT" novalidate>
  <div class="modal-header"><h5 class="modal-title" id="tN"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div class="mb-3"><label class="form-label" for="tS">Subject</label><input class="form-control" id="tS" required></div>
  <div class="mb-2"><label class="form-label" for="tB">Message</label><textarea class="form-control" id="tB" rows="9" required></textarea></div>
  <small class="text-ink-3">These words are replaced for each student: <span id="vars"></span></small></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" id="tTest">Send a test to me</button><button class="btn btn-navy">Save template</button></div>
</form></div></div>
<div class="modal fade" id="mBulk" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content" id="fB" novalidate>
  <div class="modal-header"><h5 class="modal-title">Write an email</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div class="row g-3"><div class="col-md-6"><label class="form-label" for="bTo">Send to</label><select class="form-select" id="bTo"></select></div><div class="col-md-6"><label class="form-label" for="bT">Start from a template</label><select class="form-select" id="bT"></select></div>
  <div class="col-12"><label class="form-label" for="bS">Subject <span class="req">*</span></label><input class="form-control" id="bS" required></div><div class="col-12"><label class="form-label" for="bM">Message <span class="req">*</span></label><textarea class="form-control" id="bM" rows="7" required></textarea></div></div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold"><i class="icon-send me-1"></i> Add to the queue</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), v = k => '{' + '{' + k + '}' + '}', bye = '\n\nExamination Cell, TESTIFY', hi = `Dear ${v('name')},\n\n`, box = (id, on) => bootstrap.Modal.getOrCreateInstance($(id))[on ? 'show' : 'hide']();
const BASE = [['reg', 'Registration successful', 'Welcome to TESTIFY', `Your registration is saved. Your application number is ${v('reg_no')}. Pay the examination fee to confirm your seat.`], ['pay', 'Payment confirmation', `Payment received: ${v('invoice_no')}`, `We have received ${v('amount')} for the NEET Model Examination series.\nTransaction ID: ${v('txn_id')}\n\nYour invoice is attached as a PDF.`], ['due', 'Payment reminder', 'Your examination fee is pending', `Your registration ${v('reg_no')} is not complete. Pay ${v('amount')} to confirm your seat.`], ['act', 'Account activation', 'Activate your account', 'Open the link below to set your password. The link works for 24 hours.'], ['sch', 'Examination scheduled', `${v('exam_title')} is on ${v('date')}`, `${v('exam_title')} is scheduled for ${v('date')}. Read the instructions on your dashboard before you start.`], ['res', 'Result published', `Your result for ${v('exam_title')}`, `Your marks and scorecard for ${v('exam_title')} are ready. Log in and open My Results.`], ['pw', 'Password reset', 'Reset your password', 'Open the link below to choose a new password. Ignore this email if you did not ask for it.']].map(([id, name, subject, body]) => ({ id, name, subject, body: hi + body + bye, on: true }));
const store = NEET.collection('templates', BASE, 'id'); let cur = null;
const SAMPLE = [['aarav.k@gmail.com', 'Payment confirmation', '08 Dec, 10:42 AM', 'Delivered'], ['aarav.k@gmail.com', 'Account activation', '08 Dec, 10:42 AM', 'Delivered'], ['diya.r@gmail.com', 'Payment confirmation', '08 Dec, 09:15 AM', 'Delivered'], ['ananya.i@outlook.com', 'Payment reminder', '06 Dec, 11:31 AM', 'Failed']];
$('vars').textContent = ['name', 'reg_no', 'amount', 'txn_id', 'invoice_no', 'exam_title', 'date'].map(v).join(', ');
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'emails', row: m => `<tr><td>${NEET.esc(m[0])}</td><td>${NEET.esc(m[1])}</td><td class="text-nowrap">${m[2]}</td><td>${NEET.pill(m[3])}</td></tr>` });
function draw() { const q = (NEET.state.mails || []).map(m => [m.to, m.template, NEET.ago(m.at), 'Queued']);
  $('stats').innerHTML = [['Sent this month', '1,284', 'icon-mail', 'ico-navy'], ['Delivered', '1,271', 'icon-check-check', 'ico-green'], ['In the queue', q.length, 'icon-hourglass', 'ico-gold'], ['Failed', '13', 'icon-octagon-x', 'ico-rose']].map(([l, n, i, c]) => `<div class="card-x stat"><span class="ico ${c}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${n}</div></div></div>`).join('');
  $('tpl').innerHTML = store.all().map(t => `<tr><td class="t-strong">${t.name}</td><td>${NEET.esc(t.subject)}</td><td><div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" data-on="${t.id}" ${t.on ? 'checked' : ''} aria-label="Use ${t.name}"></div></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-e="${t.id}">Edit</button></td></tr>`).join('');
  $('tpl').querySelectorAll('[data-on]').forEach(x => x.onchange = () => { store.save(x.dataset.on, { on: x.checked }); NEET.toast(x.checked ? 'This email is sent again' : 'This email is not sent now', x.checked ? 'ok' : 'warn'); });
  $('tpl').querySelectorAll('[data-e]').forEach(x => x.onclick = () => { cur = store.all().find(t => t.id === x.dataset.e); $('tN').textContent = cur.name; $('tS').value = cur.subject; $('tB').value = cur.body; box('mTpl', true); });
  table.show(q.concat(SAMPLE)); }
$('fT').onsubmit = e => { e.preventDefault(); $('fT').classList.add('was-validated'); if (!$('fT').checkValidity()) return; store.save(cur.id, { subject: $('tS').value.trim(), body: $('tB').value }); box('mTpl', false); draw(); NEET.toast('Template saved'); };
$('tTest').onclick = () => { NEET.mail('{{ config('neet.org.email') }}', cur.name + ' (test)'); draw(); NEET.toast('Test email added to the queue'); };
NEET.fill($('bTo'), [...NEET.batches.filter(b => b.students).map(b => `${b.name}, ${b.students} students`), `All paid students, ${NEET.stats().paid}`, `Payment pending, ${NEET.stats().pending} students`]); NEET.fill($('bT'), store.all().map(t => [t.id, t.name]), 'Empty message');
$('bT').onchange = e => { const t = store.all().find(x => x.id === e.target.value); $('bS').value = t ? t.subject : ''; $('bM').value = t ? t.body : ''; };
$('fB').onsubmit = e => { e.preventDefault(); $('fB').classList.add('was-validated'); if (!$('fB').checkValidity()) return; NEET.mail($('bTo').value, $('bS').value.trim()); $('fB').reset(); $('fB').classList.remove('was-validated'); box('mBulk', false); draw(); NEET.toast('Email added to the queue'); };
draw();
</script>
@endpush
