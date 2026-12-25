@extends('layouts.student')

@section('title', 'Notifications — TESTIFY')
@section('page_title', 'Notifications')
@section('crumb', 'Student')

@section('content')
<div class="card-x" style="max-width:880px">
  <div class="card-x-head"><h5>All notifications</h5><button class="btn btn-ghost btn-sm" data-mark-read><i class="icon-check-check me-1"></i> Mark all as read</button></div>
  <div id="nlist"></div>
</div>
@endsection

@push('scripts')
<script>
const items = [
  ['icon-radio','ico-rose','Examination started','NEET Model Examination 02 is now LIVE for Batch 02. Go to Live Exam to begin.','Today, 2:00 PM',1],
  ['icon-calendar-clock','ico-teal','Examination scheduled','NEET Model Examination 04 is scheduled for 17 Jan 2027 at 2:00 PM.','Today, 12:45 PM',1],
  ['icon-users','ico-navy','Batch assigned','You have been assigned to Batch 02 for the Model Examination series.','09 Dec 2026',1],
  ['icon-circle-check','ico-green','Payment successful','₹1,499 received. Invoice INV-2026-0142 has been emailed to you.','08 Dec 2026',0],
  ['icon-user-check','ico-navy','Registration successful','Welcome! Your Student ID is STU26-00142 and your application number is NMX26-00142.','08 Dec 2026',0],
  ['icon-trophy','ico-violet','Result published','The result of NEET Model Examination 01 is published. Download your scorecard.','14 Dec 2026',0],
  ['icon-flag','ico-gold','Examination completed','NEET Model Examination 01 has ended. Your answers were submitted.','12 Dec 2026',0],
  ['icon-circle-stop','ico-rose','Examination stopped','The administrator paused Model Exam 01 for 5 minutes. Your answers were saved.','12 Dec 2026',0]
];
const seen = !!(NEET.state.readAt || {}).student;
const rows = () => NEET.notes('student').map(n => [n.icon, n.tone, NEET.esc(n.title), NEET.esc(n.text), NEET.ago(n.at), n.unread]).concat(items.map(n => [...n.slice(0, 5), n[5] && !seen]));
const draw = () => nlist.innerHTML = rows().map(n => `<div class="notif-item ${n[5]?'unread':''}" style="padding:1rem 1.35rem"><span class="ni ${n[1]}" style="width:42px;height:42px"><i class="${n[0]}"></i></span><div class="flex-grow-1"><div class="d-flex justify-content-between gap-2"><b>${n[2]}</b><small class="text-ink-3 text-nowrap">${n[4]}</small></div><div class="text-ink-2">${n[3]}</div></div></div>`).join('');
draw(); document.addEventListener('neet:state', draw);
</script>
@endpush
