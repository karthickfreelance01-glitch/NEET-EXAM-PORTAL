@extends('layouts.admin')

@section('title', 'Student Management — TESTIFY Admin')
@section('page_title', 'Student Management')
@section('crumb', 'Main')

@section('content')
<div class="page-head"><div><h4>Students</h4><p>Every registered student with batch, payment and account status.</p></div>
  <div class="d-flex gap-2"><button class="btn btn-ghost" id="csv"><i class="icon-file-spreadsheet me-1"></i> Export</button><button class="btn btn-navy" id="add"><i class="icon-plus me-1"></i> Add student</button></div></div>
<div class="stat-row mb-4" id="stats"></div>
<div class="card-x">
  <div class="card-x-head">
    <div class="toolbar flex-grow-1">
      <div class="search-box" style="min-width:240px"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search name, ID, email or mobile" aria-label="Search students"></div>
      <select class="form-select form-select-sm" style="width:auto" id="fBatch" aria-label="Batch"></select>
      <select class="form-select form-select-sm" style="width:auto" id="fPay" aria-label="Payment"><option value="">All payments</option><option>Paid</option><option>Pending</option><option>Failed</option><option>Refunded</option></select>
      <select class="form-select form-select-sm" style="width:auto" id="fCat" aria-label="Category"><option value="">All categories</option><option>General</option><option>OBC-NCL</option><option>SC</option><option>ST</option><option>EWS</option></select>
    </div>
    <button class="btn btn-light-navy btn-sm" id="assign"><i class="icon-layers me-1"></i> Assign batch</button>
  </div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th><input class="form-check-input" type="checkbox" id="chkAll" aria-label="Select this page"></th><th>Student</th><th>Student ID</th><th>Application No.</th><th>Mobile</th><th>Category</th><th>Batch</th><th>Payment</th><th>Status</th><th></th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
</div>

<div class="modal fade" id="mStudent" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><form class="modal-content" id="f" novalidate>
  <div class="modal-header"><h5 class="modal-title" id="fT"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div class="row g-3">
    <div class="col-md-6"><label class="form-label" for="i_name">Student name <span class="req">*</span></label><input class="form-control" id="i_name" required></div>
    <div class="col-md-6"><label class="form-label" for="i_email">Email <span class="req">*</span></label><input type="email" class="form-control" id="i_email" required></div>
    <div class="col-md-4"><label class="form-label" for="i_mobile">Mobile <span class="req">*</span></label><input class="form-control" id="i_mobile" required pattern="[0-9 ]{10,12}"><div class="invalid-feedback">Enter 10 digits.</div></div>
    <div class="col-md-4"><label class="form-label" for="i_dob">Date of birth <span class="req">*</span></label><input type="date" class="form-control" id="i_dob" required></div>
    <div class="col-md-4"><label class="form-label" for="i_gender">Gender</label><select class="form-select" id="i_gender"><option>Male</option><option>Female</option><option>Transgender</option></select></div>
    <div class="col-md-6"><label class="form-label" for="i_father">Father's name</label><input class="form-control" id="i_father"></div>
    <div class="col-md-6"><label class="form-label" for="i_mother">Mother's name</label><input class="form-control" id="i_mother"></div>
    <div class="col-md-4"><label class="form-label" for="i_cat">Category</label><select class="form-select" id="i_cat"><option>General</option><option>OBC-NCL</option><option>SC</option><option>ST</option><option>EWS</option></select></div>
    <div class="col-md-4"><label class="form-label" for="i_state">State</label><input class="form-control" id="i_state"></div>
    <div class="col-md-4"><label class="form-label" for="i_city">City</label><input class="form-control" id="i_city"></div>
    <div class="col-md-4"><label class="form-label" for="i_batch">Batch</label><select class="form-select" id="i_batch"></select></div>
    <div class="col-md-4"><label class="form-label" for="i_pay">Payment</label><select class="form-select" id="i_pay"><option>Pending</option><option>Paid</option><option>Failed</option><option>Refunded</option></select></div>
    <div class="col-md-4"><label class="form-label" for="i_status">Account status</label><select class="form-select" id="i_status"><option>Active</option><option>Inactive</option><option>Blocked</option></select></div>
  </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save student</button></div>
</form></div></div>

<div class="modal fade" id="mAssign" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="fA">
  <div class="modal-header"><h5 class="modal-title">Assign students to a batch</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><p class="text-ink-2" id="aN"></p><label class="form-label" for="aB">Batch</label><select class="form-select" id="aB"></select></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Assign</button></div>
