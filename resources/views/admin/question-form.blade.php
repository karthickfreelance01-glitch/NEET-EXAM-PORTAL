@extends('layouts.admin')

@section('title', 'Add Questions — TESTIFY Admin')
@section('page_title', 'Add Questions')
@section('crumb', 'Question Bank')

@section('content')
<div class="page-head"><div><h4 id="head">Add a question</h4><p>The question is saved in the central bank and can be used in any examination.</p></div>
  <div class="d-flex gap-2"><a href="{{ route('admin.questions') }}" class="btn btn-ghost"><i class="icon-arrow-left me-1"></i> Question bank</a><a href="{{ route('admin.questions.import') }}" class="btn btn-light-navy"><i class="icon-upload me-1"></i> Import many</a></div></div>

<div class="row g-4">
  <div class="col-xl-8">
    <form class="card-x" id="f" novalidate>
      <div class="card-x-body">
        <div class="form-section mt-0"><i class="icon-tags"></i> Category</div>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label" for="sub">Subject <span class="req">*</span></label>
            <select class="form-select" id="sub"><option>Physics</option><option>Chemistry</option><optgroup label="Biology"><option>Botany</option><option>Zoology</option></optgroup></select></div>
          <div class="col-md-4"><label class="form-label" for="top">Topic <span class="req">*</span></label><select class="form-select" id="top" required></select></div>
          <div class="col-md-4"><label class="form-label" for="diff">Difficulty</label><select class="form-select" id="diff"><option>Easy</option><option selected>Medium</option><option>Hard</option></select></div>
        </div>
        <div class="form-section"><i class="icon-circle-question-mark"></i> Question</div>
        <div class="row g-3">
          <div class="col-md-8"><label class="form-label" for="txt">Question text <span class="req">*</span></label><textarea class="form-control" id="txt" rows="5" required placeholder="Type the full question"></textarea><div class="invalid-feedback">Enter the question text.</div></div>
          <div class="col-md-4"><label class="form-label">Question image (optional)</label>
            <label class="upload-box d-block"><img id="imgPrev" class="d-none rounded mb-2" style="max-width:100%;max-height:110px" alt="Question image"><div id="imgPh"><i class="icon-image fs-2 text-ink-3"></i></div><div class="small fw-600 text-navy mt-1">Upload diagram</div><div class="small-xs text-ink-3">PNG or JPG, up to 1 MB</div><input type="file" accept="image/png,image/jpeg" class="d-none" id="img"></label></div>
        </div>
        <div class="form-section"><i class="icon-list-checks"></i> Options and correct answer</div>
        <div class="row g-3" id="opts"></div>
        <div class="small text-ink-3 mt-2"><i class="icon-info"></i> Select the circle next to the correct answer.</div>
        <div class="form-section"><i class="icon-calculator"></i> Marks and status</div>
        <div class="row g-3">
          <div class="col-6 col-md-3"><label class="form-label" for="pos">Positive marks</label><input type="number" class="form-control" id="pos" value="4" min="1" step="0.5" required></div>
          <div class="col-6 col-md-3"><label class="form-label" for="neg">Negative marks</label><input type="number" class="form-control" id="neg" value="1" min="0" step="0.25" required></div>
          <div class="col-md-6 d-flex align-items-end pb-2"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="act" checked><label class="form-check-label" for="act">Active: can be picked for examinations</label></div></div>
          <div class="col-12"><label class="form-label" for="exp">Explanation</label><textarea class="form-control" id="exp" rows="2" placeholder="Shown to the admin and, if allowed, to students after the result is published"></textarea></div>
        </div>
      </div>
      <div class="card-x-body border-top d-flex justify-content-end gap-2 flex-wrap"><a href="{{ route('admin.questions') }}" class="btn btn-ghost">Cancel</a><button type="submit" class="btn btn-light-navy" data-more="1" id="btnMore">Save and add another</button><button type="submit" class="btn btn-navy">Save question</button></div>
    </form>
  </div>
  <div class="col-xl-4">
    <div class="card-x sticky-side"><div class="card-x-head"><h6>Student view</h6><span class="pill pill-gray" id="pvTag">Physics</span></div>
      <div class="card-x-body"><img id="pvImg" class="d-none rounded mb-3" style="max-width:100%" alt=""><p id="pvText" class="mb-3"></p><div id="pvOpts"></div><div class="small text-ink-3 mt-2"><i class="icon-eye-off me-1"></i> Students never see the correct answer during the examination.</div></div></div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
