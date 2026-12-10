@extends('layouts.app')

@section('title', 'Invoice INV-2026-0142 — Macnus NEET Model Examination')
@section('body_class', 'bg-soft')

@section('body')
<div class="sc-actions no-print">
  <a href="{{ route('student.payments') }}" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i> Back to payments</a>
  <div class="d-flex gap-2"><button class="btn btn-light-navy btn-sm" onclick="print()"><i class="bi bi-printer me-1"></i> Print</button><button class="btn btn-navy btn-sm" onclick="print()"><i class="bi bi-download me-1"></i> Download PDF</button></div>
</div>
<div class="invoice">
  <div class="d-flex justify-content-between flex-wrap gap-3 pb-4 border-bottom">
    <div>
      <div class="brand mb-2"><span class="brand-mark"><i class="bi bi-heart-pulse"></i></span><span>Macnus NEET Academy<small>NEET Model Examination</small></span></div>
      <div class="small text-ink-2">2nd Floor, Gandhi Road, Erode, Tamil Nadu 638001<br>GSTIN: 33ABCDE1234F1Z5 · exams@macnusneet.in</div>
    </div>
    <div class="text-end">
      <h3 class="fw-800 text-navy mb-1">TAX INVOICE</h3>
      <div class="small text-ink-2">Invoice No. <b class="text-dark">INV-2026-0142</b><br>Date: 08 Dec 2026</div>
      <span class="pill pill-green mt-2"><i class="bi bi-check-circle"></i> PAID</span>
    </div>
  </div>
  <div class="row py-4 g-4">
    <div class="col-sm-6"><div class="ls-up text-ink-3 mb-2">Billed to</div><b>Aarav Krishnan</b><div class="small text-ink-2">Reg. No. NMX26-00142<br>14, Perundurai Road, Erode 638011<br>aarav.k@gmail.com · +91 98431 22014</div></div>
    <div class="col-sm-6 text-sm-end"><div class="ls-up text-ink-3 mb-2">Payment details</div><div class="small text-ink-2">Method: UPI (Razorpay)<br>Transaction ID: <b class="text-dark">pay_PQx81LmA2bC9</b><br>Order ID: order_PQx7Za91<br>Paid on: 08 Dec 2026, 10:42 AM</div></div>
  </div>
  <table class="table table-x border">
    <thead><tr><th>#</th><th>Description</th><th>SAC</th><th class="text-end">Qty</th><th class="text-end">Amount</th></tr></thead>
    <tbody>
      <tr><td>1</td><td class="t-strong">NEET Model Examination Series (3 exams)<div class="small text-ink-3 fw-normal">Batch 01 · Model Exams 01–03 · Online live examination</div></td><td>999293</td><td class="text-end">1</td><td class="text-end">₹1,270.34</td></tr>
    </tbody>
  </table>
  <div class="row justify-content-end"><div class="col-sm-6">
    <div class="d-flex justify-content-between small py-1"><span class="text-ink-2">Taxable value</span><span>₹1,270.34</span></div>
    <div class="d-flex justify-content-between small py-1"><span class="text-ink-2">CGST @ 9%</span><span>₹114.33</span></div>
    <div class="d-flex justify-content-between small py-1"><span class="text-ink-2">SGST @ 9%</span><span>₹114.33</span></div>
    <div class="d-flex justify-content-between py-2 border-top mt-2"><b>Total paid</b><b class="fs-5 text-navy">₹1,499.00</b></div>
    <div class="small text-ink-3 text-end">Rupees One Thousand Four Hundred Ninety Nine Only</div>
  </div></div>
  <div class="border-top mt-4 pt-3 small text-ink-3 d-flex justify-content-between flex-wrap gap-2"><span>This is a computer-generated invoice and needs no signature.</span><span>Thank you for registering!</span></div>
</div>
@endsection
