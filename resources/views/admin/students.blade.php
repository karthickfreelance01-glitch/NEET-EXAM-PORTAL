@extends('layouts.admin')

@section('title', 'Student Management — Macnus NEET Admin')
@section('page_title', 'Student Management')
@section('crumb', 'Students')

@section('content')
<div class="page-head"><div><h4>Students</h4><p>Manage every registered student, their batch and their account status.</p></div>
  <div class="d-flex gap-2"><button class="btn btn-ghost" data-toast="Exporting 1,284 students to Excel…" data-toast-type="info"><i class="bi bi-file-earmark-excel me-1"></i> Export</button><button class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#mStudent"><i class="bi bi-plus-lg me-1"></i> Add student</button></div></div>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-people"></i></span><div><div class="lbl">Total</div><div class="val">1,284</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-person-check"></i></span><div><div class="lbl">Active</div><div class="val">1,146</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-gold"><i class="bi bi-person-exclamation"></i></span><div><div class="lbl">Awaiting payment</div><div class="val">138</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-violet"><i class="bi bi-collection"></i></span><div><div class="lbl">Unassigned to batch</div><div class="val">24</div></div></div></div>
</div>
<div class="card-x">
  <div class="card-x-head">
    <div class="toolbar flex-grow-1">
      <div class="search-box" style="min-width:240px"><i class="bi bi-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search name, reg. no., email…"></div>
      <select class="form-select form-select-sm" style="width:auto" id="fBatch"><option value="">All batches</option><option>B01</option><option>B02</option><option>B03</option></select>
      <select class="form-select form-select-sm" style="width:auto" id="fPay"><option value="">All payments</option><option>Paid</option><option>Pending</option><option>Failed</option><option>Refunded</option></select>
      <select class="form-select form-select-sm" style="width:auto"><option>All categories</option><option>General</option><option>OBC-NCL</option><option>SC</option><option>ST</option><option>EWS</option></select>
    </div>
    <div class="d-flex gap-2"><button class="btn btn-light-navy btn-sm" data-bs-toggle="modal" data-bs-target="#mAssign"><i class="bi bi-collection me-1"></i> Assign batch</button></div>
  </div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th><input class="form-check-input" type="checkbox" id="chkAll"></th><th>Student</th><th>Reg. No.</th><th>Mobile</th><th>Category</th><th>Location</th><th>Batch</th><th>Payment</th><th>Status</th><th></th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
  <small class="text-ink-3">Showing 1–12 of 1,284 students</small>
  <ul class="pagination pagination-sm mb-0"><li class="page-item disabled"><a class="page-link" href="#">‹</a></li><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">3</a></li><li class="page-item"><a class="page-link" href="#">›</a></li></ul>
</div>
</div>

<div class="modal fade" id="mStudent" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content" data-demo="Student saved and activation email sent" novalidate>
  <div class="modal-header"><h5 class="modal-title">Add / edit student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><div class="row g-3">
    <div class="col-md-6"><label class="form-label">Student name <span class="req">*</span></label><input class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Email <span class="req">*</span></label><input type="email" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Mobile <span class="req">*</span></label><input class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Date of birth</label><input type="date" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Gender</label><select class="form-select"><option>Male</option><option>Female</option><option>Transgender</option></select></div>
    <div class="col-md-6"><label class="form-label">Father's name</label><input class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Mother's name</label><input class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Category</label><select class="form-select"><option>General</option><option>OBC-NCL</option><option>SC</option><option>ST</option><option>EWS</option></select></div>
    <div class="col-md-4"><label class="form-label">State</label><input class="form-control" value="Tamil Nadu"></div>
    <div class="col-md-4"><label class="form-label">City</label><input class="form-control"></div>
    <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" rows="2"></textarea></div>
    <div class="col-md-6"><label class="form-label">Batch</label><select class="form-select"><option>— Not assigned —</option><option>B01 — Batch 01</option><option>B02 — Batch 02</option><option>B03 — Batch 03</option></select></div>
    <div class="col-md-6"><label class="form-label">Account status</label><select class="form-select"><option>Active</option><option>Inactive</option><option>Blocked</option></select></div>
  </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save student</button></div>
</form></div></div>

