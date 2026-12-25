@extends('layouts.admin')

@section('title', 'Reports — TESTIFY Admin')
@section('page_title', 'Reports')
@section('crumb', 'System')

@section('content')
<div class="page-head"><div><h4>Reports</h4><p>Download a report for Excel, or print it and save it as PDF.</p></div>
  <div class="d-flex gap-2 align-items-center"><label class="small text-ink-3 text-nowrap" for="ex">Examination</label><select class="form-select" id="ex" style="width:auto"></select></div></div>
<div class="row g-4 mb-4">
  <div class="col-xl-8"><div class="card-x h-100"><div class="card-x-head"><h5>Fee collection, last 20 days</h5></div><div class="card-x-body"><div style="position:relative;height:280px"><canvas id="r1"></canvas></div></div></div></div>
  <div class="col-xl-4"><div class="card-x h-100"><div class="card-x-head"><h5>Students by category</h5></div><div class="card-x-body"><div style="position:relative;height:280px"><canvas id="r2"></canvas></div></div></div></div>
</div>
<div class="row g-4" id="cards"></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="{{ asset('assets/js/bank.js') }}?v={{ config('neet.version') }}"></script>
<script>
const $ = id => document.getElementById(id), code = () => $('ex').value, rs = () => NEET.resultsFor(code());
NEET.fill($('ex'), NEET.closed().map(e => [e.code, NEET.esc(e.title)]));
const R = [
  ['Student list', 'Every student with batch, category and payment', 'icon-users', 'ico-navy', () => [['Student ID', 'Application No.', 'Name', 'Category', 'City', 'Batch', 'Payment', 'Status'], ...NEET.students.map(s => [s.sid, s.reg, s.name, s.cat, s.city, s.batch, s.pay, s.status])]],
  ['Payment and GST', 'Each payment with the taxable amount and GST', 'icon-indian-rupee', 'ico-gold', () => [['Date', 'Student', 'Invoice', 'Method', 'Taxable', 'GST 18%', 'Total', 'Status'], ...NEET.payments.map(p => [p.date, p.name, p.inv, p.method, (p.amt / 1.18).toFixed(2), (p.amt - p.amt / 1.18).toFixed(2), p.amt.toFixed(2), p.status])]],
  ['Rank list', 'Subject marks, total and rank of the chosen examination', 'icon-trophy', 'ico-green', () => [['Rank', 'Name', 'Student ID', 'Roll number', 'Physics', 'Chemistry', 'Biology', 'Total', '%'], ...rs().map(r => [r.rank, r.name, r.sid, NEET.roll(r, code()), r.phy, r.chem, r.bio, r.total, (r.total / 7.2).toFixed(2)])], 1],
  ['Subject analysis', 'Average, highest and accuracy in each subject', 'icon-chart-column', 'ico-blue', () => [['Subject', 'Average', 'Highest', 'Lowest', 'Accuracy'], ...[['Physics', 'phy', 0], ['Chemistry', 'chem', 1], ['Biology (Botany)', 'bot', 2], ['Biology (Zoology)', 'zoo', 3]].map(([n, k, i]) => { const m = rs().map(r => r[k]), ok = rs().reduce((a, r) => a + r.s[i][0], 0), no = rs().reduce((a, r) => a + r.s[i][1], 0); return [n, (m.reduce((a, b) => a + b) / m.length).toFixed(1), Math.max(...m), Math.min(...m), (ok / (ok + no) * 100).toFixed(1) + '%']; })], 1],
  ['Question paper list', 'Questions of the chosen examination with topic and level', 'icon-circle-question-mark', 'ico-navy', () => [['No.', 'ID', 'Subject', 'Topic', 'Difficulty', 'Question', 'Answer'], ...NEET.examPaper(code()).map((q, i) => [i + 1, q.id, NEET.subLabel[q.sub], q.topic, q.diff, q.text, 'ABCD'[q.ans]])], 1],
  ['Activity log', 'Who started, stopped, ended and published', 'icon-shield-check', 'ico-rose', () => [['Time', 'Examination', 'Activity'], ...NEET.activity().map(l => [new Date(l.at).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' }), l.code || '—', l.text])]]
];
$('cards').innerHTML = R.map(([t, d, i, c], k) => `<div class="col-md-6 col-xl-4"><div class="card-x card-x-body h-100 d-flex flex-column"><div class="d-flex gap-3 mb-3"><span class="pdf-ico sm ${c}"><i class="${i}"></i></span><div><h6 class="mb-1">${t}</h6><p class="small text-ink-2 mb-0">${d}</p></div></div><div class="d-flex gap-2 mt-auto"><button class="btn btn-light-navy btn-sm" data-x="${k}"><i class="icon-file-spreadsheet me-1"></i> Excel (CSV)</button><button class="btn btn-ghost btn-sm" data-p="${k}"><i class="icon-printer me-1"></i> Print or PDF</button></div></div></div>`).join('');
const name = r => r[0] + (r[5] ? ', ' + NEET.exam(code()).title : '');
document.querySelectorAll('[data-x]').forEach(b => b.onclick = () => { const r = R[b.dataset.x]; NEET.csv(name(r).toLowerCase().replace(/[^a-z0-9]+/g, '-') + '.csv', r[4]()); });
document.querySelectorAll('[data-p]').forEach(b => b.onclick = () => { const r = R[b.dataset.p]; NEET.print(name(r), r[4]()); });
Chart.defaults.maintainAspectRatio = false; Chart.defaults.font.family = 'Inter'; Chart.defaults.color = '#64748B';
const days = Array.from({ length: 20 }, (_, i) => new Date(Date.now() - (19 - i) * 864e5).toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }));
new Chart(r1, { type: 'bar', data: { labels: days, datasets: [{ label: 'Collected (₹)', data: [4497, 5996, 2998, 7495, 8994, 5996, 10493, 7495, 11992, 8994, 13491, 10493, 7495, 14990, 11992, 8994, 5996, 10493, 7495, 4497], backgroundColor: '#102D52', borderRadius: 5 }] }, options: { plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: '#EDF1F7' }, ticks: { callback: x => '₹' + x.toLocaleString('en-IN') } } } } });
new Chart(r2, { type: 'bar', data: { labels: ['General', 'OBC-NCL', 'SC', 'ST', 'EWS'], datasets: [{ label: 'Students', data: [196, 237, 89, 31, 58], backgroundColor: '#E5A323', borderRadius: 5 }] }, options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { grid: { color: '#EDF1F7' } }, y: { grid: { display: false } } } } });
</script>
@endpush
