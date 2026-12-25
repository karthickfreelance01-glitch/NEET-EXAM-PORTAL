@extends('layouts.student')

@section('title', 'Examination Instructions — TESTIFY')
@section('page_title', 'Examination Instructions')
@section('crumb', 'Student')

@section('content')
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card-x">
      <div class="card-x-head"><div><h5>Examination instructions</h5><small class="text-ink-3">Read these carefully before you start the examination</small></div></div>
      <div class="card-x-body">
        <ol class="rules">
          <li>The examination has <b>180 questions</b>: 45 each in Physics, Chemistry, Biology (Botany) and Biology (Zoology).</li>
          <li>The duration is <b>200 minutes</b>. The server keeps the official time, and the timer on screen follows it.</li>
          <li>Each correct answer earns <b>+4 marks</b> and each incorrect answer <b>−1 mark</b>. Unanswered questions score 0.</li>
          <li>Choose an option to answer. Your answer is saved on the server straight away.</li>
          <li>Use <b>Mark for Review</b> to come back to a question later. A marked question that has an answer is still evaluated.</li>
          <li>Use the question palette to jump to any question. Colours show its status.</li>
          <li>If you lose your connection, reconnect and log in again. Your answers are kept, but the timer does not pause.</li>
          <li>If the administrator <b>stops</b> the exam, answering is locked immediately and your saved answers are kept. Your dashboard stays available.</li>
          <li>You can submit only <b>once</b>. When time runs out, your answers are submitted automatically.</li>
          <li>Do not open other tabs or applications. Activity is logged for audit.</li>
        </ol>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card-x mb-4">
      <div class="card-x-head"><h6>Question palette legend</h6></div>
      <div class="card-x-body">
        <div class="legend" style="grid-template-columns:1fr">
          <span><i class="st-nv">1</i> Not visited</span>
          <span><i class="st-skip">2</i> Not answered</span>
          <span><i class="st-ans">3</i> Answered</span>
          <span><i class="st-rev">4</i> Marked for review</span>
          <span style="white-space:normal"><i class="st-ansrev">5</i> Answered and marked for review (will be marked)</span>
        </div>
      </div>
    </div>
    <div class="card-x card-x-body">
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="ack"><label for="ack" class="form-check-label small">I have read and understood the instructions. I agree to follow the examination rules.</label></div>
      <a href="{{ route('exam.live') }}" class="btn btn-navy w-100 disabled" id="goBtn"><i class="icon-circle-play me-1"></i> Proceed to examination</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const live = NEET.myExams().find(e => NEET.studentStatus(e) === 'Live');
if (live) goBtn.href += '?id=' + live.code; else { goBtn.textContent = 'No examination is live now'; ack.disabled = true; }
ack.onchange = () => goBtn.classList.toggle('disabled', !ack.checked);
</script>
@endpush
