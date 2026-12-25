@extends('layouts.student')

@section('title', 'My Registration — TESTIFY')
@section('page_title', 'My Registration')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>Registration details</h4><p>Your confirmed registration for the NEET Model Examination series.</p></div><button class="btn btn-light-navy" onclick="print()"><i class="icon-printer me-1"></i> Print acknowledgement</button></div>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card-x">
      <div class="card-x-head"><h5>Registration acknowledgement</h5><span class="pill pill-green pill-dot">Confirmed</span></div>
      <div class="card-x-body">
        <div class="row g-4">
          <div class="col-md-8">
            <dl class="kv">
              <dt>Student ID</dt><dd>STU26-00142</dd>
              <dt>Application No.</dt><dd>NMX26-00142</dd>
              <dt>Payment status</dt><dd><span class="pill pill-green pill-dot">Paid</span></dd>
              <dt>Candidate name</dt><dd>Aarav Krishnan</dd>
              <dt>Date of birth</dt><dd>22/03/2008</dd>
              <dt>Gender</dt><dd>Male</dd>
              <dt>Category</dt><dd>OBC-NCL</dd>
              <dt>Father's name</dt><dd>Krishnan R</dd>
              <dt>Mother's name</dt><dd>Lakshmi Krishnan</dd>
              <dt>Email</dt><dd>aarav.k@gmail.com</dd>
              <dt>Mobile</dt><dd>+91 98431 22014</dd>
              <dt>Address</dt><dd>14, Perundurai Road, Erode, Tamil Nadu 638011</dd>
            </dl>
          </div>
          <div class="col-md-4 text-center"><span class="avatar avatar-xl" style="background:#102D52;border-radius:12px;width:120px;height:146px">AK</span><div class="small text-ink-3 mt-2">Photograph on file</div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card-x mb-4"><div class="card-x-head"><h6>Examination enrolment</h6></div>
      <div class="card-x-body"><dl class="kv" style="grid-template-columns:110px 1fr">
        <dt>Plan</dt><dd>Model Exam Series</dd><dt>Batch</dt><dd>Batch 02 (B02)</dd><dt>Exams</dt><dd>3 included</dd><dt>Valid till</dt><dd>31 Mar 2027</dd></dl></div></div>
    <div class="card-x"><div class="card-x-head"><h6>Registration timeline</h6></div>
      <div class="card-x-body"><ul class="timeline mb-0">
        <li class="t-teal"><b>Registered</b><div class="small text-ink-3">08 Dec 2026, 10:31 AM</div></li>
        <li class="t-teal"><b>Payment verified</b><div class="small text-ink-3">08 Dec 2026, 10:42 AM</div></li>
        <li class="t-teal"><b>Account activated</b><div class="small text-ink-3">08 Dec 2026, 10:50 AM</div></li>
        <li><b>Batch assigned</b><div class="small text-ink-3">Batch 02 · 09 Dec 2026</div></li>
      </ul></div></div>
  </div>
</div>
@endsection
