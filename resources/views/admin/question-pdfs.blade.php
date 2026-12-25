@extends('layouts.admin')

@section('title', 'Question PDFs — TESTIFY Admin')
@section('page_title', 'Question PDFs')
@section('crumb', 'Question Bank')

@section('content')
<div class="page-head"><div><h4>Question PDFs for students</h4><p>Each PDF you upload shows in every student's sidebar under Question Bank.</p></div><a href="{{ route('student.question-bank') }}" target="_blank" class="btn btn-ghost"><i class="icon-external-link me-1"></i> See the student page</a></div>
<div class="row g-4">
  <div class="col-xl-5"><div class="card-x"><div class="card-x-head"><h5>Upload PDFs</h5></div><div class="card-x-body">
    <label class="upload-box d-block py-5" id="drop"><i class="icon-file-up fs-1 text-teal"></i><div class="fw-600 text-navy mt-2">Drop PDF files here or click to choose</div><div class="small text-ink-3">You can choose many files together. Each file up to 20 MB</div><input type="file" class="d-none" id="file" accept="application/pdf,.pdf" multiple></label>
    <div id="queue" class="d-grid gap-3 mt-3"></div>
    <button class="btn btn-gold w-100 mt-3" id="go" disabled>Upload</button>
  </div></div></div>
  <div class="col-xl-7"><div class="card-x">
    <div class="card-x-head"><div class="toolbar"><div class="search-box"><i class="icon-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search a PDF" aria-label="Search a PDF"></div>
      <select class="form-select form-select-sm" style="width:auto" id="fs" aria-label="Subject"><option value="">Every subject</option><option>Physics</option><option>Chemistry</option><option>Biology</option><option>All subjects</option></select></div></div>
    <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>PDF</th><th>Subject</th><th>Students see it</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
    <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
  </div></div>
</div>

<div class="modal fade" id="mEdit" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="fEdit" novalidate>
  <div class="modal-header"><h5 class="modal-title">Edit PDF details</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><div class="mb-3"><label class="form-label" for="eT">Name <span class="req">*</span></label><input class="form-control" id="eT" required maxlength="100"><div class="invalid-feedback">Enter a name.</div></div>
    <label class="form-label" for="eS">Subject</label><select class="form-select" id="eS"><option>Physics</option><option>Chemistry</option><option>Biology</option><option>All subjects</option></select></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save</button></div>
</form></div></div>
@endsection

@push('scripts')
@include('partials.question-pdfs')
<script>
const $ = id => document.getElementById(id), SUBS = ['Physics', 'Chemistry', 'Biology', 'All subjects']; let queue = [], cur = null;
const guess = n => /physics/i.test(n) ? 'Physics' : /chemistry/i.test(n) ? 'Chemistry' : /biology|botany|zoology/i.test(n) ? 'Biology' : 'All subjects';

/* 1. Choose files */
async function add(files) {
  for (const f of files) {
    const head = await f.slice(0, 1024).text().catch(() => '');
    if (!/\.pdf$/i.test(f.name) || !head.includes('%PDF')) { NEET.toast(`${NEET.esc(f.name)} is not a PDF file.`, 'err'); continue; }
    if (f.size > 20971520) { NEET.toast(`${NEET.esc(f.name)} is larger than 20 MB.`, 'err'); continue; }
    if (queue.some(x => x.f.name === f.name && x.f.size === f.size)) continue;
    const title = f.name.replace(/\.pdf$/i, '').replace(/[-_]+/g, ' ').trim(); queue.push({ f, title, sub: guess(title) });
  }
  $('file').value = ''; list();
}
function list() {
  $('queue').innerHTML = queue.map((x, i) => `<div class="border rounded-3 p-3"><div class="d-flex justify-content-between small text-ink-3 mb-2"><span class="text-truncate">${NEET.esc(x.f.name)}, ${NEET.bytes(x.f.size)}</span><button type="button" class="btn-close" style="font-size:.65rem" data-x="${i}" aria-label="Remove ${NEET.esc(x.f.name)}"></button></div>
    <div class="row g-2"><div class="col-sm-7"><input class="form-control form-control-sm" data-t="${i}" maxlength="100" value="${NEET.esc(x.title)}" aria-label="Name"></div><div class="col-sm-5"><select class="form-select form-select-sm" data-s="${i}" aria-label="Subject">${SUBS.map(s => `<option ${s === x.sub ? 'selected' : ''}>${s}</option>`).join('')}</select></div></div></div>`).join('');
  $('queue').querySelectorAll('[data-x]').forEach(b => b.onclick = () => { queue.splice(+b.dataset.x, 1); list(); });
  $('queue').querySelectorAll('[data-t]').forEach(b => b.oninput = () => queue[+b.dataset.t].title = b.value); $('queue').querySelectorAll('[data-s]').forEach(b => b.onchange = () => queue[+b.dataset.s].sub = b.value);
  $('go').disabled = !queue.length; $('go').textContent = queue.length ? `Upload ${queue.length} PDF${queue.length > 1 ? 's' : ''}` : 'Upload';
}
$('file').onchange = e => add([...e.target.files]);
['dragover', 'dragleave', 'drop'].forEach(t => $('drop').addEventListener(t, e => { e.preventDefault(); $('drop').classList.toggle('drag', t === 'dragover'); if (t === 'drop') add([...e.dataTransfer.files]); }));

