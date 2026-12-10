@extends('layouts.admin')

@section('title', 'Examination Management — Macnus NEET Admin')
@section('page_title', 'Examination Management')
@section('crumb', 'Examinations')

@section('content')
<div class="page-head"><div><h4>Examinations</h4><p>Set up examinations, marking schemes, schedules and question selection.</p></div><button class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#mExam"><i class="bi bi-plus-lg me-1"></i> Create examination</button></div>
<div class="card-x">
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Examination</th><th>Batch</th><th>Schedule</th><th>Questions</th><th>Marking</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
</div>

<div class="modal fade" id="mExam" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"><form class="modal-content" data-demo="Examination saved and scheduled" novalidate>
  <div class="modal-header"><h5 class="modal-title">Create examination</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label">Examination title <span class="req">*</span></label><input class="form-control" required placeholder="NEET Model Examination 05"></div>
      <div class="col-md-4"><label class="form-label">Assigned batch <span class="req">*</span></label><select class="form-select" required><option>B01 — Batch 01</option><option>B02 — Batch 02</option><option>B03 — Batch 03</option><option>B04 — Batch 04</option></select></div>
      <div class="col-12"><label class="form-label">Examination instructions</label><textarea class="form-control" rows="3">Read all instructions carefully. The examination becomes available only when the administrator starts it. +4 for each correct answer, −1 for each incorrect answer.</textarea></div>
    </div>
    <div class="form-section"><i class="bi bi-ui-checks-grid"></i> Subjects & question selection</div>
    <div class="table-responsive"><table class="table table-x border"><thead><tr><th>Include</th><th>Subject</th><th>No. of questions</th><th>Easy %</th><th>Medium %</th><th>Hard %</th><th>Selection</th></tr></thead><tbody>
      <tr><td><input class="form-check-input" type="checkbox" checked></td><td class="t-strong">Physics</td><td><input class="form-control form-control-sm" value="45" style="width:80px"></td><td>30</td><td>50</td><td>20</td><td><select class="form-select form-select-sm"><option>Random from bank</option><option>Manual pick</option></select></td></tr>
      <tr><td><input class="form-check-input" type="checkbox" checked></td><td class="t-strong">Chemistry</td><td><input class="form-control form-control-sm" value="45" style="width:80px"></td><td>30</td><td>50</td><td>20</td><td><select class="form-select form-select-sm"><option>Random from bank</option><option>Manual pick</option></select></td></tr>
      <tr><td><input class="form-check-input" type="checkbox" checked></td><td class="t-strong">Biology (Botany)</td><td><input class="form-control form-control-sm" value="45" style="width:80px"></td><td>30</td><td>50</td><td>20</td><td><select class="form-select form-select-sm"><option>Random from bank</option><option>Manual pick</option></select></td></tr>
      <tr><td><input class="form-check-input" type="checkbox" checked></td><td class="t-strong">Biology (Zoology)</td><td><input class="form-control form-control-sm" value="45" style="width:80px"></td><td>30</td><td>50</td><td>20</td><td><select class="form-select form-select-sm"><option>Random from bank</option><option>Manual pick</option></select></td></tr>
    </tbody></table></div>
    <div class="form-section"><i class="bi bi-calculator"></i> Marking scheme & schedule</div>
    <div class="row g-3">
      <div class="col-md-3"><label class="form-label">Total questions</label><input class="form-control" value="180" readonly></div>
      <div class="col-md-3"><label class="form-label">Total marks</label><input class="form-control" value="720" readonly></div>
      <div class="col-md-3"><label class="form-label">Positive marking</label><input type="number" class="form-control" value="4"></div>
      <div class="col-md-3"><label class="form-label">Negative marking</label><input type="number" class="form-control" value="1"></div>
      <div class="col-md-3"><label class="form-label">Duration (min)</label><input type="number" class="form-control" value="200"></div>
      <div class="col-md-3"><label class="form-label">Scheduled date</label><input type="date" class="form-control"></div>
      <div class="col-md-3"><label class="form-label">Start time</label><input type="time" class="form-control" value="14:00"></div>
      <div class="col-md-3"><label class="form-label">End time</label><input type="time" class="form-control" value="17:20"></div>
      <div class="col-md-4"><label class="form-label">Status</label><select class="form-select"><option>Draft</option><option>Scheduled</option></select></div>
      <div class="col-md-8 d-flex flex-wrap gap-4 align-items-end pb-2">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="o1"><label class="form-check-label small" for="o1">Allow resume after stop</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="o2"><label class="form-check-label small" for="o2">Shuffle questions</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="o3"><label class="form-check-label small" for="o3">Shuffle options</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="o4"><label class="form-check-label small" for="o4">Show explanations after result</label></div>
      </div>
    </div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-light-navy" onclick="NEET.toast('Saved as draft')">Save draft</button><button class="btn btn-navy">Save & schedule</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
document.querySelector('#tbl tbody').innerHTML = NEET.exams.map(e => `<tr><td><div class="t-strong">${e.title}</div><small class="text-ink-3">${e.code}</small></td><td><span class="pill pill-navy">${e.batch}</span></td><td>${e.date}<div class="small text-ink-3">${e.time}</div></td><td>${e.q} · ${e.marks} marks</td><td><span class="text-success fw-600">+4</span> / <span class="text-danger fw-600">−1</span></td><td>${NEET.pill(e.status)}</td><td class="text-end"><div class="d-flex gap-1 justify-content-end">${e.status==='Live'||e.status==='Scheduled'?'<a href="{{ route('admin.live-control') }}" class="btn btn-navy btn-sm"><i class="bi bi-broadcast-pin"></i> Control</a>':''}${e.status==='Result Published'?'<a href="{{ route('admin.results') }}" class="btn btn-light-navy btn-sm">Results</a>':''}<button class="btn btn-ghost btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#mExam"><i class="bi bi-pencil"></i></button><button class="btn btn-ghost btn-icon btn-sm" onclick="NEET.toast('Examination duplicated as draft')" title="Duplicate"><i class="bi bi-copy"></i></button></div></td></tr>`).join('');
</script>
@endpush
