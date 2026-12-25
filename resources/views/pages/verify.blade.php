@extends('layouts.app')

@section('title', 'Verify a Scorecard — TESTIFY')
@section('body_class', 'bg-soft')

@section('body')
<nav class="navbar site-nav py-2"><div class="container">@include('partials.logo')<a href="{{ route('home') }}" class="btn btn-ghost btn-sm">Home</a></div></nav>
<div class="container py-5" style="max-width:720px">
  <div class="text-center mb-4"><h2 class="fw-700">Verify a scorecard</h2><p class="text-ink-2">Scan the QR code on the scorecard, or enter its number.</p></div>
  <form class="card-x card-x-body mb-4" id="vf"><label class="form-label" for="scn">Scorecard number</label>
    <div class="input-group input-group-lg"><input class="form-control" id="scn" required placeholder="SC-NMX01-B02-000142" autocomplete="off"><button class="btn btn-navy">Verify</button></div></form>
  <div id="out" aria-live="polite"></div>
</div>
@endsection

@push('scripts')
<script>
function check() {
  const no = scn.value.trim().toUpperCase(), m = no.match(/^SC-NMX(\d{2})-B02-0(\d{5})$/), c = m && NEET.card('NMX-' + m[1], 'NMX26-' + m[2]);
  document.getElementById('out').innerHTML = c && c.published ? `<div class="card-x"><div class="card-x-head" style="background:var(--green-soft)"><h5 class="text-success"><i class="icon-badge-check me-2"></i>Genuine scorecard</h5><span class="pill pill-green">Verified</span></div><div class="card-x-body"><dl class="kv mb-0">${[['Scorecard No.', c.no], ['Candidate', c.r.name], ['Roll No.', c.roll], ['Examination', c.exam.title], ['Batch', 'Batch 02'], ['Total marks', `${c.r.total} / ${c.exam.marks}`], ['Batch rank', c.r.rank], ['Published on', c.out.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })]].map(([k, v]) => `<dt>${k}</dt><dd>${NEET.esc(v)}</dd>`).join('')}</dl></div></div>`
    : `<div class="card-x"><div class="card-x-head" style="background:var(--rose-soft)"><h5 class="text-danger"><i class="icon-circle-x me-2"></i>No scorecard found</h5></div><div class="card-x-body">There is no published scorecard with the number <b>${NEET.esc(no)}</b>. Check the number and try again.</div></div>`;
}
vf.onsubmit = e => { e.preventDefault(); check(); };
document.addEventListener('neet:ready', () => { const q = new URLSearchParams(location.search).get('sc'); if (q) { scn.value = q; check(); } });
</script>
@endpush
