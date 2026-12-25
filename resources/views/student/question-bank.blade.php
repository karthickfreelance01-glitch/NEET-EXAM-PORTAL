@extends('layouts.student')

@section('title', 'Question Bank — TESTIFY')
@section('page_title', 'Question Bank')
@section('crumb', 'Student')

@section('content')
<div class="page-head"><div><h4>Question bank</h4><p>Question papers in PDF from your examination cell. Read them here or download them.</p></div>
  <div class="search-box" style="min-width:240px"><i class="icon-search"></i><input class="form-control" id="q" placeholder="Search a PDF" aria-label="Search a PDF"></div></div>
<ul class="nav nav-tabs-x mb-4" id="tabs"></ul>
<div class="row g-3" id="cards"></div>
@endsection

@push('scripts')
@include('partials.question-pdfs')
<script>
const TONE = { Physics: 'ico-blue', Chemistry: 'ico-gold', Biology: 'ico-green', 'All subjects': 'ico-navy' }; let sub = '';
function draw() {
  const all = NEET.pdfs().filter(p => !p.hidden), t = q.value.trim().toLowerCase(), list = all.filter(p => (!sub || p.sub === sub) && (!t || (p.title + p.sub).toLowerCase().includes(t)));
  tabs.innerHTML = [['', 'All'], ...Object.keys(TONE).filter(s => all.some(p => p.sub === s)).map(s => [s, s === 'All subjects' ? 'Full papers' : s])].map(([v, l]) => `<li class="nav-item"><button class="nav-link ${v === sub ? 'active' : ''}" data-s="${v}">${l} <span class="pill pill-gray ms-1">${all.filter(p => !v || p.sub === v).length}</span></button></li>`).join('');
  tabs.querySelectorAll('button').forEach(b => b.onclick = () => { sub = b.dataset.s; draw(); });
  cards.innerHTML = list.map(p => `<div class="col-md-6 col-xxl-4"><div class="card-x card-hover pdf-card h-100"><span class="pdf-ico ${TONE[p.sub] || 'ico-navy'}"><i class="icon-file-text"></i></span><div class="flex-grow-1" style="min-width:0"><b class="d-block">${NEET.esc(p.title)}</b><div class="small text-ink-3 mb-3">${p.sub}, PDF, ${NEET.bytes(p.size)}${p.at ? ', added ' + NEET.ago(p.at).toLowerCase() : ''}</div>
    <div class="d-flex gap-2 flex-wrap"><button class="btn btn-navy btn-sm" data-view="${NEET.esc(p.id)}"><i class="icon-eye me-1"></i> View</button><button class="btn btn-ghost btn-sm" data-down="${NEET.esc(p.id)}"><i class="icon-download me-1"></i> Download</button></div></div>${p.at && Date.now() - p.at < 2592e5 ? '<span class="pill pill-gold">New</span>' : ''}</div></div>`).join('')
    || `<div class="col-12"><div class="card-x empty"><i class="icon-file-text"></i><p class="mt-2 mb-0">${all.length ? 'No PDF matches.' : 'No question PDF yet. It appears here when the administrator uploads one.'}</p></div></div>`;
  cards.querySelectorAll('[data-view]').forEach(b => b.onclick = () => NEET.pdfOpen(b.dataset.view)); cards.querySelectorAll('[data-down]').forEach(b => b.onclick = () => NEET.pdfDownload(b.dataset.down));
}
q.oninput = draw; document.addEventListener('neet:ready', draw); document.addEventListener('neet:state', draw);
</script>
@endpush
