@extends('layouts.admin')

@section('title', 'Registration Management — Macnus NEET Admin')
@section('page_title', 'Registration Management')
@section('crumb', 'Students')

@section('content')
<div class="page-head"><div><h4>Registrations</h4><p>Check new registrations, confirm documents and follow incomplete applications.</p></div>
  <button class="btn btn-ghost" data-toast="Reminder emails queued for 138 pending registrations" data-toast-type="info"><i class="bi bi-envelope me-1"></i> Remind pending</button></div>
<ul class="nav nav-tabs-x mb-4" id="regTabs">
  <li class="nav-item"><button class="nav-link active" data-f="">All <span class="pill pill-gray ms-1">12</span></button></li>
  <li class="nav-item"><button class="nav-link" data-f="Pending">Awaiting payment <span class="pill pill-gold ms-1">2</span></button></li>
  <li class="nav-item"><button class="nav-link" data-f="Paid">Confirmed <span class="pill pill-green ms-1">8</span></button></li>
  <li class="nav-item"><button class="nav-link" data-f="Failed">Payment failed <span class="pill pill-rose ms-1">1</span></button></li>
</ul>
<div class="row g-4" id="cards"></div>
@endsection

@push('scripts')
<script>
let f = '';
function draw(){ cards.innerHTML = NEET.students.filter(s => !f || s.pay === f).map(s => `
  <div class="col-md-6 col-xl-4"><div class="card-x card-hover h-100"><div class="card-x-body">
    <div class="d-flex gap-3 align-items-center mb-3">${NEET.avatar(s.name,'avatar-lg')}<div class="flex-grow-1"><b>${s.name}</b><div class="small text-ink-3">${s.reg} · ${s.date}</div></div>${NEET.pill(s.pay)}</div>
    <dl class="kv small mb-3" style="grid-template-columns:90px 1fr"><dt>Email</dt><dd class="text-truncate">${s.email}</dd><dt>Mobile</dt><dd>${s.mobile}</dd><dt>Category</dt><dd>${s.cat}</dd><dt>Location</dt><dd>${s.city}</dd></dl>
    <div class="d-flex gap-2">${s.pay==='Paid' ? '<button class="btn btn-light-navy btn-sm flex-fill" onclick="NEET.toast(\'Registration approved\')"><i class="bi bi-check2"></i> Approve</button>' : '<button class="btn btn-gold btn-sm flex-fill" onclick="NEET.toast(\'Payment reminder sent\',\'info\')"><i class="bi bi-bell"></i> Send reminder</button>'}<button class="btn btn-ghost btn-sm" onclick="NEET.toast(\'Opening registration form (demo)\',\'info\')"><i class="bi bi-eye"></i></button><button class="btn btn-ghost btn-sm text-danger" onclick="NEET.toast(\'Registration rejected\',\'err\')"><i class="bi bi-x-lg"></i></button></div>
  </div></div></div>`).join(''); }
document.querySelectorAll('#regTabs button').forEach(b => b.onclick = () => { document.querySelectorAll('#regTabs button').forEach(x=>x.classList.remove('active')); b.classList.add('active'); f = b.dataset.f; draw(); });
draw();
</script>
@endpush
