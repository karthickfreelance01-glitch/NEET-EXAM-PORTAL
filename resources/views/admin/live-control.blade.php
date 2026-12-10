@extends('layouts.admin')

@section('title', 'Live Exam Control — Macnus NEET Admin')
@section('page_title', 'Live Exam Control')
@section('crumb', 'Examinations')

@section('content')
<div class="page-head">
  <div><h4>Real-time examination control centre</h4><p>Start, stop, resume and end examinations for each batch. All timing comes from the server.</p></div>
  <div class="d-flex gap-2">
    <select class="form-select" id="selExam" style="width:auto"><option>NEET Model Examination 02</option><option>NEET Model Examination 01</option></select>
    <select class="form-select" id="selBatch" style="width:auto"><option>Batch 02 (B02)</option><option>Batch 01 (B01)</option></select>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-xl-5">
    <div class="card-x h-100">
      <div class="card-x-head"><h5>Examination status</h5><span id="statusPill"></span></div>
      <div class="card-x-body">
        <div class="text-center py-3">
          <div class="ls-up text-ink-3 mb-2" id="timerLbl">Server time remaining</div>
          <div class="big-timer" id="bigTimer">02:41:18</div>
          <div class="small text-ink-3 mt-2" id="timerSub">Scheduled 2:00 PM – 5:20 PM · Started 2:00:04 PM</div>
        </div>
        <div class="progress my-3" style="height:8px"><div class="progress-bar bg-navy-grad" id="timeBar" style="width:19.5%"></div></div>
        <dl class="kv mb-0" style="grid-template-columns:140px 1fr">
          <dt>Examination</dt><dd>NEET Model Examination 02</dd>
          <dt>Batch</dt><dd>Batch 02 · 142 students</dd>
          <dt>Questions</dt><dd>180 · 720 marks · +4 / −1</dd>
          <dt>Resume allowed</dt><dd><span class="pill pill-green">Yes</span></dd>
        </dl>
      </div>
    </div>
  </div>
  <div class="col-xl-7">
    <div class="card-x h-100">
      <div class="card-x-head"><h5>Admin controls</h5><small class="text-ink-3"><i class="bi bi-shield-lock"></i> Each action is recorded in the audit log</small></div>
      <div class="card-x-body">
        <div class="row g-3">
          <div class="col-6 col-md-4"><button class="control-btn cb-start" id="bStart"><i class="bi bi-play-circle-fill"></i>START EXAM<small>Go live for batch</small></button></div>
          <div class="col-6 col-md-4"><button class="control-btn cb-stop" id="bStop"><i class="bi bi-stop-circle-fill"></i>STOP EXAM<small>Lock answering now</small></button></div>
          <div class="col-6 col-md-4"><button class="control-btn cb-resume" id="bResume"><i class="bi bi-arrow-clockwise"></i>RESUME EXAM<small>If permitted</small></button></div>
          <div class="col-6 col-md-6"><button class="control-btn cb-end" id="bEnd"><i class="bi bi-flag-fill"></i>END EXAM<small>Close & auto-submit all</small></button></div>
          <div class="col-12 col-md-6"><button class="control-btn cb-publish" id="bPublish"><i class="bi bi-megaphone-fill"></i>PUBLISH RESULT<small>After review & approval</small></button></div>
        </div>
        <div class="bg-soft rounded-3 p-3 mt-3 small text-ink-2"><i class="bi bi-info-circle text-navy me-1"></i> <b>STOP</b> locks only this examination for the selected batch. Students stay logged in and can keep using their dashboards.</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-people"></i></span><div><div class="lbl">Assigned</div><div class="val">142</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-teal"><i class="bi bi-pencil-square"></i></span><div><div class="lbl">Attempting now</div><div class="val" id="sAtt">131</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-send-check"></i></span><div><div class="lbl">Submitted</div><div class="val" id="sSub">6</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-gold"><i class="bi bi-person-dash"></i></span><div><div class="lbl">Not started</div><div class="val">5</div></div></div></div>
</div>

<div class="row g-4">
  <div class="col-xl-7">
    <div class="card-x h-100"><div class="card-x-head"><h5>Batch progress</h5><a href="{{ route('admin.monitoring') }}" class="small fw-600">Open full monitor <i class="bi bi-arrow-right"></i></a></div>
      <div class="card-x-body">
        <div class="mb-3"><div class="d-flex justify-content-between small mb-1"><span>Average questions answered</span><b>38 / 180</b></div><div class="progress" style="height:8px"><div class="progress-bar bg-teal" style="width:21%"></div></div></div>
        <div class="row g-3 small">
          <div class="col-md-3 col-6"><div class="bg-soft rounded-3 p-3"><div class="text-ink-3">Physics</div><b class="fs-5">14.2</b> <span class="text-ink-3">avg ans.</span></div></div>
          <div class="col-md-3 col-6"><div class="bg-soft rounded-3 p-3"><div class="text-ink-3">Chemistry</div><b class="fs-5">9.8</b> <span class="text-ink-3">avg ans.</span></div></div>
          <div class="col-md-3 col-6"><div class="bg-soft rounded-3 p-3"><div class="text-ink-3">Botany</div><b class="fs-5">8.1</b> <span class="text-ink-3">avg ans.</span></div></div>
          <div class="col-md-3 col-6"><div class="bg-soft rounded-3 p-3"><div class="text-ink-3">Zoology</div><b class="fs-5">5.9</b> <span class="text-ink-3">avg ans.</span></div></div>
        </div>
        <div class="d-flex gap-3 flex-wrap mt-4 small">
          <span><i class="bi bi-wifi text-success"></i> 129 connected</span><span><i class="bi bi-wifi-off text-danger"></i> 2 reconnecting</span><span><i class="bi bi-exclamation-triangle text-warning"></i> 3 tab-switch warnings</span>
        </div>
      </div></div>
  </div>
  <div class="col-xl-5">
    <div class="card-x h-100"><div class="card-x-head"><h5>Live activity log</h5><span class="pill pill-teal pill-dot">Streaming</span></div>
      <div class="card-x-body pt-2"><div class="log-feed" id="log"></div></div></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let st = 'LIVE', left = 2*3600+41*60+18, total = 200*60;
