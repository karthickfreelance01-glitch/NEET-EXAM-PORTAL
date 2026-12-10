@extends('layouts.admin')

@section('title', 'Payment Management — Macnus NEET Admin')
@section('page_title', 'Payment Management')
@section('crumb', 'Students')

@section('content')
<div class="page-head"><div><h4>Payments</h4><p>Razorpay transactions checked on the server by signature and webhook.</p></div>
  <div class="d-flex gap-2"><button class="btn btn-ghost" data-toast="Payments exported to CSV" data-toast-type="info"><i class="bi bi-download me-1"></i> Export</button><button class="btn btn-light-navy" data-toast="Synced 3 webhook events from Razorpay"><i class="bi bi-arrow-repeat me-1"></i> Sync with Razorpay</button></div></div>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-teal"><i class="bi bi-currency-rupee"></i></span><div><div class="lbl">Collected</div><div class="val">₹17,18,354</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-check2-circle"></i></span><div><div class="lbl">Successful</div><div class="val">1,146</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-rose"><i class="bi bi-x-circle"></i></span><div><div class="lbl">Failed</div><div class="val">47</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-violet"><i class="bi bi-arrow-counterclockwise"></i></span><div><div class="lbl">Refunded</div><div class="val">₹17,988</div></div></div></div>
</div>
<div class="card-x">
  <div class="card-x-head"><div class="toolbar flex-grow-1">
    <div class="search-box" style="min-width:240px"><i class="bi bi-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search student, txn ID, invoice…"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fs"><option value="">All statuses</option><option>Captured</option><option>Created</option><option>Failed</option><option>Refunded</option></select>
    <input type="date" class="form-control form-control-sm" style="width:auto" value="2026-12-01"><span class="text-ink-3 small">to</span><input type="date" class="form-control form-control-sm" style="width:auto" value="2026-12-10">
  </div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Student</th><th>Transaction ID</th><th>Order ID</th><th>Invoice</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
  <small class="text-ink-3">Showing 1–10 of 1,343 transactions</small>
  <ul class="pagination pagination-sm mb-0"><li class="page-item disabled"><a class="page-link" href="#">‹</a></li><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">3</a></li><li class="page-item"><a class="page-link" href="#">›</a></li></ul>
</div>
</div>
<div class="modal fade" id="mRefund" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" data-demo="Refund started with Razorpay. Status will update when the webhook arrives.">
  <div class="modal-header"><h5 class="modal-title">Issue refund</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><div class="mb-3"><label class="form-label">Refund amount</label><div class="input-group"><span class="input-group-text">₹</span><input class="form-control" value="1499"></div></div>
  <div class="mb-3"><label class="form-label">Reason</label><select class="form-select"><option>Student request (within policy)</option><option>Duplicate payment</option><option>Examination cancelled</option></select></div>
  <div class="form-check"><input class="form-check-input" type="checkbox" id="rv" checked><label class="form-check-label small" for="rv">Revoke examination access after the refund</label></div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger">Issue refund</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
function draw(){ const s = fs.value; document.querySelector('#tbl tbody').innerHTML = NEET.payments.filter(p => !s || p.status === s).map(p => `<tr><td><div class="user-cell">${NEET.avatar(p.name)}<div class="t-strong">${p.name}<small>${p.reg}</small></div></div></td><td><code>${p.txn}</code></td><td class="small">${p.order}</td><td>${p.inv !== '—' ? `<a href="{{ route('invoice') }}">${p.inv}</a>` : '—'}</td><td class="t-strong">${NEET.inr(p.amt)}</td><td>${p.method}</td><td class="small">${p.date}</td><td>${NEET.pill(p.status)}</td><td><div class="dropdown text-end"><button class="btn btn-ghost btn-icon btn-sm" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="{{ route('invoice') }}"><i class="bi bi-receipt"></i> View invoice</a></li><li><a class="dropdown-item" href="#" onclick="NEET.toast('Payment re-verified with Razorpay: signature valid');return false"><i class="bi bi-shield-check"></i> Re-verify</a></li><li><a class="dropdown-item" href="#" onclick="NEET.toast('Confirmation email re-sent');return false"><i class="bi bi-envelope"></i> Resend receipt</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#mRefund"><i class="bi bi-arrow-counterclockwise text-danger"></i> Refund</a></li></ul></div></td></tr>`).join(''); }
fs.onchange = draw; draw(); NEET.bindFilter('#q','#tbl');
</script>
@endpush
