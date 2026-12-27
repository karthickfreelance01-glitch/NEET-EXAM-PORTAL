@extends('layouts.admin')

@section('title', 'Import Questions — TESTIFY Admin')
@section('page_title', 'Import Questions')
@section('crumb', 'Question Bank')

@section('content')
<div class="page-head"><div><h4>Import questions from Excel or CSV</h4><p>Download the template, fill it in, then check the rows before you import them.</p></div><a href="{{ route('admin.questions') }}" class="btn btn-ghost"><i class="icon-arrow-left me-1"></i> Question bank</a></div>
<div class="stepper" id="steps"><div class="s active"><b>1</b> Choose file</div><div class="bar"></div><div class="s"><b>2</b> Check rows</div><div class="bar"></div><div class="s"><b>3</b> Import</div></div>

<div class="row g-4 mb-4">
  <div class="col-lg-7"><div class="card-x h-100"><div class="card-x-head"><h5>Question file</h5><button class="btn btn-ghost btn-sm" id="sample"><i class="icon-wand-sparkles me-1"></i> Use a sample file</button></div><div class="card-x-body">
    <label class="upload-box d-block py-5" id="drop"><i class="icon-file-spreadsheet fs-1 text-teal"></i><div class="fw-600 text-navy mt-2" id="fname">Drop a file here or click to choose</div><div class="small text-ink-3">.xlsx or .csv, up to 5 MB</div><input type="file" class="d-none" id="file" accept=".xlsx,.csv"></label>
  </div></div></div>
  <div class="col-lg-5"><div class="card-x h-100"><div class="card-x-head"><h5>Template</h5><button class="btn btn-light-navy btn-sm" id="tpl"><i class="icon-download me-1"></i> Download template</button></div><div class="card-x-body small">
    <dl class="kv mb-0" style="grid-template-columns:130px 1fr"><dt>subject</dt><dd>Physics, Chemistry, Botany or Zoology</dd><dt>topic</dt><dd>For example Optics</dd><dt>difficulty</dt><dd>Easy, Medium or Hard</dd><dt>question</dt><dd>Full question text</dd><dt>option_a – option_d</dt><dd>Four different options</dd><dt>correct_answer</dt><dd>A, B, C or D</dd><dt>positive_marks</dt><dd>Usually 4</dd><dt>negative_marks</dt><dd>Usually 1</dd><dt>explanation</dt><dd>Optional</dd><dt>question_image</dt><dd>Optional. Paste the image path here. <a href="{{ route('admin.questions.images') }}">Upload images and copy paths</a></dd></dl>
  </div></div></div>
</div>

<div class="card-x d-none" id="result">
  <div class="card-x-head"><h5>Rows found</h5><div class="d-flex gap-2 align-items-center flex-wrap"><span class="pill pill-green pill-dot" id="okN"></span><span class="pill pill-rose pill-dot" id="badN"></span><div class="form-check form-switch mb-0 ms-2"><input class="form-check-input" type="checkbox" id="onlyBad"><label class="form-check-label small" for="onlyBad">Show problems only</label></div></div></div>
  <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Row</th><th>Subject</th><th>Topic</th><th style="width:38%">Question</th><th>Answer</th><th>Marks</th><th>Check</th></tr></thead><tbody></tbody></table></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" id="pager"></div>
  <div class="card-x-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2"><span class="small text-ink-3">Rows with a problem are skipped. Correct them in the file and import it again.</span><div class="d-flex gap-2"><button class="btn btn-ghost" onclick="location.reload()">Start again</button><button class="btn btn-navy" id="go"></button></div></div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
