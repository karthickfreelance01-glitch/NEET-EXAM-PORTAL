@extends('layouts.student')

@section('title', 'Notifications — Macnus NEET')
@section('page_title', 'Notifications')
@section('crumb', 'Student')

@section('content')
<div class="card-x" style="max-width:880px">
  <div class="card-x-head"><h5>All notifications</h5><button class="btn btn-ghost btn-sm" data-toast="All notifications marked as read"><i class="bi bi-check2-all me-1"></i> Mark all as read</button></div>
  <div id="nlist"></div>
</div>
@endsection

@push('scripts')
<script>
const items = [
  ['bi-broadcast','ico-rose','Examination started','NEET Model Examination 02 is now LIVE for Batch 02. Go to Live Exam to begin.','Today, 2:00 PM',1],
  ['bi-calendar-event','ico-teal','Examination scheduled','NEET Model Examination 04 is scheduled for 21 Dec 2026 at 2:00 PM.','Today, 12:45 PM',1],
  ['bi-people','ico-navy','Batch assigned','You have been assigned to Batch 02 for the Model Examination series.','09 Dec 2026',1],
  ['bi-check2-circle','ico-green','Payment successful','₹1,499 received. Invoice INV-2026-0142 has been emailed to you.','08 Dec 2026',0],
  ['bi-person-check','ico-navy','Registration successful','Welcome! Your registration number is NMX26-00142.','08 Dec 2026',0],
  ['bi-trophy','ico-violet','Result published','The result of NEET Model Examination 03 is published. Download your scorecard.','30 Nov 2026',0],
  ['bi-flag','ico-gold','Examination completed','NEET Model Examination 03 has ended. Your answers were submitted.','28 Nov 2026',0],
  ['bi-stop-circle','ico-rose','Examination stopped','The administrator paused Model Exam 03 for 5 minutes. Your answers were saved.','28 Nov 2026',0]
];
nlist.innerHTML = items.map(n => `<div class="notif-item ${n[5]?'unread':''}" style="padding:1rem 1.35rem"><span class="ni ${n[1]}" style="width:42px;height:42px"><i class="bi ${n[0]}"></i></span><div class="flex-grow-1"><div class="d-flex justify-content-between gap-2"><b>${n[2]}</b><small class="text-ink-3 text-nowrap">${n[4]}</small></div><div class="text-ink-2">${n[3]}</div></div>${n[5]?'<span class="status-orb" style="background:var(--navy-500);width:9px;height:9px;margin-top:6px"></span>':''}</div>`).join('');
</script>
@endpush
