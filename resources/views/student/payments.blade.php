@extends('layouts.student')

@section('title', 'Payment History — Macnus NEET')
@section('page_title', 'Payment History')
@section('crumb', 'Student')

@section('content')
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card-x stat"><span class="ico ico-green"><i class="bi bi-wallet2"></i></span><div><div class="lbl">Total paid</div><div class="val">₹1,499</div></div></div></div>
  <div class="col-md-4"><div class="card-x stat"><span class="ico ico-navy"><i class="bi bi-receipt"></i></span><div><div class="lbl">Invoices</div><div class="val">1</div></div></div></div>
  <div class="col-md-4"><div class="card-x stat"><span class="ico ico-gold"><i class="bi bi-arrow-counterclockwise"></i></span><div><div class="lbl">Refunds</div><div class="val">0</div></div></div></div>
</div>
<div class="card-x">
  <div class="card-x-head"><h5>Transactions</h5></div>
  <div class="table-responsive">
    <table class="table table-x">
      <thead><tr><th>Date</th><th>Description</th><th>Transaction ID</th><th>Method</th><th>Amount</th><th>Status</th><th class="text-end">Invoice</th></tr></thead>
      <tbody>
        <tr><td>08 Dec 2026, 10:42 AM</td><td class="t-strong">Model Exam Series (3 exams)</td><td><code>pay_PQx81LmA2bC9</code></td><td>UPI</td><td class="t-strong">₹1,499.00</td><td><span class="pill pill-green pill-dot">Paid</span></td><td class="text-end"><a href="{{ route('invoice') }}" class="btn btn-light-navy btn-sm"><i class="bi bi-download"></i> INV-2026-0142</a></td></tr>
        <tr><td>08 Dec 2026, 10:36 AM</td><td class="t-strong">Model Exam Series (3 exams)</td><td><code>pay_PQx79KkF0aZ2</code></td><td>Card</td><td>₹1,499.00</td><td><span class="pill pill-rose pill-dot">Failed</span></td><td class="text-end text-ink-3 small">Not charged</td></tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
