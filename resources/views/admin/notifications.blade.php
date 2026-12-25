@extends('layouts.admin')

@section('title', 'Notifications — TESTIFY Admin')
@section('page_title', 'Notifications')
@section('crumb', 'System')

@section('content')
<div class="page-head"><div><h4>Notifications</h4><p>Send dashboard notifications to students and review system alerts.</p></div></div>
<div class="row g-4">
  <div class="col-xl-5"><form class="card-x" id="f" novalidate>
    <div class="card-x-head"><h5>Send notification</h5></div>
    <div class="card-x-body">
      <div class="mb-3"><label class="form-label" for="to">Send to</label><select class="form-select" id="to"></select></div>
      <div class="mb-3"><label class="form-label" for="ty">Type</label><select class="form-select" id="ty"><option value="icon-megaphone ico-navy">Announcement</option><option value="icon-calendar-days ico-blue">Examination reminder</option><option value="icon-trophy ico-gold">Result</option></select></div>
      <div class="mb-3"><label class="form-label" for="ti">Title <span class="req">*</span></label><input class="form-control" id="ti" required maxlength="80"></div>
      <div class="mb-3"><label class="form-label" for="ms">Message <span class="req">*</span></label><textarea class="form-control" id="ms" rows="4" required maxlength="300"></textarea></div>
      <button class="btn btn-gold w-100"><i class="icon-send me-1"></i> Send notification</button>
    </div></form></div>
  <div class="col-xl-7"><div class="card-x h-100"><div class="card-x-head"><h5>Admin alerts</h5><button class="btn btn-ghost btn-sm" data-mark-read>Mark all read</button></div><div id="alist"></div></div></div>
  <div class="col-12"><div class="card-x"><div class="card-x-head"><h5>Sent to students</h5></div><div class="table-responsive"><table class="table table-x"><thead><tr><th>Message</th><th>Sent to</th><th>Time</th></tr></thead><tbody id="sent"></tbody></table></div></div></div>
</div>
@endsection

@push('scripts')
<script>
const a = [['icon-user-plus','ico-navy','New student registration','Aarav Krishnan (NMX26-00142) registered','2 min ago',1],['icon-credit-card','ico-green','Successful payment','₹1,499 from Diya Ramesh, pay_PQw55KqZ8rT1','18 min ago',1],['icon-octagon-x','ico-rose','Failed payment','Ananya Iyer, card declined by the bank','1 hr ago',1],['icon-radio','ico-rose','Examination activity','Model Exam 02 started for Batch 02 by Dr. S. Ramya','1 hr ago',0],['icon-send','ico-blue','Examination submission','6 students submitted Model Exam 02','5 min ago',0],['icon-megaphone','ico-violet','Result publication status','Model Exam 01 result published; 418 emails delivered','14 Dec',0],['icon-wifi-off','ico-gold','Connection issue','2 students in Batch 02 are reconnecting','3 min ago',0]];
const $ = id => document.getElementById(id), seen = () => !!(NEET.state.readAt || {}).admin;
NEET.fill($('to'), ['All students', ...NEET.batches.filter(b => b.students).map(b => b.name), 'Students with pending payment']);
function draw() {
  const rows = NEET.notes('admin').map(n => [n.icon, n.tone, NEET.esc(n.title), NEET.esc(n.text), NEET.ago(n.at), n.unread]).concat(a.map(n => [...n.slice(0, 5), n[5] && !seen()]));
  $('alist').innerHTML = rows.map(n => `<div class="notif-item ${n[5] ? 'unread' : ''}" style="padding:1rem 1.35rem"><span class="ni ${n[1]}" style="width:40px;height:40px"><i class="${n[0]}"></i></span><div class="flex-grow-1"><div class="d-flex justify-content-between gap-2"><b>${n[2]}</b><small class="text-ink-3 text-nowrap">${n[4]}</small></div><div class="text-ink-2">${n[3]}</div></div></div>`).join('');
  $('sent').innerHTML = (NEET.state.sent || []).map(n => `<tr><td><div class="t-strong">${NEET.esc(n.title)}</div><div class="small text-ink-2">${NEET.esc(n.text)}</div></td><td>${NEET.esc(n.to)}</td><td class="text-nowrap">${NEET.ago(n.at)}</td></tr>`).join('') || '<tr><td colspan="3" class="text-center text-ink-3 py-4">Nothing sent yet</td></tr>';
}
$('f').onsubmit = e => { e.preventDefault(); $('f').classList.add('was-validated'); if (!$('f').checkValidity()) return; const [icon, tone] = $('ty').value.split(' '), to = $('to').value, title = $('ti').value.trim(), text = $('ms').value.trim();
  NEET.remember('sent', [{ to, title, text, at: Date.now() }, ...(NEET.state.sent || [])].slice(0, 20)); if (['All students', NEET.batchName('B02')].includes(to)) NEET.notify('student', icon, tone, title, text);
  $('ti').value = $('ms').value = ''; $('f').classList.remove('was-validated'); draw(); NEET.toast(`Sent to: ${NEET.esc(to)}`, 'ok', 'Notification sent'); };
draw(); document.addEventListener('neet:state', draw);
</script>
@endpush