document.getElementById('opts').innerHTML = [0, 1, 2, 3].map(i => `<div class="col-md-6"><label class="form-label" for="o${i}">Option ${'ABCD'[i]} <span class="req">*</span></label><div class="input-group opt-row"><label class="input-group-text"><input class="form-check-input mt-0" type="radio" name="ca" value="${i}" ${i ? '' : 'checked'} aria-label="Option ${'ABCD'[i]} is correct"></label><input class="form-control" id="o${i}" required></div></div>`).join('');
const $ = id => document.getElementById(id), O = [0, 1, 2, 3].map(i => $('o' + i)), right = () => +document.querySelector('[name=ca]:checked').value;
function preview() {
  $('pvTag').textContent = NEET.subLabel[sub.value];
  $('pvText').textContent = txt.value || 'Your question appears here as you type.';
  $('pvOpts').innerHTML = O.map((o, i) => `<div class="q-opt"><b>${'ABCD'[i]}</b><span>${NEET.esc(o.value) || '<span class="text-ink-3">Option ' + 'ABCD'[i] + '</span>'}</span></div>`).join('');
  document.querySelectorAll('.opt-row').forEach((r, i) => r.classList.toggle('is-right', i === right()));
}
const topics = () => NEET.fill(top_, NEET.topics(sub.value), 'Select a topic');
const top_ = $('top');
sub.onchange = () => { topics(); preview(); };
f.addEventListener('input', preview);
let pic = null; const editId = new URLSearchParams(location.search).get('id');
img.onchange = () => { const x = img.files[0]; if (!x) return;
  if (x.size > 1048576) { img.value = ''; return NEET.toast('The image is larger than 1 MB. Choose a smaller one.', 'err'); }
  const u = URL.createObjectURL(x); NEET.shrink(x, 800, d => pic = d); imgPrev.src = pvImg.src = u; [imgPrev, pvImg].forEach(e => e.classList.remove('d-none')); imgPh.classList.add('d-none'); };
f.addEventListener('submit', e => { e.preventDefault(); f.classList.add('was-validated');
  if (!f.checkValidity()) return NEET.toast('Fill in the marked fields first.', 'err');
  if (new Set(O.map(o => o.value.trim().toLowerCase())).size < 4) return NEET.toast('Two options are the same. Each option must be different.', 'err');
  const old = NEET.questions.find(x => x.id === editId), id = old ? old.id : NEET.bank.nextId(sub.value);
  NEET.bank.save(id, { id, sub: sub.value, topic: top_.value, diff: diff.value, text: txt.value.trim(), opts: O.map(o => o.value.trim()), ans: right(), pos: +pos.value, neg: +neg.value, exp: exp.value.trim(), status: act.checked ? 'Active' : 'Inactive', img: pic ? `<img src="${pic}" alt="Question figure">` : old ? old.img : null }); pic = null;
  if (e.submitter && e.submitter.dataset.more) { const s = sub.value, t = top_.value; f.reset(); f.classList.remove('was-validated'); sub.value = s; topics(); top_.value = t; [imgPrev, pvImg].forEach(x => x.classList.add('d-none')); imgPh.classList.remove('d-none'); preview(); txt.focus(); return NEET.toast('Question saved. Add the next one.'); }
  NEET.toast(`${id} saved to the question bank`); setTimeout(() => location.href = '{{ route('admin.questions') }}?q=' + id, 900); });
document.addEventListener('neet:ready', () => {
  topics();
  const q = NEET.questions.find(x => x.id === new URLSearchParams(location.search).get('id'));
  if (q) { head.textContent = 'Edit question ' + q.id; btnMore.classList.add('d-none'); sub.value = q.sub; topics(); top_.value = q.topic; diff.value = q.diff; txt.value = q.text; q.opts.forEach((o, i) => O[i].value = o);
    document.querySelectorAll('[name=ca]')[q.ans].checked = true; pos.value = q.pos; neg.value = q.neg; act.checked = q.status === 'Active'; exp.value = q.exp; }
  preview();
});
</script>
@endpush
