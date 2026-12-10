@extends('layouts.admin')

@section('title', 'Question Bank — Macnus NEET Admin')
@section('page_title', 'Question Bank')
@section('crumb', 'Question Bank')

@section('content')
<div class="page-head"><div><h4>Question bank</h4><p>4,860 questions across Physics, Chemistry, Botany and Zoology.</p></div>
  <div class="d-flex gap-2"><button class="btn btn-ghost" data-bs-toggle="modal" data-bs-target="#mImport"><i class="bi bi-upload me-1"></i> Import Excel / CSV</button><button class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#mQ"><i class="bi bi-plus-lg me-1"></i> Add question</button></div></div>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-lightning-charge"></i></span><div><div class="lbl">Physics</div><div class="val">1,182</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-teal"><i class="bi bi-droplet-half"></i></span><div><div class="lbl">Chemistry</div><div class="val">1,240</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-flower1"></i></span><div><div class="lbl">Biology (Botany)</div><div class="val">1,226</div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card-x stat"><span class="ico ico-violet"><i class="bi bi-bug"></i></span><div><div class="lbl">Biology (Zoology)</div><div class="val">1,212</div></div></div></div>
</div>
<div class="card-x">
  <div class="card-x-head"><div class="toolbar flex-grow-1">
    <div class="search-box" style="min-width:260px"><i class="bi bi-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search question text, ID, topic…"></div>
    <select class="form-select form-select-sm" style="width:auto" id="fSub"><option value="">All subjects</option><option>Physics</option><option>Chemistry</option><option>Botany</option><option>Zoology</option></select>
    <select class="form-select form-select-sm" style="width:auto" id="fDiff"><option value="">All difficulty</option><option>Easy</option><option>Medium</option><option>Hard</option></select>
    <select class="form-select form-select-sm" style="width:auto"><option>All topics</option><option>Laws of Motion</option><option>Optics</option><option>Chemical Bonding</option><option>Genetics</option><option>Human Physiology</option></select>
  </div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>ID</th><th style="width:40%">Question</th><th>Subject</th><th>Topic</th><th>Difficulty</th><th>Marks</th><th>Status</th><th></th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
  <small class="text-ink-3">Showing 1–12 of 4,860 questions</small>
  <ul class="pagination pagination-sm mb-0"><li class="page-item disabled"><a class="page-link" href="#">‹</a></li><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">3</a></li><li class="page-item"><a class="page-link" href="#">›</a></li></ul>
</div>
</div>

<div class="modal fade" id="mQ" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"><form class="modal-content" data-demo="Question saved to the question bank" novalidate>
  <div class="modal-header"><h5 class="modal-title">Add question</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><div class="row g-3">
    <div class="col-md-3"><label class="form-label">Subject <span class="req">*</span></label><select class="form-select" required><option>Physics</option><option>Chemistry</option><option>Biology (Botany)</option><option>Biology (Zoology)</option></select></div>
    <div class="col-md-3"><label class="form-label">Topic <span class="req">*</span></label><select class="form-select" required><option>Laws of Motion</option><option>Current Electricity</option><option>Optics</option></select></div>
    <div class="col-md-3"><label class="form-label">Difficulty</label><select class="form-select"><option>Easy</option><option selected>Medium</option><option>Hard</option></select></div>
    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select"><option>Active</option><option>Draft</option><option>Inactive</option></select></div>
    <div class="col-12"><label class="form-label">Question title <span class="req">*</span></label><input class="form-control" required placeholder="Short title for search, e.g. Friction on inclined plane"></div>
    <div class="col-md-8"><label class="form-label">Question description <span class="req">*</span></label><textarea class="form-control" rows="4" required placeholder="Full question text…"></textarea></div>
    <div class="col-md-4"><label class="form-label">Question image</label><label class="upload-box d-block h-100"><i class="bi bi-image fs-2 text-ink-3"></i><div class="small fw-600 text-navy mt-1">Upload diagram</div><div class="small-xs text-ink-3">PNG/JPG up to 1 MB</div><input type="file" class="d-none"></label></div>
    <div class="col-md-6"><label class="form-label">Option A <span class="req">*</span></label><div class="input-group"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="ca" checked></span><input class="form-control" required></div></div>
    <div class="col-md-6"><label class="form-label">Option B <span class="req">*</span></label><div class="input-group"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="ca"></span><input class="form-control" required></div></div>
    <div class="col-md-6"><label class="form-label">Option C <span class="req">*</span></label><div class="input-group"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="ca"></span><input class="form-control" required></div></div>
    <div class="col-md-6"><label class="form-label">Option D <span class="req">*</span></label><div class="input-group"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="ca"></span><input class="form-control" required></div></div>
    <div class="col-12"><small class="text-ink-3"><i class="bi bi-info-circle"></i> Select the radio button next to the correct answer.</small></div>
    <div class="col-md-3"><label class="form-label">Positive marks</label><input type="number" class="form-control" value="4"></div>
    <div class="col-md-3"><label class="form-label">Negative marks</label><input type="number" class="form-control" value="1"></div>
    <div class="col-12"><label class="form-label">Explanation</label><textarea class="form-control" rows="3" placeholder="Shown to students after the result is published"></textarea></div>
  </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-light-navy" onclick="NEET.toast('Saved. Add the next question.')">Save & add another</button><button class="btn btn-navy">Save question</button></div>