<div class="modal fade" id="mAssign" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" data-demo="Selected students assigned to the batch">
  <div class="modal-header"><h5 class="modal-title">Assign students to batch</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><p class="small text-ink-2">The selected students will see only this batch's examination and questions.</p>
    <label class="form-label">Batch</label><select class="form-select"><option>B01 — NEET Model Examination 01</option><option>B02 — NEET Model Examination 02</option><option>B03 — NEET Model Examination 03</option></select>
    <div class="form-check mt-3"><input class="form-check-input" type="checkbox" id="nt" checked><label class="form-check-label small" for="nt">Tell students by email and on their dashboard</label></div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Assign</button></div>
</form></div></div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="ocView" style="width:420px"><div class="offcanvas-header border-bottom"><h5 class="offcanvas-title font-head">Student details</h5><button class="btn-close" data-bs-dismiss="offcanvas"></button></div><div class="offcanvas-body" id="ocBody"></div></div>
@endsection

@push('scripts')
<script>
const acts = `<li><a class="dropdown-item" href="#" data-view><i class="bi bi-eye"></i> View profile</a></li><li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#mStudent"><i class="bi bi-pencil"></i> Edit</a></li><li><a class="dropdown-item" href="#" data-toast="Activation email re-sent"><i class="bi bi-envelope"></i> Resend activation</a></li><li><a class="dropdown-item" href="#" data-toast="Password reset link sent"><i class="bi bi-key"></i> Reset password</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="#" data-del><i class="bi bi-trash text-danger"></i> Delete</a></li>`;
function draw(){ const b = fBatch.value, p = fPay.value;
  document.querySelector('#tbl tbody').innerHTML = NEET.students.filter(s => (!b||s.batch===b)&&(!p||s.pay===p)).map((s,i) => `<tr data-i="${i}"><td><input class="form-check-input" type="checkbox"></td><td><div class="user-cell">${NEET.avatar(s.name)}<div class="t-strong">${s.name}<small>${s.email}</small></div></div></td><td class="t-strong">${s.reg}</td><td>${s.mobile}</td><td>${s.cat}</td><td>${s.city}, ${s.state}</td><td><span class="pill pill-navy">${s.batch}</span></td><td>${NEET.pill(s.pay)}</td><td>${NEET.pill(s.status)}</td><td><div class="dropdown text-end"><button class="btn btn-ghost btn-icon btn-sm" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-end">${acts}</ul></div></td></tr>`).join('');
  bindRows(); }
function bindRows(){
  document.querySelectorAll('[data-view]').forEach(a => a.onclick = e => { e.preventDefault(); const s = NEET.students[a.closest('tr').dataset.i];
    ocBody.innerHTML = `<div class="text-center mb-4">${NEET.avatar(s.name,'avatar-xl')}<h5 class="mt-3 mb-0">${s.name}</h5><small class="text-ink-3">${s.reg}</small><div class="mt-2">${NEET.pill(s.pay)} ${NEET.pill(s.status)}</div></div><dl class="kv" style="grid-template-columns:120px 1fr"><dt>Email</dt><dd>${s.email}</dd><dt>Mobile</dt><dd>${s.mobile}</dd><dt>Gender</dt><dd>${s.gender}</dd><dt>Category</dt><dd>${s.cat}</dd><dt>Location</dt><dd>${s.city}, ${s.state}</dd><dt>Batch</dt><dd>${s.batch}</dd><dt>Registered</dt><dd>${s.date}</dd></dl><hr><h6>Examination history</h6><ul class="timeline small"><li class="t-teal"><b>Model Exam 03</b> — 579/720 · Rank 3</li><li class="t-rose"><b>Model Exam 02</b> — In progress</li></ul>`;
    bootstrap.Offcanvas.getOrCreateInstance(ocView).show(); });
  document.querySelectorAll('[data-del]').forEach(a => a.onclick = e => { e.preventDefault(); const tr = a.closest('tr');
    NEET.confirm({title:'Delete student?', text:'This removes the student account. Payment and examination records stay in the audit log.', ok:'Delete', cls:'btn-danger', icon:'bi-trash', iconCls:'ico-rose'}, () => { tr.remove(); NEET.toast('Student deleted','err'); }); });
  document.querySelectorAll('#tbl [data-toast]').forEach(el => el.onclick = e => { e.preventDefault(); NEET.toast(el.dataset.toast); });
}
fBatch.onchange = fPay.onchange = draw; draw(); NEET.bindFilter('#q','#tbl');
chkAll.onchange = () => document.querySelectorAll('#tbl tbody input').forEach(c => c.checked = chkAll.checked);
</script>
@endpush
