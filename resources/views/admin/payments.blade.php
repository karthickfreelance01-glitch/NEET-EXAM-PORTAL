@extends('layouts.admin')

@section('title', 'Payment Management — TESTIFY Admin')
@section('page_title', 'Payment Management')
@section('crumb', 'Main')

@section('content')
<div class="page-head"><div><h4>Payments</h4><p id="when">Razorpay transactions of all students.</p></div>
  <div class="d-flex gap-2"><button class="btn btn-ghost" id="csv"><i class="icon-download me-1"></i> Export</button><button class="btn btn-light-navy" id="sync"><i class="icon-refresh-cw me-1"></i> Refresh</button></div></div>
<div class="stat-row mb-4" id="stats"></div>
<div class="card-x">
  <div class="card-x-head"><div class="toolbar flex-grow-1">
    <div class="search-box" style="min-width:240px"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search student, transaction or invoice" aria-label="Search payments"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fs" aria-label="Status"><option value="">All statuses</option><option>Captured</option><option value="Created">Pending</option><option>Failed</option><option>Refunded</option></select>
    <input type="date" class="form-control form-control-sm" style="width:auto" id="d1" value="2026-12-01" aria-label="From date"><span class="text-ink-3 small">to</span><input type="date" class="form-control form-control-sm" style="width:auto" id="d2" value="2026-12-31" aria-label="To date">
  </div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Student</th><th>Transaction ID</th><th>Invoice</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>
<div class="modal fade" id="mRefund" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="fR">
  <div class="modal-header"><h5 class="modal-title">Refund</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><p id="rN"></p><label class="form-label" for="rW">Reason</label><select class="form-select mb-3" id="rW"><option>Student request (within policy)</option><option>Duplicate payment</option><option>Examination cancelled</option></select>
  <div class="form-check"><input class="form-check-input" type="checkbox" id="rv" checked><label class="form-check-label small" for="rv">Close the student's examination access</label></div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger">Refund full amount</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), inv = '{{ route('invoice') }}'; let cur = null;
const find = o => NEET.payments.find(p => p.order === o), day = p => { const d = new Date(p.date.split(',')[0]); return d.toLocaleDateString('en-CA'); };
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'sample transactions', row: p => { const has = p.inv !== '—', menu = [has && `<li><a class="dropdown-item" href="${inv}?inv=${p.inv}&from=admin"><i class="icon-receipt"></i> View invoice</a></li>`, has && ['mail', 'icon-mail', 'Email the invoice'], ['Created', 'Failed'].includes(p.status) && ['ask', 'icon-bell', 'Send payment reminder'], p.status === 'Captured' && ['refund', 'icon-undo-2', 'Refund']].filter(Boolean).map(m => typeof m === 'string' ? m : `<li><button type="button" class="dropdown-item ${m[0] === 'refund' ? 'text-danger' : ''}" data-act="${m[0]}" data-o="${p.order}"><i class="${m[1]}"></i> ${m[2]}</button></li>`).join('');
  return `<tr><td><div class="user-cell">${NEET.avatar(p.name)}<div class="t-strong">${NEET.esc(p.name)}<small>${p.reg}</small></div></div></td><td>${p.txn}<div class="small text-ink-3">${p.order}</div></td><td class="text-nowrap">${has ? `<a href="${inv}?inv=${p.inv}&from=admin">${p.inv}</a>` : '—'}</td><td class="t-strong">${NEET.inr(p.amt)}</td><td>${p.method}</td><td class="small">${p.date}</td><td>${NEET.pill(p.status === 'Created' ? 'Pending' : p.status)}</td><td><div class="dropdown text-end"><button class="btn btn-ghost btn-icon btn-sm" data-bs-toggle="dropdown" aria-label="Actions"><i class="icon-ellipsis-vertical"></i></button><ul class="dropdown-menu dropdown-menu-end">${menu}</ul></div></td></tr>`; },
  after: () => document.querySelectorAll('[data-act]').forEach(b => b.onclick = () => { const p = find(b.dataset.o), s = NEET.students.find(x => x.reg === p.reg) || {};
    if (b.dataset.act === 'refund') { cur = p; $('rN').innerHTML = `Refund <b>${NEET.inr(p.amt)}</b> to <b>${NEET.esc(p.name)}</b> by the same payment method.`; return bootstrap.Modal.getOrCreateInstance($('mRefund')).show(); }
    NEET.mail(s.email, b.dataset.act === 'mail' ? 'Payment confirmation' : 'Payment reminder'); NEET.toast(`Added to the email queue for ${NEET.esc(s.email)}`); }) });
const list = () => { const t = $('q').value.trim().toLowerCase(); return NEET.payments.filter(p => (!$('fs').value || p.status === $('fs').value) && (!$('d1').value || day(p) >= $('d1').value) && (!$('d2').value || day(p) <= $('d2').value) && (!t || (p.name + p.reg + p.txn + p.order + p.inv).toLowerCase().includes(t))); };
function draw() { NEET.reload(); const T = NEET.stats(); $('stats').innerHTML = [['Collected', NEET.inr(T.revenue), 'icon-indian-rupee', 'ico-gold'], ['Successful', T.paid, 'icon-circle-check', 'ico-green'], ['Pending', T.pending, 'icon-hourglass', 'ico-blue'], ['Failed', T.failed, 'icon-circle-x', 'ico-rose'], ['Refunded', T.refunded, 'icon-undo-2', 'ico-navy']].map(([l, v, i, c]) => `<div class="card-x stat"><span class="ico ${c}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div>`).join(''); table.show(list()); }
$('fR').onsubmit = e => { e.preventDefault(); NEET.lists.payments.save(cur.order, { status: 'Refunded' }); if (NEET.students.some(s => s.reg === cur.reg)) NEET.lists.students.save(cur.reg, { pay: 'Refunded', ...($('rv').checked ? { status: 'Inactive' } : {}) }); bootstrap.Modal.getInstance($('mRefund')).hide(); draw(); NEET.toast(`${NEET.inr(cur.amt)} for ${NEET.esc(cur.name)} is marked as refunded`, 'ok', 'Refund recorded'); };
$('sync').onclick = () => { draw(); $('when').textContent = 'Last checked at ' + new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' }) + '.'; NEET.toast('The list is up to date'); };
$('csv').onclick = () => NEET.csv('payments.csv', [['Date', 'Student', 'Application No.', 'Transaction ID', 'Order ID', 'Invoice', 'Amount', 'Method', 'Status'], ...list().map(p => [p.date, p.name, p.reg, p.txn, p.order, p.inv, p.amt, p.method, p.status])]);
$('q').value = new URLSearchParams(location.search).get('q') || ''; $('q').oninput = $('fs').onchange = $('d1').onchange = $('d2').onchange = draw; draw();
</script>
@endpush