const now = () => new Date().toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
const fmt = s => [Math.floor(s/3600),Math.floor(s%3600/60),s%60].map(n=>String(n).padStart(2,'0')).join(':');
function log(icon, cls, msg){ document.getElementById('log').insertAdjacentHTML('afterbegin', `<div class="lf fade-up"><time>${now()}</time><i class="bi ${icon} ${cls}"></i><span>${msg}</span></div>`); }
[['bi-send-check','text-success','Diya Ramesh (NMX26-00141) submitted the examination'],['bi-wifi-off','text-danger','Mohammed Irfan disconnected; answers saved (38)'],['bi-wifi','text-success','Mohammed Irfan reconnected and resumed at Q39'],['bi-exclamation-triangle','text-warning','Tab switch detected: Harish Kumar (warning 1/3)'],['bi-box-arrow-in-right','text-navy','Sneha Venkatesh entered the examination'],['bi-play-circle','text-success','<b>Admin started</b> Model Exam 02 for Batch 02']].forEach(l=>log(...l));

function paint(){
  const map = { 'SCHEDULED':['pill-teal pill-dot','Scheduled'], 'LIVE':['pill-live','LIVE'], 'STOPPED':['pill-rose pill-dot','Stopped'], 'ENDED':['pill-navy pill-dot','Ended · Evaluated'], 'PUBLISHED':['pill-violet pill-dot','Result published'] };
  statusPill.innerHTML = `<span class="pill ${map[st][0]}">${map[st][1]}</span>`;
  bStart.disabled = st !== 'SCHEDULED'; bStop.disabled = st !== 'LIVE'; bResume.disabled = st !== 'STOPPED';
  bEnd.disabled = !['LIVE','STOPPED'].includes(st); bPublish.disabled = st !== 'ENDED';
  timerLbl.textContent = st === 'STOPPED' ? 'Paused — time remaining' : st === 'LIVE' ? 'Server time remaining' : 'Examination closed';
  if (['ENDED','PUBLISHED'].includes(st)) bigTimer.textContent = '00:00:00';
}
setInterval(() => { if (st !== 'LIVE') return; left--; bigTimer.textContent = fmt(left); timeBar.style.width = ((total-left)/total*100).toFixed(1)+'%';
  if (Math.random() < .08) { sSub.textContent = +sSub.textContent+1; sAtt.textContent = +sAtt.textContent-1; log('bi-send-check','text-success','A student in Batch 02 submitted the examination'); } }, 1000);

bStart.onclick = () => NEET.confirm({ title:'Start examination?', text:'The examination will go <b>LIVE</b> for Batch 02 right away and every assigned student will be notified.', ok:'Start exam', cls:'btn-teal', icon:'bi-play-circle', iconCls:'ico-green' }, () => { st='LIVE'; paint(); log('bi-play-circle','text-success','<b>Admin started</b> the examination'); NEET.toast('Examination is LIVE. 142 students notified.'); });
bStop.onclick = () => NEET.confirm({ title:'Stop examination now?', text:'Answering will be <b>locked immediately</b> for all 131 active students in Batch 02. Saved answers are kept. Students stay logged in.', ok:'Stop exam', cls:'btn-danger', icon:'bi-stop-circle', iconCls:'ico-rose' }, () => { st='STOPPED'; paint(); log('bi-stop-circle','text-danger','<b>Admin stopped</b> the examination; answers locked & saved'); NEET.toast('Examination stopped. Students have been notified.', 'warn'); });
bResume.onclick = () => NEET.confirm({ title:'Resume examination?', text:`Students will continue with <b>${fmt(left)}</b> remaining on the server clock.`, ok:'Resume exam', cls:'btn-gold', icon:'bi-arrow-clockwise', iconCls:'ico-gold' }, () => { st='LIVE'; paint(); log('bi-arrow-clockwise','text-warning','<b>Admin resumed</b> the examination'); NEET.toast('Examination resumed.'); });
bEnd.onclick = () => NEET.confirm({ title:'End examination?', text:'Every unsubmitted attempt will be <b>auto-submitted</b> and automatic evaluation will start. This cannot be undone.', ok:'End & evaluate', cls:'btn-navy', icon:'bi-flag', iconCls:'ico-navy' }, () => { st='ENDED'; paint(); log('bi-flag','text-navy','<b>Admin ended</b> the examination; 142 attempts evaluated'); NEET.toast('Examination ended. Results calculated and ready for review.', 'ok', 'Evaluation complete'); });
bPublish.onclick = () => location.href = '{{ route('admin.results') }}';
paint();
</script>
@endpush
