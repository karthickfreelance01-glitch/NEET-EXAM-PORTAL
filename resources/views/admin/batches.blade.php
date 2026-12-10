@extends('layouts.admin')

@section('title', 'Batch Management — Macnus NEET Admin')
@section('page_title', 'Batch Management')
@section('crumb', 'Examinations')

@section('content')
<div class="page-head"><div><h4>Examination batches</h4><p>Each batch links a group of students to one examination and its question set.</p></div><button class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#mBatch"><i class="bi bi-plus-lg me-1"></i> Create batch</button></div>
<div class="row g-4" id="cards"></div>
<div class="modal fade" id="mBatch" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content" data-demo="Batch saved" novalidate>
  <div class="modal-header"><h5 class="modal-title">Create / edit batch</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><div class="row g-3">
    <div class="col-md-6"><label class="form-label">Batch name <span class="req">*</span></label><input class="form-control" required placeholder="Batch 05"></div>
    <div class="col-md-6"><label class="form-label">Batch code <span class="req">*</span></label><input class="form-control" required placeholder="B05"></div>
    <div class="col-12"><label class="form-label">Examination title <span class="req">*</span></label><select class="form-select" required><option>NEET Model Examination 01</option><option>NEET Model Examination 02</option><option>NEET Model Examination 03</option><option>NEET Grand Test — Full Syllabus</option></select></div>
    <div class="col-md-4"><label class="form-label">Duration (minutes)</label><input type="number" class="form-control" value="200"></div>
    <div class="col-md-4"><label class="form-label">Total questions</label><input type="number" class="form-control" value="180"></div>
    <div class="col-md-4"><label class="form-label">Total marks</label><input type="number" class="form-control" value="720"></div>
    <div class="col-md-4"><label class="form-label">Start date</label><input type="date" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">End date</label><input type="date" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Status</label><select class="form-select"><option>Draft</option><option>Scheduled</option><option>Completed</option></select></div>
    <div class="col-md-6"><label class="form-label">Assigned students</label><select class="form-select" multiple size="4"><option>Aarav Krishnan — NMX26-00142</option><option>Diya Ramesh — NMX26-00141</option><option>Karthik Subramani — NMX26-00138</option><option>Vikram Selvam — NMX26-00134</option></select><small class="text-ink-3">Or assign in bulk from Student Management</small></div>
    <div class="col-md-6"><label class="form-label">Assigned question set</label><select class="form-select"><option>Auto-pick 45 per subject (difficulty mix 30/50/20)</option><option>Question Set QS-01 (manual)</option><option>Question Set QS-02 (manual)</option></select></div>
  </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save batch</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
cards.innerHTML = NEET.batches.map(b => `<div class="col-md-6 col-xl-3"><div class="exam-card card-hover">
  <div class="d-flex justify-content-between align-items-start mb-3"><div><span class="pill pill-navy mb-2">${b.code}</span><h5 class="mb-0">${b.name}</h5><small class="text-ink-3">${b.exam}</small></div>${NEET.pill(b.status)}</div>
  <div class="row g-2 text-center my-3 small"><div class="col-4"><div class="bg-soft rounded-3 py-2"><b class="d-block fs-6">${b.students}</b>Students</div></div><div class="col-4"><div class="bg-soft rounded-3 py-2"><b class="d-block fs-6">${b.questions}</b>Questions</div></div><div class="col-4"><div class="bg-soft rounded-3 py-2"><b class="d-block fs-6">${b.marks}</b>Marks</div></div></div>
  <ul class="meta-list mb-3"><li><i class="bi bi-calendar3"></i> ${b.start}</li><li><i class="bi bi-clock"></i> ${b.dur}</li></ul>
  <div class="d-flex gap-2"><button class="btn btn-light-navy btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#mBatch"><i class="bi bi-pencil"></i> Edit</button><a href="{{ route('admin.students') }}" class="btn btn-ghost btn-sm" title="Students"><i class="bi bi-people"></i></a><a href="{{ route('admin.questions') }}" class="btn btn-ghost btn-sm" title="Questions"><i class="bi bi-patch-question"></i></a>${b.status==='Live'?'<a href="{{ route('admin.live-control') }}" class="btn btn-danger btn-sm" title="Live control"><i class="bi bi-broadcast"></i></a>':''}</div>
</div></div>`).join('');
</script>
@endpush
