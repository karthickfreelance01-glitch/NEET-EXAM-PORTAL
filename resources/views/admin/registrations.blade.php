@extends('layouts.admin')

@section('title', 'Registration Management — TESTIFY Admin')
@section('page_title', 'Registration Management')
@section('crumb', 'Main')

@section('content')
<div class="page-head"><div><h4>Registrations</h4><p>Check new registrations and remind students who have not paid.</p></div>
  <button class="btn btn-ghost" id="all"><i class="icon-bell me-1"></i> Remind all pending</button></div>
<ul class="nav nav-tabs-x mb-4" id="tabs"></ul>
<div class="row g-4" id="cards"></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), TABS = { All: () => true, 'Awaiting payment': s => s.pay === 'Pending', Paid: s => s.pay === 'Paid', 'Payment failed': s => s.pay === 'Failed', Refunded: s => s.pay === 'Refunded', Rejected: s => s.reg_state === 'Rejected' }; let tab = 'All';
const wait = s => ['Pending', 'Failed'].includes(s.pay) && s.reg_state !== 'Rejected';
function draw() { NEET.reload();
  $('tabs').innerHTML = Object.keys(TABS).map(t => `<li class="nav-item"><button class="nav-link ${t === tab ? 'active' : ''}" data-t="${t}">${t} <span class="pill pill-gray ms-1">${NEET.students.filter(TABS[t]).length}</span></button></li>`).join('');
  $('tabs').querySelectorAll('button').forEach(b => b.onclick = () => { tab = b.dataset.t; draw(); });
  $('cards').innerHTML = NEET.students.filter(TABS[tab]).map(s => `<div class="col-md-6 col-xl-4"><div class="card-x card-hover h-100"><div class="card-x-body d-flex flex-column h-100">
    <div class="d-flex gap-3 align-items-center mb-3">${NEET.avatar(s.name, 'avatar-lg')}<div class="flex-grow-1" style="min-width:0"><b>${NEET.esc(s.name)}</b><div class="small text-ink-3">${s.reg}</div></div>${NEET.pill(s.pay)}</div>
    <dl class="kv small mb-3" style="grid-template-columns:90px minmax(0,1fr)"><dt>Email</dt><dd class="text-truncate">${NEET.esc(s.email)}</dd><dt>Mobile</dt><dd>${NEET.esc(s.mobile)}</dd><dt>Category</dt><dd>${s.cat}</dd><dt>City</dt><dd>${NEET.esc(s.city || '—')}</dd><dt>Registered</dt><dd>${s.date}</dd></dl>
    <div class="d-flex gap-2 mt-auto">${s.reg_state === 'Rejected' ? `<button class="btn btn-light-navy btn-sm flex-fill" data-a="back" data-r="${s.reg}">Restore</button>` : s.reg_state === 'Approved' ? '<span class="btn btn-sm flex-fill pe-none text-success fw-600"><i class="icon-circle-check me-1"></i> Approved</span>' : wait(s) ? `<button class="btn btn-gold btn-sm flex-fill" data-a="ask" data-r="${s.reg}"><i class="icon-bell me-1"></i> Send reminder</button>` : s.pay === 'Paid' ? `<button class="btn btn-navy btn-sm flex-fill" data-a="ok" data-r="${s.reg}"><i class="icon-check me-1"></i> Approve</button>` : '<span class="flex-fill"></span>'}<a class="btn btn-ghost btn-sm" href="{{ route('admin.students') }}?q=${s.sid}">Details</a>${s.reg_state ? '' : `<button class="btn btn-ghost btn-sm text-danger" data-a="no" data-r="${s.reg}">Reject</button>`}</div>
  </div></div></div>`).join('') || '<div class="col-12"><div class="card-x empty"><i class="icon-clipboard-list"></i><p class="mt-2 mb-0">No registration here.</p></div></div>';
  $('cards').querySelectorAll('[data-a]').forEach(b => b.onclick = () => DO[b.dataset.a](NEET.students.find(s => s.reg === b.dataset.r))); }
const set = (s, v, msg, t) => { NEET.lists.students.save(s.reg, { reg_state: v }); draw(); NEET.toast(msg, t); };
const DO = { ok: s => set(s, 'Approved', `${NEET.esc(s.name)} is approved`), back: s => set(s, '', 'Registration restored'), ask: s => { NEET.mail(s.email, 'Payment reminder'); NEET.toast(`Reminder added to the email queue for ${NEET.esc(s.email)}`); },
  no: s => NEET.confirm({ title: 'Reject this registration?', text: `<b>${NEET.esc(s.name)}</b> cannot write examinations. You can restore it later.`, ok: 'Reject', cls: 'btn-danger', icon: 'icon-circle-x', iconCls: 'ico-rose' }, () => set(s, 'Rejected', 'Registration rejected', 'err')) };
$('all').onclick = () => { const w = NEET.students.filter(wait); w.forEach(s => NEET.mail(s.email, 'Payment reminder')); NEET.toast(w.length ? `${w.length} reminders added to the email queue` : 'No pending registration'); };
draw();
</script>
@endpush
