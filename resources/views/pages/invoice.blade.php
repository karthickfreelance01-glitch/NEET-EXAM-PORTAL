@extends('layouts.app')

@section('title', 'Invoice — TESTIFY')
@section('body_class', 'bg-soft')

@php($org = config('neet.org'))
@section('body')
<div class="sc-actions no-print">
  <a href="{{ route('student.payments') }}" id="back" class="btn btn-ghost btn-sm"><i class="icon-arrow-left"></i> Back to payments</a>
  <div class="d-flex gap-2"><button class="btn btn-light-navy btn-sm" onclick="print()"><i class="icon-printer me-1"></i> Print</button><button class="btn btn-gold btn-sm" onclick="print()" title="Choose Save as PDF in the print window"><i class="icon-download me-1"></i> Download PDF</button></div>
</div>
<div class="invoice">
  <div class="d-flex justify-content-between flex-wrap gap-3 pb-4" style="border-bottom:3px solid var(--gold)">
    <div><img src="{{ asset('assets/img/testify-logo.png') }}" alt="{{ $org['name'] }}" style="height:84px" class="mb-2"><div class="small text-ink-2">{{ $org['address'] }}<br>GSTIN {{ $org['gstin'] }}, {{ $org['email'] }}</div></div>
    <div class="text-end"><h3 class="fw-700 text-navy mb-1">TAX INVOICE</h3><div class="small text-ink-2">Invoice No. <b class="text-dark" data-f="inv"></b><br>Date: <span data-f="day"></span></div><div class="mt-2" id="st"></div></div>
  </div>
  <div class="row py-4 g-4">
    <div class="col-sm-6"><div class="ls-up text-ink-3 mb-2">Billed to</div><b data-f="name"></b><div class="small text-ink-2">Student ID <span data-f="sid"></span>, application <span data-f="reg"></span><br><span data-f="place"></span><br><span data-f="email"></span>, +91 <span data-f="mobile"></span></div></div>
    <div class="col-sm-6 text-sm-end"><div class="ls-up text-ink-3 mb-2">Payment details</div><div class="small text-ink-2">Method: <span data-f="method"></span> (Razorpay)<br>Transaction ID: <b class="text-dark" data-f="txn"></b><br>Order ID: <span data-f="order"></span><br>Paid on: <span data-f="date"></span></div></div>
  </div>
  <div class="table-responsive"><table class="table table-x border"><thead><tr><th>#</th><th>Description</th><th>SAC</th><th class="text-end">Qty</th><th class="text-end">Amount</th></tr></thead>
    <tbody><tr><td>1</td><td class="t-strong" data-f="plan"></td><td>999293</td><td class="text-end">1</td><td class="text-end" data-f="net"></td></tr></tbody></table></div>
  <div class="row justify-content-end"><div class="col-sm-6">
    <div class="d-flex justify-content-between small py-1"><span class="text-ink-2">Taxable value</span><span data-f="net"></span></div>
    <div class="d-flex justify-content-between small py-1"><span class="text-ink-2">CGST 9%</span><span data-f="half"></span></div>
    <div class="d-flex justify-content-between small py-1"><span class="text-ink-2">SGST 9%</span><span data-f="half"></span></div>
    <div class="d-flex justify-content-between py-2 border-top mt-2"><b>Total paid</b><b class="fs-5 text-navy" data-f="total"></b></div>
    <div class="small text-ink-3 text-end">Rupees <span data-f="words"></span> Only</div>
  </div></div>
  <div class="border-top mt-4 pt-3 small text-ink-3">This is a computer-generated invoice and needs no signature.</div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const P = new URLSearchParams(location.search), p = NEET.payments.find(x => x.inv === P.get('inv')) || NEET.payments.find(x => x.reg === 'NMX26-00142'), s = NEET.students.find(x => x.reg === p.reg) || {}, money = n => '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const half = Math.round((p.amt - p.amt / 1.18) * 50) / 100, v = { ...p, sid: s.sid || '—', email: s.email || '—', mobile: s.mobile || '—', place: s.sid === 'STU26-00142' ? '14, Perundurai Road, Erode, Tamil Nadu 638011' : [s.city, s.state].filter(Boolean).join(', '), day: p.date.split(',')[0], plan: { 999: 'Single Model Exam (1 examination)', 1499: 'Model Exam Series (3 examinations)', 2499: 'Complete + Grand Test (4 examinations)' }[p.amt], net: money(p.amt - half * 2), half: money(half), total: money(p.amt), words: NEET.words(p.amt) };
  document.querySelectorAll('[data-f]').forEach(x => x.textContent = v[x.dataset.f]); document.title = `Invoice ${p.inv} — TESTIFY`;
  document.getElementById('st').innerHTML = p.status === 'Refunded' ? NEET.pill('Refunded') : '<span class="pill pill-green">PAID</span>';
  if (P.get('from') === 'admin') document.getElementById('back').href = '{{ route('admin.payments') }}';
})();
</script>
@endpush
