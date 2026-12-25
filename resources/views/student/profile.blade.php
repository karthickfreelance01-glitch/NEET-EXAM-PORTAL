@extends('layouts.student')

@section('title', 'My Profile — TESTIFY')
@section('page_title', 'My Profile')
@section('crumb', 'Student')

@section('content')
<div class="row g-4">
  <div class="col-lg-4">
    <div class="card-x text-center p-4">
      <span class="avatar avatar-xl mx-auto mb-3" data-photo style="background:#102D52">AK</span>
      <h5 class="mb-0">Aarav Krishnan</h5>
      <div class="text-ink-3 small mb-3">STU26-00142, application NMX26-00142</div>
      <div class="d-flex justify-content-center gap-2 mb-4"><span class="pill pill-green pill-dot">Active</span><span class="pill pill-navy">Batch 02</span></div>
      <label class="btn btn-light-navy btn-sm w-100"><i class="icon-camera me-1"></i> Change photograph<input type="file" class="d-none" id="photo" accept="image/jpeg,image/png"></label>
      <hr>
      <dl class="kv text-start" style="grid-template-columns:110px 1fr">
        <dt>Registered</dt><dd>08 Dec 2026</dd><dt>Plan</dt><dd>Model Exam Series</dd><dt>Last login</dt><dd>Today, 1:48 PM</dd>
      </dl>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card-x">
      <ul class="nav nav-tabs-x px-3" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#t1">Personal details</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#t2">Contact and address</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#security">Security</button></li>
      </ul>
      <div class="tab-content card-x-body">
        <form class="tab-pane fade show active" id="t1" data-keep="me1" data-demo="Profile updated successfully" novalidate>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Student name</label><input class="form-control" value="Aarav Krishnan" readonly><small class="text-ink-3">Contact support to change your name</small></div>
            <div class="col-md-6"><label class="form-label">Date of birth</label><input type="date" class="form-control" value="2008-03-22" readonly></div>
            <div class="col-md-6"><label class="form-label">Gender</label><select class="form-select"><option selected>Male</option><option>Female</option><option>Transgender</option></select></div>
            <div class="col-md-6"><label class="form-label">Category</label><select class="form-select"><option>General</option><option selected>OBC-NCL</option><option>SC</option><option>ST</option><option>EWS</option></select></div>
            <div class="col-md-6"><label class="form-label">Father's name</label><input class="form-control" value="Krishnan R"></div>
            <div class="col-md-6"><label class="form-label">Mother's name</label><input class="form-control" value="Lakshmi Krishnan"></div>
            <div class="col-12 text-end"><button class="btn btn-navy">Save changes</button></div>
          </div>
        </form>
        <form class="tab-pane fade" id="t2" data-keep="me2" data-demo="Contact details updated" novalidate>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="aarav.k@gmail.com"></div>
            <div class="col-md-6"><label class="form-label">Mobile</label><input class="form-control" value="9843122014"></div>
            <div class="col-md-6"><label class="form-label">State</label><select class="form-select"><option selected>Tamil Nadu</option><option>Kerala</option><option>Karnataka</option></select></div>
            <div class="col-md-6"><label class="form-label">City</label><input class="form-control" value="Erode"></div>
            <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" rows="3">14, Perundurai Road, Erode, Tamil Nadu 638011</textarea></div>
            <div class="col-12 text-end"><button class="btn btn-navy">Save changes</button></div>
          </div>
        </form>
        <form class="tab-pane fade" id="security" novalidate>
          <div class="row g-3" style="max-width:480px">
            <div class="col-12"><label class="form-label">Current password</label><input type="password" class="form-control" required></div>
            <div class="col-12"><label class="form-label">New password</label><input type="password" class="form-control" required minlength="8" id="p1"></div>
            <div class="col-12"><label class="form-label">Confirm new password</label><input type="password" class="form-control" required minlength="8" id="p2"></div>
            <div class="col-12"><button class="btn btn-navy">Update password</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
photo.onchange = () => { const x = photo.files[0]; if (x) NEET.shrink(x, 360, d => { NEET.remember('photo', d); location.reload(); }); };
security.onsubmit = e => { e.preventDefault(); security.classList.add('was-validated'); if (!security.checkValidity()) return NEET.toast('Use at least 8 characters for the new password.', 'err'); if (p1.value !== p2.value) return NEET.toast('The two new passwords are not the same.', 'err'); security.reset(); security.classList.remove('was-validated'); NEET.toast('Password changed'); };
if (location.hash === '#security') document.addEventListener('neet:ready', () => bootstrap.Tab.getOrCreateInstance(document.querySelector('[data-bs-target="#security"]')).show());
</script>
@endpush