/* 2. Upload: every student sees the PDF at once */
$('go').onclick = async () => {
  if (queue.some(x => !x.title.trim())) return NEET.toast('Give every PDF a name.', 'err');
  $('go').disabled = true; $('go').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Uploading';
  const done = [], left = [], at = Date.now();
  for (const [i, x] of queue.entries()) { const id = `up-${at}-${i}`; try { await NEET.files.put(id, x.f); done.push([id, { id, title: x.title.trim(), sub: x.sub, size: x.f.size, at: at - i }]); } catch (e) { left.push(x); } }
  if (done.length) { NEET.pdfStore().merge(Object.fromEntries(done.slice().reverse())); const names = done.map(d => d[1].title);
    NEET.notify('student', 'icon-file-text', 'ico-gold', 'New in Question Bank', names.length === 1 ? names[0] : `${names.length} question PDFs were added`); NEET.log('', 'icon-file-up', 'text-navy', `${done.length} question PDF${done.length > 1 ? 's' : ''} uploaded`);
    NEET.toast('All students can see them in Question Bank.', 'ok', `${done.length} PDF${done.length > 1 ? 's' : ''} uploaded`); }
  if (left.length) NEET.toast(`${left.length} file(s) could not be stored. The browser may be out of space.`, 'err');
  queue = left; list(); draw();
};

/* 3. Uploaded PDFs */
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'PDFs', empty: 'No PDF here.', row: p => { const id = NEET.esc(p.id); return `<tr class="${p.hidden ? 'opacity-75' : ''}"><td><div class="d-flex align-items-center gap-3"><span class="pdf-ico sm ico-navy"><i class="icon-file-text"></i></span><div><div class="t-strong">${NEET.esc(p.title)}</div><small class="text-ink-3">${NEET.bytes(p.size)}${p.at ? ', ' + NEET.ago(p.at).toLowerCase() : ''}</small></div></div></td><td>${NEET.pill(p.sub)}</td>
  <td><div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" id="v${id}" data-act="show" data-id="${id}" ${p.hidden ? '' : 'checked'}><label class="form-check-label small" for="v${id}">${p.hidden ? 'Hidden' : 'All students'}</label></div></td>
  <td><div class="d-flex gap-1 justify-content-end">${[['view', 'icon-eye', 'View'], ['down', 'icon-download', 'Download'], ['edit', 'icon-pencil', 'Edit'], ['del', 'icon-trash-2 text-danger', 'Delete']].map(([a, i, t]) => `<button class="btn btn-ghost btn-icon btn-sm" data-act="${a}" data-id="${id}" title="${t}"><i class="${i}"></i></button>`).join('')}</div></td></tr>`; },
  after: () => $('tbl').querySelectorAll('[data-act]').forEach(b => b.onclick = () => ACT[b.dataset.act](b.dataset.id, b)) });
const find = id => NEET.pdfs().find(p => p.id === id);
const ACT = {
  view: id => NEET.pdfOpen(id), down: id => NEET.pdfDownload(id),
  show: (id, b) => { NEET.pdfStore().save(id, { hidden: !b.checked }); draw(); NEET.toast(b.checked ? 'All students can see this PDF' : 'Hidden from students', b.checked ? 'ok' : 'warn'); },
  edit: id => { const p = find(id); cur = id; $('eT').value = p.title; $('eS').value = p.sub; $('fEdit').classList.remove('was-validated'); bootstrap.Modal.getOrCreateInstance($('mEdit')).show(); },
  del: id => NEET.confirm({ title: 'Delete this PDF?', text: `<b>${NEET.esc(find(id).title)}</b> is removed from the Question Bank of every student.`, ok: 'Delete', cls: 'btn-danger', icon: 'icon-trash-2', iconCls: 'ico-rose' }, () => { NEET.pdfStore().remove(id); NEET.files.remove(id).catch(() => {}); draw(); NEET.toast('PDF deleted', 'err'); })
};
$('fEdit').onsubmit = e => { e.preventDefault(); if (!$('eT').value.trim()) return $('eT').value = '', $('fEdit').classList.add('was-validated'); NEET.pdfStore().save(cur, { title: $('eT').value.trim(), sub: $('eS').value }); bootstrap.Modal.getInstance($('mEdit')).hide(); draw(); NEET.toast('PDF details saved'); };
function draw() { const t = $('q').value.trim().toLowerCase(); table.show(NEET.pdfs().filter(p => (!$('fs').value || p.sub === $('fs').value) && (!t || p.title.toLowerCase().includes(t))), true); }
$('q').oninput = $('fs').onchange = draw; document.addEventListener('neet:ready', draw);
</script>
@endpush
