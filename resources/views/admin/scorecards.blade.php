@extends('layouts.admin')

@section('title', 'Scorecard Management — Macnus NEET Admin')
@section('page_title', 'Scorecard Management')
@section('crumb', 'Results')

@section('content')
<div class="page-head"><div><h4>Scorecards</h4><p>Create, preview and reissue NEET-style A4 scorecards with QR verification.</p></div>
  <div class="d-flex gap-2"><button class="btn btn-ghost" data-bs-toggle="modal" data-bs-target="#mTpl"><i class="bi bi-palette me-1"></i> Template settings</button><button class="btn btn-navy" data-toast="Generating 121 scorecards for Batch 03… done"><i class="bi bi-lightning-charge me-1"></i> Bulk generate</button></div></div>
<div class="row g-4">
  <div class="col-xl-8"><div class="card-x">
    <div class="card-x-head"><div class="toolbar"><select class="form-select form-select-sm" style="width:auto"><option>Model Exam 03 · Batch 03</option></select><div class="search-box"><i class="bi bi-search"></i><input class="form-control form-control-sm" id="q" placeholder="Search…"></div></div></div>
    <div class="table-responsive"><table class="table table-x" id="tbl"><thead><tr><th>Scorecard No.</th><th>Student</th><th>Total</th><th>Rank</th><th>Generated</th><th>Downloads</th><th></th></tr></thead><tbody></tbody></table></div>
  </div></div>
  <div class="col-xl-4"><div class="card-x"><div class="card-x-head"><h6>Template preview</h6><a href="{{ route('scorecard') }}" class="small fw-600">Open full</a></div><div class="card-x-body">
    <a href="{{ route('scorecard') }}" class="d-block border rounded-3 p-3 bg-soft text-decoration-none">
      <div class="d-flex justify-content-between align-items-center pb-2 mb-2" style="border-bottom:2px solid var(--navy-800)"><span class="brand-mark" style="width:26px;height:26px;font-size:.7rem"><i class="bi bi-heart-pulse"></i></span><b class="small text-dark">NEET MODEL EXAMINATION · Score Card</b><i class="bi bi-qr-code text-dark"></i></div>
      <div class="d-grid gap-1"><div style="height:8px;background:#dfe5f0;border-radius:3px"></div><div style="height:8px;background:#dfe5f0;border-radius:3px;width:80%"></div><div style="height:22px;background:var(--navy-800);border-radius:3px;margin-top:6px"></div><div style="height:8px;background:#dfe5f0;border-radius:3px"></div><div style="height:8px;background:#dfe5f0;border-radius:3px;width:60%"></div></div>
    </a>
    <dl class="kv small mt-3 mb-0" style="grid-template-columns:120px 1fr"><dt>Paper</dt><dd>A4 portrait</dd><dt>QR target</dt><dd>/verify?sc=…</dd><dt>Signatory</dt><dd>Controller of Examinations</dd><dt>Watermark</dt><dd>MODEL EXAMINATION</dd></dl>
  </div></div></div>
</div>
<div class="modal fade" id="mTpl" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" data-demo="Scorecard template updated">
  <div class="modal-header"><h5 class="modal-title">Scorecard template</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><div class="mb-3"><label class="form-label">Institution logo</label><input type="file" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Authorised signatory</label><input class="form-control" value="Controller of Examinations"></div>
  <div class="mb-3"><label class="form-label">Signature image</label><input type="file" class="form-control"></div>
  <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" checked id="t1"><label class="form-check-label" for="t1">Show percentile (only if statistically valid)</label></div>
  <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked id="t2"><label class="form-check-label" for="t2">Show category rank</label></div></div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-navy">Save template</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
document.querySelector('#tbl tbody').innerHTML = NEET.results.map((r,i) => `<tr><td><code>SC-NMX03-B03-${r.reg.slice(-6)}</code></td><td><div class="user-cell">${NEET.avatar(r.name)}<div class="t-strong">${r.name}<small>${r.reg}</small></div></div></td><td class="t-strong">${r.total}/720</td><td>#${r.rank}</td><td class="small">30 Nov 2026</td><td>${(i*3+2)%9}</td><td class="text-end"><div class="d-flex gap-1 justify-content-end"><a href="{{ route('scorecard') }}" class="btn btn-ghost btn-icon btn-sm"><i class="bi bi-eye"></i></a><button class="btn btn-ghost btn-icon btn-sm" onclick="NEET.toast('Scorecard regenerated')"><i class="bi bi-arrow-repeat"></i></button><button class="btn btn-ghost btn-icon btn-sm" onclick="NEET.toast('Scorecard emailed to student')"><i class="bi bi-envelope"></i></button></div></td></tr>`).join('');
NEET.bindFilter('#q','#tbl');
</script>
@endpush
