@extends('layouts.admin')

@section('title', 'Email Management — Macnus NEET Admin')
@section('page_title', 'Email Management')
@section('crumb', 'Communication')

@section('content')
<div class="page-head"><div><h4>Email management</h4><p>SMTP templates, bulk emails and delivery logs.</p></div><button class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#mBulk"><i class="bi bi-envelope-plus me-1"></i> Compose bulk email</button></div>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-envelope"></i></span><div><div class="lbl">Sent (30 days)</div><div class="val">8,412</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-check2-all"></i></span><div><div class="lbl">Delivered</div><div class="val">99.2%</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-gold"><i class="bi bi-hourglass"></i></span><div><div class="lbl">Queued</div><div class="val">14</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-rose"><i class="bi bi-exclamation-octagon"></i></span><div><div class="lbl">Bounced</div><div class="val">67</div></div></div></div>
</div>
<div class="card-x mb-4"><div class="card-x-head"><h5>Email templates</h5></div><div class="table-responsive"><table class="table table-x"><thead><tr><th>Template</th><th>Key</th><th>Subject</th><th>Status</th><th></th></tr></thead><tbody><tr><td class="t-strong">Registration successful</td><td><code>registration.success</code></td><td class="small">Welcome to Macnus NEET Model Examination, @{{name}}</td><td><span class="pill pill-green pill-dot">Active</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-pencil"></i> Edit</button></td></tr><tr><td class="t-strong">Payment confirmation</td><td><code>payment.success</code></td><td class="small">Payment received: @{{invoice_no}}</td><td><span class="pill pill-green pill-dot">Active</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-pencil"></i> Edit</button></td></tr><tr><td class="t-strong">Account activation</td><td><code>account.activate</code></td><td class="small">Activate your account and set your password</td><td><span class="pill pill-green pill-dot">Active</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-pencil"></i> Edit</button></td></tr><tr><td class="t-strong">Examination scheduled</td><td><code>exam.scheduled</code></td><td class="small">@{{exam_title}} scheduled on @{{date}}</td><td><span class="pill pill-green pill-dot">Active</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-pencil"></i> Edit</button></td></tr><tr><td class="t-strong">Examination started</td><td><code>exam.started</code></td><td class="small">@{{exam_title}} is now LIVE</td><td><span class="pill pill-green pill-dot">Active</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-pencil"></i> Edit</button></td></tr><tr><td class="t-strong">Result published</td><td><code>result.published</code></td><td class="small">Your result for @{{exam_title}} is out</td><td><span class="pill pill-green pill-dot">Active</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-pencil"></i> Edit</button></td></tr><tr><td class="t-strong">Password reset</td><td><code>password.reset</code></td><td class="small">Reset your password</td><td><span class="pill pill-green pill-dot">Active</span></td><td class="text-end"><button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-pencil"></i> Edit</button></td></tr></tbody></table></div></div>
<div class="card-x"><div class="card-x-head"><h5>Recent delivery log</h5></div><div class="table-responsive"><table class="table table-x"><thead><tr><th>Recipient</th><th>Template</th><th>Sent at</th><th>Status</th></tr></thead><tbody>
<tr><td>aarav.k@gmail.com</td><td>Payment confirmation</td><td>08 Dec, 10:42 AM</td><td><span class="pill pill-green pill-dot">Delivered</span></td></tr>
<tr><td>aarav.k@gmail.com</td><td>Account activation</td><td>08 Dec, 10:42 AM</td><td><span class="pill pill-green pill-dot">Opened</span></td></tr>
<tr><td>diya.r@gmail.com</td><td>Payment confirmation</td><td>08 Dec, 09:15 AM</td><td><span class="pill pill-green pill-dot">Delivered</span></td></tr>
<tr><td>ananya.i@outlook.com</td><td>Payment failed</td><td>06 Dec, 11:31 AM</td><td><span class="pill pill-rose pill-dot">Bounced</span></td></tr>
</tbody></table></div></div>
<div class="modal fade" id="mTpl" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content" data-demo="Email template saved">
  <div class="modal-header"><h5 class="modal-title">Edit template</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><div class="mb-3"><label class="form-label">Subject</label><input class="form-control" value="Payment received: @{{invoice_no}}"></div>
  <div class="mb-2"><label class="form-label">Body</label><textarea class="form-control font-monospace small" rows="9">Dear @{{name}},

We have received your payment of @{{amount}} for the NEET Model Examination series.
Registration No.: @{{reg_no}}
Transaction ID: @{{txn_id}}

Your invoice is attached as a PDF.

Regards,
Examination Cell, Macnus NEET Academy</textarea></div>
  <small class="text-ink-3">Variables: @{{name}}, @{{reg_no}}, @{{amount}}, @{{txn_id}}, @{{invoice_no}}, @{{exam_title}}, @{{date}}</small></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="NEET.toast('Test email sent to admin@macnusneet.in','info')">Send test</button><button class="btn btn-navy">Save template</button></div>
</form></div></div>
<div class="modal fade" id="mBulk" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content" data-demo="Bulk email queued for 142 recipients" novalidate>
  <div class="modal-header"><h5 class="modal-title">Compose bulk email</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><div class="row g-3"><div class="col-md-6"><label class="form-label">Recipients</label><select class="form-select"><option>Batch 02 — 142 students</option><option>All paid students — 1,146</option><option>Pending payment — 138</option></select></div><div class="col-md-6"><label class="form-label">Template (optional)</label><select class="form-select"><option>— None —</option><option>Examination scheduled</option></select></div>
  <div class="col-12"><label class="form-label">Subject <span class="req">*</span></label><input class="form-control" required></div><div class="col-12"><label class="form-label">Message <span class="req">*</span></label><textarea class="form-control" rows="6" required></textarea></div></div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy"><i class="bi bi-send me-1"></i> Queue emails</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>

</script>
@endpush