@include('partials.question-images')
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
const COLS = ['subject', 'topic', 'difficulty', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'positive_marks', 'negative_marks', 'explanation', 'question_image'];
const DEMO = [
  ['Physics', 'Kinematics', 'Medium', 'The distance covered in 6 s, from the graph, is:', '60 m', '40 m', '50 m', '30 m', 'C', 4, 1, 'Area under the graph = 10 + 40 = 50 m', 'assets/question-images/physics-velocity-time-graph.png'],
  ['Chemistry', 'Equilibrium', 'Easy', 'The pH at the point E of this titration is:', '7', '1', '9', '13', 'A', 4, 1, 'A strong acid and a strong base are neutral at the equivalence point.', 'assets/question-images/chemistry-titration-curve.png'],
  ['Physics', 'Optics', 'Easy', 'The power of a convex lens of focal length 25 cm is:', '2 D', '4 D', '0.25 D', '−4 D', 'B', 4, 1, 'P = 1/f = 1/0.25'],
  ['Chemistry', 'Equilibrium', 'Medium', 'The pH of a 0.001 M solution of HCl is:', '1', '2', '3', '11', 'C', 4, 1, 'pH = −log(0.001)'],
  ['Botany', 'Genetics', 'Medium', 'The phenotypic ratio of a dihybrid cross in F₂ is:', '3 : 1', '9 : 3 : 3 : 1', '1 : 2 : 1', '1 : 1', 'B', 4, 1, ''],
  ['Zoology', 'Circulation', 'Easy', 'The pacemaker of the human heart is the:', 'AV node', 'SA node', 'Bundle of His', 'Purkinje fibres', 'B', 4, 1, ''],
  ['Physics', 'Kinematics', 'Easy', 'A body starts from rest at 2 m s⁻². Its speed after 5 s is:', '5 m s⁻¹', '10 m s⁻¹', '25 m s⁻¹', '2.5 m s⁻¹', 'E', 4, 1, ''],
  ['Maths', 'Algebra', 'Easy', 'The value of 2 + 2 is:', '3', '4', '5', '6', 'B', 4, 1, ''],
  ['Chemistry', 'Organic Chemistry', 'Easy', 'The IUPAC name of CH₃COOH is:', 'Ethanol', 'Ethanoic acid', 'Ethanoic acid', 'Methanal', 'B', 4, 1, ''],
  ['Zoology', 'Excretion', 'Medium', 'The excretory organs of the cockroach are:', 'Nephridia', 'Flame cells', 'Malpighian tubules', 'Kidneys', 'C', 4, 1, ''],
  ['Physics', 'Optics', 'Medium', 'The focal length of the lens in the figure is:', '5 cm', '10 cm', '15 cm', '20 cm', 'B', 4, 1, '', 'assets/question-images/not-uploaded.png']
];
let rows = [], done = 0;
const step = n => document.querySelectorAll('#steps .s').forEach((s, i) => { s.className = 's' + (i < n ? ' done' : i === n ? ' active' : ''); });
function check(r) {
  const e = [], o = ['option_a', 'option_b', 'option_c', 'option_d'].map(k => String(r[k] ?? '').trim());
  if (!['physics', 'chemistry', 'botany', 'zoology'].includes(String(r.subject ?? '').trim().toLowerCase())) e.push('Unknown subject');
  if (!String(r.topic ?? '').trim()) e.push('Topic is missing');
  if (r.image_given) { if (!r.image) e.push('Image not found. Upload it in Question Images first'); } else if (!String(r.question ?? '').trim()) e.push('Question is missing');
  if (o.some(x => !x)) e.push('An option is missing'); else if (new Set(o.map(x => x.toLowerCase())).size < 4) e.push('Two options are the same');
  if (!/^[abcd]$/i.test(String(r.correct_answer ?? '').trim())) e.push('Correct answer must be A, B, C or D');
  if (!(+r.positive_marks > 0) || !(+r.negative_marks >= 0)) e.push('Marks are not valid');
  return e;
}
const table = NEET.table({ body: '#tbl tbody', foot: '#pager', noun: 'rows', empty: 'No rows to show.', row: r => `<tr><td>${r.n}</td><td>${NEET.esc(r.subject ?? '—')}</td><td>${NEET.esc(r.topic ?? '—')}</td><td>${NEET.esc(r.question ?? '—')}${r.image ? `<div class="q-row-img">${NEET.imgTag(r.image)}</div>` : ''}</td><td class="t-strong">${NEET.esc(r.correct_answer ?? '—')}</td><td class="text-nowrap">+${NEET.esc(r.positive_marks ?? '?')} / −${NEET.esc(r.negative_marks ?? '?')}</td><td>${r.err.length ? `<span class="text-danger small fw-600"><i class="icon-circle-x me-1"></i>${r.err.join('. ')}</span>` : '<span class="text-success small fw-600"><i class="icon-circle-check me-1"></i>Ready</span>'}</td></tr>` });
function load(list, name) {
  const have = NEET.images().map(x => x.path);
  rows = list.map((r, i) => { const x = {}; Object.keys(r).forEach(k => x[k.trim().toLowerCase().replace(/\s+/g, '_')] = r[k]); x.n = i + 2;
    const given = x.question_image ?? x.image_path ?? x.image, path = NEET.imgPath(given), hit = path && have.find(p => p.toLowerCase() === path.toLowerCase());
    x.image_given = String(given ?? '').trim() !== ''; x.image = hit || null; if (x.image && !String(x.question ?? '').trim()) x.question = 'Look at the image and choose the correct answer.'; x.err = check(x); return x; });
  if (!rows.length) return NEET.toast('The file has no question rows under the header.', 'err');
  const ok = rows.filter(r => !r.err.length).length;
  fname.textContent = name; okN.textContent = ok + ' ready'; badN.textContent = (rows.length - ok) + ' with a problem';
  go.disabled = !ok; go.innerHTML = `<i class="icon-check me-1"></i> Import ${ok} question${ok === 1 ? '' : 's'}`;
  result.classList.remove('d-none'); onlyBad.checked = false; table.show(rows); step(1); result.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
onlyBad.onchange = () => table.show(onlyBad.checked ? rows.filter(r => r.err.length) : rows);
async function read(f) {
  if (!f) return;
  if (!/\.(xlsx|csv)$/i.test(f.name)) return NEET.toast('Choose an .xlsx or .csv file.', 'err');
  if (f.size > 5242880) return NEET.toast('The file is larger than 5 MB.', 'err');
  try {
    const wb = /\.csv$/i.test(f.name) ? XLSX.read(await f.text(), { type: 'string', raw: true }) : XLSX.read(await f.arrayBuffer());
    load(XLSX.utils.sheet_to_json(wb.Sheets[wb.SheetNames[0]]), f.name);
  } catch (e) { NEET.toast('The file could not be read. Use the template and try again.', 'err'); }
}
file.onchange = () => read(file.files[0]);
['dragover', 'dragleave', 'drop'].forEach(t => drop.addEventListener(t, e => { e.preventDefault(); drop.classList.toggle('drag', t === 'dragover'); if (t === 'drop') read(e.dataTransfer.files[0]); }));
sample.onclick = () => load(DEMO.map(r => Object.fromEntries(COLS.map((c, i) => [c, r[i]]))), 'sample-questions.xlsx');
tpl.onclick = () => { const ws = XLSX.utils.aoa_to_sheet([COLS, ...DEMO.slice(0, 4).map(r => COLS.map((c, i) => r[i] ?? ''))]), wb = XLSX.utils.book_new(); ws['!cols'] = COLS.map(c => ({ wch: c === 'question' || c === 'question_image' ? 52 : c === 'explanation' ? 34 : 16 }));
  XLSX.utils.book_append_sheet(wb, ws, 'Questions'); XLSX.writeFile(wb, 'question-template.xlsx'); NEET.toast('Template downloaded'); };
go.onclick = () => { const ok = rows.filter(r => !r.err.length).length;
  NEET.confirm({ title: `Import ${ok} questions?`, text: `${rows.length - ok} rows with a problem will be skipped.`, ok: 'Import', icon: 'icon-file-up' }, () => { const cap = v => { v = String(v ?? '').trim(); return v[0].toUpperCase() + v.slice(1).toLowerCase(); }, n = {}, add = {};
    rows.filter(r => !r.err.length).forEach((r, k) => { const sub = cap(r.subject), id = NEET.bank.nextId(sub, n[sub] = (n[sub] ?? -1) + 1), d = cap(r.difficulty || 'Medium'); add[id] = { id, sub, topic: String(r.topic).trim(), diff: ['Easy', 'Medium', 'Hard'].includes(d) ? d : 'Medium', text: String(r.question).trim(), opts: ['option_a', 'option_b', 'option_c', 'option_d'].map(k => String(r[k]).trim()), ans: 'ABCD'.indexOf(String(r.correct_answer).trim().toUpperCase()), pos: +r.positive_marks, neg: +r.negative_marks, exp: String(r.explanation ?? '').trim(), ...(r.image ? { image: r.image, img: NEET.imgTag(r.image) } : { img: null }), at: Date.now() - k, status: 'Active' }; });
    NEET.bank.merge(add); step(3); go.disabled = true; NEET.notify('student', 'icon-circle-question-mark', 'ico-gold', 'New in Question Bank', `${ok} question${ok === 1 ? ' was' : 's were'} added`); NEET.log('', 'icon-file-up', 'text-navy', `${ok} question${ok === 1 ? '' : 's'} imported from Excel`); NEET.toast(`${ok} questions added to the question bank`, 'ok', 'Import complete'); }); };
</script>
@endpush