</form></div></div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="ocView" style="width:min(420px,100vw)"><div class="offcanvas-header border-bottom"><h5 class="offcanvas-title font-head">Student details</h5><button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div><div class="offcanvas-body" id="ocBody"></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), KEYS = ['name', 'email', 'mobile', 'dob', 'gender', 'father', 'mother', 'cat', 'state', 'city', 'batch', 'pay', 'status']; let picked = new Set(), page = [], cur = null;
const find = reg => NEET.students.find(s => s.reg === reg), modal = (id, on = true) => bootstrap.Modal.getOrCreateInstance($(id))[on ? 'show' : 'hide']();
NEET.fill($('fBatch'), NEET.batches.map(b => [b.code, b.name]), 'All batches'); NEET.fill($('i_batch'), NEET.batches.map(b => [b.code, b.name]), 'Not assigned'); NEET.fill($('aB'), NEET.batches.map(b => [b.code, b.name]));
const MENU = [['view', 'icon-eye', 'View details'], ['edit', 'icon-pencil', 'Edit'], ['act', 'icon-mail', 'Resend activation email'], ['pw', 'icon-key-round', 'Send password reset'], ['block', 'icon-ban', ''], ['del', 'icon-trash-2', 'Delete']];
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'sample students', row: s => `<tr data-i="${s.reg}"><td><input class="form-check-input" type="checkbox" data-c="${s.reg}" ${picked.has(s.reg) ? 'checked' : ''} aria-label="Select ${NEET.esc(s.name)}"></td><td><div class="user-cell">${NEET.avatar(s.name)}<div class="t-strong">${NEET.esc(s.name)}<small>${NEET.esc(s.email)}</small></div></div></td><td class="t-strong text-nowrap">${s.sid}</td><td class="text-nowrap">${s.reg}</td><td class="text-nowrap">${NEET.esc(s.mobile)}</td><td>${s.cat}</td><td>${s.batch ? `<span class="pill pill-navy">${s.batch}</span>` : '<span class="text-ink-3">None</span>'}</td><td>${NEET.pill(s.pay)}</td><td>${NEET.pill(s.status)}</td>
  <td><div class="dropdown text-end"><button class="btn btn-ghost btn-icon btn-sm" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-label="Actions for ${NEET.esc(s.name)}"><i class="icon-ellipsis-vertical"></i></button><ul class="dropdown-menu dropdown-menu-end">${MENU.map(([a, i, t]) => `<li><button type="button" class="dropdown-item ${a === 'del' ? 'text-danger' : ''}" data-act="${a}"><i class="${i}"></i> ${a === 'block' ? (s.status === 'Blocked' ? 'Unblock account' : 'Block account') : t}</button></li>`).join('')}</ul></div></td></tr>`,
  after: part => { page = part; $('chkAll').checked = part.length > 0 && part.every(s => picked.has(s.reg)); document.querySelectorAll('[data-c]').forEach(c => c.onchange = () => { c.checked ? picked.add(c.dataset.c) : picked.delete(c.dataset.c); }); document.querySelectorAll('#tbl [data-act]').forEach(b => b.onclick = () => ACT[b.dataset.act](find(b.closest('tr').dataset.i))); } });
