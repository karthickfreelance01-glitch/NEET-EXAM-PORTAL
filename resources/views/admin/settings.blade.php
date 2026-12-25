@extends('layouts.admin')

@section('title', 'Settings — TESTIFY Admin')
@section('page_title', 'Settings')
@section('crumb', 'System')

@section('content')
<div class="page-head"><div><h4>Settings</h4><p>Institution details, payment gateway, email, examinations and admin users.</p></div></div>
<div class="row g-4">
  <div class="col-lg-3"><div class="card-x p-2"><div class="nav flex-column nav-pills" role="tablist">
    <button class="sb-link set-link active" data-bs-toggle="pill" data-bs-target="#s1"><i class="icon-building-2"></i> Institution</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s2"><i class="icon-credit-card"></i> Razorpay</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s3"><i class="icon-mail"></i> SMTP email</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s4"><i class="icon-sliders-horizontal"></i> Examination rules</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s5"><i class="icon-user-cog"></i> Admin users</button>
  </div></div></div>
  <div class="col-lg-9"><div class="tab-content">
    <form class="tab-pane fade show active card-x" id="s1" data-keep="institution" data-demo="Institution settings saved"><div class="card-x-head"><h5>Institution details</h5></div><div class="card-x-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-label">Institution name</label><input class="form-control" value="{{ config('neet.org.name') }}"></div>
      <div class="col-md-6"><label class="form-label">Portal title</label><input class="form-control" value="NEET Model Examination"></div>
      <div class="col-md-6"><label class="form-label">Support email</label><input class="form-control" value="{{ config('neet.org.email') }}"></div>
      <div class="col-md-6"><label class="form-label">Support phone</label><input class="form-control" value="{{ config('neet.org.phone') }}"></div>
      <div class="col-md-6"><label class="form-label">GSTIN</label><input class="form-control" value="{{ config('neet.org.gstin') }}"></div>
      <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" rows="2">{{ config('neet.org.address') }}</textarea></div>
      <div class="col-12 text-end"><button class="btn btn-navy">Save</button></div></div></div></form>
    <form class="tab-pane fade card-x" id="s2" data-keep="razorpay" data-demo="Razorpay settings saved"><div class="card-x-head"><h5>Razorpay payment gateway</h5><span class="pill pill-gold pill-dot">Test mode</span></div><div class="card-x-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-label">Mode</label><select class="form-select"><option>Test</option><option>Live</option></select></div>
      <div class="col-md-6"><label class="form-label">Key ID</label><input class="form-control" placeholder="rzp_test_xxxxxxxx"></div>
      <div class="col-md-6"><label class="form-label">Key secret</label><input type="password" class="form-control" autocomplete="new-password" placeholder="Not shown"></div>
      <div class="col-md-6"><label class="form-label">Webhook secret</label><input type="password" class="form-control" autocomplete="new-password" placeholder="Not shown"></div>
      <div class="col-12"><label class="form-label">Webhook URL</label><input class="form-control" value="{{ url('/webhooks/razorpay') }}" readonly></div>
      <div class="col-md-4"><label class="form-label">Single exam fee (₹)</label><input class="form-control" value="999"></div>
      <div class="col-md-4"><label class="form-label">Series fee (₹)</label><input class="form-control" value="1499"></div>
      <div class="col-md-4"><label class="form-label">Complete fee (₹)</label><input class="form-control" value="2499"></div>
      <div class="col-12 text-end"><button class="btn btn-navy">Save</button></div></div></div></form>
    <form class="tab-pane fade card-x" id="s3" data-keep="smtp" data-demo="SMTP settings saved"><div class="card-x-head"><h5>SMTP email</h5></div><div class="card-x-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-label">SMTP host</label><input class="form-control" value="smtp.hostinger.com"></div>
      <div class="col-md-3"><label class="form-label">Port</label><input class="form-control" value="465"></div>
      <div class="col-md-3"><label class="form-label">Encryption</label><select class="form-select"><option>SSL</option><option>TLS</option></select></div>
      <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" value="{{ config('neet.org.email') }}"></div>
      <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" autocomplete="new-password" placeholder="Not shown"></div>
      <div class="col-md-6"><label class="form-label">From name</label><input class="form-control" value="TESTIFY Exam Cell"></div>
      <div class="col-12 d-flex justify-content-end gap-2"><button type="button" class="btn btn-ghost" id="test">Send test email</button><button class="btn btn-navy">Save</button></div></div></div></form>
    <form class="tab-pane fade card-x" id="s4" data-keep="rules" data-demo="Examination rules saved"><div class="card-x-head"><h5>Default examination rules</h5></div><div class="card-x-body"><div class="row g-3">
      <div class="col-md-4"><label class="form-label">Default duration (min)</label><input class="form-control" value="200"></div>
      <div class="col-md-4"><label class="form-label">Positive marks</label><input class="form-control" value="4"></div>
      <div class="col-md-4"><label class="form-label">Negative marks</label><input class="form-control" value="1"></div>
      <div class="col-md-6"><label class="form-label">Auto-save interval</label><select class="form-select"><option>On every answer</option><option>Every 15 seconds</option></select></div>
      <div class="col-md-6"><label class="form-label">Max tab-switch warnings</label><input class="form-control" value="3"></div>
      <div class="col-12 d-grid gap-2">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="r1"><label class="form-check-label" for="r1">Allow resume after an admin stop</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="r2"><label class="form-check-label" for="r2">Auto-submit when server time ends</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="r3"><label class="form-check-label" for="r3">Require result approval before publishing</label></div>
      </div>
      <div class="col-12 text-end"><button class="btn btn-navy">Save</button></div></div></div></form>
    <div class="tab-pane fade card-x" id="s5"><div class="card-x-head"><h5>Admin users</h5><button class="btn btn-navy btn-sm" id="inv"><i class="icon-plus me-1"></i> Add admin</button></div>
      <div class="table-responsive"><table class="table table-x"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Last login</th><th></th></tr></thead><tbody id="users"></tbody></table></div></div>
  </div></div>
