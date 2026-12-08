@extends('layouts.app')
@section('title', 'Grade Encoding')
@section('group', 'Process')
@section('desc', 'Educators enter component scores; final grade auto-computes.')
@section('content')
<form method="POST" action="{{ route('encode.update', 1) }}">@csrf @method('PUT')
<div class="card"><div class="bar"><select><option>IT101-A · Intro to Programming</option><option>IS310-A · Systems Analysis</option></select><select><option>Midterm</option><option>Finals</option></select><button type="submit">Submit Grades</button></div>
<div class="tw"><table><tr><th>Student</th><th>Quizzes</th><th>Activities</th><th>Exam</th><th>Project</th><th>Final %</th></tr><tr data-r><td>Ben Cruz</td><td><input type="number" name="scores[0][quiz]" value="18"></td><td><input type="number" name="scores[0][activity]" value="16"></td><td><input type="number" name="scores[0][exam]" value="35"></td><td><input type="number" name="scores[0][project]" value="17"></td><td><b class="fin"></b></td></tr><tr data-r><td>Ivy Gomez</td><td><input type="number" name="scores[1][quiz]" value="15"></td><td><input type="number" name="scores[1][activity]" value="18"></td><td><input type="number" name="scores[1][exam]" value="30"></td><td><input type="number" name="scores[1][project]" value="16"></td><td><b class="fin"></b></td></tr><tr data-r><td>Jon Pascual</td><td><input type="number" name="scores[2][quiz]" value="12"></td><td><input type="number" name="scores[2][activity]" value="14"></td><td><input type="number" name="scores[2][exam]" value="28"></td><td><input type="number" name="scores[2][project]" value="15"></td><td><b class="fin"></b></td></tr></table></div>
<p class="sub">Scores out of 20 / 20 / 40 / 20. Final % uses the weights from Grade Formula.</p></div></form>
@endsection
@push('scripts')
<script>
var W=[20,20,40,20],X=[20,20,40,20];
document.querySelectorAll('tr[data-r]').forEach(function(r){function up(){var t=0;r.querySelectorAll('input').forEach(function(i,j){t+=(+i.value||0)/X[j]*W[j]});r.querySelector('.fin').textContent=t.toFixed(1)+'%'}r.addEventListener('input',up);up()});
</script>
@endpush
