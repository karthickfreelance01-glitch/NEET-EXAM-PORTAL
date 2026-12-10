@extends('layouts.admin')

@section('title', 'Notifications — Macnus NEET Admin')
@section('page_title', 'Notifications')
@section('crumb', 'Communication')

@section('content')
<div class="page-head"><div><h4>Notifications</h4><p>Send dashboard notifications to students and review system alerts.</p></div></div>
<div class="row g-4">
  <div class="col-xl-5"><form class="card-x" data-demo="Notification sent to dashboards in real time" novalidate>
    <div class="card-x-head"><h5>Send notification</h5></div>
    <div class="card-x-body">
      <div class="mb-3"><label class="form-label">Audience</label><select class="form-select"><option>All students</option><option>Batch 01</option><option>Batch 02</option><option>Batch 03</option><option>Students with pending payment</option></select></div>
      <div class="mb-3"><label class="form-label">Type</label><select class="form-select"><option>Examination scheduled</option><option>Examination reminder</option><option>Result published</option><option>General announcement</option></select></div>
      <div class="mb-3"><label class="form-label">Title <span class="req">*</span></label><input class="form-control" required value="Model Exam 04 scheduled"></div>
      <div class="mb-3"><label class="form-label">Message <span class="req">*</span></label><textarea class="form-control" rows="4" required>NEET Model Examination 04 is scheduled for 21 Dec 2026 at 2:00 PM. Please read the instructions on your dashboard.</textarea></div>
      <div class="d-flex flex-wrap gap-3 mb-3"><div class="form-check"><input class="form-check-input" type="checkbox" checked id="n1"><label class="form-check-label small" for="n1">Dashboard (real-time)</label></div><div class="form-check"><input class="form-check-input" type="checkbox" id="n2"><label class="form-check-label small" for="n2">Also send email</label></div></div>
      <button class="btn btn-navy w-100"><i class="bi bi-send me-1"></i> Send notification</button>
    </div></form></div>
  <div class="col-xl-7"><div class="card-x h-100"><div class="card-x-head"><h5>Admin alerts</h5><button class="btn btn-ghost btn-sm" data-toast="All alerts marked as read">Mark all read</button></div><div id="alist"></div></div></div>
</div>
@endsection

@push('scripts')
<script>
const a = [['bi-person-plus','ico-navy','New student registration','Aarav Krishnan (NMX26-00142) registered','2 min ago',1],['bi-credit-card','ico-green','Successful payment','₹1,499 from Diya Ramesh — pay_PQw55KqZ8rT1','18 min ago',1],['bi-x-octagon','ico-rose','Failed payment','Ananya Iyer — card declined by bank','1 hr ago',1],['bi-broadcast','ico-rose','Examination activity','Model Exam 02 started for Batch 02 by Dr. S. Ramya','1 hr ago',0],['bi-send-check','ico-teal','Examination submission','6 students submitted Model Exam 02','5 min ago',0],['bi-megaphone','ico-violet','Result publication status','Model Exam 03 result published; 121 emails delivered','30 Nov',0],['bi-wifi-off','ico-gold','Connection issue','2 students in Batch 02 are reconnecting','3 min ago',0]];
alist.innerHTML = a.map(n => `<div class="notif-item ${n[5]?'unread':''}" style="padding:1rem 1.35rem"><span class="ni ${n[1]}" style="width:40px;height:40px"><i class="bi ${n[0]}"></i></span><div class="flex-grow-1"><div class="d-flex justify-content-between"><b>${n[2]}</b><small class="text-ink-3">${n[4]}</small></div><div class="text-ink-2">${n[3]}</div></div></div>`).join('');
</script>
@endpush