const list = () => { const t = $('q').value.trim().toLowerCase(); return NEET.students.filter(s => (!$('fBatch').value || s.batch === $('fBatch').value) && (!$('fPay').value || s.pay === $('fPay').value) && (!$('fCat').value || s.cat === $('fCat').value) && (!t || (s.name + s.sid + s.reg + s.email + s.mobile).toLowerCase().includes(t))); };
function draw(keep) { NEET.reload(); const T = NEET.stats(); $('stats').innerHTML = [['Total students', T.students, 'icon-users', 'ico-navy'], ['Paid', T.paid, 'icon-user-check', 'ico-green'], ['Awaiting payment', T.pending, 'icon-hourglass', 'ico-gold'], ['Not in a batch', T.unassigned, 'icon-layers', 'ico-blue']].map(([l, v, i, c]) => `<div class="card-x stat"><span class="ico ${c}"><i class="${i}"></i></span><div><div class="lbl">${l}</div><div class="val">${v}</div></div></div>`).join(''); table.show(list(), keep === true); }
const ACT = {
  view: s => { const seen = NEET.exams.filter(e => e.status !== 'Draft' && (e.batches.includes(s.batch) || (e.people || []).includes(s.sid)));
    $('ocBody').innerHTML = `<div class="text-center mb-4">${NEET.avatar(s.name, 'avatar-xl')}<h5 class="mt-3 mb-0">${NEET.esc(s.name)}</h5><small class="text-ink-3">${s.sid}, ${s.reg}</small><div class="mt-2">${NEET.pill(s.pay)} ${NEET.pill(s.status)}</div></div><dl class="kv" style="grid-template-columns:120px 1fr">${[['Email', s.email], ['Mobile', s.mobile], ['Date of birth', NEET.dmy(s.dob)], ['Gender', s.gender], ['Category', s.cat], ["Father's name", s.father], ["Mother's name", s.mother], ['Location', [s.city, s.state].filter(Boolean).join(', ')], ['Batch', s.batch ? NEET.batchName(s.batch) : 'None'], ['Registered', s.date]].map(([k, v]) => `<dt>${k}</dt><dd>${NEET.esc(v || '—')}</dd>`).join('')}</dl><hr><h6>Examinations</h6><ul class="timeline small">${seen.map(e => { const r = e.status === 'Result Published' && NEET.resultsFor(e.code).find(x => x.reg === s.reg); return `<li class="t-teal"><b>${NEET.esc(e.title)}</b><div class="text-ink-3">${r ? `${r.total} / 720, rank ${r.rank}` : e.status === 'Result Published' ? 'Result published' : e.status}</div></li>`; }).join('') || '<li>None</li>'}</ul>`;
    bootstrap.Offcanvas.getOrCreateInstance($('ocView')).show(); },
  edit: s => { cur = s || null; $('f').reset(); $('f').classList.remove('was-validated'); $('fT').textContent = s ? `Edit ${s.name}` : 'Add student'; KEYS.forEach(k => { if (s) $('i_' + k).value = s[k] || ''; }); if (!s) $('i_state').value = 'Tamil Nadu'; modal('mStudent'); },
  act: s => { NEET.mail(s.email, 'Account activation'); NEET.toast(`Added to the email queue for ${NEET.esc(s.email)}`, 'ok', 'Activation email'); }, pw: s => { NEET.mail(s.email, 'Password reset'); NEET.toast(`Added to the email queue for ${NEET.esc(s.email)}`, 'ok', 'Password reset'); },
  block: s => { const on = s.status !== 'Blocked'; NEET.lists.students.save(s.reg, { status: on ? 'Blocked' : 'Active' }); draw(true); NEET.toast(`${NEET.esc(s.name)} is ${on ? 'blocked' : 'active again'}`, on ? 'warn' : 'ok'); },
  del: s => NEET.confirm({ title: 'Delete this student?', text: `<b>${NEET.esc(s.name)}</b> (${s.sid}) is removed.`, ok: 'Delete', cls: 'btn-danger', icon: 'icon-trash-2', iconCls: 'ico-rose' }, () => { NEET.lists.students.remove(s.reg); picked.delete(s.reg); draw(true); NEET.toast('Student deleted', 'err'); })
};
$('add').onclick = () => ACT.edit();
$('f').onsubmit = e => { e.preventDefault(); $('f').classList.add('was-validated'); if (!$('f').checkValidity()) return NEET.toast('Fill in the marked fields first.', 'err');
  const v = Object.fromEntries(KEYS.map(k => [k, $('i_' + k).value.trim()])); if (NEET.students.some(s => s.email.toLowerCase() === v.email.toLowerCase() && (!cur || s.reg !== cur.reg))) return NEET.toast('Another student already uses this email.', 'err');
  if (!cur) { const n = String(Math.max(...NEET.students.map(s => +s.reg.slice(-5)), 142) + 1).padStart(5, '0'); v.reg = 'NMX26-' + n; v.sid = 'STU26-' + n; v.date = NEET.today; }
  NEET.lists.students.save(cur ? cur.reg : v.reg, v); modal('mStudent', false); draw(!!cur); NEET.toast(cur ? 'Student details saved' : `${NEET.esc(v.name)} is added with Student ID ${v.sid}`); };
$('assign').onclick = () => { if (!picked.size) return NEET.toast('Tick the students first.', 'warn'); $('aN').textContent = `${picked.size} student${picked.size > 1 ? 's' : ''} selected. They will see the examinations of this batch.`; modal('mAssign'); };
$('fA').onsubmit = e => { e.preventDefault(); const n = picked.size; [...picked].forEach(r => NEET.lists.students.save(r, { batch: $('aB').value })); picked.clear(); modal('mAssign', false); draw(true); NEET.toast(`${n} student${n > 1 ? 's are' : ' is'} now in ${NEET.batchName($('aB').value)}`); };
$('chkAll').onchange = e => { page.forEach(s => e.target.checked ? picked.add(s.reg) : picked.delete(s.reg)); table.draw(); };
$('csv').onclick = () => NEET.csv('students.csv', [['Student ID', 'Application No.', 'Name', 'Email', 'Mobile', 'Date of birth', 'Gender', 'Category', 'City', 'State', 'Batch', 'Payment', 'Status'], ...list().map(s => [s.sid, s.reg, s.name, s.email, s.mobile, NEET.dmy(s.dob), s.gender, s.cat, s.city, s.state, s.batch, s.pay, s.status])]);
$('q').value = new URLSearchParams(location.search).get('q') || ''; $('fBatch').value = new URLSearchParams(location.search).get('batch') || ''; $('q').oninput = $('fBatch').onchange = $('fPay').onchange = $('fCat').onchange = () => draw(); draw();
</script>
@endpush