</form></div></div>

<div class="modal fade" id="mImport" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" data-demo="Import complete: 248 questions added, 2 rows skipped (see log)">
  <div class="modal-header"><h5 class="modal-title">Import questions</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <label class="upload-box d-block mb-3"><i class="bi bi-file-earmark-spreadsheet fs-1 text-teal"></i><div class="fw-600 text-navy mt-2">Drop an Excel or CSV file here</div><div class="small text-ink-3">.xlsx, .xls, .csv · max 5 MB</div><input type="file" class="d-none"></label>
    <div class="bg-soft rounded-3 p-3 small"><b>Required columns:</b> subject, topic, difficulty, question, option_a, option_b, option_c, option_d, correct_answer, positive_marks, negative_marks, explanation<div class="mt-2"><a href="#" data-toast="Template downloaded"><i class="bi bi-download"></i> Download sample template</a></div></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Upload & import</button></div>
</form></div></div>

<div class="modal fade" id="mPrev" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Question preview</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body" id="prevBody"></div>
</div></div></div>
@endsection

@push('scripts')
<script>
const subCls = {Physics:'Physics',Chemistry:'Chemistry',Botany:'Botany',Zoology:'Zoology'};
function draw(){ const s = fSub.value, d = fDiff.value;
  document.querySelector('#tbl tbody').innerHTML = NEET.questions.map((q,i)=>[q,i]).filter(([q]) => (!s||q.sub===s)&&(!d||q.diff===d)).map(([q,i]) => `<tr><td class="t-strong">${q.id}</td><td><div class="text-truncate" style="max-width:420px">${q.text}</div></td><td>${NEET.pill(q.sub)}</td><td>${q.topic}</td><td>${NEET.pill(q.diff)}</td><td><span class="text-success fw-600">+${q.pos}</span> / <span class="text-danger fw-600">−${q.neg}</span></td><td>${NEET.pill(q.status)}</td><td><div class="d-flex gap-1 justify-content-end"><button class="btn btn-ghost btn-icon btn-sm" onclick="prev(${i})" title="Preview"><i class="bi bi-eye"></i></button><button class="btn btn-ghost btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#mQ" title="Edit"><i class="bi bi-pencil"></i></button><button class="btn btn-ghost btn-icon btn-sm text-danger" onclick="del(this)" title="Delete"><i class="bi bi-trash"></i></button></div></td></tr>`).join(''); }
window.prev = i => { const q = NEET.questions[i];
  prevBody.innerHTML = `<div class="d-flex gap-2 mb-3">${NEET.pill(q.sub)} ${NEET.pill(q.diff)} <span class="pill pill-gray">${q.topic}</span> <span class="pill pill-gray">${q.id}</span></div><p class="fs-6 mb-3">${q.text}</p>${q.opts.map((o,k)=>`<div class="q-opt ${k===q.ans?'correct':''}"><b>${'ABCD'[k]}</b><span>${o}</span>${k===q.ans?'<i class="bi bi-check-circle-fill text-success ms-auto"></i>':''}</div>`).join('')}<div class="bg-soft rounded-3 p-3 mt-3 small"><b>Explanation:</b> Sample explanation shown to students after results are published.</div>`;
  bootstrap.Modal.getOrCreateInstance(mPrev).show(); };
window.del = b => NEET.confirm({title:'Delete question?', text:'A question already used in a published examination is archived, not deleted.', ok:'Delete', cls:'btn-danger', icon:'bi-trash', iconCls:'ico-rose'}, () => { b.closest('tr').remove(); NEET.toast('Question deleted','err'); });
fSub.onchange = fDiff.onchange = draw; draw(); NEET.bindFilter('#q','#tbl');
</script>
@endpush