</div>
<div class="modal fade" id="mU" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="fU" novalidate>
  <div class="modal-header"><h5 class="modal-title" id="uT"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div class="mb-3"><label class="form-label" for="uN">Name <span class="req">*</span></label><input class="form-control" id="uN" required></div><div class="mb-3"><label class="form-label" for="uE">Email <span class="req">*</span></label><input type="email" class="form-control" id="uE" required></div>
    <label class="form-label" for="uR">Role</label><select class="form-select" id="uR"><option>Super admin</option><option>Exam controller</option><option>Accounts</option><option>Question editor</option></select></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost me-auto text-danger" id="uD">Remove</button><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id), box = on => bootstrap.Modal.getOrCreateInstance($('mU'))[on ? 'show' : 'hide'](); let cur = null;
const users = NEET.collection('admins', [{ id: 'a1', name: 'Dr. S. Ramya', email: 'ramya@testify.in', role: 'Super admin', last: 'Now' }, { id: 'a2', name: 'M. Karthikeyan', email: 'karthi@testify.in', role: 'Exam controller', last: 'Today' }, { id: 'a3', name: 'P. Vasanthi', email: 'accounts@testify.in', role: 'Accounts', last: 'Yesterday' }], 'id');
function draw() { $('users').innerHTML = users.all().map(u => `<tr><td><div class="user-cell">${NEET.avatar(u.name)}<b>${NEET.esc(u.name)}</b></div></td><td>${NEET.esc(u.email)}</td><td><span class="pill pill-navy">${u.role}</span></td><td>${u.last}</td><td class="text-end"><button class="btn btn-ghost btn-sm" data-u="${u.id}">Edit</button></td></tr>`).join(''); $('users').querySelectorAll('[data-u]').forEach(b => b.onclick = () => edit(users.all().find(u => u.id === b.dataset.u))); }
function edit(u) { cur = u; $('fU').reset(); $('fU').classList.remove('was-validated'); $('uT').textContent = u ? 'Edit admin' : 'Add admin'; if (u) { $('uN').value = u.name; $('uE').value = u.email; $('uR').value = u.role; } $('uD').hidden = !u || u.id === 'a1'; box(true); }
$('inv').onclick = () => edit(null);
$('fU').onsubmit = e => { e.preventDefault(); $('fU').classList.add('was-validated'); if (!$('fU').checkValidity()) return; const id = cur ? cur.id : 'a' + Date.now(), v = { id, name: $('uN').value.trim(), email: $('uE').value.trim(), role: $('uR').value }; if (!cur) { v.last = 'Not yet'; NEET.mail(v.email, 'Admin invitation'); } users.save(id, v); box(false); draw(); NEET.toast(cur ? 'Admin details saved' : `${NEET.esc(v.name)} is added`); };
$('uD').onclick = () => { users.remove(cur.id); box(false); draw(); NEET.toast('Admin removed', 'err'); };
$('test').onclick = () => { NEET.mail('{{ config('neet.org.email') }}', 'SMTP test'); NEET.toast('Test email added to the email queue'); };
draw();
</script>
@endpush
