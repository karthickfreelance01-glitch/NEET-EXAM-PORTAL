@extends('layouts.app')

@section('title', 'Scorecard — NEET Model Examination 03 — Aarav Krishnan')
@section('body_class', 'sc-page')

@section('body')
<div class="sc-actions no-print">
  <div class="d-flex align-items-center gap-3">
    <a href="{{ route('student.results') }}" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    <div><b class="font-head">Scorecard preview</b><div class="small text-ink-3">NEET Model Examination 03 · Batch 03</div></div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('scorecard.verify') }}" class="btn btn-ghost btn-sm"><i class="bi bi-qr-code-scan me-1"></i> Verify</a>
    <button class="btn btn-light-navy btn-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print scorecard</button>
    <button class="btn btn-navy btn-sm" onclick="window.print()"><i class="bi bi-download me-1"></i> Download PDF</button>
  </div>
</div>

<div class="a4">
  <!-- Header -->
  <div class="sc-head">
    <div class="sc-logo">
      <span class="brand-mark"><i class="bi bi-heart-pulse"></i></span>
      <div class="nm">Macnus NEET Academy<small>Examination Cell · Erode</small></div>
    </div>
    <div class="sc-title">
      <h1>NEET MODEL EXAMINATION</h1>
      <div class="yr">2026 – 27</div>
      <div class="sub">Score Card</div>
      <span class="tag">MODEL EXAMINATION 03 · INSTITUTIONAL DOCUMENT</span>
    </div>
    <div class="sc-right">
      Scorecard No.<br><b>SC-NMX03-B03-000142</b><br>
      <span style="font-size:7.5pt">Issued: 30.11.2026</span>
    </div>
  </div>

  <!-- Candidate details -->
  <table class="sc-table">
    <tr>
      <td class="l">Roll Number</td><td class="v">2603B03142</td>
      <td class="l">Application Number</td><td class="v">NMX26-00142</td>
      <td rowspan="5" style="width:34mm;text-align:center"><div id="qr" class="sc-qr"></div></td>
      <td rowspan="5" style="width:34mm;text-align:center">
        <svg class="sc-photo" viewBox="0 0 120 144" xmlns="http://www.w3.org/2000/svg"><rect width="120" height="144" fill="#e6ebf4"/><circle cx="60" cy="56" r="26" fill="#9fb0cf"/><path d="M14 144c4-30 22-46 46-46s42 16 46 46z" fill="#9fb0cf"/><text x="60" y="138" font-size="8" text-anchor="middle" fill="#5b6b8c" font-family="Inter">PHOTO</text></svg>
      </td>
    </tr>
    <tr><td class="l">Candidate's Name</td><td class="v" colspan="3"><b>AARAV KRISHNAN</b></td></tr>
    <tr><td class="l">Mother's Name</td><td class="v">LAKSHMI KRISHNAN</td><td class="l">Date of Birth (DD/MM/YYYY)</td><td class="v">22/03/2008</td></tr>
    <tr><td class="l">Father's Name</td><td class="v">KRISHNAN R</td><td class="l">Gender</td><td class="v">Male</td></tr>
    <tr><td class="l">Category</td><td class="v">OBC-NCL</td><td class="l">Nationality</td><td class="v">Indian</td></tr>
    <tr><td class="l">Batch Name</td><td class="v">Batch 03 (B03)</td><td class="l">Examination Centre</td><td class="v" colspan="3">Online — Live Proctored Session</td></tr>
  </table>
  <div class="sc-hash">VERIFY: 7C1E9A4B0F2D83E65A19C7D2B4F80E31</div>

  <!-- Subject-wise performance -->
  <table class="sc-table">
    <tr><td class="h" colspan="5">Subject-wise Performance</td></tr>
    <tr class="sh"><td>Subject</td><td class="text-center">Marks Obtained</td><td class="text-center">Maximum Marks</td><td class="text-center">Percentage</td><td class="text-center">Percentile</td></tr>
    <tr><td class="l">Biology (Botany &amp; Zoology)</td><td class="text-center"><b>318</b></td><td class="text-center">360</td><td class="text-center">88.33%</td><td class="text-center">97.5206611</td></tr>
    <tr><td class="l">Chemistry</td><td class="text-center"><b>140</b></td><td class="text-center">180</td><td class="text-center">77.78%</td><td class="text-center">95.8677686</td></tr>
    <tr><td class="l">Physics</td><td class="text-center"><b>121</b></td><td class="text-center">180</td><td class="text-center">67.22%</td><td class="text-center">94.2148760</td></tr>
    <tr><td class="l">Overall Performance (Based on total marks obtained)</td><td class="text-center"><b>579</b></td><td class="text-center">720</td><td class="text-center"><b>80.42%</b></td><td class="text-center"><b>98.3471074</b></td></tr>
    <tr><td class="l">Overall Percentile in words</td><td class="v" colspan="4">Ninety Eight point Three Four Seven One Zero Seven Four Only</td></tr>
  </table>

  <!-- Marks & ranks -->
  <table class="sc-table">
    <tr><td class="l" style="width:38%">Total marks obtained (out of 720)</td><td class="v" colspan="5"><b style="font-size:11pt">579</b></td></tr>
    <tr><td class="l">Total marks obtained (out of 720) in words</td><td class="v" colspan="5" id="words">Five Hundred Seventy Nine Only</td></tr>
    <tr class="sh"><td>Examination Rank (Overall)</td><td>Batch</td><td>Batch Rank</td><td>Category</td><td>Category Rank</td><td>Result Status</td></tr>
    <tr><td><b>3</b> <span style="font-size:8pt;color:#555">of 449</span></td><td>B03</td><td><b>3</b> <span style="font-size:8pt;color:#555">of 121</span></td><td>OBC-NCL</td><td><b>1</b></td><td class="res-pass">QUALIFIED</td></tr>
  </table>

  <!-- Answer analysis -->
  <table class="sc-table">
    <tr><td class="h" colspan="7">Answer Analysis</td></tr>
    <tr class="sh"><td>Subject</td><td class="text-center">Questions</td><td class="text-center">Attempted</td><td class="text-center">Correct (+4)</td><td class="text-center">Incorrect (−1)</td><td class="text-center">Unattempted</td><td class="text-center">Accuracy</td></tr>
    <tr><td class="l">Physics</td><td class="text-center">45</td><td class="text-center">44</td><td class="text-center">33</td><td class="text-center">11</td><td class="text-center">1</td><td class="text-center">75.0%</td></tr>
    <tr><td class="l">Chemistry</td><td class="text-center">45</td><td class="text-center">45</td><td class="text-center">37</td><td class="text-center">8</td><td class="text-center">0</td><td class="text-center">82.2%</td></tr>
    <tr><td class="l">Biology (Botany)</td><td class="text-center">45</td><td class="text-center">44</td><td class="text-center">41</td><td class="text-center">3</td><td class="text-center">1</td><td class="text-center">93.2%</td></tr>
    <tr><td class="l">Biology (Zoology)</td><td class="text-center">45</td><td class="text-center">43</td><td class="text-center">40</td><td class="text-center">3</td><td class="text-center">2</td><td class="text-center">93.0%</td></tr>
    <tr><td class="l">Total</td><td class="text-center"><b>180</b></td><td class="text-center"><b>176</b></td><td class="text-center"><b>151</b></td><td class="text-center"><b>25</b></td><td class="text-center"><b>4</b></td><td class="text-center"><b>85.8%</b></td></tr>
  </table>

  <!-- Dates & signature -->
  <div class="sc-sign">
    <div class="dt">DATE OF EXAMINATION: 28 November 2026<br>DATE OF DECLARATION OF RESULT: 30.11.2026</div>
    <div class="sg"><div class="line">S. Ramya</div>Controller of Examinations<br><span style="font-weight:500;font-size:8pt">Macnus NEET Academy</span></div>
  </div>

  <!-- Instructions -->
  <div class="sc-info">
    <h6>IMPORTANT INFORMATION:</h6>
    <ol>
      <li>This scorecard is issued by Macnus NEET Academy for its <b>NEET Model Examination</b> series. It is an institutional practice document. It is <b>not</b> an official NEET (UG) scorecard and is not issued by or connected with the National Testing Agency (NTA) or the National Medical Commission.</li>
      <li>Candidate details are printed as entered by the candidate at registration. To correct them, contact the examination cell within 7 days of the result.</li>
      <li>Marks are calculated automatically: +4 for each correct answer, −1 for each incorrect answer, and 0 for each unattempted question.</li>
      <li>The Examination Rank is the rank among all candidates in this model examination across all batches. The Batch Rank is the rank within the candidate's batch.</li>
      <li>Percentiles are calculated from the scores of all candidates in this model examination. They are given for self-assessment only.</li>
      <li>When candidates have equal total marks, the tie is broken by marks in Biology, then Chemistry, then fewer incorrect answers, then age.</li>
      <li>To check that this scorecard is genuine, scan the QR code or enter the scorecard number at the verification page on the institution's website.</li>
      <li>Tampering with this scorecard or misrepresenting it as an official NEET (UG) scorecard is prohibited.</li>
    </ol>
  </div>

  <div class="sc-foot"><span>Macnus NEET Academy · 2nd Floor, Gandhi Road, Erode 638001 · exams@macnusneet.in</span><span>System-generated scorecard · Page 1 of 1</span></div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
try {
  new QRCode(document.getElementById('qr'), {
    text: '{{ route('scorecard.verify') }}?sc=SC-NMX03-B03-000142',
    width: 110, height: 110, colorDark: '#071a3a', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M
  });
} catch (e) { document.getElementById('qr').innerHTML = '<div style="padding:20px;font-size:8pt">QR</div>'; }
</script>
@endpush
