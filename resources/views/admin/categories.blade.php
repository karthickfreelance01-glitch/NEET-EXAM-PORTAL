@extends('layouts.admin')

@section('title', 'Question Categories — TESTIFY Admin')
@section('page_title', 'Question Categories')
@section('crumb', 'Question Bank')

@section('content')
<div class="page-head"><div><h4>Subjects and topics</h4><p>Physics, Chemistry and Biology, with Botany and Zoology under Biology.</p></div><button class="btn btn-navy" onclick="edit()"><i class="icon-plus me-1"></i> Add topic</button></div>
<div class="row g-4" id="cards"></div>

<div class="modal fade" id="mCat" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="fCat" novalidate>
  <div class="modal-header"><h5 class="modal-title" id="catTitle">Add topic</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body">
    <div class="mb-3"><label class="form-label" for="cSub">Subject</label><select class="form-select" id="cSub"><option>Physics</option><option>Chemistry</option><optgroup label="Biology"><option>Botany</option><option>Zoology</option></optgroup></select></div>
    <div class="mb-0"><label class="form-label" for="cName">Topic name <span class="req">*</span></label><input class="form-control" id="cName" required maxlength="60"><div class="invalid-feedback">Enter a topic name.</div></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save topic</button></div>
</form></div></div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const T = {}, load = () => ['Physics', 'Chemistry', 'Botany', 'Zoology'].forEach(s => T[s] = NEET.topics(s).map(name => ({ name, n: NEET.questions.filter(q => q.sub === s && q.topic === name).length })));
const LOOK = { Physics: ['icon-zap', 'ico-navy'], Chemistry: ['icon-flask-conical', 'ico-teal'], Botany: ['icon-leaf', 'ico-green'], Zoology: ['icon-microscope', 'ico-violet'] };
let cur = null;
const sum = s => T[s].reduce((a, t) => a + t.n, 0);
const list = s => `<ul class="list-unstyled mb-0">${T[s].map((t, i) => `<li class="d-flex justify-content-between align-items-center py-2 border-bottom"><span class="small">${NEET.esc(t.name)}</span><span class="d-flex gap-1 align-items-center"><span class="pill pill-gray">${t.n} Qs</span><button class="btn btn-ghost btn-icon btn-sm border-0" onclick="edit('${s}',${i})" title="Rename"><i class="icon-pencil"></i></button><button class="btn btn-ghost btn-icon btn-sm border-0 text-danger" onclick="del('${s}',${i})" title="Delete"><i class="icon-trash-2"></i></button></span></li>`).join('')}</ul>`;
const head = (s, tag) => `<div class="d-flex gap-2 align-items-center"><span class="stat p-0"><span class="ico ${LOOK[s][1]}" style="width:38px;height:38px;font-size:1rem"><i class="${LOOK[s][0]}"></i></span></span><div><${tag} class="mb-0">${s}</${tag}><small class="text-ink-3">${T[s].length} topics · ${sum(s)} questions</small></div></div><button class="btn btn-ghost btn-icon btn-sm" onclick="edit('${s}')" title="Add a topic to ${s}"><i class="icon-plus"></i></button>`;
function draw() {
  cards.innerHTML = ['Physics', 'Chemistry'].map(s => `<div class="col-md-6 col-xl-3"><div class="card-x h-100"><div class="card-x-head flex-nowrap">${head(s, 'h6')}</div><div class="card-x-body pt-2">${list(s)}</div></div></div>`).join('')
    + `<div class="col-xl-6"><div class="card-x h-100"><div class="card-x-head"><div><h6>Biology</h6><small class="text-ink-3">${sum('Botany') + sum('Zoology')} questions in two parts</small></div></div><div class="card-x-body"><div class="row g-4">${['Botany', 'Zoology'].map(s => `<div class="col-md-6"><div class="d-flex justify-content-between align-items-center mb-2">${head(s, 'h6')}</div>${list(s)}</div>`).join('')}</div></div></div></div>`;
}
window.edit = (s, i) => { cur = i === undefined ? null : [s, i]; catTitle.textContent = cur ? 'Rename topic' : 'Add topic'; fCat.classList.remove('was-validated'); cSub.value = s || 'Physics'; cSub.disabled = !!cur; cName.value = cur ? T[s][i].name : ''; bootstrap.Modal.getOrCreateInstance(mCat).show(); };
fCat.onsubmit = e => { e.preventDefault(); const v = cName.value.trim(), s = cSub.value; if (!v) return fCat.classList.add('was-validated');
  if (T[s].some((t, i) => t.name.toLowerCase() === v.toLowerCase() && !(cur && cur[1] === i))) return NEET.toast(`${s} already has this topic.`, 'err');
  const own = { ...NEET.state.topics }, was = cur && T[s][cur[1]].name; own[s] = (own[s] || []).filter(t => t !== was).concat(!cur || !T[s][cur[1]].n ? [v] : []); NEET.remember('topics', own);
  if (cur) NEET.bank.merge(Object.fromEntries(NEET.questions.filter(q => q.sub === s && q.topic === was).map(q => [q.id, { ...q, topic: v }]))); load(); bootstrap.Modal.getInstance(mCat).hide(); draw(); NEET.toast(cur ? 'Topic renamed' : 'Topic added to ' + s); };
window.del = (s, i) => { const t = T[s][i]; if (t.n) return NEET.toast(`${NEET.esc(t.name)} has ${t.n} questions. Move or delete them first.`, 'warn');
  NEET.confirm({ title: 'Delete topic?', text: NEET.esc(t.name), ok: 'Delete', cls: 'btn-danger', icon: 'icon-trash-2', iconCls: 'ico-rose' }, () => { NEET.remember('topics', { ...NEET.state.topics, [s]: ((NEET.state.topics || {})[s] || []).filter(x => x !== t.name) }); load(); draw(); NEET.toast('Topic deleted', 'err'); }); };
load(); draw();
</script>
@endpush
