@extends('layouts.admin')

@section('title', 'Settings — Macnus NEET Admin')
@section('page_title', 'Settings')
@section('crumb', 'System')

@section('content')
<div class="page-head"><div><h4>Settings</h4><p>Institution details, payment gateway, email, examinations and admin users.</p></div></div>
<div class="row g-4">
  <div class="col-lg-3"><div class="card-x p-2"><div class="nav flex-column nav-pills" role="tablist">
    <button class="sb-link set-link active" data-bs-toggle="pill" data-bs-target="#s1"><i class="bi bi-building"></i> Institution</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s2"><i class="bi bi-credit-card"></i> Razorpay</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s3"><i class="bi bi-envelope"></i> SMTP email</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s4"><i class="bi bi-sliders"></i> Examination rules</button>
    <button class="sb-link set-link" data-bs-toggle="pill" data-bs-target="#s5"><i class="bi bi-person-gear"></i> Admin users</button>
  </div></div></div>
  <div class="col-lg-9"><div class="tab-content">
    <form class="tab-pane fade show active card-x" id="s1" data-demo="Institution settings saved"><div class="card-x-head"><h5>Institution details</h5></div><div class="card-x-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-label">Institution name</label><input class="form-control" value="Macnus NEET Academy"></div>
      <div class="col-md-6"><label class="form-label">Portal title</label><input class="form-control" value="NEET Model Examination"></div>
      <div class="col-md-6"><label class="form-label">Support email</label><input class="form-control" value="exams@macnusneet.in"></div>
      <div class="col-md-6"><label class="form-label">Support phone</label><input class="form-control" value="+91 98765 43210"></div>
      <div class="col-md-6"><label class="form-label">GSTIN</label><input class="form-control" value="33ABCDE1234F1Z5"></div>
      <div class="col-md-6"><label class="form-label">Logo</label><input type="file" class="form-control"></div>
      <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" rows="2">2nd Floor, Gandhi Road, Erode, Tamil Nadu 638001</textarea></div>
      <div class="col-12 text-end"><button class="btn btn-navy">Save</button></div></div></div></form>
    <form class="tab-pane fade card-x" id="s2" data-demo="Razorpay settings saved"><div class="card-x-head"><h5>Razorpay payment gateway</h5><span class="pill pill-green pill-dot">Connected</span></div><div class="card-x-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-label">Mode</label><select class="form-select"><option>Test</option><option>Live</option></select></div>
      <div class="col-md-6"><label class="form-label">Key ID</label><input class="form-control" placeholder="rzp_test_xxxxxxxx"></div>
      <div class="col-md-6"><label class="form-label">Key secret</label><input type="password" class="form-control" placeholder="Stored in .env"></div>
      <div class="col-md-6"><label class="form-label">Webhook secret</label><input type="password" class="form-control" placeholder="Stored in .env"></div>
      <div class="col-12"><label class="form-label">Webhook URL</label><input class="form-control" value="https://yourdomain.com/webhooks/razorpay" readonly></div>
      <div class="col-md-4"><label class="form-label">Single exam fee (₹)</label><input class="form-control" value="999"></div>
      <div class="col-md-4"><label class="form-label">Series fee (₹)</label><input class="form-control" value="1499"></div>
      <div class="col-md-4"><label class="form-label">Complete fee (₹)</label><input class="form-control" value="2499"></div>
      <div class="col-12 text-end"><button class="btn btn-navy">Save</button></div></div></div></form>
    <form class="tab-pane fade card-x" id="s3" data-demo="SMTP settings saved"><div class="card-x-head"><h5>SMTP email</h5></div><div class="card-x-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-label">SMTP host</label><input class="form-control" value="smtp.hostinger.com"></div>
      <div class="col-md-3"><label class="form-label">Port</label><input class="form-control" value="465"></div>
      <div class="col-md-3"><label class="form-label">Encryption</label><select class="form-select"><option>SSL</option><option>TLS</option></select></div>
      <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" value="exams@macnusneet.in"></div>
      <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" value="password"></div>
      <div class="col-md-6"><label class="form-label">From name</label><input class="form-control" value="Macnus NEET Exam Cell"></div>
      <div class="col-12 d-flex justify-content-end gap-2"><button type="button" class="btn btn-ghost" onclick="NEET.toast('Test email sent','info')">Send test email</button><button class="btn btn-navy">Save</button></div></div></div></form>
    <form class="tab-pane fade card-x" id="s4" data-demo="Examination rules saved"><div class="card-x-head"><h5>Default examination rules</h5></div><div class="card-x-body"><div class="row g-3">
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
    <div class="tab-pane fade card-x" id="s5"><div class="card-x-head"><h5>Admin users</h5><button class="btn btn-navy btn-sm" data-toast="Invitation sent"><i class="bi bi-plus-lg"></i> Invite admin</button></div>
      <div class="table-responsive"><table class="table table-x"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Last login</th><th></th></tr></thead><tbody>
      <tr><td><div class="user-cell"><span class="avatar" style="background:#0fa89a">SR</span><b>Dr. S. Ramya</b></div></td><td>ramya@macnusneet.in</td><td><span class="pill pill-violet">Super admin</span></td><td>Today, 1:30 PM</td><td></td></tr>
      <tr><td><div class="user-cell"><span class="avatar" style="background:#123274">MK</span><b>M. Karthikeyan</b></div></td><td>karthi@macnusneet.in</td><td><span class="pill pill-navy">Exam controller</span></td><td>Today, 11:02 AM</td><td class="text-end"><button class="btn btn-ghost btn-sm">Edit</button></td></tr>
      <tr><td><div class="user-cell"><span class="avatar" style="background:#c98500">PV</span><b>P. Vasanthi</b></div></td><td>accounts@macnusneet.in</td><td><span class="pill pill-teal">Accounts</span></td><td>Yesterday</td><td class="text-end"><button class="btn btn-ghost btn-sm">Edit</button></td></tr>
      </tbody></table></div></div>
  </div></div>
</div>
@endsection

@push('scripts')
<script>

</script>
@endpush
